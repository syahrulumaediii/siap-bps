<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Models\Concerns\Auditable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'agenda_id',
    'nomor_sppd',
    'nomor_surat_tugas',
    'user_id',
    'pejabat_pemberi_tugas_id',
    'kota_asal',
    'kota_tujuan',
    'tanggal_berangkat',
    'tanggal_kembali',
    'alat_angkut',
    'maksud_perjalanan',
    'tingkat_biaya',
    'status',
    'submitted_at',
    'approved_at',
    'created_by',
])]
class Sppd extends Model
{
    use Auditable, HasFactory;

    /**
     * Nama tabel SPPD.
     *
     * @var string
     */
    protected $table = 'sppd';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_kembali' => 'date',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'status' => ApprovalStatus::class,
        ];
    }

    /**
     * Agenda yang menjadi dasar SPPD ini.
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    /**
     * Pegawai pelaksana perjalanan dinas.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias ke relasi user pelaksana perjalanan dinas.
     *
     * @return BelongsTo<User, $this>
     */
    public function pegawai(): BelongsTo
    {
        return $this->user();
    }

    /**
     * Pejabat pemberi tugas perjalanan dinas.
     *
     * @return BelongsTo<User, $this>
     */
    public function pejabatPemberiTugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pejabat_pemberi_tugas_id');
    }

    /**
     * Pengguna yang membuat data SPPD.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Rincian biaya SPPD.
     *
     * @return HasMany<SppdBiaya, $this>
     */
    public function biaya(): HasMany
    {
        return $this->hasMany(SppdBiaya::class, 'sppd_id');
    }

    /**
     * Alias ke relasi biaya SPPD.
     *
     * @return HasMany<SppdBiaya, $this>
     */
    public function rincianBiaya(): HasMany
    {
        return $this->biaya();
    }

    /**
     * Label status persetujuan SPPD.
     */
    public function statusLabel(): string
    {
        if ($this->status instanceof ApprovalStatus) {
            return $this->status->label();
        }

        return ApprovalStatus::tryFrom((string) $this->status)?->label() ?? ucfirst((string) $this->status);
    }

    /**
     * Label tujuan perjalanan dinas.
     */
    public function tujuanLabel(): string
    {
        return $this->kota_tujuan ?: ($this->agenda?->tujuanLabel() ?? '-');
    }

    /**
     * Daftar pengeluaran riil pertanggungjawaban SPPD.
     *
     * @return HasMany<PengeluaranRiil, $this>
     */
    public function pengeluaranRiil(): HasMany
    {
        return $this->hasMany(PengeluaranRiil::class, 'sppd_id');
    }

    /**
     * Berkas kuitansi pembayaran SPPD.
     *
     * @return HasMany<Kuitansi, $this>
     */
    public function kuitansi(): HasMany
    {
        return $this->hasMany(Kuitansi::class, 'sppd_id');
    }

    /**
     * Jejak tanda tangan digital pada dokumen SPPD.
     *
     * @return MorphMany<TandaTanganDigital, $this>
     */
    public function tandaTanganDigital(): MorphMany
    {
        return $this->morphMany(TandaTanganDigital::class, 'reference');
    }

    /**
     * Tanda tangan digital terakhir yang tersemat pada SPPD.
     */
    public function latestTandaTangan(): ?TandaTanganDigital
    {
        return $this->tandaTanganDigital()->latest('id')->first();
    }

    /**
     * Berkas SPJ terkait SPPD ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<Spj, $this>
     */
    public function spj(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Spj::class, 'sppd_id');
    }

    /**
     * Riwayat persetujuan dokumen ini.
     *
     * @return HasMany<ApprovalHistory, $this>
     */
    public function approvalHistories(): HasMany
    {
        return $this->hasMany(ApprovalHistory::class, 'reference_id')
            ->where('modul', 'sppd')
            ->orderBy('id');
    }

    /**
     * Menghitung durasi perjalanan dinas dalam hari (inklusif).
     */
    public function durasiHari(): int
    {
        if (! $this->tanggal_berangkat || ! $this->tanggal_kembali) {
            return 0;
        }

        return (int) $this->tanggal_berangkat->diffInDays($this->tanggal_kembali) + 1;
    }

    /**
     * Menghitung total seluruh biaya SPPD.
     */
    public function totalBiaya(): float
    {
        if (isset($this->biaya_sum_jumlah)) {
            return (float) $this->biaya_sum_jumlah;
        }

        return (float) $this->biaya->sum('jumlah');
    }

    /**
     * Format total biaya ke mata uang Rupiah.
     */
    public function totalBiayaFormatted(): string
    {
        return 'Rp '.number_format($this->totalBiaya(), 0, ',', '.');
    }

    /**
     * Menghitung total seluruh pengeluaran riil yang dicatat.
     */
    public function totalPengeluaranRiil(): float
    {
        if (isset($this->pengeluaran_riil_sum_nominal)) {
            return (float) $this->pengeluaran_riil_sum_nominal;
        }

        return (float) $this->pengeluaranRiil->sum('nominal');
    }

    /**
     * Format total pengeluaran riil ke mata uang Rupiah.
     */
    public function totalPengeluaranRiilFormatted(): string
    {
        return 'Rp '.number_format($this->totalPengeluaranRiil(), 0, ',', '.');
    }

    /**
     * Menghitung total pengeluaran riil yang sudah diverifikasi.
     */
    public function totalPengeluaranDiverifikasi(): float
    {
        return (float) $this->pengeluaranRiil
            ->where('status_verifikasi', PengeluaranRiil::STATUS_DIVERIFIKASI)
            ->sum('nominal');
    }

    /**
     * Format total pengeluaran diverifikasi ke mata uang Rupiah.
     */
    public function totalPengeluaranDiverifikasiFormatted(): string
    {
        return 'Rp '.number_format($this->totalPengeluaranDiverifikasi(), 0, ',', '.');
    }

    /**
     * Menghitung selisih antara total pengeluaran riil dengan estimasi biaya SPPD.
     */
    public function selisihPengeluaranTerhadapBiaya(): float
    {
        return $this->totalPengeluaranRiil() - $this->totalBiaya();
    }

    /**
     * Format selisih pengeluaran dalam mata uang Rupiah.
     */
    public function selisihPengeluaranFormatted(): string
    {
        $selisih = $this->selisihPengeluaranTerhadapBiaya();
        $prefix = $selisih > 0 ? '+Rp ' : ($selisih < 0 ? '-Rp ' : 'Rp ');

        return $prefix.number_format(abs($selisih), 0, ',', '.');
    }

    /**
     * Tentukan apakah total pengeluaran riil melebihi pagu/biaya SPPD.
     */
    public function isMelebihiBiayaSppd(): bool
    {
        return $this->totalPengeluaranRiil() > $this->totalBiaya();
    }

    /**
     * Pesan peringatan jika total pengeluaran riil melebihi pagu/biaya SPPD.
     */
    public function pesanPeringatanPengeluaranMelebihiPagu(): ?string
    {
        if (! $this->isMelebihiBiayaSppd()) {
            return null;
        }

        $totalRiil = $this->totalPengeluaranRiilFormatted();
        $totalBiaya = $this->totalBiayaFormatted();
        $selisih = 'Rp '.number_format($this->totalPengeluaranRiil() - $this->totalBiaya(), 0, ',', '.');

        return "Perhatian: Total pengeluaran riil ({$totalRiil}) melebihi estimasi biaya SPPD ({$totalBiaya}) sebesar {$selisih}.";
    }

    /**
     * Memeriksa apakah tanggal SPPD berada dalam rentang agenda terkait.
     */
    public function isRentangSesuaiAgenda(): bool
    {
        if (! $this->agenda || ! $this->tanggal_berangkat || ! $this->tanggal_kembali) {
            return true;
        }

        return $this->tanggal_berangkat->gte($this->agenda->tanggal_mulai)
            && $this->tanggal_kembali->lte($this->agenda->tanggal_selesai);
    }

    /**
     * Pesan peringatan jika tanggal pelaksanaan SPPD berbeda dengan agenda.
     */
    public function pesanPeringatanRentang(): ?string
    {
        if ($this->isRentangSesuaiAgenda() || ! $this->agenda) {
            return null;
        }

        $agendaMulai = $this->agenda->tanggal_mulai->translatedFormat('d M Y');
        $agendaSelesai = $this->agenda->tanggal_selesai->translatedFormat('d M Y');
        $sppdMulai = $this->tanggal_berangkat->translatedFormat('d M Y');
        $sppdSelesai = $this->tanggal_kembali->translatedFormat('d M Y');

        return "Peringatan: Tanggal pelaksanaan SPPD ({$sppdMulai} s.d. {$sppdSelesai}) berada di luar rentang jadwal agenda ({$agendaMulai} s.d. {$agendaSelesai}).";
    }

    /**
     * Scope untuk menyaring SPPD milik pengguna tertentu.
     *
     * @param  Builder<Sppd>  $query
     * @return Builder<Sppd>
     */
    public function scopeMilikPengguna(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
