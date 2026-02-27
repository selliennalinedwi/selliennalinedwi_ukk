<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\ItemModel;
use App\Models\LoanItemModel;
use App\Models\LoanModel;
use App\Models\ReturnModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Services;

class ReturnsController extends BaseController
{
    protected ReturnModel $returns;
    protected LoanModel $loans;
    protected LoanItemModel $loanItems;
    protected ItemModel $items;
    protected int $lateFeePerDay = 20000;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->returns = new ReturnModel();
        $this->loans = new LoanModel();
        $this->loanItems = new LoanItemModel();
        $this->items = new ItemModel();
    }

    public function index()
    {
        $user = session()->get('user');
        $data['returns'] = $this->returns
            ->select('returns.*, loans.borrower_id, loans.status')
            ->join('loans', 'loans.id = returns.loan_id', 'left')
            ->where('loans.borrower_id', $user['id'])
            ->orderBy('returns.id', 'DESC')->findAll();
        return view('peminjam/returns/index', $data);
    }

    public function create(int $loanId)
    {
        $user = session()->get('user');
        $loan = $this->loans->where('borrower_id', $user['id'])->find($loanId);
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }
        $loanItem = $this->loanItems->where('loan_id', $loanId)->first();
        return view('peminjam/returns/create', ['loan' => $loan, 'loanItem' => $loanItem]);
    }

    public function store()
    {
        $rules = [
            'loan_id'          => 'required|integer',
            'return_date_real' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = session()->get('user');
        $loanId = (int) $this->request->getPost('loan_id');
        $loan = $this->loans->where('borrower_id', $user['id'])->find($loanId);
        if (!$loan || $loan['status'] === 'returned') {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        $loanItem = $this->loanItems->where('loan_id', $loanId)->first();
        $item = $loanItem ? $this->items->find($loanItem['item_id']) : null;
        $qty = (int) ($loanItem['qty'] ?? 0);

        $returnDateReal = $this->request->getPost('return_date_real');
        $endPlan = $loan['end_date_plan'];
        $daysLate = max(0, (int) ((strtotime($returnDateReal) - strtotime($endPlan)) / 86400));
        $lateFee = $daysLate * $this->lateFeePerDay;
        $damageFee = (float) ($this->request->getPost('damage_fee') ?? 0);
        $totalFee = $lateFee + $damageFee;

        $db = Services::database();
        $db->transStart();
        try {
            $this->returns->insert([
                'loan_id'          => $loanId,
                'received_by'      => session()->get('user')['id'] ?? null,
                'return_date_real' => $returnDateReal,
                'condition_notes'  => $this->request->getPost('condition_notes'),
                'late_fee'         => $lateFee,
                'damage_fee'       => $damageFee,
                'total_fee'        => $totalFee,
                'notes'            => $this->request->getPost('notes'),
            ]);

            if ($item && $qty > 0) {
                $this->items->update($item['id'], ['stock_available' => $item['stock_available'] + $qty]);
            }

            $this->loans->update($loanId, [
                'status'      => 'returned',
                'approved_by' => session()->get('user')['id'] ?? null,
            ]);

            $db->transComplete();
            if (!$db->transStatus()) {
                throw new DatabaseException('Transaksi gagal');
            }

            log_activity('return', 'loan', $loanId, ['late_fee' => $lateFee]);
            return redirect()->to('/peminjam/returns')->with('success', 'Pengembalian dicatat.');
        } catch (DatabaseException $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyimpan pengembalian.');
        }
    }
}
