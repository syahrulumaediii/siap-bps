<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapKegiatanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected int $nomor = 0;

    public function __construct(
        protected Collection $agendaCollection,
        protected array $filter = [],
    ) {}

    public function collection(): Collection
    {
        return $this->agendaCollection;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kegiatan',
            'Tim Kerja',
            'Pegawai Pelaksana',
            'NIP',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Durasi (Hari)',
            'Tujuan / Lokasi',
            'Jenis Kepentingan',
            'Keterangan',
        ];
    }

    /**
     * @param  \App\Models\Agenda  $row
     */
    public function map($row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->nama_kegiatan,
            $row->tim?->nama ?: '-',
            $row->user?->name ?: $row->pegawai?->nama,
            $row->user?->nip ?: $row->pegawai?->nip,
            $row->tanggal_mulai?->format('d/m/Y'),
            $row->tanggal_selesai?->format('d/m/Y'),
            $row->durasiHari(),
            $row->tujuanLabel(),
            $row->jenisKepentingan?->nama ?: '-',
            $row->keterangan ?: '-',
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
