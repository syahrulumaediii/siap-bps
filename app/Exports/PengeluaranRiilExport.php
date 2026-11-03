<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengeluaranRiilExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected int $nomor = 0;

    public function __construct(
        protected Collection $pengeluaranCollection,
    ) {}

    public function collection(): Collection
    {
        return $this->pengeluaranCollection;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Pengeluaran',
            'Jenis Pengeluaran',
            'Uraian Keperluan',
            'Nominal (Rp)',
            'Lokasi',
            'Status Verifikasi',
            'Catatan Verifikator',
        ];
    }

    /**
     * @param  \App\Models\PengeluaranRiil  $row
     */
    public function map($row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->tanggal_pengeluaran?->format('d/m/Y'),
            $row->jenis_pengeluaran,
            $row->uraian,
            (float) $row->nominal,
            $row->lokasi ?: '-',
            ucfirst($row->status_verifikasi),
            $row->catatan_verifikator ?: '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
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
