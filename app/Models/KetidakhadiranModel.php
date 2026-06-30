<?php

namespace App\Models;

use CodeIgniter\Model;

class KetidakhadiranModel extends Model
{
    protected $builder;
    protected $table = 'ketidakhadiran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pegawai', 'tipe_ketidakhadiran', 'tanggal_mulai', 'tanggal_berakhir', 'deskripsi', 'file', 'status_pengajuan'];
    protected $useTimestamps = true;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->builder = $this->db->table('ketidakhadiran');
    }

    public function getDataKetidakhadiran($id_pegawai = false, $filter = false, $print = false, $perPage = 10)
    {
        $pager = service('pager');
        if ($id_pegawai === false) {
            $pager->setPath('kelola-ketidakhadiran', 'ketidakhadiran');
            $page = (@$_GET['page_ketidakhadiran']) ? $_GET['page_ketidakhadiran'] : 1;
        } else {
            $page = (@$_GET['page']) ? $_GET['page'] : 1;
        }

        $offset = ($page - 1) * $perPage;

        // SOLUSI ALTERNATIF: Gunakan dua query terpisah berdasarkan peran
        $is_admin = in_groups('admin');
        $is_head = in_groups('head');

        if ($is_head || $is_admin) {
            // Gunakan pendekatan berbeda - tidak menggunakan join ke auth_groups_users di main query
            $this->builder->select('ketidakhadiran.*, pegawai.nip, pegawai.nama');
            $this->builder->join('pegawai', 'pegawai.id = ketidakhadiran.id_pegawai');
            $this->builder->join('users', 'users.id_pegawai = pegawai.id', 'left');
            $this->builder->orderBy('ketidakhadiran.updated_at', 'DESC');
        } else {
            // Query asli untuk peran lain
            $this->builder->select('ketidakhadiran.*, pegawai.nip, pegawai.nama, auth_groups_users.group_id');
            $this->builder->join('pegawai', 'pegawai.id = ketidakhadiran.id_pegawai');
            $this->builder->join('users', 'users.id_pegawai = pegawai.id');
            $this->builder->join('auth_groups_users', 'auth_groups_users.user_id = users.id');
            $this->builder->orderBy('ketidakhadiran.updated_at', 'DESC');
        }

        $total = 0;
        $bulan_sekarang = date('Y-m');

        if ($id_pegawai) {
            $this->builder->where('ketidakhadiran.id_pegawai', $id_pegawai);
        } else {
            // Logic berdasarkan role untuk menentukan data yang terlihat
            if ($is_head) {
                // Head melihat data admin (group_id = 2)
                // Mendapatkan semua id_pegawai dengan role admin
                $adminIds = $this->db->table('users')
                    ->select('users.id_pegawai')
                    ->join('auth_groups_users', 'users.id = auth_groups_users.user_id')
                    ->where('auth_groups_users.group_id', 2)
                    ->get()
                    ->getResultArray();

                $adminIdList = array_column($adminIds, 'id_pegawai');

                if (!empty($adminIdList)) {
                    $this->builder->whereIn('ketidakhadiran.id_pegawai', $adminIdList);
                } else {
                    // Jika tidak ada admin, tampilkan data kosong
                    $this->builder->where('1=0');
                }
            } else if ($is_admin) {
                // Admin melihat data pegawai (group_id = 3)
                // Mendapatkan semua id_pegawai dengan role pegawai
                $pegawaiIds = $this->db->table('users')
                    ->select('users.id_pegawai')
                    ->join('auth_groups_users', 'users.id = auth_groups_users.user_id')
                    ->where('auth_groups_users.group_id', 3)
                    ->get()
                    ->getResultArray();

                $pegawaiIdList = array_column($pegawaiIds, 'id_pegawai');

                if (!empty($pegawaiIdList)) {
                    $this->builder->whereIn('ketidakhadiran.id_pegawai', $pegawaiIdList);
                } else {
                    // Jika tidak ada pegawai, tampilkan data kosong
                    $this->builder->where('1=0');
                }
            }
        }

        if ($filter) {
            $filter_keyword = $filter['keyword'];
            $filter_bulan = $filter['bulan'];
            $filter_tahun = $filter['tahun'];
            $filter_status = $filter['status'];
            $filter_tipe = $filter['tipe'];
            $filter_user = isset($filter['user_id']) ? $filter['user_id'] : null;

            if ($filter_user) {
                $this->builder->where('users.id', $filter_user);
            }

            if ($filter_status) {
                $this->builder->where('status_pengajuan', $filter_status);
            }

            if ($filter_tipe) {
                $this->builder->where('tipe_ketidakhadiran', $filter_tipe);
            }

            if ($filter_keyword) {
                if ($id_pegawai) {
                    $this->builder->groupStart()
                        ->like('deskripsi', $filter_keyword)
                        ->groupEnd();
                } else {
                    $this->builder->groupStart()
                        ->like('pegawai.nama', $filter_keyword)
                        ->orLike('deskripsi', $filter_keyword)
                        ->groupEnd();
                }
            }

            if ($filter_bulan !== null && $filter_tahun !== null) {
                $bulan_filter = $filter_tahun . '-' . $filter_bulan;
                $this->builder->groupStart()
                    ->where('DATE_FORMAT(tanggal_mulai, "%Y-%m")', $bulan_filter)
                    ->orwhere('DATE_FORMAT(tanggal_berakhir, "%Y-%m")', $bulan_filter)
                    ->groupEnd();
            }

            if ($filter_bulan === null && $filter_tahun === null) {
                $this->builder->groupStart()
                    ->where('DATE_FORMAT(tanggal_mulai, "%Y-%m")', $bulan_sekarang)
                    ->orWhere('DATE_FORMAT(tanggal_berakhir, "%Y-%m")', $bulan_sekarang)
                    ->groupEnd();
            }
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        if ($print) {
            $result = $this->builder->get()->getResult();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
        }

        if ($id_pegawai === false) {
            $links = $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'ketidakhadiran');
        } else {
            $links = $pager->makeLinks($page, $perPage, $total, 'my_pagination');
        }

        // Tambahkan informasi group_id jika belum ada dalam hasil
        if ($is_head || $is_admin) {
            foreach ($result as &$row) {
                // Cari group_id untuk pegawai ini
                $groupInfo = $this->db->table('users')
                    ->select('auth_groups_users.group_id')
                    ->join('auth_groups_users', 'users.id = auth_groups_users.user_id')
                    ->where('users.id_pegawai', $row->id_pegawai)
                    ->get()
                    ->getRow();

                if ($groupInfo) {
                    $row->group_id = $groupInfo->group_id;
                } else {
                    $row->group_id = null;
                }
            }
        }

        return [
            'ketidakhadiran' => $result,
            'links' => $links,
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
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

    public function findDataKetidakhadiran($id)
    {
        $this->builder->select('ketidakhadiran.*, pegawai.nip, pegawai.nama');
        $this->builder->join('pegawai', 'pegawai.id = ketidakhadiran.id_pegawai');
        $this->builder->where('ketidakhadiran.id', $id);

        $this->builder->orderBy('ketidakhadiran.updated_at', 'DESC');
        $query = $this->builder->get();

        return $query->getRow();
    }

    public function getDataIzinHariIni($id_pegawai = false, $startDate = false, $endDate = false)
    {
        $this->builder->select('ketidakhadiran.*');

        if ($id_pegawai) {
            $this->builder->where('id_pegawai', $id_pegawai);
        }

        if ($startDate && $endDate) {
            $query = $this->builder->where('tanggal_mulai <=', $startDate)
                ->where('tanggal_berakhir >=', $endDate)
                ->where('status_pengajuan', 'APPROVED')
                ->get();
        } else {
            $query = $this->builder->where('tanggal_mulai <=', date('Y-m-d'))
                ->where('tanggal_berakhir >=', date('Y-m-d'))
                ->where('status_pengajuan', 'APPROVED')
                ->get();
        }

        return $query->getNumRows();
    }

    public function getMinYear()
    {
        $this->builder->selectMin('YEAR(tanggal_mulai)', 'min_year');
        $query = $this->builder->get();

        $result = $query->getRow();

        return $result ? $result->min_year : null;
    }

    public function checkAndUpdateStatus()
    {
        $today = date('Y-m-d');

        // Untuk SAKIT: berikan kelonggaran 5 hari sebelum ditolak
        // Hitung tanggal 5 hari yang lalu dari hari ini
        $limaDanHariYangLalu = date('Y-m-d', strtotime('-5 days', strtotime($today)));

        // Tolak pengajuan SAKIT yang sudah lewat lebih dari 5 hari
        $this->builder->where('tipe_ketidakhadiran', 'SAKIT');
        $this->builder->where('tanggal_mulai <', $limaDanHariYangLalu);
        $this->builder->where('status_pengajuan', 'PENDING');
        $this->builder->update(['status_pengajuan' => 'REJECTED']);

        // Reset builder untuk query berikutnya
        $this->builder = $this->db->table('ketidakhadiran');

        // Untuk CUTI dan IZIN: langsung ditolak jika tanggal mulai sudah lewat
        $this->builder->whereIn('tipe_ketidakhadiran', ['CUTI', 'IZIN']);
        $this->builder->where('tanggal_mulai <', $today);
        $this->builder->where('status_pengajuan', 'PENDING');
        $this->builder->update(['status_pengajuan' => 'REJECTED']);
    }
}
