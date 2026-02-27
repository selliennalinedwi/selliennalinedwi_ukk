<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table            = 'items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'category_id', 'name', 'stock_total', 'stock_available', 'condition', 'price_rate', 'description', 'photo', 'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'category_id'     => 'required|integer',
        'name'            => 'required|min_length[3]',
        'stock_total'     => 'required|integer',
        'stock_available' => 'required|integer',
        'price_rate'      => 'required|decimal',
    ];
}
