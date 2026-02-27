<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $now = Time::now();
        $data = [
            [
                'name'        => 'PlayStation',
                'description' => 'Konsol PlayStation lengkap dengan stik.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Accessories',
                'description' => 'Aksesoris pendukung seperti stik tambahan dan VR.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}
