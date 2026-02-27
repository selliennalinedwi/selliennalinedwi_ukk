<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnModel extends Model
{
    protected $table            = 'returns';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'loan_id', 'received_by', 'return_date_real', 'condition_notes', 'late_fee', 'damage_fee', 'total_fee', 'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'loan_id'         => 'required|integer',
        'received_by'     => 'required|integer',
        'return_date_real'=> 'required|valid_date',
    ];
}
