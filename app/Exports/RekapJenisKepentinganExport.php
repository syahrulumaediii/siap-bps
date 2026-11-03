<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapJenisKepentinganExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected array $data,
        protected array $filter = [],
    ) {}

    public function headings(): array
    {
        return [
            'No',
            'Jenis Kepentingan',
            'Jumlah Agenda',
            'Jumlah Pegawai',
            'Total Hari',
            'Persentase',
        ];
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->data['kelompok'] ?? [] as $item) {
            $rows[] = [
                $no++,
                $item['nama_jenis_kepentingan'],
                $item['jumlah_agenda'],
                $item['jumlah_pegawai'],
                $item['total_hari'],
                $item['persentase_label'] ?? $item['persentase'].'%',
            ];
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
