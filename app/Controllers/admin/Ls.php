<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\LsModel;
use Config\Database;

class Ls extends BaseController
{
    protected $upTupModel;
    protected $db;
    public function __construct()
    {
        $this->upTupModel = new LsModel();
        $this->db = Database::connect();
    }

    // Halaman UP/TUP
    public function index()
    {
        $up_tup = $this->upTupModel->getAllData();
        // $up_tup = $this->upTupModel->findAll();
        // dd($up_tup);

        $perPage = 10; // Maks 10 data per halaman

        $ls = $this->upTupModel->paginate($perPage, 'ls');
        $pager = $this->upTupModel->pager;

        $data = [
            'title' => 'LS Bendahara | SipArsip',
            'uptup' => $up_tup,

            'ls' => $ls,
            'pager' => $pager,

            // Untuk dropdown di form tambah
            'sumberDaya' => $this->db->table('sd')
                ->select('kd_sd')
                ->orderBy('id')
                ->get()->getResultArray(),

            'ppk' => $this->db->table('ppk')
                ->select('kd_ppk')
                ->orderBy('kd_ppk')
                ->get()->getResultArray(),

            // Untuk filter
            'tahuns' => $this->upTupModel->select('YEAR(tgl_spj) as tahun')
                ->distinct()
                ->orderBy('tahun', 'DESC')
                ->findAll(),

            'sumberDanas' => $this->db->table('sd')
                ->select('kd_sd')
                ->orderBy('kd_sd')
                ->get()->getResultArray(),

            'ppksFilter' => $this->db->table('ppk')
                ->select('kd_ppk')
                ->orderBy('kd_ppk')
                ->get()->getResultArray(),

            'kegiatans' => $this->db->table('kegiatan')
                ->select('kegiatan')
                ->distinct()
                ->orderBy('kegiatan', 'ASC')
                ->get()->getResultArray(),
        ];

        return view('admin/ls', $data);
    }
}
