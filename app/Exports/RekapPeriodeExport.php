<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapPeriodeExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected array $matriks,
        protected array $filter = [],
    ) {}

    public function headings(): array
    {
        $headers = ['No', 'Nama Pegawai', 'NIP'];

        foreach ($this->matriks['tanggal'] as $t) {
            $headers[] = $t['hari_ke'].' ('.$t['nama_hari'].')';
        }

        $headers[] = 'Total Hari Agenda';
        $headers[] = 'Total Hari Cuti';

        return $headers;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->matriks['baris'] as $b) {
            $row = [
                $no++,
                $b['pegawai']->name,
                $b['pegawai']->nip,
            ];

            foreach ($this->matriks['tanggal'] as $t) {
                $sel = $b['sel'][$t['tanggal']] ?? null;
                if ($sel) {
                    $row[] = ($sel['bentrok'] ?? false) ? '! BENTROK' : ($sel['label'] ?? '-');
                } else {
                    $row[] = '-';
                }
            }

            $row[] = $b['total_hari_agenda'];
            $row[] = $b['total_hari_cuti'];

            $rows[] = $row;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A'],
                ],
            ],
        ];
    }
}
