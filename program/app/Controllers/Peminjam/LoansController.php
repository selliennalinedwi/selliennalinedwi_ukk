<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\ItemModel;
use App\Models\LoanItemModel;
use App\Models\LoanModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Services;

class LoansController extends BaseController
{
    protected LoanModel $loans;
    protected LoanItemModel $loanItems;
    protected ItemModel $items;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->loans = new LoanModel();
        $this->loanItems = new LoanItemModel();
        $this->items = new ItemModel();
    }

    public function index()
    {
        $user = session()->get('user');
        $data['loans'] = $this->loans->where('borrower_id', $user['id'])->orderBy('id', 'DESC')->findAll();
        return view('peminjam/loans/index', $data);
    }

    public function create(int $itemId)
    {
        $item = $this->items->find($itemId);
        if (!$item) {
            return redirect()->back()->with('error', 'Alat tidak ditemukan.');
        }
        return view('peminjam/loans/create', ['item' => $item]);
    }

    public function store()
    {
        $rules = [
            'item_id'       => 'required|integer',
            'qty'           => 'required|integer',
            'start_date'    => 'required|valid_date',
            'end_date_plan' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = session()->get('user');
        $item = $this->items->find($this->request->getPost('item_id'));
        $qty = (int) $this->request->getPost('qty');
        if (!$item || $qty > $item['stock_available']) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak mencukupi.');
        }

        $db = Services::database();
        $db->transStart();
        try {
            $loanId = $this->loans->insert([
                'borrower_id'   => $user['id'],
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

            $db->transComplete();
            if (!$db->transStatus()) {
                throw new DatabaseException('Transaksi gagal');
            }
            log_activity('create', 'loan', $loanId, ['borrower_id' => $user['id']]);
            return redirect()->to('/peminjam/loans')->with('success', 'Permintaan peminjaman dikirim.');
        } catch (DatabaseException $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membuat peminjaman.');
        }
    }

    public function show(int $id)
    {
        $user = session()->get('user');
        $loan = $this->loans->where('borrower_id', $user['id'])->find($id);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }
        $items = $this->loanItems->select('loan_items.*, items.name as item_name')
            ->join('items', 'items.id = loan_items.item_id', 'left')
            ->where('loan_id', $id)->findAll();
        return view('peminjam/loans/show', ['loan' => $loan, 'items' => $items]);
    }
}
