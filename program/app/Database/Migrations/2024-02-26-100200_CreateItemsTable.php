<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItemsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'category_id'     => ['type' => 'INT', 'unsigned' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'stock_total'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'stock_available' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'condition'       => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'baik'],
            'price_rate'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'photo'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('items', true);
    }
}
