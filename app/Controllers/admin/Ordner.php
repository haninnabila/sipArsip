<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\OrdnerModel;
use App\Models\DrppModel;
use App\Models\UpTupModel;
use Config\Database;

class Ordner extends BaseController
{
    protected $ordnerModel;
    protected $drppModel;
    protected $upTupModel;
    protected $db;
    public function __construct()
    {
        $this->ordnerModel = new OrdnerModel();
        $this->drppModel = new DrppModel();
        $this->upTupModel = new UpTupModel();
        $this->db = Database::connect();
    }

    // Halaman Ordner
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $this->ordnerModel
            ->select('ordner.*, drpp.no_drpp, up_tup.no_spj')
            ->join('drpp', 'drpp.id = ordner.id_drpp', 'left')
            ->join('up_tup', 'up_tup.id = ordner.id_up', 'left');
            
        $ordner = $this->ordnerModel->paginate($perPage, 'ordner');
        $pager = $this->ordnerModel->pager;

        // Ambil semua data DRPP untuk dropdown
        $drppList = $this->drppModel->findAll();

        // Ambil ID up_tup yang sudah dipakai di ordner
        $usedUpIds = $this->ordnerModel
            ->select('id_up')
            ->where('deleted_at IS NULL')
            ->findColumn('id_up');

        $usedUpIds = array_filter($usedUpIds);
        // Ambil data up_tup yang belum dipakai
        if (!empty($usedUpIds)) {
            $upTupList = $this->upTupModel
                ->whereNotIn('id', $usedUpIds)
                ->findAll();
        } else {
            $upTupList = $this->upTupModel->findAll();
        }

        $data = [
            'title' => 'Ordner | SipArsip',
            'ordner' => $ordner,
            'pager' => $pager,
            'drppList' => $drppList,
            'upTupList' => $upTupList,
        ];

        return view('admin/ordner', $data);
    }

    // Simpan Data Ordner
    public function store()
    {
        // Validasi data
        $rules = [
            'tahun' => [
                'rules'  => 'required|numeric|exact_length[4]',
                'errors' => [
                    'required' => 'Tahun harus diisi',
                    'numeric'    => 'Tahun hanya boleh angka (tidak boleh huruf atau simbol).',
                    'exact_length' => 'Tahun harus 4 digit (contoh: 2025)'
                ]
            ],
            
            'id_drpp' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Nomor DRPP harus dipilih',
                    'numeric' => 'Nomor DRPP tidak valid'
                ]
            ],

            'id_up' => [
                'rules' => 'required|numeric|is_unique[ordner.id_up]',
                'errors' => [
                    'required' => 'Nomor SPJ harus dipilih',
                    'numeric' => 'Nomor SPJ tidak valid',
                    'is_unique' => 'Nomor SPJ sudah digunakan'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            'tahun' => $this->request->getPost('tahun'),
            'id_drpp' => $this->request->getPost('id_drpp'),
            'id_up' => $this->request->getPost('id_up'),
        ];

        if ($this->ordnerModel->insert($data)) {
            return redirect()->to('admin/ordner')->with('success', 'Data Ordner berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data Ordner.');
        }
    }

    // Update Data Ordner
    public function update($id)
    {
        // Cek apakah id_up berubah atau tidak
        $currentData = $this->ordnerModel->find($id);
        $newIdUp = $this->request->getPost('id_up');

        $rules = [
            'tahun' => [
                'rules'  => 'required|numeric|exact_length[4]',
                'errors' => [
                    'required' => 'Tahun harus diisi',
                    'numeric'    => 'Tahun hanya boleh angka (tidak boleh huruf atau simbol).',
                    'exact_length' => 'Tahun harus 4 digit'
                ]
            ],
            
            'id_drpp' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Nomor DRPP harus dipilih'
                ]
            ],

            'id_up' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Nomor SPJ harus dipilih'
                ]
            ]
        ];

        // Jika id_up berubah, cek apakah sudah digunakan
        if ($currentData['id_up'] != $newIdUp) {
            $rules['id_up']['rules'] .= '|is_unique[ordner.id_up]';
            $rules['id_up']['errors']['is_unique'] = 'Nomor SPJ sudah digunakan oleh data lain';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'tahun'     => $this->request->getPost('tahun'),
            'id_drpp'   => $this->request->getPost('id_drpp'),
            'id_up'     => $this->request->getPost('id_up'),
        ];

        if ($this->ordnerModel->update($id, $data)) {
            return redirect()->to('admin/ordner')->with('success', 'Data Ordner berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data Ordner.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $ordner = $this->ordnerModel->find($id);
        
        if (!$ordner) {
            return redirect()->to('admin/ordner')->with('error', 'Data tidak ditemukan!');
        }

        if ($this->ordnerModel->delete($id)) {
            return redirect()->to('admin/ordner')->with('success', 'Data Ordner berhasil dihapus!');
        } else {
            return redirect()->to('admin/ordner')->with('error', 'Gagal menghapus data Ordner.');
        }
    }
}
