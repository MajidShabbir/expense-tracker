<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToExpenses extends Migration
{
    public function up()
{
    $this->forge->addColumn('expenses', [
        'category' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
            'null' => true,
        ],
    ]);
}

public function down()
{
    $this->forge->dropColumn('expenses', 'category');
}