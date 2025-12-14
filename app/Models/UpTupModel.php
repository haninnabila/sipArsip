<?php

namespace App\Models;

use CodeIgniter\Model;

class UpTupModel extends Model
{
    protected $table = 'up_tup';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['id_sd', 'id_ppk', 'id_drpp', 'bln_realisasi', 'cara_bayar', 'no_spj', 'tgl_spj', 'akun', 'penerima', 'id_kegiatan', 'uraian', 'jumlah', 'file_path'];
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getAllData()
    {
        return $this->select('up_tup.*, sd.kd_sd, ppk.kd_ppk, drpp.no_drpp, kegiatan.kegiatan')
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->findAll();
    }
}