<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalPelayananModel extends Model
{
    protected $table            = 'jadwal_pelayanan';
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'id_poli',
        'hari',
        'jam_mulai',
        'jam_selesai'
    ];
}
