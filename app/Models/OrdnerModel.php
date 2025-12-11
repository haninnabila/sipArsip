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
}
