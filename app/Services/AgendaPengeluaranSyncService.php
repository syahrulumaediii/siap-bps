<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Kuitansi;
use App\Models\PengeluaranRiil;
use App\Support\Terbilang;

class AgendaPengeluaranSyncService
{
    /**
     * Sinkronkan atau buat otomatis Pengeluaran Riil & Kuitansi berdasarkan data Agenda.
     */
    public function sinkronkan(Agenda $agenda): void
    {
        $agenda->loadMissing(['user', 'kegiatan', 'kecamatan', 'pengeluaranRiil', 'kuitansi']);

        $nominal = $this->hitungNominalTransport($agenda);
        $tujuan = $agenda->tujuanLabel();
        $uraian = 'Biaya Transport: BPS Kabupaten Cirebon ke ' . $tujuan . ' PP';
        $userId = $agenda->user_id ?? $agenda->created_by ?? auth()->id();

        // 1. Sinkronkan / Buat Pengeluaran Riil Otomatis
        $transportExpense = $agenda->pengeluaranRiil
            ->where('jenis_pengeluaran', 'Transport')
            ->first();

        if (! $transportExpense) {
            $transportExpense = $agenda->pengeluaranRiil()->create([
                'tanggal_pengeluaran' => $agenda->tanggal_mulai ?? now(),
                'jenis_pengeluaran' => 'Transport',
                'uraian' => $uraian,
                'nominal' => $nominal,
                'lokasi' => $tujuan,
                'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
                'created_by' => $userId,
                'verified_by' => $agenda->created_by ?? $userId,
                'verified_at' => now(),
            ]);
        } elseif ($transportExpense->nominal <= 0 && $nominal > 0) {
            $transportExpense->update([
                'nominal' => $nominal,
                'uraian' => $uraian,
                'lokasi' => $tujuan,
            ]);
        }

        // 2. Hitung total seluruh pengeluaran riil untuk kuitansi
        $totalNominal = (float) $agenda->pengeluaranRiil()->sum('nominal');
        if ($totalNominal <= 0) {
            $totalNominal = $nominal;
        }

        // 3. Sinkronkan / Buat Kuitansi Otomatis
        $kuitansi = $agenda->latestKuitansi();
        $penerima = $agenda->user?->name ?: 'Pegawai Pelaksana';
        $kegiatanNama = $agenda->kegiatan?->nama ?: 'Kegiatan Lapangan';
        $keterangan = 'Biaya Transport Pelaksanaan ' . $kegiatanNama . ' ke ' . $tujuan;
        $nomorKuitansi = $this->generateNomorKuitansi($agenda);

        if (! $kuitansi) {
            $agenda->kuitansi()->create([
                'nomor_kuitansi' => $nomorKuitansi,
                'tanggal' => $agenda->tanggal_selesai ?? $agenda->tanggal_mulai ?? now(),
                'penerima' => $penerima,
                'nominal' => $totalNominal,
                'terbilang' => Terbilang::make($totalNominal),
                'keterangan' => $keterangan,
                'status' => Kuitansi::STATUS_DRAFT,
                'created_by' => $userId,
            ]);
        } elseif ($kuitansi->status === Kuitansi::STATUS_DRAFT) {
            $kuitansi->update([
                'nominal' => $totalNominal,
                'terbilang' => Terbilang::make($totalNominal),
                'penerima' => $penerima,
                'keterangan' => $keterangan,
                'nomor_kuitansi' => $kuitansi->nomor_kuitansi ?: $nomorKuitansi,
            ]);
        }
    }

    /**
     * Hitung nilai standar transport dari master kecamatan atau default translok.
     */
    public function hitungNominalTransport(Agenda $agenda): float
    {
        if ($agenda->kecamatan && (float) $agenda->kecamatan->nilai_transport > 0) {
            return (float) $agenda->kecamatan->nilai_transport;
        }

        return 125000.0;
    }

    /**
     * Sinkronkan ulang nominal kuitansi draft dengan total pengeluaran riil terbaru.
     */
    public static function sinkronkanNominalKuitansi(Agenda $agenda): void
    {
        $kuitansi = $agenda->latestKuitansi();
        if ($kuitansi && $kuitansi->status === Kuitansi::STATUS_DRAFT) {
            $total = (float) $agenda->pengeluaranRiil()->sum('nominal');
            if ($total > 0) {
                $kuitansi->update([
                    'nominal' => $total,
                    'terbilang' => Terbilang::make($total),
                ]);
            }
        }
    }

    /**
     * Bentuk nomor kuitansi otomatis yang sinkron dengan surat tugas kegiatan.
     */
    public function generateNomorKuitansi(Agenda $agenda): string
    {
        if (filled($agenda->no_surat_tugas)) {
            $clean = preg_replace('/^B[-_]/', '', (string) $agenda->no_surat_tugas);
            return 'KUIT/' . $clean;
        }

        return 'KUIT/' . str_pad((string) $agenda->id, 4, '0', STR_PAD_LEFT) . '/' . ($agenda->tanggal_mulai?->format('m/Y') ?? now()->format('m/Y'));
    }
}
