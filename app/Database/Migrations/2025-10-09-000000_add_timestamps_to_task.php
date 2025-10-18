<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToTask extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tasks', [
            'created_at' => [
                'type'      =>'DATETIME',
                'null'      => true,
                'default'   => null 
            ],
            'updated_at' => [
                'type'      => 'DATETIME',
                'null'      => true,
                'default'   => null 
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tasks', 'updated_at');
        $this->forge->dropColumn('tasks', 'created_at');
    }
}