<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_user',
        'id_panen',
        'jumlah_kg_terjual', // Diubah dari jumlah_terjual
        'harga_per_kg',      // Diubah dari harga_per_ton
        'tanggal_penjualan',
        'catatan'
        // 'pembeli' sudah dihapus
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}

