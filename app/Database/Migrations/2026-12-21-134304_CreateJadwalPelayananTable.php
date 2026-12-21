<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJadwalPelayananTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_jadwal' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_poli' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'hari' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'jam_mulai' => [
                'type' => 'TIME',
            ],
            'jam_selesai' => [
                'type' => 'TIME',
            ],
        ]);

        $this->forge->addKey('id_jadwal', true);
        $this->forge->addKey('id_poli');

        $this->forge->addForeignKey(
            'id_poli',
            'poli',
            'id_poli',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('jadwal_pelayanan');
    }

    public function down()
    {
        $this->forge->dropTable('jadwal_pelayanan');
    }
}
