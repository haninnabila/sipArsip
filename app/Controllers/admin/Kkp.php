<?php

namespace App\Controllers\admin;

use App\Models\KkpModel;

class Kkp extends BaseSpjController
{
    protected $viewName = 'kkp';
    protected $routeName = 'kkp';
    protected $entityName = 'KKP';
    protected $tableName = 'kkp';

    public function __construct()
    {
        parent::__construct();
        $this->mainModel = new KkpModel();
    }

    protected function getSelectFields()
    {
        return 'kkp.*, sd.kd_sd, ppk.kd_ppk, kegiatan.kegiatan';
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

        $tglSpj = $this->request->getPost('tgl_spj');
        $tahun = date('Y', strtotime($tglSpj));
        $noSpj = $this->request->getPost('no_spj');

        $fileName = "{$tahun}_KKP_{$noSpj}.pdf";
        $uploadPath = WRITEPATH . "uploads/spj/{$tahun}/KKP";

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if (!$file->move($uploadPath, $fileName)) {
            throw new \RuntimeException('Gagal mengupload file.');
        }

        return "uploads/spj/{$tahun}/KKP/{$fileName}";
    }
}