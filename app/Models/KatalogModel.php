<?php

namespace App\Models;

use CodeIgniter\Model;

class KatalogModel extends Model
{
    protected $table            = 'katalog';
    protected $primaryKey       = 'id_kue';
    protected $allowedFields    = ['nama_kue', 'kategori', 'harga_min', 'harga_max', 'stok', 'jenis_produk', 'foto'];
}