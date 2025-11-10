<?php

namespace App\Models;

use CodeIgniter\Model;

class PanenModel extends Model
{
    protected $table            = 'panen';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_user',
        'komoditas',
        'jumlah',
        'tanggal_panen',
        'lokasi',
        'catatan'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
