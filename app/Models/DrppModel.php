<?php

namespace App\Models;

use CodeIgniter\Model;

class DrppModel extends Model
{
    protected $table = 'drpp';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['no_drpp', 'jml_lampiran'];
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getAllData()
    {
        return $this->select('drpp.*')
            ->findAll();
    }
}
