<?php

namespace App\Models;

use CodeIgniter\Model;

class SdModel extends Model
{
    protected $table = 'sd';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['kd_sd', 'keterangan'];
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getAllData()
    {
        return $this->select('sd.*')
            ->findAll();
    }
}
