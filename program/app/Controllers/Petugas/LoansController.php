<?php

namespace App\Controllers\Petugas;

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
        helper(['activity']);
        $this->loans = new LoanModel();
        $this->loanItems = new LoanItemModel();
        $this->items = new ItemModel();
    }

    public function index()
    {
        $data['loans'] = $this->loans
            ->select('loans.*, u.name as borrower_name')
            ->join('users as u', 'u.id = loans.borrower_id', 'left')
            ->orderBy('loans.id', 'DESC')->findAll();
        return view('petugas/loans/index', $data);
    }

    public function show(int $id)
    {
        $loan = $this->loans->select('loans.*, u.name as borrower_name')
            ->join('users as u', 'u.id = loans.borrower_id', 'left')
            ->find($id);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }
        $items = $this->loanItems->select('loan_items.*, items.name as item_name')
            ->join('items', 'items.id = loan_items.item_id', 'left')
            ->where('loan_id', $id)->findAll();
        return view('petugas/loans/show', ['loan' => $loan, 'items' => $items]);
    }

    public function approve(int $id)
    {
        return $this->changeStatus($id, 'approved');
    }

    public function reject(int $id)
    {
        return $this->changeStatus($id, 'rejected');
    }

    public function start(int $id)
    {
        return $this->changeStatus($id, 'ongoing');
    }

    protected function changeStatus(int $id, string $newStatus)
    {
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
        try {
            if (in_array($newStatus, ['approved', 'ongoing'], true) && !in_array($loan['status'], ['approved', 'ongoing', 'returned'], true)) {
                if ($item['stock_available'] < $qty) {
                    throw new DatabaseException('Stok tidak cukup');
                }
                $this->items->update($item['id'], ['stock_available' => $item['stock_available'] - $qty]);
            }

            if ($newStatus === 'returned' && in_array($loan['status'], ['approved', 'ongoing'], true)) {
                $this->items->update($item['id'], ['stock_available' => $item['stock_available'] + $qty]);
            }

            $this->loans->update($id, [
                'status'      => $newStatus,
                'approved_by' => session()->get('user')['id'] ?? null,
            ]);

            $db->transComplete();
            if (!$db->transStatus()) {
                throw new DatabaseException('Transaksi gagal');
            }
            log_activity('status_change', 'loan', $id, ['status' => $newStatus]);
            return redirect()->to('/petugas/loans')->with('success', 'Status diperbarui.');
        } catch (DatabaseException $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}
