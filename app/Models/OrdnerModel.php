<?php

namespace App\Models;

use CodeIgniter\Model;

class OrdnerModel extends Model
{
    protected $table = 'ordner';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['tahun', 'id_drpp', 'id_up'];
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getAllData()
    {
        return $this->select('ordner.*, drpp.no_drpp, up_tup.no_spj')
            ->join('drpp', 'drpp.id = ordner.id_drpp', 'left')
            ->join('up_tup', 'up_tup.id = ordner.id_up', 'left')
            ->findAll();
    }
}
