<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'email', 'password', 'role', 'status', 'foto_profil', 'last_login'];
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Validasi
    protected $validationRules = [
        'nama'     => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|valid_email|max_length[100]|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[admin,pegawai]',
        'status'   => 'in_list[aktif,nonaktif]'
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama harus diisi',
            'min_length' => 'Nama minimal 3 karakter',
            'max_length' => 'Nama maksimal 100 karakter'
        ],
        'email' => [
            'required'    => 'Email harus diisi',
            'valid_email' => 'Email tidak valid',
            'is_unique'   => 'Email sudah terdaftar'
        ],
        'password' => [
            'required'   => 'Password harus diisi',
            'min_length' => 'Password minimal 6 karakter'
        ],
        'role' => [
            'required' => 'Role harus dipilih',
            'in_list'  => 'Role tidak valid'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data) {
        if (isset($data['data']['password']) && $data['data']['password'] !== '') {
            $pwd = $data['data']['password'];

            // Kalau sudah berupa hash (bcrypt/argon), jangan hash lagi (mencegah double-hash)
            $info = password_get_info($pwd);
            if ($info['algo'] === 0) {
                $data['data']['password'] = password_hash($pwd, PASSWORD_DEFAULT);
            }
        }
        return $data;
    }

    // Get all users dengan pagination
    public function getUsersPaginated($perPage = 10) {
        return $this->orderBy('created_at', 'DESC')->paginate($perPage, 'users');
    }

    // Get all users tanpa pagination (untuk search)
    public function getAllUsers() {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    // Get user dengan ID
    public function getUserById($id) {
        return $this->find($id);
    }

    // Get user dengan email
    public function getUserByEmail($email) {
        return $this->where('email', $email)->first();
    }

    // Hitung user dengan role
    public function countByRole($role) {
        return $this->where('role', $role)->countAllResults();
    }

    // Hitung user dengan status
    public function countByStatus($status) {
        return $this->where('status', $status)->countAllResults();
    }

    // Hitung total admin
    public function countAdmins() {
        return $this->where('role', 'admin')->countAllResults();
    }

    // Update terakhir login
    public function updateLastLogin($userId) {
        return $this->update($userId, [
            'last_login' => date('Y-m-d H:i:s')
        ]);
    }

    // Toggle user status (aktif <-> nonaktif)
    public function toggleStatus($userId) {
        $user = $this->find($userId);
        if (!$user) {
            return false;
        }

        $newStatus = ($user['status'] == 'aktif') ? 'nonaktif' : 'aktif';

        return $this->update($userId, [
            'status' => $newStatus
        ]);
    }

    // Generate random password
    public function generateRandomPassword($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $password;
    }

    // Periksa apakah pengguna tsb admin terakhir.
    public function isLastAdmin($userId) {
        $user = $this->find($userId);
        
        if ($user && $user['role'] == 'admin') {
            $adminCount = $this->countAdmins();
            return $adminCount <= 1;
        }
        return false;
    }

    // Validasi sebelum menghapus
    public function canDelete($userId, $currentUserId) {
        // Tidak bisa hapus akun sendiri
        if ($userId == $currentUserId) {
            return [
                'status' => false,
                'message' => 'Tidak dapat menghapus akun sendiri!'
            ];
        }

        // Tidak bisa hapus admin terakhir (karena minimal harus ada 1 admin)
        if ($this->isLastAdmin($userId)) {
            return [
                'status' => false,
                'message' => 'Tidak dapat menghapus admin terakhir! Minimal harus ada 1 admin.'
            ];
        }
        return [
            'status' => true,
            'message' => 'OK'
        ];
    }

    // Validasi sebelum mengubah role
    public function canChangeRole($userId, $currentUserId, $newRole) {
        // Tidak bisa ubah role sendiri
        if ($userId == $currentUserId) {
            return [
                'status' => false,
                'message' => 'Tidak dapat mengubah role sendiri!'
            ];
        }

        // Tidak bisa ubah role admin terakhir (karena minimal harus ada 1 admin)
        $user = $this->find($userId);
        if ($user && $user['role'] == 'admin' && $newRole == 'pegawai') {
            if ($this->isLastAdmin($userId)) {
                return [
                    'status' => false,
                    'message' => 'Tidak dapat mengubah role admin terakhir! Minimal harus ada 1 admin.'
                ];
            }
        }
        return [
            'status' => true,
            'message' => 'OK'
        ];
    }

    // Mencari user dengan nama/email
    public function searchUsers($keyword) {
        return $this->groupStart()
                    ->like('nama', $keyword)
                    ->orLike('email', $keyword)
                    ->groupEnd()
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Filter user dengan role
    public function filterByRole($role) {
        return $this->where('role', $role)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Filter user dengan status
    public function filterByStatus($status) {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}