<?php

namespace App\Models;

use CodeIgniter\Model;

class KkpModel extends Model
{
    protected $table = 'kkp';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['id_sd', 'id_ppk', 'bln_realisasi', 'cara_bayar', 'no_spj', 'tgl_spj', 'akun', 'penerima', 'id_kegiatan', 'uraian', 'jumlah', 'file_path'];

    public function getAllData()
    {
        return $this->select('kkp.*, sd.kd_sd, ppk.kd_ppk, kegiatan.kegiatan')
            ->join('sd', 'sd.id = kkp.id_sd', 'left')
            ->join('ppk', 'ppk.id = kkp.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = kkp.id_kegiatan', 'left')
            ->findAll();
    }
}