<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ItemModel;
use App\Models\LoanItemModel;
use App\Models\LoanModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Services;

class LoansController extends BaseController
{
    protected LoanModel $loans;
    protected LoanItemModel $loanItems;
    protected ItemModel $items;
    protected UserModel $users;
    protected int $lateFeePerDay = 20000;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->loans = new LoanModel();
        $this->loanItems = new LoanItemModel();
        $this->items = new ItemModel();
        $this->users = new UserModel();
    }

    public function index()
    {
        $data['loans'] = $this->loans
            ->select('loans.*, u.name as borrower_name, a.name as approver_name')
            ->join('users as u', 'u.id = loans.borrower_id', 'left')
            ->join('users as a', 'a.id = loans.approved_by', 'left')
            ->orderBy('loans.id', 'DESC')
            ->findAll();
        return view('admin/loans/index', $data);
    }

    public function create()
    {
        $data = [
            'borrowers' => $this->users->where('role', 'peminjam')->where('is_active', 1)->findAll(),
            'items'     => $this->items->where('is_active', 1)->findAll(),
        ];
        return view('admin/loans/create', $data);
    }

    public function store()
    {
        $rules = [
            'borrower_id'   => 'required|integer',
            'item_id'       => 'required|integer',
            'qty'           => 'required|integer',
            'start_date'    => 'required|valid_date',
            'end_date_plan' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $item = $this->items->find($this->request->getPost('item_id'));
        $qty = (int) $this->request->getPost('qty');
        if (!$item || $qty > $item['stock_available']) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak mencukupi.');
        }

        $db = Services::database();
        $db->transStart();
        try {
            $loanId = $this->loans->insert([
                'borrower_id'   => $this->request->getPost('borrower_id'),
                'status'        => 'pending',
                'start_date'    => $this->request->getPost('start_date'),
                'end_date_plan' => $this->request->getPost('end_date_plan'),
                'deposit'       => $this->request->getPost('deposit') ?? 0,
                'notes'         => $this->request->getPost('notes'),
            ]);

            $this->loanItems->insert([
                'loan_id'       => $loanId,
                'item_id'       => $item['id'],
                'qty'           => $qty,
                'price_at_time' => $item['price_rate'],
            ]);

            $db->transCommit();
            log_activity('create', 'loan', $loanId, ['borrower_id' => $this->request->getPost('borrower_id')]);
            return redirect()->to('/admin/loans')->with('success', 'Peminjaman dibuat.');
        } catch (DatabaseException $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal membuat peminjaman.');
        }
    }

    public function show(int $id)
    {
        $loan = $this->loans
            ->select('loans.*, u.name as borrower_name, a.name as approver_name')
            ->join('users as u', 'u.id = loans.borrower_id', 'left')
            ->join('users as a', 'a.id = loans.approved_by', 'left')
            ->find($id);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }
        $items = $this->loanItems->select('loan_items.*, items.name as item_name')
            ->join('items', 'items.id = loan_items.item_id', 'left')
            ->where('loan_id', $id)->findAll();

        return view('admin/loans/show', ['loan' => $loan, 'items' => $items]);
    }

    public function edit(int $id)
    {
        $loan = $this->loans->find($id);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }
        $loanItem = $this->loanItems->where('loan_id', $id)->first();
        $data = [
            'loan'      => $loan,
            'loanItem'  => $loanItem,
            'borrowers' => $this->users->where('role', 'peminjam')->where('is_active', 1)->findAll(),
            'items'     => $this->items->where('is_active', 1)->findAll(),
        ];
        return view('admin/loans/edit', $data);
    }

    public function update(int $id)
    {
        $rules = [
            'start_date'    => 'required|valid_date',
            'end_date_plan' => 'required|valid_date',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->loans->update($id, [
            'start_date'    => $this->request->getPost('start_date'),
            'end_date_plan' => $this->request->getPost('end_date_plan'),
            'deposit'       => $this->request->getPost('deposit') ?? 0,
            'notes'         => $this->request->getPost('notes'),
        ]);
        log_activity('update', 'loan', $id, []);
        return redirect()->to('/admin/loans')->with('success', 'Peminjaman diperbarui.');
    }

    public function updateStatus(int $id)
    {
        $newStatus = $this->request->getPost('status');
        $validStatuses = ['approved', 'rejected', 'ongoing', 'returned'];
        if (!in_array($newStatus, $validStatuses, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $loan = $this->loans->find($id);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }

        $loanItem = $this->loanItems->where('loan_id', $id)->first();
        if (!$loanItem) {
            return redirect()->back()->with('error', 'Item peminjaman tidak ditemukan.');
        }

        $item = $this->items->find($loanItem['item_id']);
        $qty = (int) $loanItem['qty'];

        $db = Services::database();
        $db->transStart();

        // Reduce stock when moving into approved/ongoing from other states
        if (in_array($newStatus, ['approved', 'ongoing'], true) && !in_array($loan['status'], ['approved', 'ongoing', 'returned'], true)) {
            if ($item['stock_available'] < $qty) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Stok tidak mencukupi.');
            }
            $this->items->update($item['id'], ['stock_available' => $item['stock_available'] - $qty]);
        }

        // Return stock when going to returned from ongoing/approved
        if ($newStatus === 'returned' && in_array($loan['status'], ['approved', 'ongoing'], true)) {
            $this->items->update($item['id'], ['stock_available' => $item['stock_available'] + $qty]);
        }

        $this->loans->update($id, [
            'status'      => $newStatus,
            'approved_by' => session()->get('user')['id'] ?? null,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memperbarui status.');
        }

        log_activity('status_change', 'loan', $id, ['status' => $newStatus]);
        return redirect()->to('/admin/loans')->with('success', 'Status diperbarui.');
    }
}
