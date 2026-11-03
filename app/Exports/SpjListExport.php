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

class SpjListExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected int $nomor = 0;

    public function __construct(
        protected Collection $spjCollection,
    ) {}

    public function collection(): Collection
    {
        return $this->spjCollection;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor SPJ',
            'Jenis SPJ',
            'Pegawai Pelaksana',
            'NIP',
            'Agenda Terkait',
            'Nomor SPPD',
            'Total Diajukan (Rp)',
            'Total Disetujui (Rp)',
            'Status SPJ',
            'Petugas Pemroses',
            'Tanggal Pengajuan',
            'Tanggal Pencairan',
        ];
    }

    /**
     * @param  \App\Models\Spj  $row
     */
    public function map($row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->nomor_spj ?: 'SPJ #'.$row->id,
            $row->jenis_spj,
            $row->pembuat?->name ?: '-',
            $row->pembuat?->nip ?: '-',
            $row->agenda?->nama_kegiatan ?: '-',
            $row->sppd?->nomor_sppd ?: '-',
            (float) $row->total_diajukan,
            (float) ($row->total_disetujui ?? $row->total_diajukan),
            $row->labelStatus(),
            $row->currentHandler?->name ?: '-',
            $row->tanggal_pengajuan?->format('d/m/Y') ?: '-',
            $row->tanggal_pencairan?->format('d/m/Y') ?: '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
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
