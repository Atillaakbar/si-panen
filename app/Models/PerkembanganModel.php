<?php

namespace App\Models;

use CodeIgniter\Model;

class PerkembanganModel extends Model
{
    protected $table            = 'perkembangan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_tanaman',
        'minggu_ke',
        'tinggi_tanaman_cm',
        // 'jumlah_daun' sudah dihapus
        'kondisi',
        'tanggal_catatan'
    ];
}

