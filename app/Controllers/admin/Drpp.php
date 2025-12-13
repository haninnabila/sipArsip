<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\DrppModel;
use Config\Database;

class Drpp extends BaseController
{
    protected $drppModel;
    protected $db;
    public function __construct()
    {
        $this->drppModel = new DrppModel();
        $this->db = Database::connect();
    }

    // Halaman Drpp
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $drpp = $this->drppModel->paginate($perPage, 'drpp');
        $pager = $this->drppModel->pager;

        $data = [
            'title' => 'Drpp | SipArsip',
            'drpp' => $drpp,
            'pager' => $pager,
        ];

        return view('admin/drpp', $data);
    }

    // Simpan Data DRPP
    public function store()
    {
        // Validasi data
        $rules = [
            'no_drpp' => [
                'rules'  => 'required|is_unique[drpp.no_drpp]|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Kode DRPP harus diisi',
                    'is_unique' => 'Kode DRPP sudah terdaftar. Gunakan kode lain.',
                    'min_length' => 'Kode DRPP minimal 2 karakter',
                    'max_length' => 'Kode DRPP maksimal 50 karakter'
                ]
            ],

            'jml_lampiran' => [
                'rules' => 'required|min_length[3]|max_length[200]',
                'errors' => [
                    'required' => 'Jumlah Lampiran harus diisi',
                    'min_length' => 'Jumlah Lampiran minimal 1 karakter',
                    'max_length' => 'Jumlah Lampiran maksimal 200 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            'no_drpp'     => $this->request->getPost('no_drpp'),
            'jml_lampiran' => $this->request->getPost('jml_lampiran'),
        ];

        if ($this->drppModel->insert($data)) {
            return redirect()->to('admin/drpp')->with('success', 'Data DRPP berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data DRPP.');
        }
    }

    // Get Data untuk Edit
    public function getEdit($id)
    {
        $drpp = $this->drppModel->find($id);
        
        if ($drpp) {
            return $this->response->setJSON($drpp);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    // Update Data DRPP
    public function update($id)
    {
        $rules = [
            'no_drpp' => [
                'rules'  => 'required|is_unique[drpp.no_drpp,id,' . $id . ']|min_length[2]|max_length[50]',
                'errors' => [
                    'required' => 'Nomor drpp harus diisi',
                    'is_unique' => 'Nomor drpp sudah terdaftar. Gunakan Nomor lain.',
                    'min_length' => 'Nomor drpp minimal 2 karakter',
                    'max_length' => 'Nomor drpp maksimal 50 karakter'
                ]
            ],

            'jml_lampiran' => [
                'rules' => 'required|min_length[3]|max_length[200]',
                'errors' => [
                    'required' => 'Jumlah Lampiran drpp harus diisi',
                    'min_length' => 'Jumlah Lampiran drpp minimal 3 karakter',
                    'max_length' => 'Jumlah Lampiran drpp maksimal 200 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'no_drpp'     => $this->request->getPost('no_drpp'),
            'jml_lampiran' => $this->request->getPost('jml_lampiran'),
        ];

        if ($this->drppModel->update($id, $data)) {
            return redirect()->to('admin/drpp')->with('success', 'Data DRPP berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data DRPP.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $drpp = $this->drppModel->find($id);
        
        if (!$drpp) {
            return redirect()->to('admin/drpp')->with('error', 'Data tidak ditemukan!');
        }

        if ($this->drppModel->delete($id)) {
            return redirect()->to('admin/drpp')->with('success', 'Data DRPP berhasil dihapus!');
        } else {
            return redirect()->to('admin/drpp')->with('error', 'Gagal menghapus data DRPP.');
        }
    }
}
