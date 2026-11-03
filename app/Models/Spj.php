<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Models\Concerns\Auditable;
use App\Notifications\SpjStatusChangedNotification;
use App\Services\AuditLogger;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int|null $sppd_id
 * @property int $agenda_id
 * @property string|null $nomor_spj
 * @property string $jenis_spj
 * @property string|float $total_diajukan
 * @property string|float|null $total_disetujui
 * @property string $status
 * @property CarbonInterface|null $tanggal_pengajuan
 * @property CarbonInterface|null $tanggal_pencairan
 * @property int $created_by
 * @property int|null $current_handler_id
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class Spj extends Model
{
    use Auditable, HasFactory;

    protected $table = 'spj';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DOKUMEN_DIPERIKSA = 'dokumen_diperiksa';
    public const STATUS_PERLU_REVISI = 'perlu_revisi';
    public const STATUS_DIVERIFIKASI = 'diverifikasi';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_PROSES_PENCAIRAN = 'proses_pencairan';
    public const STATUS_DICAIRKAN = 'dicairkan';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const ALL_STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_DIAJUKAN,
        self::STATUS_DOKUMEN_DIPERIKSA,
        self::STATUS_PERLU_REVISI,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DISETUJUI,
        self::STATUS_PROSES_PENCAIRAN,
        self::STATUS_DICAIRKAN,
        self::STATUS_DITOLAK,
        self::STATUS_DIBATALKAN,
    ];

    public const JENIS_SPJ = [
        'SPJ Perjalanan Dinas',
        'SPJ Kegiatan / Translok',
        'SPG / Honorarium',
        'Lainnya',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sppd_id',
        'agenda_id',
        'nomor_spj',
        'jenis_spj',
        'total_diajukan',
        'total_disetujui',
        'status',
        'tanggal_pengajuan',
        'tanggal_pencairan',
        'created_by',
        'current_handler_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_diajukan' => 'decimal:2',
            'total_disetujui' => 'decimal:2',
            'tanggal_pengajuan' => 'date',
            'tanggal_pencairan' => 'date',
        ];
    }

    /**
     * Relasi ke Agenda kegiatan induk.
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    /**
     * Relasi ke SPPD (opsional jika SPJ perjalanan dinas).
     *
     * @return BelongsTo<Sppd, $this>
     */
    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }

    /**
     * Pembuat SPJ (pegawai pelaksana).
     *
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Jejak tanda tangan digital pada dokumen SPJ.
     *
     * @return MorphMany<TandaTanganDigital, $this>
     */
    public function tandaTanganDigital(): MorphMany
    {
        return $this->morphMany(TandaTanganDigital::class, 'reference');
    }

    /**
     * Tanda tangan digital terakhir yang tersemat pada SPJ.
     */
    public function latestTandaTangan(): ?TandaTanganDigital
    {
        return $this->tandaTanganDigital()->latest('id')->first();
    }

    /**
     * Penanggung jawab / pemeriksa yang saat ini menangani dokumen.
     *
     * @return BelongsTo<User, $this>
     */
    public function currentHandler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_handler_id');
    }

    /**
     * Riwayat status penelusuran SPJ (Tracking).
     *
     * @return HasMany<SpjStatusHistory, $this>
     */
    public function histories(): HasMany
    {
        return $this->hasMany(SpjStatusHistory::class, 'spj_id')->orderBy('id');
    }

    /**
     * Berkas dokumen pertanggungjawaban pendukung.
     *
     * @return HasMany<SpjDokumen, $this>
     */
    public function dokumen(): HasMany
    {
        return $this->hasMany(SpjDokumen::class, 'spj_id');
    }

    /**
     * Riwayat persetujuan workflow generik.
     *
     * @return HasMany<ApprovalHistory, $this>
     */
    public function approvalHistories(): HasMany
    {
        return $this->hasMany(ApprovalHistory::class, 'reference_id')
            ->where('modul', 'spj')
            ->orderBy('id');
    }

    /**
     * Format nominal diajukan ke Rupiah.
     */
    public function nominalDiajukanFormatted(): string
    {
        return 'Rp '.number_format((float) $this->total_diajukan, 0, ',', '.');
    }

    /**
     * Format nominal disetujui ke Rupiah.
     */
    public function nominalDisetujuiFormatted(): string
    {
        if ($this->total_disetujui === null) {
            return '—';
        }

        return 'Rp '.number_format((float) $this->total_disetujui, 0, ',', '.');
    }

    /**
     * Tentukan apakah SPJ masih bisa disunting oleh pegawai.
     */
    public function isBisaDiedit(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_PERLU_REVISI], true);
    }

    /**
     * Tentukan apakah SPJ sudah final / selesai.
     */
    public function isSelesai(): bool
    {
        return in_array($this->status, [self::STATUS_DICAIRKAN, self::STATUS_DITOLAK, self::STATUS_DIBATALKAN], true);
    }

    /**
     * Memeriksa apakah pemrosesan SPJ sudah melewati batas waktu toleransi (SLA hari kerja).
     */
    public function isLewatBatasWaktu(int $toleransiHari = 3): bool
    {
        if ($this->isSelesai() || $this->status === self::STATUS_DRAFT) {
            return false;
        }

        $terakhirDiproses = $this->histories()->latest('id')->value('processed_at');
        $basisWaktu = $terakhirDiproses ? Carbon::parse($terakhirDiproses) : $this->updated_at;

        return $basisWaktu->diffInDays(now()) > $toleransiHari;
    }

    /**
     * Label representasi status SPJ.
     */
    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DOKUMEN_DIPERIKSA => 'Dokumen Diperiksa',
            self::STATUS_PERLU_REVISI => 'Perlu Revisi',
            self::STATUS_DIVERIFIKASI => 'Diverifikasi',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_PROSES_PENCAIRAN => 'Proses Pencairan',
            self::STATUS_DICAIRKAN => 'Dicairkan',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    /**
     * Warna badge status.
     */
    public function warnaBadgeStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'slate',
            self::STATUS_DIAJUKAN => 'blue',
            self::STATUS_DOKUMEN_DIPERIKSA => 'indigo',
            self::STATUS_PERLU_REVISI => 'amber',
            self::STATUS_DIVERIFIKASI => 'teal',
            self::STATUS_DISETUJUI => 'emerald',
            self::STATUS_PROSES_PENCAIRAN => 'purple',
            self::STATUS_DICAIRKAN => 'green',
            self::STATUS_DITOLAK => 'rose',
            self::STATUS_DIBATALKAN => 'gray',
            default => 'slate',
        };
    }

    /**
     * Indeks urutan langkah tracking SPJ (1 sampai 6) untuk stepper visual pelacakan.
     */
    public function trackingStepIndex(): int
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 1,
            self::STATUS_DIAJUKAN => 2,
            self::STATUS_DOKUMEN_DIPERIKSA => 3,
            self::STATUS_PERLU_REVISI => 2,
            self::STATUS_DIVERIFIKASI => 4,
            self::STATUS_DISETUJUI => 5,
            self::STATUS_PROSES_PENCAIRAN => 5,
            self::STATUS_DICAIRKAN => 6,
            self::STATUS_DITOLAK, self::STATUS_DIBATALKAN => 0,
            default => 1,
        };
    }

    /**
     * Lakukan transisi status SPJ dengan pencatatan komprehensif:
     * 1. Update status SPJ & timestamps
     * 2. spj_status_histories
     * 3. approval_histories
     * 4. audit_logs
     * 5. notifikasi internal aplikasi
     */
    public function transisiKe(
        string $statusBaru,
        ?string $catatan = null,
        ?User $actor = null,
        ?string $tanggalPencairan = null,
        ?float $totalDisetujui = null,
    ): void {
        $actor ??= auth()->user();
        $statusLama = $this->status;

        if ($statusBaru === self::STATUS_PERLU_REVISI && empty(trim((string) $catatan))) {
            throw ValidationException::withMessages([
                'catatan' => 'Catatan revisi wajib diisi untuk mengembalikan SPJ.',
            ]);
        }

        if ($statusBaru === self::STATUS_DITOLAK && empty(trim((string) $catatan))) {
            throw ValidationException::withMessages([
                'catatan' => 'Alasan penolakan wajib diisi untuk menolak SPJ.',
            ]);
        }

        if ($statusBaru === self::STATUS_DICAIRKAN && empty($tanggalPencairan) && empty($this->tanggal_pencairan)) {
            throw ValidationException::withMessages([
                'tanggal_pencairan' => 'Tanggal pencairan wajib diisi saat menandai SPJ dicairkan.',
            ]);
        }

        $updateData = [
            'status' => $statusBaru,
            'current_handler_id' => $actor?->id,
        ];

        if ($statusBaru === self::STATUS_DIAJUKAN && ! $this->tanggal_pengajuan) {
            $updateData['tanggal_pengajuan'] = now()->format('Y-m-d');
        }

        if ($statusBaru === self::STATUS_DICAIRKAN) {
            $updateData['tanggal_pencairan'] = $tanggalPencairan ?? now()->format('Y-m-d');
        }

        if ($totalDisetujui !== null) {
            $updateData['total_disetujui'] = $totalDisetujui;
        } elseif ($statusBaru === self::STATUS_DISETUJUI && $this->total_disetujui === null) {
            $updateData['total_disetujui'] = $this->total_diajukan;
        }

        $this->update($updateData);

        // 1. spj_status_histories
        $this->histories()->create([
            'status' => $statusBaru,
            'catatan' => $catatan,
            'diproses_oleh' => $actor?->id,
            'processed_at' => now(),
        ]);

        // 2. approval_histories
        $statusApproval = match ($statusBaru) {
            self::STATUS_DRAFT => ApprovalStatus::Draft,
            self::STATUS_DIAJUKAN => ApprovalStatus::Diajukan,
            self::STATUS_DOKUMEN_DIPERIKSA => ApprovalStatus::Diperiksa,
            self::STATUS_PERLU_REVISI => ApprovalStatus::Revisi,
            self::STATUS_DIVERIFIKASI => ApprovalStatus::Diperiksa,
            self::STATUS_DISETUJUI => ApprovalStatus::Disetujui,
            self::STATUS_PROSES_PENCAIRAN => ApprovalStatus::Disetujui,
            self::STATUS_DICAIRKAN => ApprovalStatus::Selesai,
            self::STATUS_DITOLAK => ApprovalStatus::Ditolak,
            self::STATUS_DIBATALKAN => ApprovalStatus::Dibatalkan,
            default => ApprovalStatus::Diajukan,
        };

        ApprovalHistory::create([
            'modul' => 'spj',
            'reference_type' => $this->getMorphClass(),
            'reference_id' => $this->id,
            'status' => $statusApproval,
            'catatan' => $catatan,
            'acted_by' => $actor?->id,
            'acted_at' => now(),
        ]);

        // 3. audit_logs
        $aksiAudit = match ($statusBaru) {
            self::STATUS_DIAJUKAN => 'submit',
            self::STATUS_DOKUMEN_DIPERIKSA => 'verifikasi',
            self::STATUS_PERLU_REVISI => 'revisi',
            self::STATUS_DIVERIFIKASI => 'verifikasi',
            self::STATUS_DISETUJUI => 'setujui',
            self::STATUS_PROSES_PENCAIRAN => 'proses_pencairan',
            self::STATUS_DICAIRKAN => 'pencairan',
            self::STATUS_DITOLAK => 'tolak',
            self::STATUS_DIBATALKAN => 'batal',
            default => 'ubah_status',
        };

        app(AuditLogger::class)->catat(
            'spj',
            $aksiAudit,
            $this,
            ['status' => $statusLama],
            [
                'status' => $statusBaru,
                'catatan' => $catatan,
                'total_disetujui' => $this->total_disetujui,
                'tanggal_pencairan' => $this->tanggal_pencairan,
            ],
            $actor?->id
        );

        // 4. Notifikasi internal ke pembuat SPJ (jika aktor bukan pembuatnya sendiri)
        if ($this->pembuat && (! $actor || $actor->id !== $this->pembuat->id)) {
            $this->pembuat->notify(new SpjStatusChangedNotification($this, $statusBaru, $catatan));
        }
    }

    /**
     * Inisialisasi daftar checklist dokumen standar untuk SPJ baru.
     */
    public function inisialisasiChecklistDokumen(): void
    {
        $checklistStandar = match ($this->jenis_spj) {
            'SPG / Honorarium' => [
                ['jenis_dokumen' => 'Surat Keputusan / Surat Tugas', 'is_required' => true],
                ['jenis_dokumen' => 'Daftar Penerima Honorarium & Tanda Tangan', 'is_required' => true],
                ['jenis_dokumen' => 'Bukti Potong Pajak (PPh 21)', 'is_required' => true],
                ['jenis_dokumen' => 'Laporan Hasil Pekerjaan / Berita Acara Serah Terima', 'is_required' => false],
            ],
            'SPJ Kegiatan / Translok' => [
                ['jenis_dokumen' => 'Surat Tugas Kegiatan', 'is_required' => true],
                ['jenis_dokumen' => 'Daftar Hadir / Absensi Peserta', 'is_required' => true],
                ['jenis_dokumen' => 'Kuitansi Pembayaran Translok / Akomodasi', 'is_required' => true],
                ['jenis_dokumen' => 'Laporan Pelaksanaan Kegiatan', 'is_required' => true],
                ['jenis_dokumen' => 'Foto Dokumentasi Kegiatan', 'is_required' => true],
            ],
            default => [
                ['jenis_dokumen' => 'Surat Tugas Perjalanan Dinas', 'is_required' => true],
                ['jenis_dokumen' => 'Lembar SPPD yang Telah Ditandatangani / Cap', 'is_required' => true],
                ['jenis_dokumen' => 'Kuitansi & Bukti Pengeluaran Riil (Tiket/Hotel/BBM)', 'is_required' => true],
                ['jenis_dokumen' => 'Laporan Hasil Perjalanan Dinas', 'is_required' => true],
                ['jenis_dokumen' => 'Foto Dokumentasi di Lokasi Tugas', 'is_required' => true],
                ['jenis_dokumen' => 'Daftar Pengeluaran Riil', 'is_required' => false],
            ],
        };

        foreach ($checklistStandar as $item) {
            $this->dokumen()->firstOrCreate(
                ['jenis_dokumen' => $item['jenis_dokumen']],
                ['is_required' => $item['is_required']]
            );
        }
    }
}
