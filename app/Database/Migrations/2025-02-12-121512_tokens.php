<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTokens extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'token_no'     => ['type' => 'INT', 'unsigned' => true],
            'patient_id'   => ['type' => 'INT', 'unsigned' => true],
            'doctor_id'    => ['type' => 'INT', 'unsigned' => true],
            'visit_date'   => ['type' => 'DATE'],
            
            // ✅ NEW FIELD
            'token_time'   => ['type' => 'TIME', 'null' => true],

            'status'       => [
                'type' => 'ENUM',
                'constraint' => ['waiting','confirmed','completed','cancelled'],
                'default' => 'waiting'
            ],

            'doctor_fee'   => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 300
            ],

            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['visit_date','doctor_id']);
        $this->forge->addForeignKey('patient_id', 'patients', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('doctor_id', 'doctors', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('tokens', true);
    }

    public function down()
    {
        $this->forge->dropTable('tokens', true);
    }
}
