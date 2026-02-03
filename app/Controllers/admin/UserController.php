<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

class UserController extends BaseController {
    protected $userModel;
    protected $activityLogModel;
    protected $session;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    // Halaman utama User Management
    public function index() {
        // Cek jika user = admin
        if ($this->session->get('role') !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak! Hanya admin yang dapat mengakses halaman ini.');
        }

        // Get all users untuk pagination
        $perPage = 10;
        $users = $this->userModel->getUsersPaginated($perPage);
        
        // Get all users untuk search/filter (disembunyikan)
        $allUsers = $this->userModel->getAllUsers();

        // Statistik
        $totalUsers = count($allUsers);
        $totalAdmins = $this->userModel->countByRole('admin');
        $totalPegawai = $this->userModel->countByRole('pegawai');
        $totalAktif = $this->userModel->countByStatus('aktif');
        $totalNonaktif = $this->userModel->countByStatus('nonaktif');

        $data = [
            'title' => 'Users',
            'users' => $users,
            'allUsers' => $allUsers,
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'totalPegawai' => $totalPegawai,
            'totalAktif' => $totalAktif,
            'totalNonaktif' => $totalNonaktif,
            'pager' => $this->userModel->pager
        ];
        return view('admin/users', $data);
    }

    // Tambah user baru
    public function store() {
        // Validasi input
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,pegawai]',
            'status'   => 'in_list[aktif,nonaktif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle upload foto profil
        $fotoProfilPath = null;
        $fotoProfil = $this->request->getFile('foto_profil');
        
        if ($fotoProfil && $fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
            $newName = $fotoProfil->getRandomName();
            $fotoProfil->move(ROOTPATH . 'public/uploads/profile_photos', $newName);
            $fotoProfilPath = 'uploads/profile_photos/' . $newName;
        }

        $data = [
            'nama'         => $this->request->getPost('nama'),
            'email'        => $this->request->getPost('email'),
            'password'     => $this->request->getPost('password'),
            'role'         => $this->request->getPost('role'),
            'status'       => $this->request->getPost('status') ?: 'aktif',
            'foto_profil'  => $fotoProfilPath
        ];

        // Insert user
        $userId = $this->userModel->insert($data);

        if ($userId) {
            // Log aktivitas
            $this->activityLogModel->log(
                $this->session->get('user_id'),
                'create',
                $userId,
                $data['nama'],
                'Menambahkan user baru dengan role ' . $data['role']
            );
            return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan!');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user!');
    }

    // Ambil data user untuk edit
    public function getEdit($id) {
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            return $this->response->setJSON(['error' => 'User tidak ditemukan']);
        }

        // Hapus password (keamanan)
        unset($user['password']);
        return $this->response->setJSON($user);
    }

    // Update user
    public function update($id)
    {
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        // Ambil data dari form
        $newEmail = $this->request->getPost('email');
        $newNama = $this->request->getPost('nama');
        $newRole = $this->request->getPost('role');
        $newStatus = $this->request->getPost('status');

        // Debugging
        log_message('debug', 'Update User ID: ' . $id);
        log_message('debug', 'Nama: ' . $newNama);
        log_message('debug', 'Email: ' . $newEmail);
        log_message('debug', 'Role: ' . $newRole);
        log_message('debug', 'Status: ' . $newStatus);


        // Validasi untuk edit
        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'email'  => 'required|valid_email|max_length[100]',
            'role'   => 'required|in_list[admin,pegawai]',
            'status' => 'required|in_list[aktif,nonaktif]'
        ];

        // Validasi Email: cek unique, jika email berubah
        if ($newEmail !== $user['email']) {
            $rules['email'] .= '|is_unique[users.email,id,' . $id . ']';
        }

        if (!$this->validate($rules)) {
            // Log untuk debug
            log_message('error', 'Validasi controller gagal: ' . json_encode($this->validator->getErrors()));
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validasi: tidak bisa ngubah role sendiri
        $canChange = $this->userModel->canChangeRole($id, $this->session->get('user_id'), $newRole);
        if (!$canChange['status']) {
            return redirect()->back()->with('error', $canChange['message']);
        }

        // Handle upload foto profil
        $fotoProfilPath = $user['foto_profil']; // Keep foto lama
        $fotoProfil = $this->request->getFile('foto_profil');
        
        if ($fotoProfil && $fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
            // Hapus foto lama jika ada
            if ($user['foto_profil'] && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
                unlink(ROOTPATH . 'public/' . $user['foto_profil']);
            }
            $newName = $fotoProfil->getRandomName();
            $fotoProfil->move(ROOTPATH . 'public/uploads/profile_photos', $newName);
            $fotoProfilPath = 'uploads/profile_photos/' . $newName;
        }

        // Menyiapkan data untuk update
        $data = [
            'nama'         => $newNama,
            'email'        => $newEmail,
            'role'         => $newRole,
            'status'       => $newStatus,
            'foto_profil'  => $fotoProfilPath
        ];

        // Skip Validasi Model
        $this->userModel->skipValidation(true);
        $updated = $this->userModel->update($id, $data);
        $this->userModel->skipValidation(false); // Kembalikan ke default

        if ($updated) {
            // Buat deskripsi untuk log
            $changes = [];
            if ($user['nama'] != $data['nama']) $changes[] = 'nama';
            if ($user['email'] != $data['email']) $changes[] = 'email';
            if ($user['role'] != $data['role']) $changes[] = "role dari {$user['role']} ke {$data['role']}";
            if ($user['status'] != $data['status']) $changes[] = "status dari {$user['status']} ke {$data['status']}";
            if ($user['foto_profil'] != $data['foto_profil']) $changes[] = 'foto profil';

            $description = 'Mengubah ' . implode(', ', $changes) . ' user ' . $user['nama'];

            // Log aktivitas
            $this->activityLogModel->log(
                $this->session->get('user_id'),
                'update',
                $id,
                $user['nama'],
                $description
            );
            return redirect()->to('/admin/users')->with('success', 'User berhasil diupdate!');
        }

        // Jika gagal update (misal DB error)
        log_message('error', 'Gagal update DB: ' . json_encode($data));
        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate user!');
    }

    // Hapus user
    public function delete($id) {
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        // Validasi: tidak bisa hapus diri sendiri & tidak bisa hapus admin yang terakhir
        $canDelete = $this->userModel->canDelete($id, $this->session->get('user_id'));
        if (!$canDelete['status']) {
            return redirect()->back()->with('error', $canDelete['message']);
        }

        // Hapus foto profil jika ada
        if ($user['foto_profil'] && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
            unlink(ROOTPATH . 'public/' . $user['foto_profil']);
        }

        $deleted = $this->userModel->delete($id);

        if ($deleted) {
            // Log aktivitas
            $this->activityLogModel->log(
                $this->session->get('user_id'),
                'delete',
                $id,
                $user['nama'],
                'Menghapus user ' . $user['nama'] . ' dengan role ' . $user['role']
            );
            return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus!');
        }
        return redirect()->back()->with('error', 'Gagal menghapus user!');
    }

    // Reset password user
    public function resetPassword($userId) {
        $user = $this->userModel->getUserById($userId);

        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'User tidak ditemukan!'
            ]);
        }

        // Password plain untuk ditampilkan di modal
        $plainPassword = $this->userModel->generateRandomPassword(12);

        // Hash sebelum simpan
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

        // Bypass callback model (untuk mencegah hash ulang jika callback aktif)
        $this->userModel->allowCallbacks(false);
        $updated = $this->userModel->update($userId, ['password' => $hashedPassword]);
        $this->userModel->allowCallbacks(true);

        if ($updated) {
            $this->activityLogModel->log(
                $this->session->get('user_id'),
                'reset_password',
                $userId,
                $user['nama'],
                'Mereset password user ' . $user['nama'] . ' (manual oleh admin)'
            );

            return $this->response->setJSON([
                'status'      => 'success',
                'message'     => 'Password berhasil direset!',
                'newPassword' => $plainPassword,
                'userName'    => $user['nama']
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Gagal mereset password!'
        ]);
    }



    // Toggle status user (aktif <-> nonaktif)
    public function toggleStatus($id) {
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'User tidak ditemukan!'
            ]);
        }

        // Toggle status
        $toggled = $this->userModel->toggleStatus($id);

        if ($toggled) {
            $newStatus = ($user['status'] == 'aktif') ? 'nonaktif' : 'aktif';

            // Log aktivitas
            $this->activityLogModel->log(
                $this->session->get('user_id'),
                'toggle_status',
                $id,
                $user['nama'],
                'Mengubah status user ' . $user['nama'] . ' dari ' . $user['status'] . ' menjadi ' . $newStatus
            );
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Status berhasil diubah!',
                'newStatus' => $newStatus
            ]);
        }
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Gagal mengubah status!'
        ]);
    }

    // Hapus foto profil user
    public function deleteFoto($id) {
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'User tidak ditemukan!'
            ]);
        }

        // Hapus foto profil jika ada
        if ($user['foto_profil'] && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
            unlink(ROOTPATH . 'public/' . $user['foto_profil']);
        }

        // Update database
        $updated = $this->userModel->update($id, ['foto_profil' => null]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Foto profil berhasil dihapus!'
            ]);
        }
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Gagal menghapus foto profil!'
        ]);
    }

    // Log Aktivitas (Modal atau halaman terpisah)
    public function activityLog() {
        // Get logs dengan pagination
        $perPage = 20;
        $logs = $this->activityLogModel->getLogsPaginated($perPage);

        $data = [
            'title' => 'Activity Log',
            'logs' => $logs,
            'pager' => $this->activityLogModel->pager
        ];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($logs);
        }
        return view('admin/activity_log', $data);
    }
}