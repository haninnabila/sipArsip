<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\SdModel;
use Config\Database;

class Sd extends BaseController
{
    protected $sdModel;
    protected $db;
    public function __construct()
    {
        $this->sdModel = new SdModel();
        $this->db = Database::connect();
    }

    // Halaman SD
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $sd = $this->sdModel->paginate($perPage, 'sd');
        $pager = $this->sdModel->pager;
        // $sd = $this->sdModel->getAllData();

        $data = [
            'title' => 'SD | SipArsip',
            'sd' => $sd,
            'pager' => $pager,
        ];

        return view('admin/sd', $data);
    }

    // Simpan Data SD
    public function store()
    {
        // Validasi data
        $rules = [
            'kd_sd' => [
                'rules'  => 'required|is_unique[sd.kd_sd]|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Kode SD harus diisi',
                    'is_unique' => 'Kode SD sudah terdaftar. Gunakan kode lain.',
                    'min_length' => 'Kode SD minimal 2 karakter',
                    'max_length' => 'Kode SD maksimal 50 karakter'
                ]
            ],

            'keterangan' => [
                'rules' => 'required|min_length[2]|max_length[150]',
                'errors' => [
                    'required' => 'Keterangan SD harus diisi',
                    'min_length' => 'Keterangan SD minimal 2 karakter',
                    'max_length' => 'Keterangan SD maksimal 150 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            // 'sd' => $this->request->getPost('sd')
            'kd_sd'     => $this->request->getPost('kd_sd'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if ($this->sdModel->insert($data)) {
            return redirect()->to('admin/sd')->with('success', 'Data Sumber Dana berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data Sumber Dana.');
        }
    }

    // Get Data untuk Edit
    public function getEdit($id)
    {
        $sd = $this->sdModel->find($id);
        
        if ($sd) {
            return $this->response->setJSON($sd);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    // Update Data SD
    public function update($id)
    {
        $rules = [
            'kd_sd' => [
                'rules'  => 'required|is_unique[sd.kd_sd,id,' . $id . ']|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Kode SD harus diisi',
                    'is_unique' => 'Kode SD sudah terdaftar. Gunakan kode lain.',
                    'min_length' => 'Kode SD minimal 2 karakter',
                    'max_length' => 'Kode SD maksimal 50 karakter'
                ]
            ],

            'keterangan' => [
                'rules' => 'required|min_length[2]|max_length[150]',
                'errors' => [
                    'required' => 'Keterangan SD harus diisi',
                    'min_length' => 'Keterangan SD minimal 2 karakter',
                    'max_length' => 'Keterangan SD maksimal 150 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            // 'sd' => $this->request->getPost('sd')
            'kd_sd'     => $this->request->getPost('kd_sd'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if ($this->sdModel->update($id, $data)) {
            return redirect()->to('admin/sd')->with('success', 'Data Sumber Dana berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data Sumber Dana.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $sd = $this->sdModel->find($id);
        
        if (!$sd) {
            return redirect()->to('admin/sd')->with('error', 'Data tidak ditemukan!');
        }

        if ($this->sdModel->delete($id)) {
            return redirect()->to('admin/sd')->with('success', 'Data Sumber Dana berhasil dihapus!');
        } else {
            return redirect()->to('admin/sd')->with('error', 'Gagal menghapus data Sumber Dana.');
        }
    }
}
