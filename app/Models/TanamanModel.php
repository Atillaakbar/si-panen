<?php

namespace App\Models;

use CodeIgniter\Model;

class TanamanModel extends Model
{
    protected $table            = 'tanaman';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_user',
        'komoditas',
        'lokasi',
        'tanggal_tanam',
        'perkiraan_panen',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // Tidak kita gunakan
}

