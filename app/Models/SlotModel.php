<?php

namespace App\Models;

use CodeIgniter\Model;

class SlotModel extends Model
{
    protected $table            = 'pengaturan_slot';
    protected $primaryKey       = 'id_slot';
    protected $allowedFields    = ['tanggal', 'kuota_maksimal'];

    public function cekTanggalEksis($tanggal, $id_slot = null)
    {
        $builder = $this->where('tanggal', $tanggal);
        if ($id_slot !== null) {
            $builder->where('id_slot !=', $id_slot);
        }
        return $builder->first();
    }
}