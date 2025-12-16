<?php

namespace App\Models;

use CodeIgniter\Model;

class LsModel extends Model
{
    protected $table = 'ls';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['id_sd', 'id_ppk', 'bln_realisasi', 'cara_bayar', 'no_spj', 'tgl_spj', 'akun', 'penerima', 'id_kegiatan', 'uraian', 'jumlah', 'file_path'];

    public function getAllData()
    {
        return $this->select('ls.*, sd.kd_sd, ppk.kd_ppk, kegiatan.kegiatan')
            ->join('sd', 'sd.id = ls.id_sd', 'left')
            ->join('ppk', 'ppk.id = ls.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = ls.id_kegiatan', 'left')
            ->findAll();
    }
}