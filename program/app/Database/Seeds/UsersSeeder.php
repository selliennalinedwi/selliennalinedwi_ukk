<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $now = Time::now();
        $data = [
            [
                'name'          => 'Admin Rental PS',
                'email'         => 'admin@rentalps.test',
                'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Petugas Utama',
                'email'         => 'petugas@rentalps.test',
                'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT),
                'role'          => 'petugas',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Peminjam Contoh',
                'email'         => 'peminjam@rentalps.test',
                'password_hash' => password_hash('Peminjam123!', PASSWORD_DEFAULT),
                'role'          => 'peminjam',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
