<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UpTupModel;
use App\Models\SdModel;
use App\Models\PpkModel;
use App\Models\DrppModel;
use App\Models\KegiatanModel;
use Config\Database;

class UpTup extends BaseController
{
    protected $upTupModel;
    protected $sdModel;
    protected $ppkModel;
    protected $drppModel;
    protected $kegiatanModel;
    protected $db;

    public function __construct()
    {
        $this->upTupModel = new UpTupModel();
        $this->sdModel = new SdModel();
        $this->ppkModel = new PpkModel();
        $this->drppModel = new DrppModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->db = Database::connect();
    }

    // Halaman UP/TUP
    public function index()
    {
        $perPage = 5;

        // Ambil SEMUA data untuk filtering/search di client-side
        $allData = $this->upTupModel->select('up_tup.*, sd.kd_sd, ppk.kd_ppk, drpp.no_drpp, kegiatan.kegiatan')
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->findAll();

        // Ambil data untuk pagination
        $up_tup = $this->upTupModel->select('up_tup.*, sd.kd_sd, ppk.kd_ppk, drpp.no_drpp, kegiatan.kegiatan')
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->paginate($perPage, 'up_tup');

        $pager = $this->upTupModel->pager;

        // Hitung total keseluruhan data
        $totalData = count($allData);

        // Ambil data untuk dropdown
        $sumberDanas = $this->sdModel->findAll();
        $ppks = $this->ppkModel->findAll();
        $drpps = $this->drppModel->findAll();
        $kegiatans = $this->kegiatanModel->findAll();

        // Data untuk filter
        $tahuns = $this->upTupModel->select('YEAR(tgl_spj) as tahun')
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $ppksFilter = $this->ppkModel->findAll();

        $data = [
            'title' => 'UP/TUP | SipArsip',
            'uptup' => $up_tup,
            'allData' => $allData, // Semua data untuk filtering
            'totalData' => $totalData, // Total keseluruhan
            'pager' => $pager,
            'sumberDanas' => $sumberDanas,
            'ppks' => $ppks,
            'drpps' => $drpps,
            'kegiatans' => $kegiatans,
            'tahuns' => $tahuns,
            'ppksFilter' => $ppksFilter,
        ];

        return view('admin/up_tup', $data);
    }

    // Simpan Data UP/TUP
    public function store()
    {
        // Validasi data
        $rules = [
            'id_sd' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Sumber Dana harus dipilih',
                    'numeric' => 'Sumber Dana tidak valid'
                ]
            ],
            'id_ppk' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Kode PPK harus dipilih',
                    'numeric' => 'Kode PPK tidak valid'
                ]
            ],
            'id_drpp' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Nomor DRPP harus dipilih',
                    'numeric' => 'Nomor DRPP tidak valid'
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
                'rules' => 'required|is_unique[up_tup.no_spj]|min_length[1]|max_length[50]',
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
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Kegiatan harus dipilih',
                    'numeric' => 'Kegiatan tidak valid'
                ]
            ],
            'uraian' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Uraian harus diisi',
                    'min_length' => 'Uraian minimal 3 karakter',
                    'max_length' => 'Uraian maksimal 255 karakter'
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
                    'mime_in'  => 'File harus benar-benar PDF'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data DRPP untuk mendapatkan no_drpp
        $drpp = $this->drppModel->find($this->request->getPost('id_drpp'));
        if (!$drpp) {
            return redirect()->back()->withInput()->with('error', 'Data DRPP tidak ditemukan.');
        }

        $noSpj  = $this->request->getPost('no_spj');
        $tglSpj = $this->request->getPost('tgl_spj');
        $file = $this->request->getFile('file_path');
        $filePath = null; // default kalau tidak upload
        
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $tglSpj = $this->request->getPost('tgl_spj');
            $tahun  = date('Y', strtotime($tglSpj));
            $noSpj  = $this->request->getPost('no_spj');
            $noDrpp = $drpp['no_drpp'];

            $drppPrefix = substr($noDrpp, 0, 5);
            $fileName = "{$tahun}_UpTup_{$noSpj}.pdf";
            $uploadPath = WRITEPATH . "../public/uploads/spj/{$tahun}/DRPP-{$drppPrefix}";

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if (!$file->move($uploadPath, $fileName)) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupload file.');
            }

            $filePath = "uploads/spj/{$tahun}/DRPP-{$drppPrefix}/{$fileName}";
        }

        // Hapus format Rupiah dari jumlah
        $jumlah = $this->request->getPost('jumlah');
        $jumlah = preg_replace('/[^0-9]/', '', $jumlah);

        // Simpan data
        $data = [
            'id_sd'         => $this->request->getPost('id_sd'),
            'id_ppk'        => $this->request->getPost('id_ppk'),
            'id_drpp'       => $this->request->getPost('id_drpp'),
            'bln_realisasi' => $this->request->getPost('bln_realisasi'),
            'cara_bayar'    => $this->request->getPost('cara_bayar'),
            'no_spj'        => $noSpj,
            'tgl_spj'       => $tglSpj,
            'akun'          => $this->request->getPost('akun'),
            'penerima'      => $this->request->getPost('penerima'),
            'id_kegiatan'   => $this->request->getPost('id_kegiatan'),
            'uraian'        => $this->request->getPost('uraian'),
            'jumlah'        => $jumlah,
            'file_path'     => $filePath,
        ];

        if ($this->upTupModel->insert($data)) {
            return redirect()->to('admin/up_tup')->with('success', 'Data UP/TUP berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data UP/TUP.');
        }
    }

    // Get Data untuk Edit
    public function getEdit($id)
    {
        $up_tup = $this->upTupModel->find($id);
        
        if ($up_tup) {
            return $this->response->setJSON($up_tup);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    // Update Data UP/TUP
    public function update($id)
    {
        $currentData = $this->upTupModel->find($id);
        if (!$currentData) {
            return redirect()->to('admin/up_tup')->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'id_sd' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required'=> 'Sumber Dana harus dipilih',
                    'numeric' => 'Sumber Dana tidak valid'
                ]
            ],
            'id_ppk' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required'=> 'Kode PPK harus dipilih',
                    'numeric' => 'Kode PPK tidak valid'
                ]
            ],
            'id_drpp' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required'=> 'Nomor DRPP harus dipilih',
                    'numeric' => 'Nomor DRPP tidak valid'
                ]
            ],
            'bln_realisasi' => [
                'rules'  => 'required|min_length[3]|max_length[30]',
                'errors' => [
                    'required'   => 'Bulan Realisasi harus diisi',
                    'min_length' => 'Bulan Realisasi minimal 3 karakter',
                    'max_length' => 'Bulan Realisasi maksimal 30 karakter'
                ]
            ],
            'cara_bayar' => [
                'rules'  => 'required|min_length[2]|max_length[30]',
                'errors' => [
                    'required'   => 'Cara Bayar harus diisi',
                    'min_length' => 'Cara Bayar minimal 2 karakter',
                    'max_length' => 'Cara Bayar maksimal 30 karakter'
                ]
            ],
            'no_spj' => [
                'rules'  => "required|is_unique[up_tup.no_spj,id,{$id}]|min_length[1]|max_length[50]",
                'errors' => [
                    'required'   => 'Nomor SPJ harus diisi',
                    'is_unique'  => 'Nomor SPJ sudah terdaftar. Gunakan nomor lain.',
                    'min_length' => 'Nomor SPJ minimal 1 karakter',
                    'max_length' => 'Nomor SPJ maksimal 50 karakter'
                ]
            ],
            'tgl_spj' => [
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'   => 'Tanggal SPJ harus diisi',
                    'valid_date' => 'Format tanggal tidak valid',
                ]
            ],
            'akun' => [
                'rules'  => 'required|min_length[3]|max_length[10]',
                'errors' => [
                    'required'   => 'Akun harus diisi',
                    'min_length' => 'Akun minimal 3 karakter',
                    'max_length' => 'Akun maksimal 10 karakter'
                ]
            ],
            'penerima' => [
                'rules'  => 'required|min_length[1]|max_length[200]',
                'errors' => [
                    'required'   => 'Penerima harus diisi',
                    'min_length' => 'Penerima minimal 1 karakter',
                    'max_length' => 'Penerima maksimal 200 karakter'
                ]
            ],
            'id_kegiatan' => [
                'rules'   => 'required|numeric',
                'errors'  => [
                    'required'=> 'Kegiatan harus dipilih',
                    'numeric' => 'Kegiatan tidak valid'
                ]
            ],
            'uraian' => [
                'rules'  => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required'   => 'Uraian harus diisi',
                    'min_length' => 'Uraian minimal 3 karakter',
                    'max_length' => 'Uraian maksimal 255 karakter'
                ]
            ],
            'jumlah' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'Jumlah harus diisi',
                    'numeric'  => 'Jumlah hanya boleh angka (tidak boleh huruf atau simbol).',
                    'greater_than' => 'Jumlah harus lebih dari 0'
                ]
            ],
            'file_path'  => [
                'rules'  => 'permit_empty|max_size[file_path,102400]|ext_in[file_path,pdf]|mime_in[file_path,application/pdf]',
                'errors' => [
                    'max_size' => 'Ukuran file maksimal 100 MB',
                    'ext_in' => 'File harus berformat PDF',
                    'mime_in'  => 'File harus benar-benar PDF'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $filePath = $currentData['file_path']; // Default menggunakan file lama

        // Cek jika ada file baru diupload
        $file = $this->request->getFile('file_path');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus file lama jika ada
            if (!empty($currentData['file_path']) && file_exists(WRITEPATH . "../public/" . $currentData['file_path'])) {
                unlink(WRITEPATH . "../public/" . $currentData['file_path']);
            }

            // Ambil data DRPP
            $drpp = $this->drppModel->find($this->request->getPost('id_drpp'));
            if (!$drpp) {
                return redirect()->back()->withInput()->with('error', 'Data DRPP tidak ditemukan.');
            }

            $tglSpj = $this->request->getPost('tgl_spj');
            $tahun = date('Y', strtotime($tglSpj));
            $noSpj = $this->request->getPost('no_spj');
            $noDrpp = $drpp['no_drpp'];
            $drppPrefix = substr($noDrpp, 0, 5);

            $fileName = "{$tahun}_UpTup_{$noSpj}.pdf";
            $uploadPath = WRITEPATH . "../public/uploads/spj/{$tahun}/DRPP-{$drppPrefix}";

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if (!$file->move($uploadPath, $fileName)) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupload file.');
            }

            $filePath = "uploads/spj/{$tahun}/DRPP-{$drppPrefix}/{$fileName}";
        }

        // Hapus format Rupiah dari jumlah
        $jumlah = $this->request->getPost('jumlah');
        $jumlah = preg_replace('/[^0-9]/', '', $jumlah);

        $data = [
            'id_sd'         => $this->request->getPost('id_sd'),
            'id_ppk'        => $this->request->getPost('id_ppk'),
            'id_drpp'       => $this->request->getPost('id_drpp'),
            'bln_realisasi' => $this->request->getPost('bln_realisasi'),
            'cara_bayar'    => $this->request->getPost('cara_bayar'),
            'no_spj'        => $this->request->getPost('no_spj'),
            'tgl_spj'       => $this->request->getPost('tgl_spj'),
            'akun'          => $this->request->getPost('akun'),
            'penerima'      => $this->request->getPost('penerima'),
            'id_kegiatan'   => $this->request->getPost('id_kegiatan'),
            'uraian'        => $this->request->getPost('uraian'),
            'jumlah'        => $jumlah,
            'file_path'     => $filePath,
        ];

        if ($this->upTupModel->update($id, $data)) {
            return redirect()->to('admin/up_tup')->with('success', 'Data UP/TUP berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data UP/TUP.');
        }
    }

    // Soft Delete
    public function delete($id)
    {
        $up_tup = $this->upTupModel->find($id);
        
        if (!$up_tup) {
            return redirect()->to('admin/up_tup')->with('error', 'Data tidak ditemukan!');
        }

        // Hapus file fisik
        if (!empty($up_tup['file_path']) && file_exists(WRITEPATH . "../public/" . $up_tup['file_path'])) {
            unlink(WRITEPATH . "../public/" . $up_tup['file_path']);
        }

        if ($this->upTupModel->delete($id)) {
            return redirect()->to('admin/up_tup')->with('success', 'Data UP/TUP berhasil dihapus!');
        } else {
            return redirect()->to('admin/up_tup')->with('error', 'Gagal menghapus data UP/TUP.');
        }
    }
}