<?php

namespace App\Controllers;

use App\Models\KetidakhadiranModel;
use App\Models\UsersModel;
use App\Models\PresensiModel;
use App\Models\LokasiPresensiModel;
use DateTime;
use DateTimeZone;

class Home extends BaseController
{
    protected $usersModel;
    protected $lokasiModel;
    protected $presensiModel;
    protected $ketidakhadiranModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->lokasiModel = new LokasiPresensiModel();
        $this->presensiModel = new PresensiModel();
        $this->ketidakhadiranModel = new KetidakhadiranModel();
    }

    public function index(): string
    {
        // Run auto-checkout process
        $this->autoCheckout();

        $user_profile = $this->usersModel->getUserInfo(user_id());
        $user_lokasi = $this->lokasiModel->getWhere(['nama_lokasi' => $user_profile->lokasi_presensi])->getFirstRow();
        $presensi_masuk = $this->presensiModel->cekPresensiMasuk($user_profile->id_pegawai, date('Y-m-d'));
        $jumlah_presensi_masuk = $this->presensiModel->cekPresensiMasuk($user_profile->id_pegawai, date('Y-m-d'), true);
        $status_ketidakhadiran = $this->ketidakhadiranModel->getDataIzinHariIni($user_profile->id_pegawai);

        if (in_array($user_lokasi->zona_waktu, timezone_identifiers_list())) {
            date_default_timezone_set($user_lokasi->zona_waktu);
        } else {
            date_default_timezone_set('Asia/Jakarta');
        }

        $jam_sekarang = date('H:i:s');
        $jam_masuk_minus_15 = date('H:i:s', strtotime($user_lokasi->jam_masuk . ' -15 minutes'));
        $jam_masuk_allowed = strtotime($jam_sekarang) >= strtotime($jam_masuk_minus_15);
        $jam_masuk_plus_45 = date('H:i:s', strtotime($user_lokasi->jam_masuk . ' +45 minutes'));
        $is_late = strtotime($jam_sekarang) > strtotime($jam_masuk_plus_45);
        $attendance_status = $this->getAttendanceStatus($jam_sekarang, $user_lokasi->jam_masuk);

        $data = [
            'title' => 'Absensi',
            'user_profile' => $user_profile,
            'user_lokasi_presensi' => $user_lokasi,
            'jumlah_presensi_masuk' => $jumlah_presensi_masuk,
            'jam_pulang' => $user_lokasi->jam_pulang,
            'jam_masuk' => $user_lokasi->jam_masuk,
            'jam_masuk_allowed' => $jam_masuk_allowed,
            'jam_masuk_minus_15' => $jam_masuk_minus_15,
            'is_late' => $is_late,
            'attendance_status' => $attendance_status,
            'data_presensi_masuk' => $presensi_masuk,
            'status_ketidakhadiran' => $status_ketidakhadiran,
        ];

        return view('home/index', $data);
    }

    private function autoCheckout()
    {
        $this->presensiModel->builder()->select('presensi.*, pegawai.id_lokasi_presensi, lokasi_presensi.jam_pulang, lokasi_presensi.zona_waktu')
            ->join('pegawai', 'pegawai.id = presensi.id_pegawai')
            ->join('lokasi_presensi', 'lokasi_presensi.id = pegawai.id_lokasi_presensi')
            ->where('presensi.tanggal_masuk !=', '0000-00-00')
            ->where('(presensi.jam_keluar IS NULL OR presensi.jam_keluar = "00:00:00")')
            ->where('presensi.tanggal_keluar', '0000-00-00');

        $presensiRecords = $this->presensiModel->builder()->get()->getResult('object');

        if (empty($presensiRecords)) {
            log_message('info', 'No records found for auto-checkout.');
            return;
        }

        $currentTime = new DateTime('now');
        $updatedCount = 0;

        foreach ($presensiRecords as $record) {
            // Validate timezone
            $timezone = in_array($record->zona_waktu, timezone_identifiers_list()) ? $record->zona_waktu : 'Asia/Jakarta';
            $currentTime->setTimezone(new DateTimeZone($timezone));

            // Ensure jam_pulang and tanggal_masuk are valid
            if (empty($record->jam_pulang) || empty($record->tanggal_masuk)) {
                log_message('error', "Invalid jam_pulang or tanggal_masuk for presensi ID {$record->id}");
                continue;
            }

            try {
                $jamPulang = new DateTime($record->tanggal_masuk . ' ' . $record->jam_pulang, new DateTimeZone($timezone));
                $cutoffTime = clone $jamPulang;
                $cutoffTime->modify('+30 minutes');

                if ($currentTime >= $cutoffTime) {
                    $updateData = [
                        'jam_keluar' => $record->jam_pulang,
                        'tanggal_keluar' => $record->tanggal_masuk,
                        'foto_keluar' => 'default.png',
                    ];

                    if ($this->presensiModel->update($record->id, $updateData)) {
                        $updatedCount++;
                        log_message('info', "Auto-checkout recorded for employee ID {$record->id_pegawai} on {$record->tanggal_masuk} at {$record->jam_pulang}");
                    } else {
                        log_message('error', "Failed to update auto-checkout for presensi ID {$record->id}");
                    }
                }
            } catch (\Exception $e) {
                log_message('error', "Error processing auto-checkout for presensi ID {$record->id}: " . $e->getMessage());
            }
        }

        log_message('info', "Auto-checkout process completed. Updated {$updatedCount} records.");
    }

    private function getAttendanceStatus($current_time, $work_start_time)
    {
        $current_timestamp = strtotime($current_time);
        $work_start_timestamp = strtotime($work_start_time);
        $early_time = strtotime($work_start_time . ' -15 minutes');
        $late_time = strtotime($work_start_time . ' +45 minutes');

        if ($current_timestamp < $early_time) {
            return 'too_early';
        } elseif ($current_timestamp >= $early_time && $current_timestamp <= $work_start_timestamp) {
            return 'early_allowed';
        } elseif ($current_timestamp > $work_start_timestamp && $current_timestamp <= $late_time) {
            return 'on_time';
        } else {
            return 'late';
        }
    }

    public function getWaktu()
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $user_lokasi_presensi = $this->lokasiModel->getWhere(['nama_lokasi' => $user_profile->lokasi_presensi])->getFirstRow();

        if (in_array($user_lokasi_presensi->zona_waktu, timezone_identifiers_list())) {
            date_default_timezone_set($user_lokasi_presensi->zona_waktu);
        } else {
            date_default_timezone_set('Asia/Jakarta');
        }

        $jam_sekarang = date('H:i:s');
        $jam_masuk_minus_15 = date('H:i:s', strtotime($user_lokasi_presensi->jam_masuk . ' -15 minutes'));
        $jam_masuk_plus_45 = date('H:i:s', strtotime($user_lokasi_presensi->jam_masuk . ' +45 minutes'));
        $attendance_status = $this->getAttendanceStatus($jam_sekarang, $user_lokasi_presensi->jam_masuk);

        $waktu = [
            'tanggal' => date('j'),
            'bulan' => date('F'),
            'tahun' => date('Y'),
            'jam' => date('H'),
            'menit' => date('i'),
            'detik' => date('s'),
            'jam_masuk_allowed' => strtotime($jam_sekarang) >= strtotime($jam_masuk_minus_15),
            'attendance_status' => $attendance_status,
            'is_late' => strtotime($jam_sekarang) > strtotime($jam_masuk_plus_45)
        ];

        return $this->response->setJSON($waktu);
    }
}
