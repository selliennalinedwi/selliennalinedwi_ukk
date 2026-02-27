<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class ItemsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Time::now();
        $catPs = $this->db->table('categories')->where('name', 'PlayStation')->get()->getRow();
        $catAcc = $this->db->table('categories')->where('name', 'Accessories')->get()->getRow();

        $data = [
            [
                'category_id'     => $catPs->id ?? 1,
                'name'            => 'PS5 Standard Edition',
                'stock_total'     => 5,
                'stock_available' => 5,
                'condition'       => 'Baik',
                'price_rate'      => 150000,
                'description'     => 'PlayStation 5 lengkap 2 stik dan game bundle.',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'category_id'     => $catPs->id ?? 1,
                'name'            => 'PS4 Slim',
                'stock_total'     => 4,
                'stock_available' => 4,
                'condition'       => 'Baik',
                'price_rate'      => 90000,
                'description'     => 'Konsol PS4 Slim 500GB.',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'category_id'     => $catAcc->id ?? 2,
                'name'            => 'DualSense Controller',
                'stock_total'     => 10,
                'stock_available' => 10,
                'condition'       => 'Baik',
                'price_rate'      => 25000,
                'description'     => 'Stik PS5 original.',
                'photo'           => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        $this->db->table('items')->insertBatch($data);
    }
}
