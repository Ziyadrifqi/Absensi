<?php

namespace App\Controllers;

use App\Models\LemburModel;
use App\Models\PegawaiModel;
use App\Models\UsersModel;
use TCPDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LemburController extends BaseController
{
    protected $lemburModel;
    protected $pegawaiModel;
    protected $usersModel;
    protected $session;
    protected $lemburReportModel;

    public function __construct()
    {
        $this->lemburModel = new LemburModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->usersModel = new UsersModel();
        $this->lemburReportModel = new LemburModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        $filter = [
            'keyword' => $this->request->getGet('keyword') ?? '',
            'bulan' => $this->request->getGet('bulan') ?? date('m'),
            'tahun' => $this->request->getGet('tahun') ?? date('Y'),
            'status' => $this->request->getGet('status') ?? ''
        ];

        $isFiltered = ($filter['keyword'] != '' || $filter['status'] != '');

        // Get data with total hours
        $data = $this->lemburModel->getUserLembur($user_info->id_pegawai, $filter);

        $data_bulan = $filter['tahun'] . '-' . $filter['bulan'] . '-01';
        $tahun_mulai = 2024;

        return view('lembur/index', [
            'title' => 'Lembur',
            'data_lembur' => $data['lembur'],
            'pager' => $data['links'],
            'perPage' => $data['perPage'],
            'total' => $data['total'],
            'currentPage' => $data['page'],
            'filter' => $filter,
            'isFiltered' => $isFiltered,
            'data_bulan' => $data_bulan,
            'tahun_mulai' => $tahun_mulai,
            'user_profile' => $user_info
        ]);
    }

    public function exportExcel()
    {
        $bulan = $this->request->getPost('bulan') ?? date('m');
        $tahun = $this->request->getPost('tahun') ?? date('Y');
        $status = $this->request->getPost('status') ?? '';

        $filter = [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'status' => $status
        ];

        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        // Get lembur data with total hours
        $data_lembur = $this->lemburModel->exportUserLembur($user_info->id_pegawai, $filter);

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Corpit-Atten System')
            ->setLastModifiedBy('Corpit-Atten System')
            ->setTitle('Laporan Lembur')
            ->setSubject('Laporan Lembur')
            ->setDescription('Laporan Lembur Periode ' . date('F Y', strtotime($tahun . '-' . $bulan . '-01')));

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
            $drawing->setWorksheet($sheet);
        }

        // Company Header
        $sheet->setCellValue('B1', 'APLIKANUSA LINTASARTA');
        $sheet->setCellValue('B2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $sheet->setCellValue('B3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B2:B3')->getFont()->setSize(10);
        $sheet->getStyle('B2:B3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $sheet->mergeCells('B1:J1');
        $sheet->mergeCells('B2:J2');
        $sheet->mergeCells('B3:J3');

        // Set row height for header
        $sheet->getRowDimension('1')->setRowHeight(25);
        $sheet->getRowDimension('2')->setRowHeight(18);
        $sheet->getRowDimension('3')->setRowHeight(18);

        // Add separator line
        $sheet->getStyle('A4:J4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

        // Add title row
        $sheet->setCellValue('A6', 'LAPORAN LEMBUR');
        $sheet->mergeCells('A6:J6');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A7', 'Periode: ' . date('F Y', strtotime($tahun . '-' . $bulan . '-01')));
        $sheet->mergeCells('A7:J7');
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $rowNumber = 9;
        if ($status) {
            $sheet->setCellValue('A8', 'Status: ' . ucfirst($status));
            $sheet->mergeCells('A8:J8');
            $sheet->getStyle('A8')->getFont()->setBold(true);
            $sheet->getStyle('A8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $rowNumber = 10;
        }

        // Add column headers
        $sheet->setCellValue('A' . $rowNumber, 'No');
        $sheet->setCellValue('B' . $rowNumber, 'Nama');
        $sheet->setCellValue('C' . $rowNumber, 'NIP');
        $sheet->setCellValue('D' . $rowNumber, 'Tanggal Masuk');
        $sheet->setCellValue('E' . $rowNumber, 'Tanggal Keluar');
        $sheet->setCellValue('F' . $rowNumber, 'Jam Mulai');
        $sheet->setCellValue('G' . $rowNumber, 'Jam Selesai');
        $sheet->setCellValue('H' . $rowNumber, 'Total Jam Lembur');
        $sheet->setCellValue('I' . $rowNumber, 'Alasan');
        $sheet->setCellValue('J' . $rowNumber, 'Status');

        // Style header row
        $headerStyle = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E2EFDA',
                ],
            ],
        ];

        $sheet->getStyle('A' . $rowNumber . ':J' . $rowNumber)->applyFromArray($headerStyle);

        // Add data rows
        $rowNumber++;
        $no = 1;
        foreach ($data_lembur as $data) {
            $sheet->setCellValue('A' . $rowNumber, $no);
            $sheet->setCellValue('B' . $rowNumber, $data->nama);
            $sheet->setCellValue('C' . $rowNumber, $data->nip);
            $sheet->setCellValue('D' . $rowNumber, date('d-m-Y', strtotime($data->tanggal_masuk)));
            $sheet->setCellValue('E' . $rowNumber, date('d-m-Y', strtotime($data->tanggal_keluar)));
            $sheet->setCellValue('F' . $rowNumber, $data->jam_mulai);
            $sheet->setCellValue('G' . $rowNumber, $data->jam_selesai);
            $hours = floor($data->total_jam);
            $minutes = round(($data->total_jam - $hours) * 60);
            $sheet->setCellValue('H' . $rowNumber, $hours . ' jam ' . $minutes . ' menit');
            $sheet->setCellValue('I' . $rowNumber, $data->alasan);
            $sheet->setCellValue('J' . $rowNumber, $data->status);

            $rowNumber++;
            $no++;
        }

        // Style data rows
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $startDataRow = $status ? 11 : 10;
        $sheet->getStyle('A' . $startDataRow . ':J' . ($rowNumber - 1))->applyFromArray($dataStyle);

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(40);
        $sheet->getColumnDimension('J')->setWidth(15);

        // Create Excel file
        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_lembur_' . $bulan . '_' . $tahun;
        if ($status) {
            $filename .= '_' . $status;
        }

        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        ob_end_clean();
        $writer->save('php://output');
        exit;
    }

    public function create()
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        return view('lembur/create', [
            'title' => 'Pengajuan Lembur',
            'user_profile' => $user_info,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function store()
    {
        // Validasi input
        $validationRules = [
            'id_pegawai' => 'required',
            'tanggal_masuk' => 'required|valid_date',
            'tanggal_keluar' => 'required|valid_date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'alasan' => 'required',
            'ttd_user' => 'required'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Proses penyimpanan data lembur
        $data = [
            'id_pegawai' => $this->request->getPost('id_pegawai'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'alasan' => $this->request->getPost('alasan'),
            'status' => 'pending',
            'ttd_user' => $this->request->getPost('ttd_user')
        ];

        $this->lemburModel->insert($data);

        return redirect()->to('/lembur')->with('success', 'Pengajuan lembur berhasil dibuat.');
    }

    public function edit($id)
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);
        $lembur = $this->lemburModel->getLembur($id);

        // Pastikan pengguna hanya dapat mengedit pengajuan miliknya sendiri
        if ($user_info->role === 'user' && $lembur->id_pegawai != $user_info->id_pegawai) {
            return redirect()->to('/lembur')->with('error', 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Pastikan pengajuan masih berstatus 'pending'
        if ($lembur->status !== 'pending') {
            return redirect()->to('/lembur')->with('error', 'Pengajuan yang sudah diproses tidak dapat diedit.');
        }

        return view('lembur/edit', [
            'title' => 'Edit Pengajuan Lembur',
            'lembur' => $lembur,
            'user_profile' => $user_info,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function update($id)
    {
        // Validasi input
        $validationRules = [
            'tanggal_masuk' => 'required|valid_date',
            'tanggal_keluar' => 'required|valid_date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'alasan' => 'required',
            'ttd_user' => 'required'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Proses update data lembur
        $data = [
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'alasan' => $this->request->getPost('alasan'),
            'ttd_user' => $this->request->getPost('ttd_user')
        ];

        $this->lemburModel->update($id, $data);

        return redirect()->to('/lembur')->with('success', 'Pengajuan lembur berhasil diperbarui.');
    }

    public function delete($id)
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);
        $lembur = $this->lemburModel->getLembur($id);

        // Pastikan pengguna hanya dapat menghapus pengajuan miliknya sendiri
        if ($user_info->role === 'user' && $lembur->id_pegawai != $user_info->id_pegawai) {
            return redirect()->to('/lembur')->with('error', 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Pastikan pengajuan masih berstatus 'pending'
        if ($lembur->status !== 'pending') {
            return redirect()->to('/lembur')->with('error', 'Pengajuan yang sudah diproses tidak dapat dihapus.');
        }

        $this->lemburModel->delete($id);

        return redirect()->to('/lembur')->with('success', 'Pengajuan lembur berhasil dihapus.');
    }

    public function approval()
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        // Pastikan hanya admin dan kepala yang dapat mengakses halaman approval
        if ($user_info->role === 'pegawai') {
            return redirect()->to('/lembur')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $filter = [
            'keyword' => $this->request->getGet('keyword') ?? '',
            'bulan' => $this->request->getGet('bulan') ?? date('m'),
            'tahun' => $this->request->getGet('tahun') ?? date('Y'),
            'status' => $this->request->getGet('status') ?? 'pending' // Default filter untuk menampilkan yang pending approval
        ];

        // Add role filtering based on user's role
        if ($user_info->role_id == 2) {
            $filter['user_role'] = 'pegawai'; // Admin sees pegawai data
        } elseif ($user_info->role_id == 1) {
            $filter['user_role'] = 'admin'; // Head sees admin data
        }

        $data = $this->lemburModel->getLembur(false, $filter);
        $data_bulan = $filter['tahun'] . '-' . $filter['bulan'] . '-01';

        // Set tahun sekarang dan 3 tahun kebelakang untuk filter
        $current_year = date('Y');
        $tahun_mulai = $current_year - 3; // 3 tahun kebelakang dari tahun sekarang

        return view('lembur/approval', [
            'title' => 'Approval Lembur',
            'data_lembur' => $data['lembur'],
            'pager' => $data['links'],
            'perPage' => $data['perPage'],
            'total' => $data['total'],
            'currentPage' => $data['page'],
            'filter' => $filter,
            'isFiltered' => true,
            'data_bulan' => $data_bulan,
            'tahun_mulai' => $tahun_mulai, // Passing variable tahun mulai ke view
            'current_year' => $current_year, // Passing current year ke view
            'user_profile' => $user_info
        ]);
    }

    public function approve($id)
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        // Pastikan hanya admin dan kepala yang dapat melakukan approval
        if ($user_info->role === 'pegawai') {
            return redirect()->to('/lembur')->with('error', 'Anda tidak memiliki akses untuk melakukan approval.');
        }

        // Validasi tanda tangan atasan
        $ttd_atasan = $this->request->getPost('ttd_atasan');
        if (!$ttd_atasan) {
            return redirect()->back()->with('error', 'Tanda tangan atasan diperlukan.');
        }

        // Update status dan tanda tangan atasan
        $data = [
            'status' => 'approved',
            'ttd_atasan' => $ttd_atasan,
            'id_atasan' => $user_info->id_pegawai
        ];

        $this->lemburModel->update($id, $data);

        // Generate PDF setelah approved
        $this->generatePDF($id);

        return redirect()->to('/lembur/approval')->with('success', 'Pengajuan lembur berhasil disetujui.');
    }

    public function reject($id)
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);

        // Pastikan hanya admin dan kepala yang dapat melakukan rejection
        if ($user_info->role === 'user') {
            return redirect()->to('/lembur')->with('error', 'Anda tidak memiliki akses untuk melakukan penolakan.');
        }

        // Update status
        $data = [
            'status' => 'Ditolak'
        ];

        $this->lemburModel->update($id, $data);

        return redirect()->to('/lembur/approval')->with('success', 'Pengajuan lembur berhasil rejected.');
    }

    public function generatePDF($id)
    {
        $directory = WRITEPATH . 'assets/upload/pdf/';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $lembur = $this->lemburModel->getLembur($id);
        $pegawai = $this->pegawaiModel->getPegawai($lembur->nip);

        // Inisialisasi TCPDF
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Set dokumen informasi
        $pdf->SetCreator('Sistem Pengajuan Lembur');
        $pdf->SetAuthor('Admin');
        $pdf->SetTitle('Formulir Lembur ' . $lembur->nama);
        $pdf->SetSubject('Formulir Lembur');

        // Set margins - sesuaikan untuk jarak yang pas
        $pdf->SetMargins(20, 35, 20);
        $pdf->SetHeaderMargin(8);
        $pdf->SetFooterMargin(10);

        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 15);

        // Matikan header default, gunakan kop surat manual
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // Tambahkan halaman
        $pdf->AddPage();

        // === KOP SURAT MANUAL DENGAN LOGO ===
        // Set posisi awal untuk kop surat
        $pdf->SetY(10);

        // Path logo
        $logoPath = FCPATH . 'assets/img/company/logo1.png';

        // Kop surat dengan logo
        $kopSurat = '
<table border="0" cellpadding="3" width="100%">
    <tr>
        <td width="20%" align="center">';

        // Cek apakah file logo ada
        if (file_exists($logoPath)) {
            $kopSurat .= '<img src="' . $logoPath . '" height="50" style="vertical-align: middle;">';
        }

        $kopSurat .= '</td>
        <td width="80%" align="center">
            <h1 style="margin: 0; font-size: 16px; font-weight: bold; color: #000;">APLIKANUSA LINTASARTA</h1>
            <p style="margin: 1px 0; font-size: 11px;">Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor</p>
            <p style="margin: 1px 0; font-size: 11px;">Telp: +6221 230 2345 | Email: info@lintasarta.co.id</p>
        </td>
    </tr>
</table>
<hr style="border: 0.5px solid #000; margin: 8px 0;">
';

        $pdf->SetFont('helvetica', '', 11);
        $pdf->writeHTML($kopSurat, true, false, true, false, '');
        $pdf->Ln(3); // Jarak kecil antara kop surat dan judul

        // Set font untuk judul
        $pdf->SetFont('helvetica', 'B', 14);

        // Judul
        $pdf->Cell(0, 10, 'FORMULIR PENGAJUAN LEMBUR', 0, 1, 'C');
        $pdf->Ln(5);

        // Set font untuk isi
        $pdf->SetFont('helvetica', '', 11);

        // Informasi pegawai
        $html = '
<table border="0" cellpadding="3">
    <tr>
        <td width="30%"><strong>NIP</strong></td>
        <td width="70%">: ' . $lembur->nip . '</td>
    </tr>
    <tr>
        <td><strong>Nama</strong></td>
        <td>: ' . $lembur->nama . '</td>
    </tr>
    <tr>
        <td><strong>Tanggal Masuk</strong></td>
        <td>: ' . date('d F Y', strtotime($lembur->tanggal_masuk)) . '</td>
    </tr>
    <tr>
        <td><strong>Tanggal Keluar</strong></td>
        <td>: ' . date('d F Y', strtotime($lembur->tanggal_keluar)) . '</td>
    </tr>
    <tr>
        <td><strong>Jam Mulai</strong></td>
        <td>: ' . $lembur->jam_mulai . ' WIB</td>
    </tr>
    <tr>
        <td><strong>Jam Selesai</strong></td>
        <td>: ' . $lembur->jam_selesai . ' WIB</td>
    </tr>
    <tr>
        <td><strong>Alasan Lembur</strong></td>
        <td>: ' . $lembur->alasan . '</td>
    </tr>
    <tr>
        <td><strong>Status</strong></td>
        <td>: ' . $lembur->status . '</td>
    </tr>
</table>
';

        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Ln(10);

        // Tanda tangan - HALAMAN PERTAMA: HANYA PEGAWAI
        $pdf->SetFont('helvetica', '', 10);

        $html = '
<table cellpadding="5" width="100%">
<tr>
    <td width="100%" align="center">Pegawai</td>
</tr>
<tr>
    <td height="60" align="center" style="text-align: center;"><img src="' . $lembur->ttd_user . '" height="60" style="display: inline-block;"></td>
</tr>
<tr>
    <td align="center"><strong>' . $lembur->nama . '</strong></td>
</tr>
<tr>
    <td align="center">' . $lembur->nip . '</td>
</tr>
</table>
';

        $pdf->writeHTML($html, true, false, true, false, '');

        // Halaman Surat Lembur
        $pdf->AddPage();

        // === KOP SURAT HALAMAN KEDUA DENGAN LOGO ===
        $pdf->SetY(10);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->writeHTML($kopSurat, true, false, true, false, '');
        $pdf->Ln(3);

        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'SURAT PERINTAH LEMBUR', 0, 1, 'C');
        $pdf->Ln(5);

        $pdf->SetFont('helvetica', '', 11);
        $html = '
<p>Yang bertanda tangan di bawah ini, ' . ($lembur->nama_jabatan ?? 'Atasan') . ', memberikan perintah lembur kepada:</p>
<br>
<table border="0" cellpadding="3">
    <tr>
        <td width="30%"><strong>NIP</strong></td>
        <td width="70%">: ' . $lembur->nip . '</td>
    </tr>
    <tr>
        <td><strong>Nama</strong></td>
        <td>: ' . $lembur->nama . '</td>
    </tr>
</table>
<br>
<p>Untuk melaksanakan lembur pada:</p>
<br>
<table border="0" cellpadding="3">
    <tr>
        <td width="30%"><strong>Tanggal</strong></td>
        <td width="70%">: ' . date('d F Y', strtotime($lembur->tanggal_masuk));

        if ($lembur->tanggal_masuk != $lembur->tanggal_keluar) {
            $html .= ' s/d ' . date('d F Y', strtotime($lembur->tanggal_keluar));
        }

        $html .= '</td>
    </tr>
    <tr>
        <td><strong>Waktu</strong></td>
        <td>: ' . $lembur->jam_mulai . ' WIB s/d ' . $lembur->jam_selesai . ' WIB</td>
    </tr>
    <tr>
        <td><strong>Alasan/Kegiatan</strong></td>
        <td>: ' . $lembur->alasan . '</td>
    </tr>
</table>
<br>
<p>Demikian surat perintah ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.</p>
<br>';

        // HALAMAN KEDUA: TANDA TANGAN PEGAWAI DAN ATASAN
        $html .= '
<table cellpadding="5" width="100%">
    <tr>
        <td width="50%" align="center">Pegawai</td>
        <td width="50%" align="center">' . date('d F Y') . '</td>
    </tr>
    <tr>
        <td align="center">Yang Melaksanakan</td>
        <td align="center">' . ($lembur->nama_jabatan ?? 'Atasan') . '</td>
    </tr>
    <tr>
        <td height="60" align="center"><img src="' . $lembur->ttd_user . '" height="60"></td>
        <td height="60" align="center"><img src="' . $lembur->ttd_atasan . '" height="60"></td>
    </tr>
    <tr>
        <td align="center"><strong>' . $lembur->nama . '</strong></td>
        <td align="center"><strong>' . ($lembur->nama_atasan ?? 'Atasan') . '</strong></td>
    </tr>
    <tr>
        <td align="center">' . $lembur->nip . '</td>
        <td align="center">' . ($lembur->nip_atasan ?? '') . '</td>
    </tr>
</table>
';

        $pdf->writeHTML($html, true, false, true, false, '');

        // Simpan PDF ke folder sistem
        $filename = 'lembur_' . $lembur->id . '_' . date('YmdHis') . '.pdf';
        $filepath = $directory . $filename;
        $pdf->Output($filepath, 'F');

        // Update file_pdf di database
        $this->lemburModel->update($id, ['file_pdf' => $filename]);

        return $filename;
    }

    public function viewPDF($id)
    {
        $lembur = $this->lemburModel->getLembur($id);

        // Cek apakah file PDF sudah ada
        if (empty($lembur->file_pdf)) {
            // Jika belum ada, generate dulu
            $filename = $this->generatePDF($id);
        } else {
            $filename = $lembur->file_pdf;
        }

        // Tampilkan PDF
        $filepath = WRITEPATH . 'assets/upload/pdf/' . $filename;

        if (file_exists($filepath)) {
            $response = service('response');
            $response->setHeader('Content-Type', 'application/pdf');
            $response->setBody(file_get_contents($filepath));
            return $response;
        } else {
            return redirect()->to('/lembur')->with('error', 'File PDF tidak ditemukan.');
        }
    }

    public function downloadPDF($id)
    {
        $lembur = $this->lemburModel->getLembur($id);

        // Cek apakah file PDF sudah ada
        if (empty($lembur->file_pdf)) {
            // Jika belum ada, generate dulu
            $filename = $this->generatePDF($id);
        } else {
            $filename = $lembur->file_pdf;
        }

        // Download PDF
        $filepath = WRITEPATH . 'assets/upload/pdf/' . $filename;

        if (file_exists($filepath)) {
            return $this->response->download($filepath, null);
        } else {
            return redirect()->to('/lembur')->with('error', 'File PDF tidak ditemukan.');
        }
    }

    public function laporanHarian()
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);
        $tanggal_dari = $this->request->getGet('tanggal_dari') ?? date('Y-m-d');
        $tanggal_sampai = $this->request->getGet('tanggal_sampai') ?? date('Y-m-d');
        $id_user = $this->request->getGet('id_user') ?? '';

        $users_list = $this->lemburModel->getAllUsersForFilter();
        $result = $this->lemburReportModel->getLaporanHarian($tanggal_dari, $tanggal_sampai, $id_user);

        $data = [
            'title' => 'Laporan Lembur Harian',
            'data_lembur' => $result['data_lembur'],
            'pager' => $result['pager'],
            'total' => $result['total'],
            'perPage' => $result['perPage'],
            'currentPage' => $result['currentPage'],
            'tanggal_dari' => $tanggal_dari,
            'tanggal_sampai' => $tanggal_sampai,
            'id_user' => $id_user,
            'users_list' => $users_list,
            'user_profile' => $user_info,
            'data_tanggal' => ($tanggal_dari == $tanggal_sampai) ?
                date('d F Y', strtotime($tanggal_dari)) :
                date('d F Y', strtotime($tanggal_dari)) . ' - ' . date('d F Y', strtotime($tanggal_sampai))
        ];

        return view('lembur/laporan_harian', $data);
    }

    public function laporanBulanan()
    {
        $user_id = user_id();
        $user_info = $this->usersModel->getUserInfo($user_id);
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $id_user = $this->request->getGet('id_user') ?? '';
        $users_list = $this->lemburModel->getAllUsersForFilter();

        $result = $this->lemburReportModel->getLaporanBulanan($bulan, $tahun, $id_user);

        $months = [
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

        $data = [
            'title' => 'Laporan Lembur Bulanan',
            'data_lembur' => $result['data_lembur'],
            'pager' => $result['pager'],
            'total' => $result['total'],
            'perPage' => $result['perPage'],
            'currentPage' => $result['currentPage'],
            'bulan' => $bulan,
            'tahun' => $tahun,
            'id_user' => $id_user,
            'users_list' => $users_list,
            'user_profile' => $user_info,
            'tahun_list' => $this->lemburReportModel->getTahunList(),
            'months' => $months,
            'data_bulan' => $months[$bulan] . ' ' . $tahun
        ];

        return view('lembur/laporan_bulanan', $data);
    }

    public function exportLaporanHarian()
    {
        $tanggal_awal = $this->request->getPost('tanggal_awal') ?? date('Y-m-d');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir') ?? date('Y-m-d');
        $id_user = $this->request->getPost('id_user') ?? '';

        $data_lembur = $this->lemburReportModel->exportLaporanHarian($tanggal_awal, $tanggal_akhir, $id_user);

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Corpit-Atten System')
            ->setLastModifiedBy('Corpit-Atten System')
            ->setTitle('Laporan Lembur Harian')
            ->setSubject('Laporan Lembur Harian')
            ->setDescription('Laporan Lembur Harian Periode ' . date('d F Y', strtotime($tanggal_awal)) . ' - ' . date('d F Y', strtotime($tanggal_akhir)));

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
            $drawing->setWorksheet($sheet);
        }

        // Company Header
        $sheet->setCellValue('B1', 'APLIKANUSA LINTASARTA');
        $sheet->setCellValue('B2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $sheet->setCellValue('B3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B2:B3')->getFont()->setSize(10);
        $sheet->getStyle('B2:B3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $sheet->mergeCells('B1:K1');
        $sheet->mergeCells('B2:K2');
        $sheet->mergeCells('B3:K3');

        // Set row height for header
        $sheet->getRowDimension('1')->setRowHeight(25);
        $sheet->getRowDimension('2')->setRowHeight(18);
        $sheet->getRowDimension('3')->setRowHeight(18);

        // Add separator line
        $sheet->getStyle('A4:K4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

        // Report title
        $sheet->setCellValue('A6', 'LAPORAN LEMBUR HARIAN');
        $sheet->setCellValue('A7', 'Periode: ' . date('d F Y', strtotime($tanggal_awal)) . ' - ' . date('d F Y', strtotime($tanggal_akhir)));
        $sheet->mergeCells('A6:K6');
        $sheet->mergeCells('A7:K7');

        // Style title
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Table header
        $sheet->setCellValue('A9', 'No');
        $sheet->setCellValue('B9', 'NIP');
        $sheet->setCellValue('C9', 'Nama Karyawan');
        $sheet->setCellValue('D9', 'Tanggal Masuk');
        $sheet->setCellValue('E9', 'Tanggal Keluar');
        $sheet->setCellValue('F9', 'Jam Mulai');
        $sheet->setCellValue('G9', 'Jam Selesai');
        $sheet->setCellValue('H9', 'Total Jam Lembur');
        $sheet->setCellValue('I9', 'Alasan');
        $sheet->setCellValue('J9', 'Status');
        $sheet->setCellValue('K9', 'Disetujui Oleh');

        // Style header
        $styleArray = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E2EFDA',
                ],
            ],
        ];
        $sheet->getStyle('A9:K9')->applyFromArray($styleArray);

        // Add data
        $row = 10;
        $no = 1;
        foreach ($data_lembur as $data) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $data->nip);
            $sheet->setCellValue('C' . $row, $data->nama);
            $sheet->setCellValue('D' . $row, date('d F Y', strtotime($data->tanggal_masuk)));
            $sheet->setCellValue('E' . $row, date('d F Y', strtotime($data->tanggal_keluar)));
            $sheet->setCellValue('F' . $row, $data->jam_mulai);
            $sheet->setCellValue('G' . $row, $data->jam_selesai);
            $hours = floor($data->total_jam);
            $minutes = round(($data->total_jam - $hours) * 60);
            $sheet->setCellValue('H' . $row, $hours . ' jam ' . $minutes . ' menit');
            $sheet->setCellValue('I' . $row, $data->alasan);
            $sheet->setCellValue('J' . $row, $data->status);
            $sheet->setCellValue('K' . $row, $data->nama_atasan ?? '-');

            // Style data cells
            $sheet->getStyle('A' . $row . ':K' . $row)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ]);

            $row++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(12);
        $sheet->getColumnDimension('K')->setWidth(20);

        // Output Excel file
        $filename = 'Laporan_Lembur_Harian_' . date('d-m-Y', strtotime($tanggal_awal)) . '_' . date('d-m-Y', strtotime($tanggal_akhir)) . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_end_clean();
        $writer->save('php://output');
        exit();
    }

    public function exportLaporanBulanan()
    {
        $bulan = $this->request->getPost('bulan') ?? date('m');
        $tahun = $this->request->getPost('tahun') ?? date('Y');
        $id_user = $this->request->getPost('id_user') ?? '';

        $data_lembur = $this->lemburReportModel->exportLaporanBulanan($bulan, $tahun, $id_user);

        $months = [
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

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Corpit-Atten System')
            ->setLastModifiedBy('Corpit-Atten System')
            ->setTitle('Laporan Lembur Bulanan')
            ->setSubject('Laporan Lembur Bulanan')
            ->setDescription('Laporan Lembur Bulanan Periode ' . $months[$bulan] . ' ' . $tahun);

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
            $drawing->setWorksheet($sheet);
        }

        // Company Header
        $sheet->setCellValue('B1', 'APLIKANUSA LINTASARTA');
        $sheet->setCellValue('B2', 'Jl. M.H. Thamrin Kav.3 Jakarta 10250, Jakarta Pusat Menara Thamrin 12th Floor');
        $sheet->setCellValue('B3', 'Telp: +6221 230 2345 | Email: info@lintasarta.co.id');

        // Style company header
        $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B2:B3')->getFont()->setSize(10);
        $sheet->getStyle('B2:B3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Merge cells for company header
        $sheet->mergeCells('B1:K1');
        $sheet->mergeCells('B2:K2');
        $sheet->mergeCells('B3:K3');

        // Set row height for header
        $sheet->getRowDimension('1')->setRowHeight(25);
        $sheet->getRowDimension('2')->setRowHeight(18);
        $sheet->getRowDimension('3')->setRowHeight(18);

        // Add separator line
        $sheet->getStyle('A4:K4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

        // Report title
        $sheet->setCellValue('A6', 'LAPORAN LEMBUR BULANAN');
        $sheet->setCellValue('A7', 'Periode: ' . $months[$bulan] . ' ' . $tahun);
        $sheet->mergeCells('A6:K6');
        $sheet->mergeCells('A7:K7');

        // Style title
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Table header
        $sheet->setCellValue('A9', 'No');
        $sheet->setCellValue('B9', 'NIP');
        $sheet->setCellValue('C9', 'Nama Karyawan');
        $sheet->setCellValue('D9', 'Tanggal Masuk');
        $sheet->setCellValue('E9', 'Tanggal Keluar');
        $sheet->setCellValue('F9', 'Jam Mulai');
        $sheet->setCellValue('G9', 'Jam Selesai');
        $sheet->setCellValue('H9', 'Total Jam Lembur');
        $sheet->setCellValue('I9', 'Alasan');
        $sheet->setCellValue('J9', 'Status');
        $sheet->setCellValue('K9', 'Disetujui Oleh');

        // Style header
        $styleArray = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E2EFDA',
                ],
            ],
        ];
        $sheet->getStyle('A9:K9')->applyFromArray($styleArray);

        // Add data
        $row = 10;
        $no = 1;
        foreach ($data_lembur as $data) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $data->nip);
            $sheet->setCellValue('C' . $row, $data->nama);
            $sheet->setCellValue('D' . $row, date('d F Y', strtotime($data->tanggal_masuk)));
            $sheet->setCellValue('E' . $row, date('d F Y', strtotime($data->tanggal_keluar)));
            $sheet->setCellValue('F' . $row, $data->jam_mulai);
            $sheet->setCellValue('G' . $row, $data->jam_selesai);
            $hours = floor($data->total_jam);
            $minutes = round(($data->total_jam - $hours) * 60);
            $sheet->setCellValue('H' . $row, $hours . ' jam ' . $minutes . ' menit');
            $sheet->setCellValue('I' . $row, $data->alasan);
            $sheet->setCellValue('J' . $row, $data->status);
            $sheet->setCellValue('K' . $row, $data->nama_atasan ?? '-');

            // Style data cells
            $sheet->getStyle('A' . $row . ':K' . $row)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ]);

            $row++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(12);
        $sheet->getColumnDimension('K')->setWidth(20);

        // Output Excel file
        $filename = 'Laporan_Lembur_Bulanan_' . $months[$bulan] . '_' . $tahun . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        ob_end_clean();
        $writer->save('php://output');
        exit();
    }
}
