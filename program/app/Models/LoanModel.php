<?php

namespace App\Models;

use CodeIgniter\Model;

class LoanModel extends Model
{
    protected $table            = 'loans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['borrower_id', 'approved_by', 'status', 'start_date', 'end_date_plan', 'deposit', 'notes'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'borrower_id'   => 'required|integer',
        'start_date'    => 'required|valid_date',
        'end_date_plan' => 'required|valid_date',
        'status'        => 'required|in_list[pending,approved,rejected,ongoing,returned]',
    ];
}
