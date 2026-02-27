<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\LoanModel;

class Dashboard extends BaseController
{
    protected ItemModel $items;
    protected LoanModel $loans;

    public function __construct()
    {
        helper(['activity']);
        $this->items = new ItemModel();
        $this->loans = new LoanModel();
    }

    public function index()
    {
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(route_to('auth.login'));
        }

        $data = [
            'user'            => $user,
            'totalItems'      => $this->items->countAllResults(),
            'pendingLoans'    => $this->loans->where('status', 'pending')->countAllResults(),
            'ongoingLoans'    => $this->loans->where('status', 'ongoing')->countAllResults(),
            'returnedLoans'   => $this->loans->where('status', 'returned')->countAllResults(),
            'myLoans'         => 0,
        ];

        if ($user['role'] === 'peminjam') {
            $data['myLoans'] = $this->loans->where('borrower_id', $user['id'])->countAllResults();
        }

        return view('dashboard/index', $data);
    }
}
