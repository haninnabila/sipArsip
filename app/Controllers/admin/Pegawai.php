<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use Config\Database;

class Pegawai extends BaseController
{
    protected $pegawaiModel;
    protected $db;
    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->db = Database::connect();
    }

    // Halaman Pegawai
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $pegawai = $this->pegawaiModel->paginate($perPage, 'pegawai');
        $pager = $this->pegawaiModel->pager;
        // $pegawai = $this->pegawaiModel->getAllData();

        $data = [
            'title' => 'Pegawai | SipArsip',
            'pegawai' => $pegawai,
            'pager' => $pager,
        ];

        return view('admin/pegawai', $data);
    }

    // Simpan Data Pegawai
    public function store()
    {
        // Validasi data
        $rules = [
            'nip' => [
                'rules'  => 'required|is_unique[pegawai.nip]|min_length[18]|max_length[21]',
                'errors' => [
                    'required' => 'NIP harus diisi',
                    'is_unique' => 'NIP sudah terdaftar. Gunakan NIP lain.',
                    'min_length' => 'Angka NIP minimal 18 karakter',
                    'max_length' => 'Angka NIP maksimal 21 karakter'
                ]
            ],

            'nama' => [
                'rules' => 'required|max_length[200]',
                'errors' => [
                    'required' => 'Nama Lengkap harus diisi',
                    'max_length' => 'Nama Lengkap maksimal 200 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            'nip'     => $this->request->getPost('nip'),
            'nama' => $this->request->getPost('nama'),
        ];

        if ($this->pegawaiModel->insert($data)) {
            return redirect()->to('admin/pegawai')->with('success', 'Data Pegawai berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan Data Pegawai.');
        }
    }

    // Get Data untuk Edit
    public function getEdit($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        
        if ($pegawai) {
            return $this->response->setJSON($pegawai);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    // Update Data Pegawai
    public function update($id)
    {
        $rules = [
            'nip' => [
                'rules'  => 'required|is_unique[pegawai.nip,id,' . $id . ']|min_length[18]|max_length[20]',
                'errors' => [
                    'required' => 'NIP harus diisi',
                    'is_unique' => 'NIP sudah terdaftar. Gunakan NIP lain.',
                    'min_length' => 'Angka NIP minimal 18 karakter',
                    'max_length' => 'Angka NIP maksimal 20 karakter'
                ]
            ],

            'nama' => [
                'rules' => 'required|max_length[200]',
                'errors' => [
                    'required' => 'Nama Lengkap harus diisi',
                    'max_length' => 'Nama Lengkap maksimal 200 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nip'     => $this->request->getPost('nip'),
            'nama' => $this->request->getPost('nama'),
        ];

        if ($this->pegawaiModel->update($id, $data)) {
            return redirect()->to('admin/pegawai')->with('success', 'Data Pegawai berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate Data Pegawai.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        
        if (!$pegawai) {
            return redirect()->to('admin/pegawai')->with('error', 'Data tidak ditemukan!');
        }

        if ($this->pegawaiModel->delete($id)) {
            return redirect()->to('admin/pegawai')->with('success', 'Data Pegawai berhasil dihapus!');
        } else {
            return redirect()->to('admin/pegawai')->with('error', 'Gagal menghapus Data Pegawai.');
        }
    }
}
