<?php

namespace App\Controllers;

use DateTime;
use App\Models\UsersModel;
use App\Models\PegawaiModel;
use App\Models\PresensiModel;
use App\Models\LokasiPresensiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Presensi extends BaseController
{
    protected $db, $builder;
    protected $usersModel;
    protected $lokasiModel;
    protected $presensiModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->usersModel = new UsersModel();
        $this->lokasiModel = new LokasiPresensiModel();
        $this->presensiModel = new PresensiModel();
        $this->pegawaiModel = new PegawaiModel();
    }

    public function presensiMasuk()
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());

        $latitude_pegawai = $this->request->getVar('latitude_pegawai');
        $longitude_pegawai = $this->request->getVar('longitude_pegawai');
        $latitude_kantor = $this->request->getVar('latitude_kantor');
        $longitude_kantor = $this->request->getVar('longitude_kantor');
        $radius = $this->request->getVar('radius');
        $zona_waktu = $this->request->getVar('zona_waktu');
        $tanggal_masuk = $this->request->getVar('tanggal_masuk');
        $jam_masuk = $this->request->getVar('jam_masuk');

        // Jika user menonaktifkan lokasi, maka arahkan kembali ke halaman home
        if (empty($latitude_pegawai) || empty($longitude_pegawai)) {
            session()->setFlashdata('gagal', 'Lokasi Anda tidak terdeteksi. Mohon aktifkan fitur lokasi di perangkat Anda dan refresh halaman ini.');
            return redirect()->to(base_url());
        }

        // Jika lokasi presensi tidak terdeteksi, maka arahkan kembali ke halaman home
        if (empty($latitude_kantor) || empty($longitude_kantor)) {
            session()->setFlashdata('gagal', 'Lokasi absensi tidak valid. Mohon hubungi Admin.');
            return redirect()->to(base_url());
        }

        // Cek Perbedaan Koordinat Pegawai dengan Lokasi Presensi
        $perbedaan_koordinat = $longitude_pegawai - $longitude_kantor;

        if (!$perbedaan_koordinat) {
            session()->setFlashdata('warning', 'Mohon refresh halaman ini.');
            return redirect()->to(base_url());
        }

        $jarak = sin(deg2rad($latitude_pegawai)) * sin(deg2rad($latitude_kantor)) + cos(deg2rad($latitude_pegawai)) * cos(deg2rad($latitude_kantor)) * cos(deg2rad($perbedaan_koordinat));
        $jarak = acos($jarak);
        $jarak = rad2deg($jarak);
        $mil = $jarak * 60 * 1.1515;
        $km = $mil * 1.609344;
        $meter = $km * 1000;

        if ($meter > $radius) {
            session()->setFlashdata('gagal', 'Anda berada di luar area kantor');
            return redirect()->to(base_url());
        }

        $data = [
            'title' => 'Absensi Masuk',
            'user_profile' => $user_profile,
            'latitude_pegawai' => $latitude_pegawai,
            'longitude_pegawai' => $longitude_pegawai,
            'latitude_kantor' => $latitude_kantor,
            'longitude_kantor' => $longitude_kantor,
            'radius' => $radius,
            'tanggal_masuk' => $tanggal_masuk,
            'jam_masuk' => $jam_masuk,
        ];

        return view('presensi/presensi_masuk', $data);
    }

    public function simpanPresensiMasuk()
    {
        $foto = $this->request->getPost('image-cam');
        $foto = str_replace('data:image/jpeg;base64,', '', $foto);
        $foto = base64_decode($foto, true);

        $username = $this->request->getPost('username');
        $nama_foto = 'masuk-' . date('Y-m-d-H-i-s') . '-' . $username . '.png';
        $file_path = FCPATH . 'assets/img/foto_presensi/masuk/' . $nama_foto;

        if (!file_put_contents($file_path, $foto)) {
            session()->setFlashdata('gagal', 'Gagal menyimpan foto absensi masuk');
            return redirect()->to(base_url());
        }

        $id_pegawai = $this->request->getPost('id_pegawai');
        $tanggal_masuk = $this->request->getPost('tanggal_masuk');
        $jam_masuk = $this->request->getPost('jam_masuk');

        $this->presensiModel->save([
            'id_pegawai' => $id_pegawai,
            'tanggal_masuk' =>  $tanggal_masuk,
            'jam_masuk' => $jam_masuk,
            'foto_masuk' => $nama_foto,
        ]);

        session()->setFlashdata('berhasil', 'Absensi masuk berhasil disimpan');
        return redirect()->to(base_url());
    }

    public function presensiKeluar()
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $presensi_masuk = $this->presensiModel->cekPresensiMasuk($user_profile->id_pegawai, date('Y-m-d'));
        $user_lokasi = $this->lokasiModel->getWhere(['nama_lokasi' => $user_profile->lokasi_presensi])->getFirstRow();

        $latitude_pegawai = $this->request->getVar('latitude_pegawai');
        $longitude_pegawai = $this->request->getVar('longitude_pegawai');
        $latitude_kantor = $this->request->getVar('latitude_kantor');
        $longitude_kantor = $this->request->getVar('longitude_kantor');
        $radius = $this->request->getVar('radius');
        $zona_waktu = $this->request->getVar('zona_waktu');
        $tanggal_keluar = $this->request->getPost('tanggal_keluar');
        $jam_keluar = $this->request->getPost('jam_keluar');

        // Cek apakah masih dalam batas waktu 30 menit setelah jam pulang
        $jamPulang = $user_lokasi->jam_pulang;
        $cutoffTime = date('H:i:s', strtotime($jamPulang . ' +30 minutes'));
        $currentTime = date('H:i:s');

        if ($currentTime > $cutoffTime) {
            session()->setFlashdata('gagal', 'Waktu untuk absensi keluar manual telah berakhir.');
            return redirect()->to(base_url());
        }

        // Jika user menonaktifkan lokasi, maka arahkan kembali ke halaman home
        if (empty($latitude_pegawai) || empty($longitude_pegawai)) {
            session()->setFlashdata('gagal', 'Lokasi Anda tidak terdeteksi. Mohon aktifkan fitur lokasi di perangkat Anda dan refresh halaman ini.');
            return redirect()->to(base_url());
        }

        // Jika lokasi presensi tidak terdeteksi, maka arahkan kembali ke halaman home
        if (empty($latitude_kantor) || empty($longitude_kantor)) {
            session()->setFlashdata('gagal', 'Lokasi absensi tidak valid. Mohon hubungi Admin.');
            return redirect()->to(base_url());
        }

        // Cek Perbedaan Koordinat Pegawai dengan Lokasi Presensi
        $perbedaan_koordinat = $longitude_pegawai - $longitude_kantor;
        $jarak = sin(deg2rad($latitude_pegawai)) * sin(deg2rad($latitude_kantor)) + cos(deg2rad($latitude_pegawai)) * cos(deg2rad($latitude_kantor)) * cos(deg2rad($perbedaan_koordinat));
        $jarak = acos($jarak);
        $jarak = rad2deg($jarak);
        $mil = $jarak * 60 * 1.1515;
        $km = $mil * 1.609344;
        $meter = $km * 1000;

        if ($meter > $radius) {
            session()->setFlashdata('gagal', 'Anda berada di luar area kantor');
            return redirect()->to(base_url());
        }

        $data = [
            'title' => 'Absensi Keluar',
            'user_profile' => $user_profile,
            'latitude_pegawai' => $latitude_pegawai,
            'longitude_pegawai' => $longitude_pegawai,
            'latitude_kantor' => $latitude_kantor,
            'longitude_kantor' => $longitude_kantor,
            'radius' => $radius,
            'tanggal_keluar' => $tanggal_keluar,
            'jam_keluar' => $jam_keluar,
            'data_presensi_masuk' => $presensi_masuk,
        ];

        return view('presensi/presensi_keluar', $data);
    }

    public function simpanPresensiKeluar()
    {
        $foto = $this->request->getPost('image-cam');
        $foto = str_replace('data:image/jpeg;base64,', '', $foto);
        $foto = base64_decode($foto, true);

        $username = $this->request->getPost('username');
        $nama_foto = 'keluar-' . date('Y-m-d-H-i-s') . '-' . $username . '.png';
        $file_path = FCPATH . 'assets/img/foto_presensi/keluar/' . $nama_foto;

        if (!file_put_contents($file_path, $foto)) {
            session()->setFlashdata('gagal', 'Gagal menyimpan foto absensi keluar');
            return redirect()->to(base_url());
        }

        $id_presensi = $this->request->getPost('id_presensi');
        $tanggal_keluar = $this->request->getPost('tanggal_keluar');
        $jam_keluar = $this->request->getPost('jam_keluar');

        $this->presensiModel->save([
            'id' => $id_presensi,
            'tanggal_keluar' =>  $tanggal_keluar,
            'jam_keluar' => $jam_keluar,
            'foto_keluar' => $nama_foto,
        ]);

        session()->setFlashdata('berhasil', 'Absensi keluar berhasil disimpan');
        return redirect()->to(base_url());
    }

    public function rekapPresensiPegawai()
    {
        $currentPage = $this->request->getVar('page_rekap') ? $this->request->getVar('page_rekap') : 1;

        $user_profile = $this->usersModel->getUserInfo(user_id());
        $data_presensi_pegawai = $this->presensiModel->getDataPresensi($user_profile->id_pegawai);
        $data_lokasi_presensi_user = $this->lokasiModel->getWhere(['nama_lokasi' => $user_profile->lokasi_presensi])->getFirstRow();

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        // Default values if not provided
        if (empty($bulan)) {
            $bulan = date('m');
        }

        if (empty($tahun)) {
            $tahun = date('Y');
        }

        // Create date range for the selected month and year
        $tanggal_dari = $tahun . '-' . $bulan . '-01';
        $tanggal_sampai = date('Y-m-t', strtotime($tanggal_dari)); // Last day of the month

        // Get data for the selected month
        $data_presensi_pegawai = $this->presensiModel->getDataPresensi($user_profile->id_pegawai, $tanggal_dari, $tanggal_sampai);

        // Format for display
        $data_tanggal = date('F Y', strtotime($tanggal_dari));

        $data_presensi = $data_presensi_pegawai['rekap-presensi'];
        $pager = $data_presensi_pegawai['links'];
        $total = $data_presensi_pegawai['total'];
        $perPage = $data_presensi_pegawai['perPage'];

        $data = [
            'title' => 'Rekapitulasi Kehadiran',
            'user_profile' => $user_profile,
            'jam_masuk_kantor' => $data_lokasi_presensi_user->jam_masuk,
            'data_tanggal' => $data_tanggal,
            'data_presensi_pegawai' => $data_presensi,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        return view('presensi/rekap_presensi', $data);
    }

    public function rekapPresensiPegawaiExcel()
    {
        $data_pegawai = $this->pegawaiModel->getPegawai(user()->username)['pegawai'];

        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        // Default values if not provided
        if (empty($bulan)) {
            $bulan = date('m');
        }

        if (empty($tahun)) {
            $tahun = date('Y');
        }

        // Create date range for the selected month and year
        $tanggal_awal = $tahun . '-' . $bulan . '-01';
        $tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal)); // Last day of the month

        $data_presensi = $this->presensiModel->getDataPresensi($data_pegawai->id_pegawai, $tanggal_awal, $tanggal_akhir, true)['rekap-presensi'];

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Add company logo
        $logoPath = FCPATH . 'assets/img/company/logo1.png';
        if (file_exists($logoPath)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50); // Set logo height to 50 pixels
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(15);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($worksheet);
        }

        // Company Header (Kop Surat) - centered layout
        $worksheet->setCellValue('A1', 'APLIKANUSA LINTASARTA');
        $worksheet->setCellValue('A2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $worksheet->setCellValue('A3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $worksheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A2:A3')->getFont()->setSize(10);
        $worksheet->getStyle('A2:A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $worksheet->mergeCells('A1:H1');
        $worksheet->mergeCells('A2:H2');
        $worksheet->mergeCells('A3:H3');

        // Set row height
        $worksheet->getRowDimension('1')->setRowHeight(25);
        $worksheet->getRowDimension('2')->setRowHeight(18);
        $worksheet->getRowDimension('3')->setRowHeight(18);

        // Add line separator
        $worksheet->getStyle('A4:H4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

        // Header Information (moved down)
        $worksheet->setCellValue('A6', 'Rekapitulasi Kehadiran Karyawan');
        $worksheet->setCellValue('A8', 'Nama');
        $worksheet->setCellValue('A9', 'NIP');
        $worksheet->setCellValue('A10', 'Bulan');
        $worksheet->setCellValue('A11', 'Tahun');

        $worksheet->setCellValue('C8', $data_pegawai->nama);
        $worksheet->setCellValue('C9', $data_pegawai->nip);
        $worksheet->setCellValue('C10', date('F', strtotime($tanggal_awal)));
        $worksheet->setCellValue('C11', $tahun);

        // Style report title
        $worksheet->getStyle('A6')->getFont()->setBold(true)->setSize(14);
        $worksheet->getStyle('A6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells('A6:H6');

        // Table Headers (moved down)
        $worksheet->setCellValue('A13', 'No');
        $worksheet->setCellValue('B13', 'Tanggal');
        $worksheet->setCellValue('C13', 'Lokasi Absensi');
        $worksheet->setCellValue('D13', 'Jam Masuk');
        $worksheet->setCellValue('E13', 'Jam Pulang');
        $worksheet->setCellValue('F13', 'Total Jam Kerja');
        $worksheet->setCellValue('G13', 'Status Absensi');
        $worksheet->setCellValue('H13', 'Total Keterlambatan');

        // Style the headers
        $worksheet->getStyle('A8:A11')->getFont()->setBold(true);
        $worksheet->getStyle('A13:H13')->getFont()->setBold(true);

        // Set column widths for main table
        $worksheet->getColumnDimension('A')->setWidth(4);
        $worksheet->getColumnDimension('B')->setWidth(15);
        $worksheet->getColumnDimension('C')->setWidth(15);
        $worksheet->getColumnDimension('D')->setWidth(12);
        $worksheet->getColumnDimension('E')->setWidth(12);
        $worksheet->getColumnDimension('F')->setWidth(18);
        $worksheet->getColumnDimension('G')->setWidth(15);
        $worksheet->getColumnDimension('H')->setWidth(20);

        // Get office hours for calculation
        $data_lokasi_presensi = $this->lokasiModel->getWhere(['nama_lokasi' => $data_pegawai->lokasi_presensi])->getFirstRow();
        $jam_masuk_kantor = $data_lokasi_presensi->jam_masuk;

        // Initialize counters
        $total_hari_masuk = 0;
        $total_hari_terlambat = 0;

        // Fill data (starting from row 14)
        $row = 14;
        $nomor = 1;

        if (!empty($data_presensi)) {
            foreach ($data_presensi as $presensi) {
                $worksheet->setCellValue('A' . $row, $nomor);
                $worksheet->setCellValue('B' . $row, date('d F Y', strtotime($presensi->tanggal_masuk)));

                // Add location
                $worksheet->setCellValue('C' . $row, isset($presensi->lokasi_presensi) ? $presensi->lokasi_presensi : 'N/A');

                $worksheet->setCellValue('D' . $row, $presensi->jam_masuk);

                // Center align number column only
                $worksheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                // Count total days present
                $total_hari_masuk++;

                // Handle clock out time
                if ($presensi->jam_keluar === '00:00:00' || empty($presensi->jam_keluar)) {
                    $worksheet->setCellValue('E' . $row, '-');
                    $worksheet->setCellValue('F' . $row, '0 Jam 0 Menit');
                } else {
                    $worksheet->setCellValue('E' . $row, $presensi->jam_keluar);

                    // Calculate total working hours
                    $jam_tanggal_masuk = date('Y-m-d H:i:s', strtotime($presensi->tanggal_masuk . ' ' . $presensi->jam_masuk));
                    $jam_tanggal_keluar = date('Y-m-d H:i:s', strtotime($presensi->tanggal_keluar . ' ' . $presensi->jam_keluar));

                    $timestamp_masuk = strtotime($jam_tanggal_masuk);
                    $timestamp_keluar = strtotime($jam_tanggal_keluar);

                    $selisih = $timestamp_keluar - $timestamp_masuk;
                    $total_jam_kerja = floor($selisih / 3600);
                    $selisih_menit_kerja = floor(($selisih % 3600) / 60);

                    $total_jam_kerja_format = sprintf("%d Jam %d Menit", $total_jam_kerja, $selisih_menit_kerja);
                    $worksheet->setCellValue('F' . $row, $total_jam_kerja_format);
                }

                // Calculate lateness with 45-minute tolerance
                $jam_masuk = date('H:i:s', strtotime($presensi->jam_masuk));
                $timestamp_jam_masuk_real = strtotime($jam_masuk);
                $timestamp_jam_masuk_kantor = strtotime($jam_masuk_kantor);

                $terlambat_detik = $timestamp_jam_masuk_real - $timestamp_jam_masuk_kantor;
                $toleransi_detik = 45 * 60; // 45 minutes tolerance

                if ($terlambat_detik <= $toleransi_detik) {
                    $worksheet->setCellValue('G' . $row, 'Hadir');
                    $worksheet->setCellValue('H' . $row, 'On Time');
                } else {
                    // Count late days
                    $total_hari_terlambat++;

                    $worksheet->setCellValue('G' . $row, 'Terlambat');

                    $terlambat_setelah_toleransi = $terlambat_detik - $toleransi_detik;
                    $total_jam_keterlambatan = floor($terlambat_setelah_toleransi / 3600);
                    $selisih_menit_keterlambatan = floor(($terlambat_setelah_toleransi % 3600) / 60);
                    $selisih_detik_keterlambatan = $terlambat_setelah_toleransi % 60;

                    if ($total_jam_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Jam %d Menit %d Detik", $total_jam_keterlambatan, $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else if ($selisih_menit_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Menit %d Detik", $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else {
                        $total_jam_keterlambatan_format = sprintf("%d Detik", $selisih_detik_keterlambatan);
                    }
                    $worksheet->setCellValue('H' . $row, $total_jam_keterlambatan_format);
                }

                $row++;
                $nomor++;
            }
        } else {
            $worksheet->setCellValue('A' . $row, 'Tidak ada data presensi untuk periode ini');
            $worksheet->mergeCells('A' . $row . ':H' . $row);
            $row++;
        }

        // Add borders to table
        $tableRange = 'A13:H' . ($row - 1);
        $worksheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Add summary section without table format
        $summaryRow = $row + 2;

        // Summary header
        $worksheet->setCellValue('A' . $summaryRow, 'RINGKASAN KEHADIRAN');
        $worksheet->getStyle('A' . $summaryRow)->getFont()->setBold(true)->setSize(12);

        $summaryRow += 2;

        // Total days present
        $worksheet->setCellValue('A' . $summaryRow, 'Total Hari Masuk');
        $worksheet->setCellValue('C' . $summaryRow, ': ' . $total_hari_masuk . ' Hari');
        $worksheet->getStyle('A' . $summaryRow)->getFont()->setBold(true);

        $summaryRow++;

        // Total late days
        $worksheet->setCellValue('A' . $summaryRow, 'Total Hari Terlambat');
        $worksheet->setCellValue('C' . $summaryRow, ': ' . $total_hari_terlambat . ' Hari');
        $worksheet->getStyle('A' . $summaryRow)->getFont()->setBold(true);

        // Set filename
        $bulan_nama = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $filename = 'Rekap_Presensi_' . $data_pegawai->nama . '_' . $bulan_nama[$bulan] . '_' . $tahun . '.xlsx';

        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function laporanHarian()
    {
        $currentPage = $this->request->getVar('page_harian') ? $this->request->getVar('page_harian') : 1;

        $user_profile = $this->usersModel->getUserInfo(user_id());

        // Get all users for the dropdown
        $users_list = $this->presensiModel->getAllUsersForFilter();

        $tanggal_dari = $this->request->getGet('tanggal_dari');
        $tanggal_sampai = $this->request->getGet('tanggal_sampai');
        $id_user = $this->request->getGet('id_user');

        if (!empty($tanggal_dari) || !empty($tanggal_sampai) || !empty($id_user)) {
            if ($tanggal_dari === '') {
                $tanggal_dari = date('Y-m-d');
            }
            if ($tanggal_sampai === '') {
                $tanggal_sampai = date('Y-m-d');
            }
            $data_presensi_pegawai = $this->presensiModel->getDataPresensiHarian($tanggal_dari, $tanggal_sampai, $id_user);
        } else {
            $data_presensi_pegawai = $this->presensiModel->getDataPresensiHarian();
        }

        if (empty($tanggal_dari) || empty($tanggal_sampai)) {
            $data_tanggal = date('d F Y');
        } else {
            if ($tanggal_sampai < $tanggal_dari) {
                $tanggal_sampai = $tanggal_dari;
            }
            $data_tanggal = date('d F Y', strtotime($tanggal_dari)) . ' - ' . date('d F Y', strtotime($tanggal_sampai));
        }

        if (empty($tanggal_dari)) {
            $tanggal_dari = date('Y-m-d');
        }

        if (empty($tanggal_sampai)) {
            $tanggal_sampai = date('Y-m-d');
        }

        $data_presensi = $data_presensi_pegawai['laporan-harian'];
        $pager = $data_presensi_pegawai['links'];
        $total = $data_presensi_pegawai['total'];
        $perPage = $data_presensi_pegawai['perPage'];

        $data = [
            'title' => 'Laporan Absensi Harian',
            'user_profile' => $user_profile,
            'data_tanggal' => $data_tanggal,
            'data_presensi' => $data_presensi,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'tanggal_dari' => $tanggal_dari,
            'tanggal_sampai' => $tanggal_sampai,
            'id_user' => $id_user,
            'users_list' => $users_list,
        ];

        return view('presensi/laporan_presensi_harian', $data);
    }

    public function laporanHarianExcel()
    {
        $tanggal_awal = $this->request->getPOST('tanggal_awal');
        $tanggal_akhir = $this->request->getPOST('tanggal_akhir');
        $id_user = $this->request->getPOST('id_user');

        if ($tanggal_awal === '') {
            $tanggal_awal = date('Y-m-d');
        }
        if ($tanggal_akhir === '') {
            $tanggal_akhir = date('Y-m-d');
        }

        $data_presensi = $this->presensiModel->getDataPresensiHarian($tanggal_awal, $tanggal_akhir, $id_user, true)['laporan-harian'];

        // Get employee info if id_user is set
        $employee_info = null;
        if (!empty($id_user)) {
            $builder = $this->db->table('users');
            $builder->select('users.id, pegawai.nip, pegawai.nama');
            $builder->join('pegawai', 'pegawai.id = users.id_pegawai');
            $builder->where('users.id', $id_user);
            $employee_info = $builder->get()->getRow();
        }

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Add company logo
        $logoPath = FCPATH . 'assets/img/company/logo1.png';
        if (file_exists($logoPath)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(15);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($worksheet);
        }

        // Company Header (Kop Surat) - centered layout
        $worksheet->setCellValue('A1', 'APLIKANUSA LINTASARTA');
        $worksheet->setCellValue('A2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $worksheet->setCellValue('A3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $worksheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A2:A3')->getFont()->setSize(10);
        $worksheet->getStyle('A2:A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $worksheet->mergeCells('A1:J1');
        $worksheet->mergeCells('A2:J2');
        $worksheet->mergeCells('A3:J3');

        // Set row height
        $worksheet->getRowDimension('1')->setRowHeight(25);
        $worksheet->getRowDimension('2')->setRowHeight(18);
        $worksheet->getRowDimension('3')->setRowHeight(18);

        // Add separator line
        $worksheet->getStyle('A4:J4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
        $worksheet->getRowDimension('4')->setRowHeight(10);

        // Report title
        $worksheet->setCellValue('A5', 'Laporan Absensi Harian');
        $worksheet->getStyle('A5')->getFont()->setBold(true)->setSize(12);
        $worksheet->getStyle('A5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells('A5:J5');
        $worksheet->getRowDimension('5')->setRowHeight(20);

        // Report details
        $worksheet->setCellValue('A7', 'Tanggal Awal');
        $worksheet->setCellValue('A8', 'Tanggal Akhir');
        $worksheet->setCellValue('C7', date('d F Y', strtotime($tanggal_awal)));
        $worksheet->setCellValue('C8', date('d F Y', strtotime($tanggal_akhir)));

        // Add NIP and employee name if filter_user is set
        if ($employee_info) {
            $worksheet->setCellValue('A9', 'NIK');
            $worksheet->setCellValue('A10', 'Nama Karyawan');
            $worksheet->setCellValue('C9', $employee_info->nip);
            $worksheet->setCellValue('C10', $employee_info->nama);
            $worksheet->mergeCells('A9:B9');
            $worksheet->mergeCells('A10:B10');
        }

        // Adjust the starting row for the table header based on whether employee info is displayed
        $table_start_row = $employee_info ? 12 : 10;

        // Table headers
        $worksheet->setCellValue('A' . $table_start_row, 'No');
        $worksheet->setCellValue('B' . $table_start_row, 'NIK');
        $worksheet->setCellValue('C' . $table_start_row, 'NAMA KARYAWAN');
        $worksheet->setCellValue('D' . $table_start_row, 'TANGGAL MASUK');
        $worksheet->setCellValue('E' . $table_start_row, 'LOKASI ABSENSI');
        $worksheet->setCellValue('F' . $table_start_row, 'STATUS ABSENSI');
        $worksheet->setCellValue('G' . $table_start_row, 'JAM MASUK');
        $worksheet->setCellValue('H' . $table_start_row, 'JAM PULANG');
        $worksheet->setCellValue('I' . $table_start_row, 'TOTAL JAM KERJA');
        $worksheet->setCellValue('J' . $table_start_row, 'TOTAL KETERLAMBATAN');

        $worksheet->mergeCells('A7:B7');
        $worksheet->mergeCells('A8:B8');

        $data_start_row = $table_start_row + 1;
        $nomor = 1;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        if (!empty($data_presensi)) {
            foreach ($data_presensi as $data) {
                // TOTAL JAM KERJA
                if (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00' && !empty($data->tanggal_keluar) && $data->tanggal_keluar !== '0000-00-00') {
                    $jam_tanggal_masuk = date('Y-m-d H:i:s', strtotime($data->tanggal_masuk . ' ' . $data->jam_masuk));
                    $jam_tanggal_keluar = date('Y-m-d H:i:s', strtotime($data->tanggal_keluar . ' ' . $data->jam_keluar));

                    $timestamp_masuk = strtotime($jam_tanggal_masuk);
                    $timestamp_keluar = strtotime($jam_tanggal_keluar);

                    // Selisih dalam format time
                    $selisih = $timestamp_keluar - $timestamp_masuk;

                    // Selisih dalam format jam
                    $total_jam_kerja = floor($selisih / 3600);

                    // Selisih dalam format menit
                    $selisih_menit_kerja = floor(($selisih % 3600) / 60);

                    // Format string
                    $total_jam_kerja_format = sprintf("%d Jam %d Menit", $total_jam_kerja, $selisih_menit_kerja);
                } else {
                    $total_jam_kerja_format = '0 Jam 0 Menit';
                    $total_jam_kerja = 0; // Untuk digunakan dalam pengecekan status
                }

                // TOTAL KETERLAMBATAN (dengan toleransi 45 menit)
                $jam_masuk = date('H:i:s', strtotime($data->jam_masuk));
                $jam_masuk_kantor = $data->jam_masuk_kantor ?? '08:30:00';

                $timestamp_jam_masuk_real = strtotime($jam_masuk);
                $timestamp_jam_masuk_kantor = strtotime($jam_masuk_kantor);

                $terlambat_detik = $timestamp_jam_masuk_real - $timestamp_jam_masuk_kantor;

                // Toleransi 45 menit = 2700 detik
                $toleransi_detik = 45 * 60;

                // Syarat minimal jam kerja untuk status "Hadir" (misalnya, 8 jam)
                $minimal_jam_kerja = 8;

                if ($terlambat_detik <= $toleransi_detik) {
                    $total_jam_keterlambatan_format = 'On Time';
                    $status_absensi = 'Hadir';
                } else {
                    // Kurangi toleransi dari total keterlambatan
                    $terlambat_setelah_toleransi = $terlambat_detik - $toleransi_detik;
                    $total_jam_keterlambatan = floor($terlambat_setelah_toleransi / 3600);
                    $selisih_menit_keterlambatan = floor(($terlambat_setelah_toleransi % 3600) / 60);
                    $selisih_detik_keterlambatan = $terlambat_setelah_toleransi % 60;

                    if ($total_jam_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Jam %d Menit %d Detik", $total_jam_keterlambatan, $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else if ($selisih_menit_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Menit %d Detik", $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else {
                        $total_jam_keterlambatan_format = sprintf("%d Detik", $selisih_detik_keterlambatan);
                    }

                    // Jika total jam kerja memenuhi syarat, ubah status menjadi "Hadir"
                    $status_absensi = ($total_jam_kerja >= $minimal_jam_kerja) ? 'Hadir' : 'Terlambat';
                }

                // Get lokasi absensi
                $lokasi_absensi = isset($data->lokasi_presensi) ? $data->lokasi_presensi : 'N/A';

                $worksheet->setCellValue('A' . $data_start_row, $nomor++);
                $worksheet->setCellValue('B' . $data_start_row, $data->nip ?? '-');
                $worksheet->setCellValue('C' . $data_start_row, $data->nama ?? '-');
                $worksheet->setCellValue('D' . $data_start_row, !empty($data->tanggal_masuk) ? $data->tanggal_masuk : '-');
                $worksheet->setCellValue('E' . $data_start_row, $lokasi_absensi);
                $worksheet->setCellValue('F' . $data_start_row, $status_absensi);
                $worksheet->setCellValue('G' . $data_start_row, $data->jam_masuk ?? '-');
                $worksheet->setCellValue('H' . $data_start_row, (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00') ? $data->jam_keluar : '-');
                $worksheet->setCellValue('I' . $data_start_row, $total_jam_kerja_format);
                $worksheet->setCellValue('J' . $data_start_row, $total_jam_keterlambatan_format);

                $worksheet->getStyle('A' . $data_start_row . ':J' . $data_start_row)->applyFromArray($styleArray);

                $data_start_row++;
            }
        } else {
            $worksheet->setCellValue('A' . $data_start_row, 'Tidak Ada Data');
            $worksheet->mergeCells('A' . $data_start_row . ':J' . $data_start_row);
            $worksheet->getStyle('A' . $data_start_row . ':J' . $data_start_row)->applyFromArray($styleArray);
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        foreach ($columns as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Apply styles to all header rows
        $worksheet->getStyle('A7:C8')->applyFromArray($styleArray);
        if ($employee_info) {
            $worksheet->getStyle('A9:C10')->applyFromArray($styleArray);
        }

        $worksheet->getStyle('A7:A' . $table_start_row)->getFont()->setBold(true);
        $worksheet->getStyle('A' . $table_start_row . ':J' . $table_start_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A' . $table_start_row . ':J' . $table_start_row)->getFont()->setBold(true);
        $worksheet->getStyle('C7:C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

        // File naming
        $filename = "CorpIT-Atten_Laporan Absensi Harian_" . date('Y-m-d', strtotime($tanggal_awal)) . "_" . date('Y-m-d', strtotime($tanggal_akhir));
        if ($employee_info) {
            $filename .= "_" . str_replace(' ', '_', $employee_info->nama);
        }
        $filename .= ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit();
    }

    public function laporanBulanan()
    {
        $currentPage = $this->request->getVar('page_bulanan') ? $this->request->getVar('page_bulanan') : 1;

        $user_profile = $this->usersModel->getUserInfo(user_id());

        // Get all users for filter dropdown
        $users_list = $this->presensiModel->getAllUsersForFilter();

        $filter_bulan = $this->request->getGet('filter_bulan');
        $filter_tahun = $this->request->getGet('filter_tahun');
        $filter_user = $this->request->getGet('filter_user');

        if (!empty($filter_bulan) || !empty($filter_tahun) || !empty($filter_user)) {
            if ($filter_tahun === '') {
                $filter_tahun = date('Y');
            }
            if ($filter_bulan === '') {
                $filter_bulan = date('m');
            }
            $data_presensi_pegawai = $this->presensiModel->getDataPresensiBulanan($filter_bulan, $filter_tahun, $filter_user);
        } else {
            $data_presensi_pegawai = $this->presensiModel->getDataPresensiBulanan();
        }

        if (empty($filter_bulan) || empty($filter_tahun)) {
            $data_bulan = date('Y-m');
        } else {
            $data_bulan = $filter_tahun . '-' . $filter_bulan;
        }

        if (empty($filter_bulan)) {
            $filter_bulan = date('m');
        }

        if (empty($filter_tahun)) {
            $filter_tahun = date('Y');
        }

        $data_presensi = $data_presensi_pegawai['laporan-bulanan'];
        $pager = $data_presensi_pegawai['links'];
        $total = $data_presensi_pegawai['total'];
        $perPage = $data_presensi_pegawai['perPage'];

        if ($this->presensiModel->getMinYear()) {
            $tahun_mulai = $this->presensiModel->getMinYear();
        } else {
            $tahun_mulai = date('Y');
        }

        $data = [
            'title' => 'Laporan Absensi Bulanan',
            'user_profile' => $user_profile,
            'tahun_mulai' => $tahun_mulai,
            'data_bulan' => $data_bulan,
            'data_presensi' => $data_presensi,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'filter_bulan' => $filter_bulan,
            'filter_tahun' => $filter_tahun,
            'filter_user' => $filter_user,
            'users_list' => $users_list,
        ];

        return view('presensi/laporan_presensi_bulanan', $data);
    }

    public function laporanBulananExcel()
    {
        $filter_bulan = $this->request->getPOST('filter_bulan');
        $filter_tahun = $this->request->getPOST('filter_tahun');
        $filter_user = $this->request->getPOST('filter_user');

        if ($filter_tahun === '') {
            $filter_tahun = date('Y');
        }
        if ($filter_bulan === '') {
            $filter_bulan = date('m');
        }

        $data_presensi = $this->presensiModel->getDataPresensiBulanan($filter_bulan, $filter_tahun, $filter_user, true)['laporan-bulanan'];

        // Get employee info if filter_user is set
        $employee_info = null;
        if (!empty($filter_user)) {
            $builder = $this->db->table('users');
            $builder->select('users.id, pegawai.nip, pegawai.nama');
            $builder->join('pegawai', 'pegawai.id = users.id_pegawai');
            $builder->where('users.id', $filter_user);
            $employee_info = $builder->get()->getRow();
        }

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Add company logo
        $logoPath = FCPATH . 'assets/img/company/logo1.png';
        if (file_exists($logoPath)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50); // Set logo height to 50 pixels
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(15);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($worksheet);
        }

        // Company Header (Kop Surat) - centered layout
        $worksheet->setCellValue('A1', 'APLIKANUSA LINTASARTA');
        $worksheet->setCellValue('A2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $worksheet->setCellValue('A3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $worksheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A2:A3')->getFont()->setSize(10);
        $worksheet->getStyle('A2:A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $worksheet->mergeCells('A1:J1'); // Updated to J to accommodate new columns
        $worksheet->mergeCells('A2:J2');
        $worksheet->mergeCells('A3:J3');

        // Set row height
        $worksheet->getRowDimension('1')->setRowHeight(25);
        $worksheet->getRowDimension('2')->setRowHeight(18);
        $worksheet->getRowDimension('3')->setRowHeight(18);

        // Add separator line
        $worksheet->getStyle('A4:J4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
        $worksheet->getRowDimension('4')->setRowHeight(10);

        // Report title
        $worksheet->setCellValue('A5', 'Laporan Absensi Bulanan');
        $worksheet->getStyle('A5')->getFont()->setBold(true)->setSize(12);
        $worksheet->getStyle('A5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->mergeCells('A5:J5'); // Updated to J
        $worksheet->getRowDimension('5')->setRowHeight(20);

        // Report details
        $worksheet->setCellValue('A7', 'Bulan');
        $worksheet->setCellValue('A8', 'Tahun');

        // Add NIP and employee name if filter_user is set
        if ($employee_info) {
            $worksheet->setCellValue('A9', 'NIK');
            $worksheet->setCellValue('A10', 'Nama Karyawan');
            $worksheet->setCellValue('C9', $employee_info->nip);
            $worksheet->setCellValue('C10', $employee_info->nama);
            $worksheet->mergeCells('A9:B9');
            $worksheet->mergeCells('A10:B10');
        }

        $worksheet->setCellValue('C7', date('F', strtotime($filter_bulan)));
        $worksheet->setCellValue('C8', $filter_tahun);

        // Adjust the starting row for the table header based on whether employee info is displayed
        $table_start_row = $employee_info ? 12 : 10;

        // Updated table headers with new columns
        $worksheet->setCellValue('A' . $table_start_row, 'No');
        $worksheet->setCellValue('B' . $table_start_row, 'NIK');
        $worksheet->setCellValue('C' . $table_start_row, 'NAMA KARYAWAN');
        $worksheet->setCellValue('D' . $table_start_row, 'TANGGAL MASUK');
        $worksheet->setCellValue('E' . $table_start_row, 'LOKASI ABSENSI');
        $worksheet->setCellValue('F' . $table_start_row, 'STATUS ABSENSI');
        $worksheet->setCellValue('G' . $table_start_row, 'JAM MASUK');
        $worksheet->setCellValue('H' . $table_start_row, 'JAM PULANG');
        $worksheet->setCellValue('I' . $table_start_row, 'TOTAL JAM KERJA');
        $worksheet->setCellValue('J' . $table_start_row, 'TOTAL JAM KETERLAMBATAN');

        $worksheet->mergeCells('A7:B7');
        $worksheet->mergeCells('A8:B8');

        $data_start_row = $table_start_row + 1;
        $nomor = 1;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        if (!empty($data_presensi)) {
            foreach ($data_presensi as $data) {
                // TOTAL JAM KERJA
                if (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00' && !empty($data->tanggal_keluar) && $data->tanggal_keluar !== '0000-00-00') {
                    $jam_tanggal_masuk = date('Y-m-d H:i:s', strtotime($data->tanggal_masuk . ' ' . $data->jam_masuk));
                    $jam_tanggal_keluar = date('Y-m-d H:i:s', strtotime($data->tanggal_keluar . ' ' . $data->jam_keluar));

                    $timestamp_masuk = strtotime($jam_tanggal_masuk);
                    $timestamp_keluar = strtotime($jam_tanggal_keluar);

                    // Selisih dalam format time
                    $selisih = $timestamp_keluar - $timestamp_masuk;

                    // Selisih dalam format jam
                    $total_jam_kerja = floor($selisih / 3600);

                    // Selisih dalam format menit
                    $selisih_menit_kerja = floor(($selisih % 3600) / 60);

                    // Format string
                    $total_jam_kerja_format = sprintf("%d Jam %d Menit", $total_jam_kerja, $selisih_menit_kerja);
                } else {
                    $total_jam_kerja_format = '0 Jam 0 Menit';
                    $total_jam_kerja = 0; // Untuk digunakan dalam pengecekan status
                }

                // TOTAL KETERLAMBATAN (dengan toleransi 45 menit)
                $jam_masuk = date('H:i:s', strtotime($data->jam_masuk));
                $jam_masuk_kantor = $data->jam_masuk_kantor ?? '08:30:00';

                $timestamp_jam_masuk_real = strtotime($jam_masuk);
                $timestamp_jam_masuk_kantor = strtotime($jam_masuk_kantor);

                $terlambat_detik = $timestamp_jam_masuk_real - $timestamp_jam_masuk_kantor;

                // Toleransi 45 menit = 2700 detik
                $toleransi_detik = 45 * 60;

                // Syarat minimal jam kerja untuk status "Hadir" (misalnya, 8 jam)
                $minimal_jam_kerja = 8;

                if ($terlambat_detik <= $toleransi_detik) {
                    $total_jam_keterlambatan_format = 'On Time';
                    $status_absensi = 'Hadir';
                } else {
                    // Kurangi toleransi dari total keterlambatan
                    $terlambat_setelah_toleransi = $terlambat_detik - $toleransi_detik;
                    $total_jam_keterlambatan = floor($terlambat_setelah_toleransi / 3600);
                    $selisih_menit_keterlambatan = floor(($terlambat_setelah_toleransi % 3600) / 60);
                    $selisih_detik_keterlambatan = $terlambat_setelah_toleransi % 60;

                    if ($total_jam_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Jam %d Menit %d Detik", $total_jam_keterlambatan, $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else if ($selisih_menit_keterlambatan > 0) {
                        $total_jam_keterlambatan_format = sprintf("%d Menit %d Detik", $selisih_menit_keterlambatan, $selisih_detik_keterlambatan);
                    } else {
                        $total_jam_keterlambatan_format = sprintf("%d Detik", $selisih_detik_keterlambatan);
                    }

                    // Jika total jam kerja memenuhi syarat, ubah status menjadi "Hadir"
                    $status_absensi = ($total_jam_kerja >= $minimal_jam_kerja) ? 'Hadir' : 'Terlambat';
                }

                // Get lokasi absensi (assuming it's in the data, otherwise set default)
                $lokasi_absensi = isset($data->lokasi_presensi) ? $data->lokasi_presensi : 'N/A';

                $worksheet->setCellValue('A' . $data_start_row, $nomor++);
                $worksheet->setCellValue('B' . $data_start_row, $data->nip ?? '-');
                $worksheet->setCellValue('C' . $data_start_row, $data->nama ?? '-');
                $worksheet->setCellValue('D' . $data_start_row, !empty($data->tanggal_masuk) ? $data->tanggal_masuk : '-');
                $worksheet->setCellValue('E' . $data_start_row, $lokasi_absensi);
                $worksheet->setCellValue('F' . $data_start_row, $status_absensi);
                $worksheet->setCellValue('G' . $data_start_row, $data->jam_masuk ?? '-');
                $worksheet->setCellValue('H' . $data_start_row, (!empty($data->jam_keluar) && $data->jam_keluar !== '00:00:00') ? $data->jam_keluar : '-');
                $worksheet->setCellValue('I' . $data_start_row, $total_jam_kerja_format);
                $worksheet->setCellValue('J' . $data_start_row, $total_jam_keterlambatan_format);

                $worksheet->getStyle('A' . $data_start_row . ':J' . $data_start_row)->applyFromArray($styleArray);

                $data_start_row++;
            }
        } else {
            $worksheet->setCellValue('A' . $data_start_row, 'Tidak Ada Data');
            $worksheet->mergeCells('A' . $data_start_row . ':J' . $data_start_row);
            $worksheet->getStyle('A' . $data_start_row . ':J' . $data_start_row)->applyFromArray($styleArray);
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        foreach ($columns as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Apply styles to all header rows
        $worksheet->getStyle('A7:C8')->applyFromArray($styleArray);
        if ($employee_info) {
            $worksheet->getStyle('A9:C10')->applyFromArray($styleArray);
        }

        $worksheet->getStyle('A7:A' . $table_start_row)->getFont()->setBold(true);
        $worksheet->getStyle('A' . $table_start_row . ':J' . $table_start_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A' . $table_start_row . ':J' . $table_start_row)->getFont()->setBold(true);
        $worksheet->getStyle('C7:C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

        $dateTime = DateTime::createFromFormat('!n', $filter_bulan);
        $nama_bulan = $dateTime->format('F');

        // Add employee name to filename if filter is applied
        $filename = "CorpIT-Atten_Laporan Absensi Bulanan_" . $nama_bulan . "_" . $filter_tahun;
        if ($employee_info) {
            $filename .= "_" . str_replace(' ', '_', $employee_info->nama);
        }
        $filename .= ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
