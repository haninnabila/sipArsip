<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // =========== REKAP UP/TUP ===========
    public function getRekapUpTup($filters = [])
    {
        $builder = $this->db->table('up_tup')
            ->select('
                up_tup.*,
                sd.keterangan as nama_sd,
                ppk.keterangan as nama_ppk,
                kegiatan.kegiatan as nama_kegiatan,
                drpp.no_drpp
            ')
            ->join('sd', 'sd.id = up_tup.id_sd', 'left')
            ->join('ppk', 'ppk.id = up_tup.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = up_tup.id_kegiatan', 'left')
            ->join('drpp', 'drpp.id = up_tup.id_drpp', 'left')
            ->where('up_tup.deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(up_tup.tgl_spj)', $filters['tahun']);
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('up_tup.id_sd', $filters['id_sd']);
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('up_tup.id_ppk', $filters['id_ppk']);
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('up_tup.id_kegiatan', $filters['id_kegiatan']);
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('up_tup.tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('up_tup.tgl_spj <=', $filters['tanggal_akhir']);
        }

        $builder->orderBy('up_tup.tgl_spj', 'ASC');
        $builder->orderBy('up_tup.no_spj', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getSummaryInfo($filters = [])
    {
        $info = [
            'total_spj' => 0,
            'total_nominal' => 0,
            'periode' => '',
            'filter_aktif' => []
        ];

        $builder = $this->db->table('up_tup')
            ->select('COUNT(*) as total_spj, SUM(jumlah) as total_nominal')
            ->where('deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(tgl_spj)', $filters['tahun']);
            $info['filter_aktif']['Tahun'] = $filters['tahun'];
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('id_sd', $filters['id_sd']);
            $sd = $this->db->table('sd')->where('id', $filters['id_sd'])->get()->getRowArray();
            $info['filter_aktif']['Sumber Dana'] = $sd['keterangan'] ?? '-';
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('id_ppk', $filters['id_ppk']);
            $ppk = $this->db->table('ppk')->where('id', $filters['id_ppk'])->get()->getRowArray();
            $info['filter_aktif']['PPK'] = $ppk['keterangan'] ?? '-';
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('id_kegiatan', $filters['id_kegiatan']);
            $kegiatan = $this->db->table('kegiatan')->where('id', $filters['id_kegiatan'])->get()->getRowArray();
            $info['filter_aktif']['Kegiatan'] = $kegiatan['kegiatan'] ?? '-';
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('tgl_spj <=', $filters['tanggal_akhir']);
            
            $tgl_awal = date('d/m/Y', strtotime($filters['tanggal_awal']));
            $tgl_akhir = date('d/m/Y', strtotime($filters['tanggal_akhir']));
            $info['periode'] = "Periode: $tgl_awal - $tgl_akhir";
        }

        $result = $builder->get()->getRowArray();
        $info['total_spj'] = (int)($result['total_spj'] ?? 0);
        $info['total_nominal'] = (int)($result['total_nominal'] ?? 0);

        return $info;
    }

    // =========== REKAP LS ===========
    public function getRekapLs($filters = [])
    {
        $builder = $this->db->table('ls')
            ->select('
                ls.*,
                sd.keterangan as nama_sd,
                ppk.keterangan as nama_ppk,
                kegiatan.kegiatan as nama_kegiatan
            ')
            ->join('sd', 'sd.id = ls.id_sd', 'left')
            ->join('ppk', 'ppk.id = ls.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = ls.id_kegiatan', 'left')
            ->where('ls.deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(ls.tgl_spj)', $filters['tahun']);
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('ls.id_sd', $filters['id_sd']);
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('ls.id_ppk', $filters['id_ppk']);
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('ls.id_kegiatan', $filters['id_kegiatan']);
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('ls.tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('ls.tgl_spj <=', $filters['tanggal_akhir']);
        }

        $builder->orderBy('ls.tgl_spj', 'ASC');
        $builder->orderBy('ls.no_spj', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getSummaryInfoLs($filters = [])
    {
        $info = [
            'total_spj' => 0,
            'total_nominal' => 0,
            'periode' => '',
            'filter_aktif' => []
        ];

        $builder = $this->db->table('ls')
            ->select('COUNT(*) as total_spj, SUM(jumlah) as total_nominal')
            ->where('deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(tgl_spj)', $filters['tahun']);
            $info['filter_aktif']['Tahun'] = $filters['tahun'];
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('id_sd', $filters['id_sd']);
            $sd = $this->db->table('sd')->where('id', $filters['id_sd'])->get()->getRowArray();
            $info['filter_aktif']['Sumber Dana'] = $sd['keterangan'] ?? '-';
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('id_ppk', $filters['id_ppk']);
            $ppk = $this->db->table('ppk')->where('id', $filters['id_ppk'])->get()->getRowArray();
            $info['filter_aktif']['PPK'] = $ppk['keterangan'] ?? '-';
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('id_kegiatan', $filters['id_kegiatan']);
            $kegiatan = $this->db->table('kegiatan')->where('id', $filters['id_kegiatan'])->get()->getRowArray();
            $info['filter_aktif']['Kegiatan'] = $kegiatan['kegiatan'] ?? '-';
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('tgl_spj <=', $filters['tanggal_akhir']);

            $tgl_awal = date('d/m/Y', strtotime($filters['tanggal_awal']));
            $tgl_akhir = date('d/m/Y', strtotime($filters['tanggal_akhir']));
            $info['periode'] = "Periode: $tgl_awal - $tgl_akhir";
        }

        $result = $builder->get()->getRowArray();
        $info['total_spj'] = (int)($result['total_spj'] ?? 0);
        $info['total_nominal'] = (int)($result['total_nominal'] ?? 0);

        return $info;
    }

    // =========== REKAP KKP ===========
    public function getRekapKkp($filters = [])
    {
        $builder = $this->db->table('kkp')
            ->select('
                kkp.*,
                sd.keterangan as nama_sd,
                ppk.keterangan as nama_ppk,
                kegiatan.kegiatan as nama_kegiatan
            ')
            ->join('sd', 'sd.id = kkp.id_sd', 'left')
            ->join('ppk', 'ppk.id = kkp.id_ppk', 'left')
            ->join('kegiatan', 'kegiatan.id = kkp.id_kegiatan', 'left')
            ->where('kkp.deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(kkp.tgl_spj)', $filters['tahun']);
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('kkp.id_sd', $filters['id_sd']);
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('kkp.id_ppk', $filters['id_ppk']);
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('kkp.id_kegiatan', $filters['id_kegiatan']);
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('kkp.tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('kkp.tgl_spj <=', $filters['tanggal_akhir']);
        }

        $builder->orderBy('kkp.tgl_spj', 'ASC');
        $builder->orderBy('kkp.no_spj', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getSummaryInfoKkp($filters = [])
    {
        $info = [
            'total_spj' => 0,
            'total_nominal' => 0,
            'periode' => '',
            'filter_aktif' => []
        ];

        $builder = $this->db->table('kkp')
            ->select('COUNT(*) as total_spj, SUM(jumlah) as total_nominal')
            ->where('deleted_at', null);

        if (!empty($filters['tahun'])) {
            $builder->where('YEAR(tgl_spj)', $filters['tahun']);
            $info['filter_aktif']['Tahun'] = $filters['tahun'];
        }
        if (!empty($filters['id_sd'])) {
            $builder->where('id_sd', $filters['id_sd']);
            $sd = $this->db->table('sd')->where('id', $filters['id_sd'])->get()->getRowArray();
            $info['filter_aktif']['Sumber Dana'] = $sd['keterangan'] ?? '-';
        }
        if (!empty($filters['id_ppk'])) {
            $builder->where('id_ppk', $filters['id_ppk']);
            $ppk = $this->db->table('ppk')->where('id', $filters['id_ppk'])->get()->getRowArray();
            $info['filter_aktif']['PPK'] = $ppk['keterangan'] ?? '-';
        }
        if (!empty($filters['id_kegiatan'])) {
            $builder->where('id_kegiatan', $filters['id_kegiatan']);
            $kegiatan = $this->db->table('kegiatan')->where('id', $filters['id_kegiatan'])->get()->getRowArray();
            $info['filter_aktif']['Kegiatan'] = $kegiatan['kegiatan'] ?? '-';
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('tgl_spj >=', $filters['tanggal_awal']);
            $builder->where('tgl_spj <=', $filters['tanggal_akhir']);

            $tgl_awal = date('d/m/Y', strtotime($filters['tanggal_awal']));
            $tgl_akhir = date('d/m/Y', strtotime($filters['tanggal_akhir']));
            $info['periode'] = "Periode: $tgl_awal - $tgl_akhir";
        }

        $result = $builder->get()->getRowArray();
        $info['total_spj'] = (int)($result['total_spj'] ?? 0);
        $info['total_nominal'] = (int)($result['total_nominal'] ?? 0);

        return $info;
    }

    // =========== DRPP & LAMPIRAN ===========
    public function getDrppLampiran($filters = [])
    {
        $builder = $this->db->table('drpp')
            ->select('drpp.*')
            ->where('drpp.deleted_at', null);

        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('drpp.created_at >=', $filters['tanggal_awal'] . ' 00:00:00');
            $builder->where('drpp.created_at <=', $filters['tanggal_akhir'] . ' 23:59:59');
        }

        $builder->orderBy('drpp.no_drpp', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getSummaryInfoDrpp($filters = [])
    {
        $info = [
            'total_drpp' => 0,
            'filter_aktif' => []
        ];

        $builder = $this->db->table('drpp')
            ->select('COUNT(*) as total_drpp')
            ->where('deleted_at', null);

        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('created_at >=', $filters['tanggal_awal'] . ' 00:00:00');
            $builder->where('created_at <=', $filters['tanggal_akhir'] . ' 23:59:59');
        }

        $result = $builder->get()->getRowArray();
        $info['total_drpp'] = (int)($result['total_drpp'] ?? 0);

        return $info;
    }

    // =========== LOG AKTIVITAS ===========
    public function getLogAktivitas($filters = [])
    {
        $builder = $this->db->table('activity_log')
            ->select('
                activity_log.*,
                users.nama as nama_user
            ')
            ->join('users', 'users.id = activity_log.user_id', 'left');

        if (!empty($filters['user_id'])) {
            $builder->where('activity_log.user_id', $filters['user_id']);
        }

        if (!empty($filters['action'])) {
            $builder->where('activity_log.action', $filters['action']);
        }

        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('activity_log.created_at >=', $filters['tanggal_awal'] . ' 00:00:00');
            $builder->where('activity_log.created_at <=', $filters['tanggal_akhir'] . ' 23:59:59');
        }

        $builder->orderBy('activity_log.created_at', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function getSummaryInfoLog($filters = [])
    {
        $info = [
            'total_log' => 0,
            'filter_aktif' => []
        ];

        $builder = $this->db->table('activity_log')
            ->select('COUNT(*) as total_log');

        if (!empty($filters['user_id'])) {
            $builder->where('user_id', $filters['user_id']);
            $user = $this->db->table('users')->where('id', $filters['user_id'])->get()->getRowArray();
            $info['filter_aktif']['User'] = $user['nama'] ?? '-';
        }

        if (!empty($filters['action'])) {
            $builder->where('action', $filters['action']);
            $info['filter_aktif']['Aksi'] = ucfirst(str_replace('_', ' ', $filters['action']));
        }

        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $builder->where('created_at >=', $filters['tanggal_awal'] . ' 00:00:00');
            $builder->where('created_at <=', $filters['tanggal_akhir'] . ' 23:59:59');

            $tgl_awal = date('d/m/Y', strtotime($filters['tanggal_awal']));
            $tgl_akhir = date('d/m/Y', strtotime($filters['tanggal_akhir']));
            $info['filter_aktif']['Periode'] = "$tgl_awal - $tgl_akhir";
        }

        $result = $builder->get()->getRowArray();
        $info['total_log'] = (int)($result['total_log'] ?? 0);

        return $info;
    }
}