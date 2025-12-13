<?php

namespace App\Models;

use CodeIgniter\Model;

class PpkModel extends Model
{
    protected $table = 'ppk';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['kd_ppk', 'keterangan'];
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getAllData()
    {
        return $this->select('ppk.*')
            ->findAll();
    }
}
