<?php

namespace App\Controllers\admin;

use App\Models\UpTupModel;
use App\Models\DrppModel;

class UpTup extends BaseSpjController
{
    protected $viewName = 'up_tup';
    protected $routeName = 'up_tup';
    protected $entityName = 'UP/TUP';
    protected $tableName = 'up_tup';
    protected $drppModel;

    public function __construct()
    {
        parent::__construct();
        $this->mainModel = new UpTupModel();
        $this->drppModel = new DrppModel();
    }

    protected function getSelectFields()
    {
        return 'up_tup.*, sd.kd_sd, ppk.kd_ppk, drpp.no_drpp, kegiatan.kegiatan';
    }

    protected function getAdditionalViewData()
    {
        return [
            'drpps' => $this->drppModel->findAll()
        ];
    }

    protected function prepareDataForSave()
    {
        $data = parent::prepareDataForSave();
        $data['id_drpp'] = $this->request->getPost('id_drpp');
        return $data;
    }

    protected function getValidationRules($id = null)
    {
        $rules = parent::getValidationRules($id);
        
        $rules['id_drpp'] = [
            'rules' => 'required|numeric',
            'errors' => [
                'required' => 'Nomor DRPP harus dipilih',
                'numeric' => 'Nomor DRPP tidak valid'
            ]
        ];
        return $rules;
    }

    protected function handleFileUpload($existingFile = null)
    {
        $file = $this->request->getFile('file_path');
        
        // Menyimpan file lama jika tidak ada file baru
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $existingFile;
        }

        // Hapus file lama jika ada file baru
        if ($existingFile && file_exists(WRITEPATH . $existingFile)) {
            unlink(WRITEPATH . $existingFile);
        }

        // Ambil data DRPP
        $drpp = $this->drppModel->find($this->request->getPost('id_drpp'));
        if (!$drpp) {
            throw new \RuntimeException('Data DRPP tidak ditemukan.');
        }

        $tglSpj = $this->request->getPost('tgl_spj');
        $tahun = date('Y', strtotime($tglSpj));
        $noSpj = $this->request->getPost('no_spj');
        $noDrpp = $drpp['no_drpp'];
        $drppPrefix = substr($noDrpp, 0, 5);

        $fileName = "{$tahun}_UpTup_{$noSpj}.pdf";
        $uploadPath = WRITEPATH . "uploads/spj/{$tahun}/DRPP-{$drppPrefix}";

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if (!$file->move($uploadPath, $fileName)) {
            throw new \RuntimeException('Gagal mengupload file.');
        }

        return "uploads/spj/{$tahun}/DRPP-{$drppPrefix}/{$fileName}";
    }

    public function index()
    {
        $perPage = 5;

        $allData = $this->mainModel
            ->select($this->getSelectFields())
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->findAll();

        $data = $this->mainModel
            ->select($this->getSelectFields())
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->paginate($perPage, 'up_tup');

        $viewData = [
            'title' => 'UP/TUP | SipArsip',
            'uptup' => $data,
            'allData' => $allData,
            'totalData' => count($allData),
            'pager' => $this->mainModel->pager,
            'sumberDanas' => $this->sdModel->findAll(),
            'ppks' => $this->ppkModel->findAll(),
            'drpps' => $this->drppModel->findAll(),
            'kegiatans' => $this->kegiatanModel->findAll(),
            'ppksFilter' => $this->ppkModel->findAll(),
        ];

        return view('admin/up_tup', $viewData);
    }
}