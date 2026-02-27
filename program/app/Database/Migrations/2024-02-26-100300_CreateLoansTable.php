<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoansTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'borrower_id'  => ['type' => 'INT', 'unsigned' => true],
            'approved_by'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected', 'ongoing', 'returned'], 'default' => 'pending'],
            'start_date'   => ['type' => 'DATE'],
            'end_date_plan'=> ['type' => 'DATE'],
            'deposit'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'notes'        => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->addForeignKey('borrower_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('loans', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('loans', true);
    }
}
