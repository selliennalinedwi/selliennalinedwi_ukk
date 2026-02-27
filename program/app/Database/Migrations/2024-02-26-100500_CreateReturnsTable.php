<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReturnsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'loan_id'          => ['type' => 'INT', 'unsigned' => true, 'unique' => true],
            'received_by'      => ['type' => 'INT', 'unsigned' => true],
            'return_date_real' => ['type' => 'DATE'],
            'condition_notes'  => ['type' => 'TEXT', 'null' => true],
            'late_fee'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'damage_fee'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_fee'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('loan_id', 'loans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('received_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('returns', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('returns', true);
    }
}
