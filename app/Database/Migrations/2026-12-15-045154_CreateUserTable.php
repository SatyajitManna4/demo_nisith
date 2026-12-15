<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
           'id'=>[
                'type'=>'INT',
                'constraint'=>'11',
                'auto_increment'=>true,
                'unsigned'=>true,
            ],
            'name'=>[
                'type'=>'VARCHAR',
                'constraint'=>'100',
                'null'=>false,
            ],
            'email'=>[
                'type'=>'VARCHAR',
                'constraint'=>'150',
                'null'=>false,
                ],
            'password'=>[
                'type'=>'VARCHAR',
                'constraint'=>'150',
                'null'=>false,
                ],
        ]);

        $this->forge->addKey('id',true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');
    }

    public function down()
    {
        //
        $this->forge->dropTable('users');
    }
}
