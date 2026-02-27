<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoanItemsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'loan_id'    => ['type' => 'INT', 'unsigned' => true],
            'item_id'    => ['type' => 'INT', 'unsigned' => true],
            'qty'        => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'price_at_time' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('loan_id', 'loans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('item_id', 'items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('loan_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('loan_items', true);
    }
}
