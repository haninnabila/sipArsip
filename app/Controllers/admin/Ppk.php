<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\PpkModel;
use Config\Database;

class Ppk extends BaseController
{
    protected $ppkModel;
    protected $db;
    public function __construct()
    {
        $this->ppkModel = new PpkModel();
        $this->db = Database::connect();
    }

    // Halaman PPK
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $ppk = $this->ppkModel->paginate($perPage, 'ppk');
        $pager = $this->ppkModel->pager;
        // $ppk = $this->ppkModel->getAllData();

        $data = [
            'title' => 'PPK | SipArsip',
            'ppk' => $ppk,
            'pager' => $pager,
        ];

        return view('admin/ppk', $data);
    }

    // Simpan Data PPK
    public function store()
    {
        // Validasi data
        $rules = [
            'kd_ppk' => [
                'rules'  => 'required|is_unique[ppk.kd_ppk]|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Kode PPK harus diisi',
                    'is_unique' => 'Kode PPK sudah terdaftar. Gunakan kode lain.',
                    'min_length' => 'Kode PPK minimal 2 karakter',
                    'max_length' => 'Kode PPK maksimal 50 karakter'
                ]
            ],

            'keterangan' => [
                'rules' => 'required|min_length[2]|max_length[150]',
                'errors' => [
                    'required' => 'Keterangan PPK harus diisi',
                    'min_length' => 'Keterangan PPK minimal 2 karakter',
                    'max_length' => 'Keterangan PPK maksimal 150 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            // 'ppk' => $this->request->getPost('ppk')
            'kd_ppk'     => $this->request->getPost('kd_ppk'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if ($this->ppkModel->insert($data)) {
            return redirect()->to('admin/ppk')->with('success', 'Data PPK berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data PPK.');
        }
    }

    // Get Data untuk Edit
    public function getEdit($id)
    {
        $ppk = $this->ppkModel->find($id);
        
        if ($ppk) {
            return $this->response->setJSON($ppk);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    // Update Data PPK
    public function update($id)
    {
        $rules = [
            'kd_ppk' => [
                'rules'  => 'required|is_unique[ppk.kd_ppk,id,' . $id . ']|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Kode PPK harus diisi',
                    'is_unique' => 'Kode PPK sudah terdaftar. Gunakan kode lain.',
                    'min_length' => 'Kode PPK minimal 2 karakter',
                    'max_length' => 'Kode PPK maksimal 50 karakter'
                ]
            ],

            'keterangan' => [
                'rules' => 'required|min_length[2]|max_length[150]',
                'errors' => [
                    'required' => 'Keterangan PPK harus diisi',
                    'min_length' => 'Keterangan PPK minimal 2 karakter',
                    'max_length' => 'Keterangan PPK maksimal 150 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            // 'ppk' => $this->request->getPost('ppk')
            'kd_ppk'     => $this->request->getPost('kd_ppk'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if ($this->ppkModel->update($id, $data)) {
            return redirect()->to('admin/ppk')->with('success', 'Data PPK berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data PPK.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $ppk = $this->ppkModel->find($id);
        
        if (!$ppk) {
            return redirect()->to('admin/ppk')->with('error', 'Data tidak ditemukan!');
        }

        if ($this->ppkModel->delete($id)) {
            return redirect()->to('admin/ppk')->with('success', 'Data PPK berhasil dihapus!');
        } else {
            return redirect()->to('admin/ppk')->with('error', 'Gagal menghapus data PPK.');
        }
    }
}
