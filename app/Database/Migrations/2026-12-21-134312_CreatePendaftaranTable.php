<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePendaftaranTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pendaftaran' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pasien' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_poli' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'tanggal_pendaftaran' => [
                'type' => 'DATETIME',
            ],
            'status_pendaftaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Menunggu',
            ],
        ]);

        $this->forge->addKey('id_pendaftaran', true);
        $this->forge->addKey('id_pasien');
        $this->forge->addKey('id_poli');

        $this->forge->addForeignKey(
            'id_pasien',
            'pasien',
            'id_pasien',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_poli',
            'poli',
            'id_poli',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('pendaftaran');
    }

    public function down()
    {
        $this->forge->dropTable('pendaftaran');
    }
}
