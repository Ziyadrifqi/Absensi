<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\PresensiModel;
use App\Models\LokasiPresensiModel;
use DateTime;
use DateTimeZone;

class AutoCheckout extends BaseCommand
{
    protected $group       = 'attendance';
    protected $name        = 'auto:checkout';
    protected $description = 'Automatically records check-out for employees who haven’t checked out 30 minutes after work hours.';

    protected $presensiModel;
    protected $lokasiModel;

    public function __construct($logger, $commands)
    {
        parent::__construct($logger, $commands);
        $this->presensiModel = new PresensiModel();
        $this->lokasiModel = new LokasiPresensiModel();
    }

    public function run(array $params)
    {
        CLI::write('Starting auto-checkout process...', 'yellow');

        $this->presensiModel->builder()->select('presensi.*, pegawai.id_lokasi_presensi, lokasi_presensi.jam_pulang, lokasi_presensi.zona_waktu')
            ->join('pegawai', 'pegawai.id = presensi.id_pegawai')
            ->join('lokasi_presensi', 'lokasi_presensi.id = pegawai.id_lokasi_presensi')
            ->where('presensi.tanggal_masuk !=', '0000-00-00')
            ->where('(presensi.jam_keluar IS NULL OR presensi.jam_keluar = "00:00:00")')
            ->where('presensi.tanggal_keluar', '0000-00-00');

        $presensiRecords = $this->presensiModel->builder()->get()->getResult('object');

        if (empty($presensiRecords)) {
            CLI::write('No records found for auto-checkout.', 'green');
            return;
        }

        $updatedCount = 0;
        $currentTime = new DateTime('now');

        foreach ($presensiRecords as $record) {
            $timezone = in_array($record->zona_waktu, timezone_identifiers_list()) ? $record->zona_waktu : 'Asia/Jakarta';
            $currentTime->setTimezone(new DateTimeZone($timezone));

            if (empty($record->jam_pulang) || empty($record->tanggal_masuk)) {
                CLI::write("Invalid jam_pulang or tanggal_masuk for presensi ID {$record->id}", 'red');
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
                        CLI::write("Auto-checkout recorded for employee ID {$record->id_pegawai} on {$record->tanggal_masuk} at {$record->jam_pulang}", 'green');
                    } else {
                        CLI::write("Failed to update auto-checkout for presensi ID {$record->id}", 'red');
                    }
                }
            } catch (\Exception $e) {
                CLI::write("Error processing auto-checkout for presensi ID {$record->id}: " . $e->getMessage(), 'red');
            }
        }

        CLI::write("Auto-checkout process completed. Updated {$updatedCount} records.", 'green');
    }
}
