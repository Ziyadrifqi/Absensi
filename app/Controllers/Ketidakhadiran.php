<?php

namespace App\Controllers;

use DateTime;
use App\Models\UsersModel;
use App\Models\KetidakhadiranModel;
use App\Models\PresensiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Ketidakhadiran extends BaseController
{
    protected $usersModel;
    protected $ketidakhadiranModel;
    protected $presensiModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->ketidakhadiranModel = new KetidakhadiranModel();
        $this->presensiModel = new PresensiModel();
    }

    public function index(): string
    {
        $this->ketidakhadiranModel->checkAndUpdateStatus();
        $currentPage = $this->request->getVar('page') ? $this->request->getVar('page') : 1;

        $user_profile = $this->usersModel->getUserInfo(user_id());
        $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai);

        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'bulan' => $this->request->getGet('bulan'),
            'tahun' => $this->request->getGet('tahun'),
            'status' => $this->request->getGet('status'),
            'tipe' => $this->request->getGet('tipe'),
        ];

        if (!empty($filter)) {
            $filter['bulan'] === '' ? date('m') : $filter['bulan'];
            $filter['tahun'] === '' ? date('Y') : $filter['tahun'];
            $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter);
        }

        if (empty($filter['bulan']) || empty($filter['tahun'])) {
            $data_bulan = date('Y-m');
        } else {
            $data_bulan = $filter['tahun'] . '-' . $filter['bulan'];
        }

        if (empty($filter['bulan'])) {
            $filter['bulan'] = date('m');
        }

        if (empty($filter['tahun'])) {
            $filter['tahun'] = date('Y');
        }

        $filtered = false;
        if (($filter['tahun'] !== date('Y') || $filter['bulan'] !== date('m')) || ($filter['status'] !== null && $filter['status'] !== '') || ($filter['tipe'] !== null && $filter['tipe'] !== '')) {
            $filtered = true;
        }

        $data_ketidakhadiran = $data_ketidakhadiran_pegawai['ketidakhadiran'];
        $pager = $data_ketidakhadiran_pegawai['links'];
        $total = $data_ketidakhadiran_pegawai['total'];
        $perPage = $data_ketidakhadiran_pegawai['perPage'];

        if ($this->ketidakhadiranModel->getMinYear()) {
            $tahun_mulai = $this->ketidakhadiranModel->getMinYear();
        } else {
            $tahun_mulai = date('Y');
        }

        $data = [
            'title' => 'Ketidakhadiran',
            'user_profile' => $user_profile,
            'data_ketidakhadiran' => $data_ketidakhadiran,
            'data_bulan' => $data_bulan,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'tahun_mulai' => $tahun_mulai,
            'filter' => $filter,
            'isFiltered' => $filtered,
        ];

        return view('ketidakhadiran/index', $data);
    }

    public function pencarianKetidakhadiranPegawai()
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $currentPage = $this->request->getVar('page') ? $this->request->getVar('page') : 1;
        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'bulan' => $this->request->getGet('bulan'),
            'tahun' => $this->request->getGet('tahun'),
            'status' => $this->request->getGet('status'),
            'tipe' => $this->request->getGet('tipe'),
        ];

        if (empty($filter['keyword'])) {
            $filter['keyword'] = '';
        }

        if (empty($filter['bulan']) || empty($filter['tahun'])) {
            $data_bulan = date('Y-m');
        } else {
            $data_bulan = $filter['tahun'] . '-' . $filter['bulan'];
        }

        $data = [
            'data_ketidakhadiran' => $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter)['ketidakhadiran'],
            'currentPage' => $currentPage,
            'pager' => $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter)['links'],
            'total' => $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter)['total'],
            'perPage' => $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter)['perPage'],
            'data_bulan' => $data_bulan,

        ];

        return view('ketidakhadiran/hasil-pencarian-data-pegawai', $data);
    }

    // Function untuk menambahkan kop surat ke worksheet
    private function addCompanyHeader($worksheet, $mergeRange = 'A1:G1')
    {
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

        // Merge cells for company header - dinamis berdasarkan jumlah kolom
        $lastColumn = substr($mergeRange, -2, 1); // Extract last column letter
        $worksheet->mergeCells('A1:' . $lastColumn . '1');
        $worksheet->mergeCells('A2:' . $lastColumn . '2');
        $worksheet->mergeCells('A3:' . $lastColumn . '3');

        // Set row height
        $worksheet->getRowDimension('1')->setRowHeight(25);
        $worksheet->getRowDimension('2')->setRowHeight(18);
        $worksheet->getRowDimension('3')->setRowHeight(18);

        // Add line separator
        $worksheet->getStyle('A4:' . $lastColumn . '4')->getBorders()->getBottom()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
        $worksheet->getRowDimension('4')->setRowHeight(5);

        return 5; // Return starting row for content after header
    }

    // ==============================================================
    // IMPLEMENTASI UNTUK dataKetidakhadiranExcel()
    // ==============================================================

    public function dataKetidakhadiranExcel()
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $filter = [
            'keyword' => $this->request->getPost('keyword'),
            'bulan' => $this->request->getPost('bulan'),
            'tahun' => $this->request->getPost('tahun'),
            'status' => $this->request->getPost('status'),
            'tipe' => $this->request->getPost('tipe'),
        ];
        if ($filter['bulan'] === '') {
            $filter['bulan'] = date('m');
        }
        if ($filter['tahun'] === '') {
            $filter['tahun'] = date('Y');
        }
        $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran($user_profile->id_pegawai, $filter, true)['ketidakhadiran'];

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Add company header
        $content_start_row = $this->addCompanyHeader($worksheet, 'A1:G1');

        $bulan = DateTime::createFromFormat('Y-m-d', date('Y') . '-' . $filter['bulan'] . '-01');
        $nama_bulan = $bulan->format('F');

        if ($filter['tipe'] === '') {
            $filter['tipe'] = 'Semua Tipe';
        }

        if ($filter['status'] === '') {
            $filter['status'] = 'Semua Status';
        }

        // Report title
        $title_row = $content_start_row + 1;
        $worksheet->setCellValue('A' . $title_row, 'Data Ketidakhadiran');
        $worksheet->mergeCells('A' . $title_row . ':G' . $title_row);
        $worksheet->getStyle('A' . $title_row)->getFont()->setBold(true)->setSize(12);
        $worksheet->getStyle('A' . $title_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Employee info section
        $info_start_row = $title_row + 2;
        $worksheet->setCellValue('A' . $info_start_row, 'Nama');
        $worksheet->setCellValue('A' . ($info_start_row + 1), 'NIP');
        $worksheet->setCellValue('F' . $info_start_row, 'Bulan');
        $worksheet->setCellValue('F' . ($info_start_row + 1), 'Tahun');
        $worksheet->setCellValue('F' . ($info_start_row + 2), 'Filter Tipe');
        $worksheet->setCellValue('F' . ($info_start_row + 3), 'Filter Status');
        $worksheet->setCellValue('C' . $info_start_row, $user_profile->nama);
        $worksheet->setCellValue('C' . ($info_start_row + 1), $user_profile->nip);
        $worksheet->setCellValue('G' . $info_start_row, $nama_bulan);
        $worksheet->setCellValue('G' . ($info_start_row + 1), $filter['tahun']);
        $worksheet->setCellValue('G' . ($info_start_row + 2), $filter['tipe']);
        $worksheet->setCellValue('G' . ($info_start_row + 3), $filter['status']);

        // Table headers
        $header_row = $info_start_row + 5;
        $worksheet->setCellValue('A' . $header_row, 'No');
        $worksheet->setCellValue('B' . $header_row, 'TIPE');
        $worksheet->setCellValue('C' . $header_row, 'TANGGAL MULAI');
        $worksheet->setCellValue('D' . $header_row, 'TANGGAL BERAKHIR');
        $worksheet->setCellValue('E' . $header_row, 'TOTAL DURASI');
        $worksheet->setCellValue('F' . $header_row, 'Status Pengajuan');
        $worksheet->setCellValue('G' . $header_row, 'DESKRIPSI');

        $worksheet->mergeCells('A' . $info_start_row . ':B' . $info_start_row);
        $worksheet->mergeCells('A' . ($info_start_row + 1) . ':B' . ($info_start_row + 1));

        $data_start_row = $header_row + 1;
        $nomor = 1;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        if (!empty($data_ketidakhadiran_pegawai)) {
            foreach ($data_ketidakhadiran_pegawai as $data) {
                $tanggal_mulai = new DateTime($data->tanggal_mulai);
                $tanggal_berakhir = new DateTime($data->tanggal_berakhir);

                $selisih = $tanggal_mulai->diff($tanggal_berakhir);
                $total_durasi = $selisih->days + 1;

                // Format string
                $total_durasi_format = sprintf("%d Hari", $total_durasi);

                $worksheet->setCellValue('A' . $data_start_row, $nomor++);
                $worksheet->setCellValue('B' . $data_start_row, $data->tipe_ketidakhadiran);
                $worksheet->setCellValue('C' . $data_start_row, $data->tanggal_mulai);
                $worksheet->setCellValue('D' . $data_start_row, $data->tanggal_berakhir);
                $worksheet->setCellValue('E' . $data_start_row, $total_durasi_format);
                $worksheet->setCellValue('F' . $data_start_row, $data->status_pengajuan);
                $worksheet->setCellValue('G' . $data_start_row, $data->deskripsi);

                $worksheet->getStyle('A' . $data_start_row . ':G' . $data_start_row)->applyFromArray($styleArray);
                $worksheet->getStyle('A' . $data_start_row . ':G' . $data_start_row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                $worksheet->getStyle('G' . $data_start_row)->getAlignment()->setWrapText(true);
                $data_start_row++;
            }
        } else {
            $worksheet->setCellValue('A' . $data_start_row, 'Tidak Ada Data');
            $worksheet->mergeCells('A' . $data_start_row . ':G' . $data_start_row);
            $worksheet->getStyle('A' . $data_start_row . ':G' . $data_start_row)->applyFromArray($styleArray);
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];
        foreach ($columns as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Apply styles
        $worksheet->getStyle('A' . $info_start_row . ':C' . ($info_start_row + 1))->applyFromArray($styleArray);
        $worksheet->getStyle('F' . $info_start_row . ':G' . ($info_start_row + 3))->applyFromArray($styleArray);
        $worksheet->getStyle('A' . $info_start_row . ':A' . ($info_start_row + 1))->getFont()->setBold(true);
        $worksheet->getStyle('F' . $info_start_row . ':F' . ($info_start_row + 3))->getFont()->setBold(true);
        $worksheet->getStyle('A' . $header_row . ':G' . $header_row)->getFont()->setBold(true);
        $worksheet->getStyle('A' . $header_row . ':G' . $header_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A' . $info_start_row . ':G' . ($info_start_row + 3))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        $worksheet->getColumnDimension('G')->setWidth(250, 'px');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="CorpIT-Atten_Data Ketidakhadiran_' . $user_profile->username . '_' . $nama_bulan . '_' . $filter['tahun'] . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function add(): string
    {
        // Untuk User Profile
        $user_profile = $this->usersModel->getUserInfo(user_id());

        $data = [
            'title' => 'Form Pengajuan Ketidakhadiran',
            'user_profile' => $user_profile,
        ];

        return view('ketidakhadiran/form-pengajuan', $data);
    }

    public function store()
    {
        // cek validasi
        $rules = [
            'tipe_ketidakhadiran' => [
                'rules' => 'required|in_list[CUTI,IZIN,SAKIT]',
                'errors' => [
                    'required' => 'Tipe ketidakhadiran wajib diisi.',
                    'in_list' => 'Pilih tipe ketidakhadiran yang tersedia.'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi ketidakhadiran wajib diisi.',
                ]
            ],
            'tanggal_mulai' => [
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required' => 'Tanggal mulai ketidakhadiran wajib diisi.',
                    'valid_date' => 'Tanggal harus dalam format YYYY-MM-DD.',
                ]
            ],
            'tanggal_berakhir' => [
                'rules' => 'required|valid_date[Y-m-d]|offLimitRule[3]',
                'errors' => [
                    'required' => 'Tanggal berakhir ketidakhadiran wajib diisi.',
                    'valid_date' => 'Tanggal harus dalam format YYYY-MM-DD.',
                    'offLimitRule' => 'Durasi ketidakhadiran maksimal 3 bulan.'
                ]
            ],
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,2048]|mime_in[file,application/pdf]',
                'errors' => [
                    'uploaded' => 'File PDF Surat Keterangan wajib diupload.',
                    'max_size' => 'File PDF harus berukuran kurang dari 2 MB',
                    'mime_in' => 'File harus berekstensi PDF',
                ]
            ]
        ];

        // Tambahkan validasi conditional berdasarkan tipe ketidakhadiran
        $tipe_ketidakhadiran = $this->request->getPost('tipe_ketidakhadiran');

        if ($tipe_ketidakhadiran === 'IZIN') {
            // Hanya IZIN yang tidak boleh untuk tanggal kemarin
            $rules['tanggal_mulai']['rules'] .= '|daysAfter[0]';
            $rules['tanggal_mulai']['errors']['daysAfter'] = 'Pengajuan izin tidak dapat untuk tanggal kemarin atau sebelumnya.';
        } elseif ($tipe_ketidakhadiran === 'CUTI') {
            // CUTI butuh beberapa hari sebelumnya untuk approval
            $rules['tanggal_mulai']['rules'] .= '|daysAfter[3]';
            $rules['tanggal_mulai']['errors']['daysAfter'] = 'Pengajuan cuti harus diajukan minimal 3 hari sebelumnya.';
        }
        // Untuk SAKIT: TIDAK ADA pembatasan tanggal sama sekali (bisa diajukan kapan saja)

        if (!$this->validate($rules)) {
            return redirect()->to('/pengajuan-ketidakhadiran')->withInput();
        }

        // Validasi lebih lanjut
        // Apakah pada tanggal mulai / berakhir pengguna sudah ada
        // Pengajuan Ketidakhadiran yang di-approve
        $tanggal_mulai = $this->request->getPost('tanggal_mulai');
        $tanggal_berakhir = $this->request->getPost('tanggal_berakhir');

        $isSubmit = $this->ketidakhadiranModel->getDataIzinHariIni(user_id(), $tanggal_mulai, $tanggal_berakhir);

        if ($isSubmit > 0) {
            $this->validator->setError("tanggal_mulai", "Ketidakhadiran Anda sudah dalam status Approved pada tanggal ini");
            $this->validator->setError("tanggal_berakhir", "Ketidakhadiran Anda sudah dalam status Approved pada tanggal ini");
            return redirect()->to('/pengajuan-ketidakhadiran')->withInput();
        }

        $file = $this->request->getFile('file');
        $nama_file = 'SuratKeterangan-' . user()->username . '-' . date('Y-m-d-His') . '.pdf';
        $file->move(FCPATH . 'assets/file/surat_keterangan_ketidakhadiran/', $nama_file);

        // MODIFIKASI: Menentukan status pengajuan berdasarkan tipe dan tanggal
        $status_pengajuan = $this->determineStatusPengajuan($tipe_ketidakhadiran, $tanggal_mulai);

        $this->ketidakhadiranModel->save([
            'id_pegawai' => $this->request->getVar('id_pegawai'),
            'tipe_ketidakhadiran' => $this->request->getVar('tipe_ketidakhadiran'),
            'tanggal_mulai' => $this->request->getVar('tanggal_mulai'),
            'tanggal_berakhir' => $this->request->getVar('tanggal_berakhir'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'file' => $nama_file,
            'status_pengajuan' => $status_pengajuan,
        ]);

        // Jika pengajuan sakit langsung approved (hari H), otomatis akan tercatat presensi keluar
        if ($tipe_ketidakhadiran == "SAKIT" && $status_pengajuan == "APPROVED") {
            // Ambil data presensi pegawai yang bersangkutan
            $presensi_db = $this->presensiModel->cekPresensiMasuk(user_id(), date('Y-m-d'));

            // Cek apakah sudah ada melakukan presensi masuk di hari pengajuan
            // Namun belum melakukan presensi keluar
            // Jika ada, catat presensi keluar
            if ($presensi_db != null) {
                $this->presensiModel->save([
                    'id' => $presensi_db->id,
                    'tanggal_keluar' => date('Y-m-d'),
                    'jam_keluar' => date('H:i:s'),
                    'foto_keluar' => "-",
                ]);
            }
        }

        // Set pesan flash berdasarkan status
        if ($status_pengajuan == "APPROVED") {
            session()->setFlashdata('berhasil', 'Pengajuan Ketidakhadiran berhasil dikirim dan langsung disetujui');
        } else {
            session()->setFlashdata('berhasil', 'Pengajuan Ketidakhadiran berhasil dikirim dan menunggu persetujuan atasan');
        }

        return redirect()->to(base_url('/ketidakhadiran'));
    }

    public function update()
    {
        // cek validasi
        $rules = [
            'tipe_ketidakhadiran' => [
                'rules' => 'required|in_list[CUTI,IZIN,SAKIT]',
                'errors' => [
                    'required' => 'Mohon pilih tipe ketidakhadiran.',
                    'in_list' => 'Mohon pilih tipe ketidakhadiran yang tersedia.'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi deskripsi untuk ketidakhadiran.',
                ]
            ],
            'tanggal_mulai' => [
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required' => 'Tanggal mulai ketidakhadiran wajib diisi.',
                    'valid_date' => 'Tanggal harus dalam format YYYY-MM-DD.',
                ]
            ],
            'tanggal_berakhir' => [
                'rules' => 'required|valid_date[Y-m-d]|offLimitRule[3]',
                'errors' => [
                    'required' => 'Tanggal berakhir ketidakhadiran wajib diisi.',
                    'valid_date' => 'Tanggal harus dalam format YYYY-MM-DD.',
                    'offLimitRule' => 'Durasi ketidakhadiran maksimal 3 bulan.'
                ]
            ],
            'file' => [
                'rules' => 'max_size[file,2048]|mime_in[file,application/pdf]',
                'errors' => [
                    'max_size' => 'Mohon upload file PDF berukuran kurang dari 2 MB',
                    'mime_in' => 'Mohon upload file berekstensi PDF',
                ]
            ]
        ];

        // Tambahkan validasi conditional berdasarkan tipe ketidakhadiran
        $tipe_ketidakhadiran = $this->request->getPost('tipe_ketidakhadiran');

        if ($tipe_ketidakhadiran === 'IZIN') {
            // Hanya IZIN yang tidak boleh untuk tanggal kemarin
            $rules['tanggal_mulai']['rules'] .= '|daysAfter[0]';
            $rules['tanggal_mulai']['errors']['daysAfter'] = 'Pengajuan izin tidak dapat untuk tanggal kemarin atau sebelumnya.';
        } elseif ($tipe_ketidakhadiran === 'CUTI') {
            // CUTI butuh beberapa hari sebelumnya untuk approval
            $rules['tanggal_mulai']['rules'] .= '|daysAfter[3]';
            $rules['tanggal_mulai']['errors']['daysAfter'] = 'Pengajuan cuti harus diajukan minimal 3 hari sebelumnya.';
        }
        // Untuk SAKIT: tidak ada pembatasan tanggal (fleksibel)

        $id = $this->request->getPost('id');

        if (!$this->validate($rules)) {
            return redirect()->to('/ketidakhadiran/edit/' . $id)->withInput();
        }

        // Validasi lebih lanjut
        // Apakah pada tanggal mulai / berakhir pengguna sudah ada
        // Pengajuan Ketidakhadiran yang di-approve
        $tanggal_mulai = $this->request->getPost('tanggal_mulai');
        $tanggal_berakhir = $this->request->getPost('tanggal_berakhir');

        $isSubmit = $this->ketidakhadiranModel->getDataIzinHariIni(user_id(), $tanggal_mulai, $tanggal_berakhir);

        if ($isSubmit > 0) {
            $this->validator->setError("tanggal_mulai", "Ketidakhadiran Anda sudah dalam status Approved pada tanggal ini");
            $this->validator->setError("tanggal_berakhir", "Ketidakhadiran Anda sudah dalam status Approved pada tanggal ini");
            return redirect()->to('/pengajuan-ketidakhadiran')->withInput();
        }

        $file = $this->request->getFile('file');

        if ($file->getError() == 4) {
            $nama_file = $this->request->getVar('file_old');
        } else {
            $nama_file = 'SuratKeterangan-' . user()->username . '-' . date('Y-m-d-His') . '.pdf';
            $file->move(FCPATH . 'assets/file/surat_keterangan_ketidakhadiran/', $nama_file);

            unlink('assets/file/surat_keterangan_ketidakhadiran/' . $this->request->getVar('file_old'));
        }

        // MODIFIKASI: Menentukan status pengajuan berdasarkan tipe dan tanggal
        $status_pengajuan = $this->determineStatusPengajuan($tipe_ketidakhadiran, $tanggal_mulai);

        $this->ketidakhadiranModel->save([
            'id' => $this->request->getVar('id'),
            'id_pegawai' => $this->request->getVar('id_pegawai'),
            'tipe_ketidakhadiran' => $this->request->getVar('tipe_ketidakhadiran'),
            'tanggal_mulai' => $this->request->getVar('tanggal_mulai'),
            'tanggal_berakhir' => $this->request->getVar('tanggal_berakhir'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'file' => $nama_file,
            'status_pengajuan' => $status_pengajuan,
        ]);

        // Jika pengajuan sakit langsung approved (hari H), otomatis akan tercatat presensi keluar
        if ($tipe_ketidakhadiran == "SAKIT" && $status_pengajuan == "APPROVED") {
            // Ambil data presensi pegawai yang bersangkutan
            $presensi_db = $this->presensiModel->cekPresensiMasuk(user_id(), date('Y-m-d'));

            // Cek apakah sudah ada melakukan presensi masuk di hari pengajuan
            // Namun belum melakukan presensi keluar
            // Jika ada, catat presensi keluar
            if ($presensi_db != null) {
                $this->presensiModel->save([
                    'id' => $presensi_db->id,
                    'tanggal_keluar' => date('Y-m-d'),
                    'jam_keluar' => date('H:i:s'),
                    'foto_keluar' => "-",
                ]);
            }
        }

        // Set pesan flash berdasarkan status
        if ($status_pengajuan == "APPROVED") {
            session()->setFlashdata('berhasil', 'Pengajuan Ketidakhadiran berhasil diedit dan langsung disetujui');
        } else {
            session()->setFlashdata('berhasil', 'Pengajuan Ketidakhadiran berhasil diedit dan menunggu persetujuan atasan');
        }

        return redirect()->to(base_url('/ketidakhadiran'));
    }

    public function edit($id)
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $data_pengajuan = $this->ketidakhadiranModel->where(['id' => $id])->get()->getRow();

        if (empty($data_pengajuan)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Pengajuan Tidak Ditemukan');
        }

        if ($data_pengajuan->status_pengajuan === 'REJECTED') {
            session()->setFlashdata('info', 'Status Pengajuan adalah REJECTED. Tidak bisa melakukan edit pengajuan. Silahkan membuat pengajuan baru.');
            return redirect()->to(base_url('/ketidakhadiran'));
        } else if ($data_pengajuan->status_pengajuan === 'APPROVED') {
            session()->setFlashdata('info', 'Status Pengajuan adalah APPROVED. Tidak bisa melakukan edit pengajuan. Silahkan membuat pengajuan baru.');
            return redirect()->to(base_url('/ketidakhadiran'));
        }

        $data = [
            'title' => 'Form Edit Pengajuan Ketidakhadiran',
            'user_profile' => $user_profile,
            'data_pengajuan' => $data_pengajuan,
        ];

        return view('ketidakhadiran/edit', $data);
    }

    private function determineStatusPengajuan($tipe_ketidakhadiran, $tanggal_mulai)
    {
        if ($tipe_ketidakhadiran == "SAKIT") {
            // Jika pengajuan sakit pada hari H (hari ini), langsung APPROVED
            if ($tanggal_mulai == date('Y-m-d')) {
                return "APPROVED";
            }
            // Jika pengajuan sakit untuk hari lain (bukan hari H), menjadi PENDING
            else {
                return "PENDING";
            }
        } else {
            // Untuk CUTI dan IZIN, selalu PENDING
            return "PENDING";
        }
    }

    public function delete($id)
    {
        $data_pengajuan = $this->ketidakhadiranModel->find($id);

        if ($data_pengajuan['status_pengajuan'] === 'REJECTED') {
            session()->setFlashdata('info', 'Pengajuan Sudah DI-REJECT. Tidak bisa hapus pengajuan.');
            return redirect()->to(base_url('/ketidakhadiran'));
        } else if ($data_pengajuan['status_pengajuan'] === 'APPROVED') {
            session()->setFlashdata('info', 'Pengajuan Sudah DI-APPROVE. Tidak bisa melakukan hapus pengajuan.');
            return redirect()->to(base_url('/ketidakhadiran'));
        }

        $file = $data_pengajuan['file'];

        unlink('assets/file/surat_keterangan_ketidakhadiran/' . $file);
        $this->ketidakhadiranModel->delete($id);

        session()->setFlashdata('berhasil', 'Data Pengajuan Ketidakhadiran Berhasil Dihapus');
        return redirect()->to('/ketidakhadiran');
    }

    public function kelolaKetidakhadiran()
    {
        $this->ketidakhadiranModel->checkAndUpdateStatus();
        $currentPage = $this->request->getVar('page_ketidakhadiran') ? $this->request->getVar('page_ketidakhadiran') : 1;

        $user_profile = $this->usersModel->getUserInfo(user_id());
        $users_list = $this->ketidakhadiranModel->getAllUsersForFilter();

        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'bulan' => $this->request->getGet('bulan'),
            'tahun' => $this->request->getGet('tahun'),
            'status' => $this->request->getGet('status'),
            'tipe' => $this->request->getGet('tipe'),
            'user_id' => $this->request->getGet('user_id'),
        ];

        $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter);

        if (!empty($filter)) {
            $filter['bulan'] === '' ? date('m') : $filter['bulan'];
            $filter['tahun'] === '' ? date('Y') : $filter['tahun'];
            $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter);
        }

        if (empty($filter['bulan']) || empty($filter['tahun'])) {
            $data_bulan = date('Y-m');
        } else {
            $data_bulan = $filter['tahun'] . '-' . $filter['bulan'];
        }

        if (empty($filter['bulan'])) {
            $filter['bulan'] = date('m');
        }

        if (empty($filter['tahun'])) {
            $filter['tahun'] = date('Y');
        }

        $filtered = false;
        if (($filter['tahun'] !== date('Y') || $filter['bulan'] !== date('m')) ||
            ($filter['status'] !== null && $filter['status'] !== '') ||
            ($filter['tipe'] !== null && $filter['tipe'] !== '') ||
            ($filter['user_id'] !== null && $filter['user_id'] !== '')
        ) {
            $filtered = true;
        }

        $data_ketidakhadiran = $data_ketidakhadiran_pegawai['ketidakhadiran'];
        $pager = $data_ketidakhadiran_pegawai['links'];
        $total = $data_ketidakhadiran_pegawai['total'];
        $perPage = $data_ketidakhadiran_pegawai['perPage'];

        if ($this->ketidakhadiranModel->getMinYear()) {
            $tahun_mulai = $this->ketidakhadiranModel->getMinYear();
        } else {
            $tahun_mulai = date('Y');
        }

        $data = [
            'title' => 'Kelola Ketidakhadiran',
            'user_profile' => $user_profile,
            'data_ketidakhadiran' => $data_ketidakhadiran,
            'data_bulan' => $data_bulan,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'tahun_mulai' => $tahun_mulai,
            'filter_bulan' => $filter['bulan'],
            'filter_tahun' => $filter['tahun'],
            'filter_status' => $filter['status'],
            'filter_tipe' => $filter['tipe'],
            'filter_user' => $filter['user_id'],
            'keyword' => $filter['keyword'],
            'isFiltered' => $filtered,
            'users_list' => $users_list,
        ];

        return view('ketidakhadiran/kelola-pengajuan', $data);
    }

    public function pencarianDataKetidakhadiran()
    {
        $currentPage = $this->request->getVar('page_ketidakhadiran') ? $this->request->getVar('page_ketidakhadiran') : 1;
        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'bulan' => $this->request->getGet('bulan'),
            'tahun' => $this->request->getGet('tahun'),
            'status' => $this->request->getGet('status'),
            'tipe' => $this->request->getGet('tipe'),
            'user_id' => $this->request->getGet('user_id'),
        ];

        if (empty($filter['keyword'])) {
            $filter['keyword'] = '';
        }

        if (empty($filter['bulan']) || empty($filter['tahun'])) {
            $data_bulan = date('Y-m');
        } else {
            $data_bulan = $filter['tahun'] . '-' . $filter['bulan'];
        }

        $data = [
            'data_ketidakhadiran' => $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter)['ketidakhadiran'],
            'currentPage' => $currentPage,
            'pager' => $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter)['links'],
            'total' => $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter)['total'],
            'perPage' => $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter)['perPage'],
            'data_bulan' => $data_bulan,
        ];

        return view('ketidakhadiran/hasil-pencarian-data', $data);
    }
    // ==============================================================
    // IMPLEMENTASI UNTUK kelolaKetidakhadiranExcel()
    // ==============================================================

    public function kelolaKetidakhadiranExcel()
    {
        $filter = [
            'keyword' => $this->request->getPost('keyword'),
            'bulan' => $this->request->getPost('bulan'),
            'tahun' => $this->request->getPost('tahun'),
            'status' => $this->request->getPost('status'),
            'tipe' => $this->request->getPost('tipe'),
            'user_id' => $this->request->getPost('user_id'),
        ];
        if ($filter['bulan'] === '') {
            $filter['bulan'] = date('m');
        }
        if ($filter['tahun'] === '') {
            $filter['tahun'] = date('Y');
        }
        $data_ketidakhadiran_pegawai = $this->ketidakhadiranModel->getDataKetidakhadiran(false, $filter, true)['ketidakhadiran'];

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Add company header
        $content_start_row = $this->addCompanyHeader($worksheet, 'A1:I1');

        $bulan = DateTime::createFromFormat('Y-m-d', date('Y') . '-' . $filter['bulan'] . '-01');
        $nama_bulan = $bulan->format('F');

        if ($filter['tipe'] === '') {
            $filter['tipe'] = 'Semua Tipe';
        }

        if ($filter['status'] === '') {
            $filter['status'] = 'Semua Status';
        }

        // Report title
        $title_row = $content_start_row + 1;
        $worksheet->setCellValue('A' . $title_row, 'Laporan Ketidakhadiran');
        $worksheet->mergeCells('A' . $title_row . ':I' . $title_row);
        $worksheet->getStyle('A' . $title_row)->getFont()->setBold(true)->setSize(12);
        $worksheet->getStyle('A' . $title_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Filter info section
        $info_start_row = $title_row + 2;
        $worksheet->setCellValue('A' . $info_start_row, 'Bulan');
        $worksheet->setCellValue('A' . ($info_start_row + 1), 'Tahun');
        $worksheet->setCellValue('C' . $info_start_row, $nama_bulan);
        $worksheet->setCellValue('C' . ($info_start_row + 1), $filter['tahun']);
        $worksheet->setCellValue('E' . $info_start_row, 'Tipe');
        $worksheet->setCellValue('E' . ($info_start_row + 1), 'Status');
        $worksheet->setCellValue('F' . $info_start_row, $filter['tipe']);
        $worksheet->setCellValue('F' . ($info_start_row + 1), $filter['status']);

        // Table headers
        $header_row = $info_start_row + 3;
        $worksheet->setCellValue('A' . $header_row, 'No');
        $worksheet->setCellValue('B' . $header_row, 'NIP');
        $worksheet->setCellValue('C' . $header_row, 'NAMA PEGAWAI');
        $worksheet->setCellValue('D' . $header_row, 'TIPE');
        $worksheet->setCellValue('E' . $header_row, 'TANGGAL MULAI');
        $worksheet->setCellValue('F' . $header_row, 'TANGGAL BERAKHIR');
        $worksheet->setCellValue('G' . $header_row, 'TOTAL DURASI');
        $worksheet->setCellValue('H' . $header_row, 'Status Pengajuan');
        $worksheet->setCellValue('I' . $header_row, 'DESKRIPSI');

        $worksheet->mergeCells('A' . $info_start_row . ':B' . $info_start_row);
        $worksheet->mergeCells('A' . ($info_start_row + 1) . ':B' . ($info_start_row + 1));

        $data_start_row = $header_row + 1;
        $nomor = 1;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        if (!empty($data_ketidakhadiran_pegawai)) {
            foreach ($data_ketidakhadiran_pegawai as $data) {
                $tanggal_mulai = new DateTime($data->tanggal_mulai);
                $tanggal_berakhir = new DateTime($data->tanggal_berakhir);

                $selisih = $tanggal_mulai->diff($tanggal_berakhir);
                $total_durasi = $selisih->days + 1;

                // Format string
                $total_durasi_format = sprintf("%d Hari", $total_durasi);

                $worksheet->setCellValue('A' . $data_start_row, $nomor++);
                $worksheet->setCellValue('B' . $data_start_row, $data->nip);
                $worksheet->setCellValue('C' . $data_start_row, $data->nama);
                $worksheet->setCellValue('D' . $data_start_row, $data->tipe_ketidakhadiran);
                $worksheet->setCellValue('E' . $data_start_row, $data->tanggal_mulai);
                $worksheet->setCellValue('F' . $data_start_row, $data->tanggal_berakhir);
                $worksheet->setCellValue('G' . $data_start_row, $total_durasi_format);
                $worksheet->setCellValue('H' . $data_start_row, $data->status_pengajuan);
                $worksheet->setCellValue('I' . $data_start_row, $data->deskripsi);

                $worksheet->getStyle('A' . $data_start_row . ':I' . $data_start_row)->applyFromArray($styleArray);
                $worksheet->getStyle('A' . $data_start_row . ':I' . $data_start_row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                $worksheet->getStyle('I' . $data_start_row)->getAlignment()->setWrapText(true);
                $data_start_row++;
            }
        } else {
            $worksheet->setCellValue('A' . $data_start_row, 'Tidak Ada Data');
            $worksheet->mergeCells('A' . $data_start_row . ':I' . $data_start_row);
            $worksheet->getStyle('A' . $data_start_row . ':I' . $data_start_row)->applyFromArray($styleArray);
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        foreach ($columns as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Apply styles
        $worksheet->getStyle('A' . $info_start_row . ':C' . ($info_start_row + 1))->applyFromArray($styleArray);
        $worksheet->getStyle('E' . $info_start_row . ':F' . ($info_start_row + 1))->applyFromArray($styleArray);
        $worksheet->getStyle('A' . $header_row . ':I' . $header_row)->getFont()->setBold(true);
        $worksheet->getStyle('A' . $header_row . ':I' . $header_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('C' . $info_start_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $worksheet->getColumnDimension('I')->setWidth(250, 'px');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="CorpIT-Atten_Laporan Ketidakhadiran_' . $nama_bulan . '_' . $filter['tahun'] . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
    public function kelolaKetidakhadiranAksi($id)
    {
        $user_profile = $this->usersModel->getUserInfo(user_id());
        $data_ketidakhadiran = $this->ketidakhadiranModel->findDataKetidakhadiran($id);

        if (empty($data_ketidakhadiran)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Pengajuan Tidak Ditemukan');
        }

        // MODIFIKASI: Terapkan aturan yang sama dengan checkAndUpdateStatus()
        $today = date('Y-m-d');
        $cannotChangeStatus = false;
        $errorMessage = '';

        if ($data_ketidakhadiran->tipe_ketidakhadiran === 'SAKIT') {
            // Untuk SAKIT: berikan kelonggaran 5 hari sebelum ditolak
            $limaDanHariYangLalu = date('Y-m-d', strtotime('-5 days', strtotime($today)));

            if ($data_ketidakhadiran->tanggal_mulai < $limaDanHariYangLalu) {
                $cannotChangeStatus = true;
                $errorMessage = 'Pengajuan sakit sudah lewat lebih dari 5 hari. Tidak dapat merubah status pengajuan.';
            }
        } else {
            // Untuk CUTI dan IZIN: langsung tidak bisa diubah jika tanggal sudah terlewat
            if ($data_ketidakhadiran->tanggal_mulai < $today) {
                $cannotChangeStatus = true;
                $errorMessage = 'Tanggal ketidakhadiran sudah terlewat. Tidak dapat merubah status pengajuan.';
            }
        }

        if ($cannotChangeStatus) {
            session()->setFlashdata('info', $errorMessage);
            return redirect()->to(base_url('/kelola-ketidakhadiran'));
        }

        $data = [
            'title' => 'Detail Ketidakhadiran',
            'user_profile' => $user_profile,
            'data_ketidakhadiran' => $data_ketidakhadiran,
        ];

        return view('ketidakhadiran/kelola-pengajuan-aksi', $data);
    }

    public function updateStatusKetidakhadiran()
    {
        $rules = [
            'status_pengajuan' => [
                'rules' => 'required|in_list[PENDING,APPROVED,REJECTED]',
                'errors' => [
                    'required' => 'Mohon isi status pengajuan.',
                    'in_list' => 'Mohon pilih status pengajuan yang tersedia.',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('/kelola-ketidakhadiran/' . $this->request->getVar('id')))->withInput();
        }

        $this->ketidakhadiranModel->save([
            'id' => $this->request->getVar('id'),
            'status_pengajuan' => $this->request->getVar('status_pengajuan'),
        ]);

        session()->setFlashdata('berhasil', 'Status Pengajuan Ketidakhadiran berhasil diupdate');
        return redirect()->to(base_url('/kelola-ketidakhadiran'));
    }
}
