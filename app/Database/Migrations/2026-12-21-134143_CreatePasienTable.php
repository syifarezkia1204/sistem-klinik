<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasienTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_pasien' => [
            'type'           => 'INT',
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'no_identitas' => [
            'type'       => 'VARCHAR',
            'constraint' => 30,
        ],
        'nama_pasien' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
        ],
        'alamat' => [
            'type' => 'TEXT',
        ],
        'no_telepon' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
        ],
    ]);

    $this->forge->addKey('id_pasien', true);
    $this->forge->createTable('pasien');
}

    public function down()
    {
        $this->forge->dropTable('pasien');
    }
}
