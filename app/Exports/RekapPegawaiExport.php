<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapPegawaiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
            'Nama Pegawai',
            'NIP',
            'Jabatan',
            'Tim Kerja',
            'Nama Kegiatan',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Durasi (Hari)',
            'Tujuan / Lokasi',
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
            $row->user?->name ?: $row->pegawai?->nama,
            $row->user?->nip ?: $row->pegawai?->nip,
            $row->user?->jabatan ?: $row->pegawai?->jabatan ?: '-',
            $row->tim?->nama ?: '-',
            $row->nama_kegiatan,
            $row->tanggal_mulai?->format('d/m/Y'),
            $row->tanggal_selesai?->format('d/m/Y'),
            $row->durasiHari(),
            $row->tujuanLabel(),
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
