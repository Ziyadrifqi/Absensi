<?php

namespace App\Models;

use CodeIgniter\Model;

class LemburModel extends Model
{
    protected $db, $builder;
    protected $table = 'lembur';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_pegawai',
        'tanggal_masuk',
        'tanggal_keluar',
        'jam_mulai',
        'jam_selesai',
        'alasan',
        'status',
        'ttd_user',
        'ttd_atasan',
        'file_pdf',
        'id_atasan'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->builder = $this->db->table('lembur');
    }

    private function calculateTotalHours($jam_mulai, $jam_selesai, $tanggal_masuk, $tanggal_keluar)
    {
        $start = new \DateTime("$tanggal_masuk $jam_mulai");
        $end = new \DateTime("$tanggal_keluar $jam_selesai");

        // Handle case where overtime crosses midnight
        if ($end < $start) {
            $end->modify('+1 day');
        }

        $interval = $start->diff($end);
        $hours = $interval->h + ($interval->i / 60);
        return number_format($hours, 2);
    }

    public function getLembur($id = false, $filter = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('data-lembur', 'lembur');

        $page = (@$_GET['page_lembur']) ? $_GET['page_lembur'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('lembur.*, pegawai.nama, pegawai.nip, atasan.nama as nama_atasan, atasan.nip as nip_atasan, jabatan.jabatan as nama_jabatan');
        $this->builder->join('pegawai', 'pegawai.id = lembur.id_pegawai');
        $this->builder->join('users', 'users.id_pegawai = pegawai.id', 'left');
        $this->builder->join('pegawai as atasan', 'atasan.id = lembur.id_atasan', 'left');
        $this->builder->join('jabatan', 'jabatan.id = atasan.id_jabatan', 'left');
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($id) {
            $result = $this->builder->where('lembur.id', $id)->get()->getRow();
            if ($result) {
                $result->total_jam = $this->calculateTotalHours($result->jam_mulai, $result->jam_selesai, $result->tanggal_masuk, $result->tanggal_keluar);
            }
            return $result;
        }

        if ($filter) {
            $filter_keyword = $filter['keyword'] ?? '';
            $filter_bulan = $filter['bulan'] ?? date('m');
            $filter_tahun = $filter['tahun'] ?? date('Y');
            $filter_status = $filter['status'] ?? '';
            $filter_role = $filter['user_role'] ?? '';

            if ($filter_bulan && $filter_tahun) {
                $this->builder->where("MONTH(lembur.tanggal_masuk)", $filter_bulan);
                $this->builder->where("YEAR(lembur.tanggal_masuk)", $filter_tahun);
            }

            if ($filter_status) {
                $this->builder->where('lembur.status', $filter_status);
            }

            if ($filter_role) {
                $this->builder->join('auth_groups_users', 'auth_groups_users.user_id = users.id', 'left');
                $this->builder->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id', 'left');
                $this->builder->where('auth_groups.name', $filter_role);
            }

            if ($filter_keyword) {
                $this->builder->groupStart()
                    ->like('lembur.alasan', $filter_keyword)
                    ->orLike('pegawai.nama', $filter_keyword)
                    ->orLike('pegawai.nip', $filter_keyword)
                    ->groupEnd();
            }
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        $result = $this->builder->get($perPage, $offset)->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return [
            'lembur' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'lembur'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function exportUserLembur($id_pegawai, $filter = [])
    {
        $this->builder->select('lembur.*, p1.nama, p1.nip, p2.nama as nama_atasan');
        $this->builder->join('pegawai p1', 'p1.id = lembur.id_pegawai');
        $this->builder->join('pegawai p2', 'p2.id = lembur.id_atasan', 'left');
        $this->builder->where('lembur.id_pegawai', $id_pegawai);
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($filter) {
            $filter_bulan = $filter['bulan'] ?? date('m');
            $filter_tahun = $filter['tahun'] ?? date('Y');
            $filter_status = $filter['status'] ?? '';

            if ($filter_bulan && $filter_tahun) {
                $this->builder->where("MONTH(tanggal_masuk)", $filter_bulan);
                $this->builder->where("YEAR(tanggal_masuk)", $filter_tahun);
            }

            if ($filter_status) {
                $this->builder->where('status', $filter_status);
            }
        }

        $result = $this->builder->get()->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return $result;
    }

    public function getUserLembur($id_pegawai, $filter = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('data-lembur', 'lembur');

        $page = (@$_GET['page_lembur']) ? $_GET['page_lembur'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('lembur.*, p1.nama, p1.nip, p2.nama as nama_atasan');
        $this->builder->join('pegawai p1', 'p1.id = lembur.id_pegawai');
        $this->builder->join('pegawai p2', 'p2.id = lembur.id_atasan', 'left');
        $this->builder->where('lembur.id_pegawai', $id_pegawai);
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($filter) {
            $filter_keyword = $filter['keyword'] ?? '';
            $filter_bulan = $filter['bulan'] ?? date('m');
            $filter_tahun = $filter['tahun'] ?? date('Y');
            $filter_status = $filter['status'] ?? '';

            if ($filter_bulan && $filter_tahun) {
                $this->builder->where("MONTH(tanggal_masuk)", $filter_bulan);
                $this->builder->where("YEAR(tanggal_masuk)", $filter_tahun);
            }

            if ($filter_status) {
                $this->builder->where('status', $filter_status);
            }

            if ($filter_keyword) {
                $this->builder->groupStart()
                    ->like('alasan', $filter_keyword)
                    ->groupEnd();
            }
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        $result = $this->builder->get($perPage, $offset)->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return [
            'lembur' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'lembur'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function getLaporanHarian($tanggal_dari = null, $tanggal_sampai = null, $id_user = null, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('lembur/laporan-harian', 'laporan_harian');

        $page = (@$_GET['page_laporan_harian']) ? $_GET['page_laporan_harian'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('lembur.*, pegawai.nama, pegawai.nip, atasan.nama as nama_atasan');
        $this->builder->join('pegawai', 'pegawai.id = lembur.id_pegawai');
        $this->builder->join('pegawai as atasan', 'atasan.id = lembur.id_atasan', 'left');
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($tanggal_dari && $tanggal_sampai) {
            $this->builder->where('lembur.tanggal_masuk >=', $tanggal_dari);
            $this->builder->where('lembur.tanggal_masuk <=', $tanggal_sampai);
        } elseif ($tanggal_dari) {
            $this->builder->where('lembur.tanggal_masuk', $tanggal_dari);
        }

        if ($id_user) {
            $this->builder->where('lembur.id_pegawai', $id_user);
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        $result = $this->builder->get($perPage, $offset)->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return [
            'data_lembur' => $result,
            'pager' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'laporan_harian'),
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
        ];
    }

    public function getLaporanBulanan($bulan = null, $tahun = null, $id_user = null, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('lembur/laporan-bulanan', 'laporan_bulanan');

        $page = (@$_GET['page_laporan_bulanan']) ? $_GET['page_laporan_bulanan'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('lembur.*, pegawai.nama, pegawai.nip, atasan.nama as nama_atasan');
        $this->builder->join('pegawai', 'pegawai.id = lembur.id_pegawai');
        $this->builder->join('pegawai as atasan', 'atasan.id = lembur.id_atasan', 'left');
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($bulan && $tahun) {
            $this->builder->where("MONTH(lembur.tanggal_masuk)", $bulan);
            $this->builder->where("YEAR(lembur.tanggal_masuk)", $tahun);
        }

        if ($id_user) {
            $this->builder->where('lembur.id_pegawai', $id_user);
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        $result = $this->builder->get($perPage, $offset)->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return [
            'data_lembur' => $result,
            'pager' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'laporan_bulanan'),
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
        ];
    }

    public function exportLaporanHarian($tanggal_dari = null, $tanggal_sampai = null, $id_user = null)
    {
        $this->builder->select('lembur.*, pegawai.nama, pegawai.nip, atasan.nama as nama_atasan');
        $this->builder->join('pegawai', 'pegawai.id = lembur.id_pegawai');
        $this->builder->join('pegawai as atasan', 'atasan.id = lembur.id_atasan', 'left');
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($tanggal_dari && $tanggal_sampai) {
            $this->builder->where('lembur.tanggal_masuk >=', $tanggal_dari);
            $this->builder->where('lembur.tanggal_masuk <=', $tanggal_sampai);
        } elseif ($tanggal_dari) {
            $this->builder->where('lembur.tanggal_masuk', $tanggal_dari);
        }

        if ($id_user) {
            $this->builder->where('lembur.id_pegawai', $id_user);
        }

        $result = $this->builder->get()->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return $result;
    }

    public function exportLaporanBulanan($bulan = null, $tahun = null, $id_user = null)
    {
        $this->builder->select('lembur.*, pegawai.nama, pegawai.nip, atasan.nama as nama_atasan');
        $this->builder->join('pegawai', 'pegawai.id = lembur.id_pegawai');
        $this->builder->join('pegawai as atasan', 'atasan.id = lembur.id_atasan', 'left');
        $this->builder->orderBy('lembur.tanggal_masuk', 'DESC');

        if ($bulan && $tahun) {
            $this->builder->where("MONTH(lembur.tanggal_masuk)", $bulan);
            $this->builder->where("YEAR(lembur.tanggal_masuk)", $tahun);
        }

        if ($id_user) {
            $this->builder->where('lembur.id_pegawai', $id_user);
        }

        $result = $this->builder->get()->getResult();

        foreach ($result as $row) {
            $row->total_jam = $this->calculateTotalHours($row->jam_mulai, $row->jam_selesai, $row->tanggal_masuk, $row->tanggal_keluar);
        }

        return $result;
    }

    public function getPegawaiList()
    {
        $builder = $this->db->table('pegawai');
        $builder->select('pegawai.id, pegawai.nama, pegawai.nip');
        $builder->orderBy('pegawai.nama', 'ASC');
        return $builder->get()->getResult();
    }

    public function getTahunList()
    {
        $builder = $this->db->table('lembur');
        $builder->select('DISTINCT YEAR(tanggal_masuk) as tahun');
        $builder->orderBy('tahun', 'DESC');
        $result = $builder->get()->getResult();

        $tahun_list = [];
        foreach ($result as $row) {
            $tahun_list[] = $row->tahun;
        }

        // Jika tidak ada data tahun, tambahkan tahun sekarang
        if (empty($tahun_list)) {
            $tahun_list[] = date('Y');
        }

        return $tahun_list;
    }
    public function getAllUsersForFilter()
    {
        $builder = $this->db->table('users');
        $builder->select('users.id, pegawai.nama');
        $builder->join('pegawai', 'pegawai.id = users.id_pegawai');
        $builder->join('auth_groups_users', 'auth_groups_users.user_id = users.id');
        $builder->whereIn('auth_groups_users.group_id', [2, 3]); // Only pegawai or admin
        $builder->orderBy('pegawai.nama', 'ASC');

        return $builder->get()->getResult();
    }
}
