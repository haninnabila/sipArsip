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
}