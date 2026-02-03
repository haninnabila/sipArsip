<?php

namespace App\Models;
use CodeIgniter\Model;

class ActivityLogModel extends Model {
    protected $table            = 'activity_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'action', 'target_user_id', 'target_user_name', 'description', 'ip_address', 'user_agent'];
    protected $useTimestamps    = false;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $skipValidation = true;

    /**
     * Log aktivitas admin
     * 
     * @param int $userId ID admin yang melakukan aksi
     * @param string $action create, update, delete, reset_password, toggle_status
     * @param int|null $targetUserId ID user yang di-edit/hapus
     * @param string|null $targetUserName Nama user yang di-edit/hapus
     * @param string|null $description Deskripsi detail perubahan
     */

    public function log($userId, $action, $targetUserId = null, $targetUserName = null, $description = null)
    {
        $request = \Config\Services::request();
        
        return $this->insert([
            'user_id'         => $userId,
            'action'          => $action,
            'target_user_id'  => $targetUserId,
            'target_user_name'=> $targetUserName,
            'description'     => $description,
            'ip_address'      => $request->getIPAddress(),
            'user_agent'      => $request->getUserAgent()->getAgentString()
        ]);
    }

    // Get logs dengan join ke tabel users (admin yang melakukan aksi)
    public function getLogsWithAdmin($limit = 50)
    {
        return $this->select('activity_log.*, users.nama as admin_name, users.email as admin_email')
                    ->join('users', 'users.id = activity_log.user_id', 'left')
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    // Get logs oleh aksi
    public function getLogsByAction($action, $limit = 50)
    {
        return $this->select('activity_log.*, users.nama as admin_name')
                    ->join('users', 'users.id = activity_log.user_id', 'left')
                    ->where('activity_log.action', $action)
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    // Get logs oleh user (admin yang melakukan aksi)
    public function getLogsByUser($userId, $limit = 50)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    // Get logs oleh target user (user yang di-edit)
    public function getLogsByTargetUser($targetUserId, $limit = 50)
    {
        return $this->select('activity_log.*, users.nama as admin_name')
                    ->join('users', 'users.id = activity_log.user_id', 'left')
                    ->where('activity_log.target_user_id', $targetUserId)
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    //Get logs dengan pagination
    public function getLogsPaginated($perPage = 20)
    {
        return $this->select('activity_log.*, users.nama as admin_name, users.email as admin_email')
                    ->join('users', 'users.id = activity_log.user_id', 'left')
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->paginate($perPage, 'activity_log');
    }

    // Delete old logs (hapus)
    public function deleteOldLogs($days = 90)
    {
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return $this->where('created_at <', $date)->delete();
    }
}