<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

class Profile extends BaseController {
    protected $userModel;
    protected $activityLogModel;
    protected $session;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    // Halaman profil user
    public function index() {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getUserById($userId);

        if (!$user) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan!');
        }

        $data = [
            'title' => 'Profil Saya',
            'user' => $user
        ];
        return view('admin/profile', $data);
    }

    // Update profil
    public function update() {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getUserById($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        // Ambil data dari form
        $newEmail = $this->request->getPost('email');
        $newNama = $this->request->getPost('nama');

        // Validasi input
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]'
        ];

        // Validasi Email: cek unique jika email berubah
        if ($newEmail !== $user['email']) {
            $rules['email'] = 'required|valid_email|is_unique[users.email]';
        } else {
            $rules['email'] = 'required|valid_email';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle upload foto profil
        $fotoProfilPath = $user['foto_profil'];
        $fotoProfil = $this->request->getFile('foto_profil');
        
        if ($fotoProfil && $fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
            // Validasi tipe & ukuran
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($fotoProfil->getMimeType(), $allowedTypes)) {
                return redirect()->back()->with('error', 'Tipe file tidak valid! Hanya JPG, PNG, GIF, WEBP.');
            }
            
            if ($fotoProfil->getSize() > 2048000) { // 2MB
                return redirect()->back()->with('error', 'Ukuran file terlalu besar! Maksimal 2MB.');
            }
            
            // Hapus foto lama
            if ($user['foto_profil'] && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
                unlink(ROOTPATH . 'public/' . $user['foto_profil']);
            }
            
            $newName = $fotoProfil->getRandomName();
            $fotoProfil->move(ROOTPATH . 'public/uploads/profile_photos', $newName);
            $fotoProfilPath = 'uploads/profile_photos/' . $newName;
        }

        // Data untuk update
        $data = [
            'nama' => $newNama,
            'email' => $newEmail,
            'foto_profil' => $fotoProfilPath
        ];

        // Update user
        $updated = $this->userModel->update($userId, $data);

        if ($updated) {
            // Update session
            $this->session->set([
                'nama' => $newNama,
                'email' => $newEmail,
                'foto_profil' => $fotoProfilPath
            ]);

            // Log aktivitas
            $changes = [];
            if ($user['nama'] != $data['nama']) $changes[] = 'nama';
            if ($user['email'] != $data['email']) $changes[] = 'email';
            if ($user['foto_profil'] != $data['foto_profil']) $changes[] = 'foto profil';

            $description = 'Mengubah ' . implode(', ', $changes) . ' profil sendiri';

            $this->activityLogModel->log(
                $userId,
                'update_profile',
                $userId,
                $user['nama'],
                $description
            );
            return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diupdate!');
        }
        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate profil!');
    }

    // Update password
    public function updatePassword() {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getUserById($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        // Validasi input
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        // Verifikasi password lama
        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai!');
        }

        // Update password
        $updated = $this->userModel->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        if ($updated) {
            // Log aktivitas
            $this->activityLogModel->log(
                $userId,
                'change_password',
                $userId,
                $user['nama'],
                'Mengubah password sendiri'
            );
            return redirect()->to('/admin/profile')->with('success', 'Password berhasil diubah!');
        }
        return redirect()->back()->with('error', 'Gagal mengubah password!');
    }

    // Hapus foto profil
    public function deleteFoto() {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getUserById($userId);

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
        $updated = $this->userModel->update($userId, ['foto_profil' => null]);

        if ($updated) {
            // Update session
            $this->session->set('foto_profil', null);
            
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
}