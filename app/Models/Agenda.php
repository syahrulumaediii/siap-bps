<?php

namespace App\Models;

use Database\Factories\AgendaFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'kegiatan_id',
    'jenis_kepentingan_id',
    'kecamatan_id',
    'tujuan_lain',
    'tanggal_mulai',
    'tanggal_selesai',
    'no_surat_tugas',
    'keterangan',
    'laporan',
    'created_by',
])]
class Agenda extends Model
{
    /** @use HasFactory<AgendaFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'agenda';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    /**
     * Booted method: otomatis buat pengeluaran riil & kuitansi saat agenda dibuat.
     */
    protected static function booted(): void
    {
        static::created(function (Agenda $agenda): void {
            app(\App\Services\AgendaPengeluaranSyncService::class)->sinkronkan($agenda);
        });
    }

    /**
     * Pastikan data pengeluaran riil dan kuitansi otomatis tersinkronkan.
     */
    public function pastikanPengeluaranDanKuitansiTersinkron(): void
    {
        if ($this->pengeluaranRiil()->count() === 0) {
            app(\App\Services\AgendaPengeluaranSyncService::class)->sinkronkan($this);
            $this->unsetRelation('pengeluaranRiil');
            $this->unsetRelation('kuitansi');
        }
    }

    /**
     * Pegawai pemilik agenda.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kegiatan yang dijalankan.
     *
     * @return BelongsTo<Kegiatan, $this>
     */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class)->withTrashed();
    }

    /**
     * Jenis kepentingan agenda.
     *
     * @return BelongsTo<JenisKepentingan, $this>
     */
    public function jenisKepentingan(): BelongsTo
    {
        return $this->belongsTo(JenisKepentingan::class);
    }

    /**
     * Kecamatan tujuan agenda bila berada di Kabupaten Cirebon.
     *
     * @return BelongsTo<Kecamatan, $this>
     */
    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    /**
     * Pengguna yang membuat agenda.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * Dokumentasi milik agenda.
     *
     * @return HasMany<Dokumentasi, $this>
     */
    public function dokumentasi(): HasMany
    {
        return $this->hasMany(Dokumentasi::class);
    }

    /**
     * Apakah laporan kegiatan sudah diisi.
     */
    public function sudahAdaLaporan(): bool
    {
        return filled($this->laporan);
    }

    /**
     * Label tujuan agenda.
     */
    public function tujuanLabel(): string
    {
        $tujuan = [];

        if ($this->kecamatan !== null) {
            $tujuan[] = $this->kecamatan->nama;
        }

        if (filled($this->tujuan_lain)) {
            $tujuan[] = $this->tujuan_lain;
        }

        return $tujuan !== [] ? implode(' - ', $tujuan) : '-';
    }

    /**
     * Label rentang tanggal agenda.
     */
    public function tanggalLabel(): string
    {
        if ($this->tanggal_mulai->isSameDay($this->tanggal_selesai)) {
            return $this->tanggal_mulai->translatedFormat('j F Y');
        }

        return $this->tanggal_mulai->translatedFormat('j F Y')
            . ' s.d. '
            . $this->tanggal_selesai->translatedFormat('j F Y');
    }

    /**
     * Alias rentang tanggal untuk konsistensi API dokumen.
     */
    public function rentangTanggal(): string
    {
        return $this->tanggalLabel();
    }

    /**
     * Rincian pengeluaran riil untuk agenda kegiatan ini.
     *
     * @return HasMany<PengeluaranRiil, $this>
     */
    public function pengeluaranRiil(): HasMany
    {
        return $this->hasMany(PengeluaranRiil::class, 'agenda_id');
    }

    /**
     * Kuitansi pembayaran untuk agenda kegiatan ini.
     *
     * @return HasMany<Kuitansi, $this>
     */
    public function kuitansi(): HasMany
    {
        return $this->hasMany(Kuitansi::class, 'agenda_id');
    }

    /**
     * Kuitansi terakhir untuk agenda ini.
     */
    public function latestKuitansi(): ?Kuitansi
    {
        return $this->kuitansi()->latest('id')->first();
    }

    /**
     * Total seluruh pengeluaran riil tercatat pada agenda ini.
     */
    public function totalPengeluaranRiil(): float
    {
        return (float) $this->pengeluaranRiil()->sum('nominal');
    }

    /**
     * Format Rupiah total pengeluaran riil.
     */
    public function totalPengeluaranRiilFormatted(): string
    {
        return 'Rp ' . number_format($this->totalPengeluaranRiil(), 0, ',', '.');
    }

    /**
     * Durasi agenda secara inklusif dalam hari.
     */
    public function durasiHari(): int
    {
        return (int) $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    /**
     * Scope agenda yang beririsan dengan rentang tanggal.
     *
     * @param  Builder<Agenda>  $query
     * @return Builder<Agenda>
     */
    public function scopeBeririsanDengan(Builder $query, mixed $tanggalMulai, mixed $tanggalSelesai): Builder
    {
        return $query
            ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
    }

    /**
     * Scope agenda tanpa laporan kegiatan.
     *
     * @param  Builder<Agenda>  $query
     * @return Builder<Agenda>
     */
    public function scopeTanpaLaporan(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->whereNull('laporan')->orWhere('laporan', '');
        });
    }

    /**
     * Scope agenda yang sudah memiliki laporan kegiatan.
     *
     * @param  Builder<Agenda>  $query
     * @return Builder<Agenda>
     */
    public function scopeDenganLaporan(Builder $query): Builder
    {
        return $query->whereNotNull('laporan')->where('laporan', '!=', '');
    }
}
