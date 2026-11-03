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

class SppdListExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected int $nomor = 0;

    public function __construct(
        protected Collection $sppdCollection,
    ) {}

    public function collection(): Collection
    {
        return $this->sppdCollection;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor SPPD',
            'Nomor Surat Tugas',
            'Pegawai Pelaksana',
            'NIP',
            'Jabatan',
            'Pejabat Pemberi Tugas',
            'Kota Asal',
            'Kota Tujuan',
            'Tanggal Berangkat',
            'Tanggal Kembali',
            'Durasi (Hari)',
            'Alat Angkut',
            'Maksud Perjalanan',
            'Tingkat Biaya',
            'Total Biaya (Rp)',
            'Status',
        ];
    }

    /**
     * @param  \App\Models\Sppd  $row
     */
    public function map($row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->nomor_sppd ?: 'Draft',
            $row->nomor_surat_tugas ?: '-',
            $row->pegawai?->name ?: '-',
            $row->pegawai?->nip ?: '-',
            $row->pegawai?->jabatan ?: '-',
            $row->pejabatPemberiTugas?->name ?: '-',
            $row->kota_asal ?: 'Sumber',
            $row->kota_tujuan ?: '-',
            $row->tanggal_berangkat?->format('d/m/Y'),
            $row->tanggal_kembali?->format('d/m/Y'),
            $row->durasiHari(),
            $row->alat_angkut ?: '-',
            $row->maksud_perjalanan ?: ($row->agenda?->nama_kegiatan ?: '-'),
            $row->tingkat_biaya ?: '-',
            (float) $row->totalBiaya(),
            $row->statusLabel(),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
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
