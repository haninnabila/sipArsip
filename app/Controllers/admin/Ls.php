<?php

namespace App\Controllers\admin;

use App\Models\LsModel;

class Ls extends BaseSpjController
{
    protected $viewName = 'ls';
    protected $routeName = 'ls';
    protected $entityName = 'LS Bendahara';
    protected $tableName = 'ls';

    public function __construct()
    {
        parent::__construct();
        $this->mainModel = new LsModel();
    }

    protected function getSelectFields()
    {
        return 'ls.*, sd.kd_sd, ppk.kd_ppk, kegiatan.kegiatan';
    }

    protected function getAdditionalViewData()
    {
        return [];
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

        // Ambil data PPK
        $ppk = $this->ppkModel->find($this->request->getPost('id_ppk'));
        if (!$ppk) {
            throw new \RuntimeException('Data PPK tidak ditemukan.');
        }

        $tglSpj = $this->request->getPost('tgl_spj');
        $tahun = date('Y', strtotime($tglSpj));
        $noSpj = $this->request->getPost('no_spj');
        $kd_ppk = $ppk['kd_ppk'];

        $fileName = "{$tahun}_LS_{$noSpj}.pdf";
        $uploadPath = WRITEPATH . "uploads/spj/{$tahun}/LS/{$kd_ppk}";

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if (!$file->move($uploadPath, $fileName)) {
            throw new \RuntimeException('Gagal mengupload file.');
        }

        return "uploads/spj/{$tahun}/LS/{$kd_ppk}/{$fileName}";
    }
}