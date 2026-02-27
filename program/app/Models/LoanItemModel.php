<?php

namespace App\Models;

use CodeIgniter\Model;

class LoanItemModel extends Model
{
    protected $table            = 'loan_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['loan_id', 'item_id', 'qty', 'price_at_time'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'loan_id' => 'required|integer',
        'item_id' => 'required|integer',
        'qty'     => 'required|integer',
    ];
}
