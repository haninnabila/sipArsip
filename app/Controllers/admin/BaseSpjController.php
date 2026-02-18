<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use Config\Database;

abstract class BaseSpjController extends BaseController
{
    protected $mainModel;
    protected $sdModel;
    protected $ppkModel;
    protected $kegiatanModel;
    protected $db;
    
    // Property yang harus di-override di child class
    protected $viewName;
    protected $routeName;
    protected $entityName;
    protected $tableName;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->sdModel = new \App\Models\SdModel();
        $this->ppkModel = new \App\Models\PpkModel();
        $this->kegiatanModel = new \App\Models\KegiatanModel();
    }

    protected function redirectPreservePagination(string $flashType, string $message)
    {
        $referer = $this->request->getServer('HTTP_REFERER');

        if (!empty($referer)) {
            return redirect()->to($referer)->with($flashType, $message);
        }

        // fallback jika referer tidak ada
        return redirect()->to('admin/' . $this->routeName)
            ->with($flashType, $message);
    }

    // Halaman Index
    public function index()
    {
        $perPage = 5;

        // data untuk filtering
        $allData = $this->mainModel
            ->select($this->getSelectFields())
            ->join('sd', 'sd.id = ' . $this->tableName . '.id_sd', 'left')
            ->join('ppk', 'ppk.id = ' . $this->tableName . '.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = ' . $this->tableName . '.id_kegiatan', 'left')
            ->findAll();

        // data untuk pagination
        $data = $this->mainModel
            ->select($this->getSelectFields())
            ->join('sd', 'sd.id = ' . $this->tableName . '.id_sd', 'left')
            ->join('ppk', 'ppk.id = ' . $this->tableName . '.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = ' . $this->tableName . '.id_kegiatan', 'left')
            ->paginate($perPage, $this->tableName);

        $viewData = [
            'title' => $this->entityName . ' | SipArsip',
            strtolower(str_replace(['/', ' '], '_', $this->tableName)) => $data,
            'allData' => $allData,
            'totalData' => count($allData),
            'pager' => $this->mainModel->pager,
            'sumberDanas' => $this->sdModel->findAll(),
            'ppks' => $this->ppkModel->findAll(),
            'kegiatans' => $this->kegiatanModel->findAll(),
            'ppksFilter' => $this->ppkModel->findAll(),
        ];

        $viewData = array_merge($viewData, $this->getAdditionalViewData());

        return view('admin/' . $this->viewName, $viewData);
    }

    // GET DATA UNTUK EDIT
    public function getEdit($id)
    {
        $data = $this->mainModel->find($id);
        
        if ($data) {
            return $this->response->setJSON($data);
        }
        return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
    }

    // SIMPAN DATA
    public function store()
    {
        if (!$this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $filePath = $this->handleFileUpload();

        $data = $this->prepareDataForSave();
        $data['file_path'] = $filePath;

        if ($this->mainModel->insert($data)) {
            return $this->redirectPreservePagination(
                'success', 'Data ' . $this->entityName . ' berhasil ditambahkan!');
        }
        
        return redirect()->back()->withInput()
            ->with('error', 'Gagal menambahkan data ' . $this->entityName . '.');
    }

    // EDIT DATA
    public function update($id)
    {
        $currentData = $this->mainModel->find($id);
        if (!$currentData) {
            return $this->redirectPreservePagination(
                'error', 'Data tidak ditemukan!');
        }

        if (!$this->validate($this->getValidationRules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Menyimpan file lama jika tidak ada file baru
        $filePath = $this->handleFileUpload($currentData['file_path']);

        $data = $this->prepareDataForSave();
        $data['file_path'] = $filePath;

        if ($this->mainModel->update($id, $data)) {
            return $this->redirectPreservePagination(
                'success', 'Data ' . $this->entityName . ' berhasil diupdate!');
        }
        
        return redirect()->back()->withInput()
            ->with('error', 'Gagal mengupdate data ' . $this->entityName . '.');
    }

    // HAPUS DATA
    public function delete($id)
    {
        $data = $this->mainModel->find($id);
        
        if (!$data) {
            return redirect()->to('admin/' . $this->routeName)
                ->with('error', 'Data tidak ditemukan!');
        }

        // Hapus file fisik
        if (!empty($data['file_path']) && file_exists(WRITEPATH . $data['file_path'])) {
            unlink(WRITEPATH . $data['file_path']);
        }

        if ($this->mainModel->delete($id)) {
            return $this->redirectPreservePagination(
                'success', 'Data ' . $this->entityName . ' berhasil dihapus!');
        }
        
        return redirect()->to('admin/' . $this->routeName)
            ->with('error', 'Gagal menghapus data ' . $this->entityName . '.');
    }

    // DOWNLOAD FILE
    public function download($id)
    {
        $data = $this->mainModel->find($id);
        
        if (!$data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }
        
        $filePath = WRITEPATH . $data['file_path'];
        
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan di server.');
        }
        
        $fileName = basename($filePath);
        
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->setHeader('Content-Length', filesize($filePath))
            ->setBody(file_get_contents($filePath));
    }

    protected function prepareDataForSave()
    {
        $jumlah = preg_replace('/[^0-9]/', '', $this->request->getPost('jumlah'));

        return [
            'id_sd' => $this->request->getPost('id_sd'),
            'id_ppk' => $this->request->getPost('id_ppk'),
            'bln_realisasi' => $this->request->getPost('bln_realisasi'),
            'cara_bayar' => $this->request->getPost('cara_bayar'),
            'no_spj' => $this->request->getPost('no_spj'),
            'tgl_spj' => $this->request->getPost('tgl_spj'),
            'akun' => $this->request->getPost('akun'),
            'penerima' => $this->request->getPost('penerima'),
            'id_kegiatan' => $this->request->getPost('id_kegiatan'),
            'uraian' => $this->request->getPost('uraian'),
            'jumlah' => $jumlah,
        ];
    }

    // RULES VALIDASI
    protected function getValidationRules($id = null)
    {
        $uniqueRule = $id ? "required|is_unique[{$this->tableName}.no_spj,id,{$id}]|min_length[1]|max_length[50]" 
                          : "required|is_unique[{$this->tableName}.no_spj]|min_length[1]|max_length[50]";

        return [
            'id_sd' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Sumber Dana harus dipilih',
                    'numeric' => 'Sumber Dana tidak valid'
                ]
            ],
            'id_ppk' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Kode PPK harus dipilih',
                    'numeric' => 'Kode PPK tidak valid'
                ]
            ],
            'bln_realisasi' => [
                'rules' => 'required|min_length[3]|max_length[30]',
                'errors' => [
                    'required' => 'Bulan Realisasi harus diisi',
                    'min_length' => 'Bulan Realisasi minimal 3 karakter',
                    'max_length' => 'Bulan Realisasi maksimal 30 karakter'
                ]
            ],
            'cara_bayar' => [
                'rules' => 'required|min_length[2]|max_length[30]',
                'errors' => [
                    'required' => 'Cara Bayar harus diisi',
                    'min_length' => 'Cara Bayar minimal 2 karakter',
                    'max_length' => 'Cara Bayar maksimal 30 karakter'
                ]
            ],
            'no_spj' => [
                'rules' => $uniqueRule,
                'errors' => [
                    'required' => 'Nomor SPJ harus diisi',
                    'is_unique' => 'Nomor SPJ sudah terdaftar. Gunakan nomor lain.',
                    'min_length' => 'Nomor SPJ minimal 1 karakter',
                    'max_length' => 'Nomor SPJ maksimal 50 karakter'
                ]
            ],
            'tgl_spj' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal SPJ harus diisi',
                    'valid_date' => 'Format tanggal tidak valid',
                ]
            ],
            'akun' => [
                'rules' => 'required|min_length[3]|max_length[10]',
                'errors' => [
                    'required' => 'Akun harus diisi',
                    'min_length' => 'Akun minimal 3 karakter',
                    'max_length' => 'Akun maksimal 10 karakter'
                ]
            ],
            'penerima' => [
                'rules' => 'required|min_length[1]|max_length[200]',
                'errors' => [
                    'required' => 'Penerima harus diisi',
                    'min_length' => 'Penerima minimal 1 karakter',
                    'max_length' => 'Penerima maksimal 200 karakter'
                ]
            ],
            'id_kegiatan' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Kegiatan harus dipilih',
                    'numeric' => 'Kegiatan tidak valid'
                ]
            ],
            'uraian' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Uraian harus diisi',
                    'min_length' => 'Uraian minimal 3 karakter'
                ]
            ],
            'jumlah' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'Jumlah harus diisi',
                    'numeric' => 'Jumlah hanya boleh angka (tidak boleh huruf atau simbol).',
                    'greater_than' => 'Jumlah harus lebih dari 0'
                ]
            ],
            'file_path' => [
                'rules' => 'permit_empty|max_size[file_path,102400]|ext_in[file_path,pdf]|mime_in[file_path,application/pdf]',
                'errors' => [
                    'max_size' => 'Ukuran file maksimal 100 MB',
                    'ext_in' => 'File harus berformat PDF',
                    'mime_in' => 'File harus benar-benar PDF'
                ]
            ],
        ];
    }

    abstract protected function handleFileUpload($existingFile = null);
    abstract protected function getSelectFields();
    abstract protected function getAdditionalViewData();
}