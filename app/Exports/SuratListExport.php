<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuratListExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected int $nomor = 0;

    public function __construct(
        protected Collection $suratCollection,
    ) {}

    public function collection(): Collection
    {
        return $this->suratCollection;
    }

    public function headings(): array
    {
        return [
            'No',
            'Jenis Surat',
            'Nomor Surat',
            'Tanggal Surat',
            'Tanggal Diterima',
            'Asal / Pengirim',
            'Tujuan / Penerima',
            'Perihal',
            'Ringkasan',
            'Sifat Surat',
            'Kode Klasifikasi',
            'Status',
            'Jumlah Disposisi',
            'Jumlah Lampiran',
            'Dicatat Oleh',
        ];
    }

    /**
     * @param  \App\Models\Surat  $row
     */
    public function map($row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->jenisLabel(),
            $row->nomor_surat ?: 'Tanpa Nomor',
            $row->tanggal_surat?->format('d/m/Y'),
            $row->tanggal_diterima?->format('d/m/Y') ?: '-',
            $row->pengirim ?: '-',
            $row->penerima ?: '-',
            $row->perihal,
            $row->ringkasan ?: '-',
            $row->sifatLabel(),
            $row->klasifikasi ?: '-',
            $row->statusLabel(),
            $row->disposisi?->count() ?? 0,
            $row->lampiran?->count() ?? 0,
            $row->pembuat?->name ?: '-',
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
