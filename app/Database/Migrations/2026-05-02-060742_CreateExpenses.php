<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExpenses extends Migration
{
  public function up()
{
    $this->forge->addField([
        'id' => [
            'type' => 'INT',
            'auto_increment' => true
        ],
        'user_id' => [
            'type' => 'INT'
        ],
        'title' => [
            'type' => 'VARCHAR',
            'constraint' => 255
        ],
        'amount' => [
            'type' => 'DECIMAL',
            'constraint' => '10,2'
        ],
        'date' => [
            'type' => 'DATE'
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true
        ]
    ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('expenses');
}
    public function down()
    {
        //
    }
}
