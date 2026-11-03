<?php

namespace App\Models;

use Database\Factories\PengaturanLaporanFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_penandatangan', 'jabatan_penandatangan', 'tempat_cetak'])]
class PengaturanLaporan extends Model
{
    /** @use HasFactory<PengaturanLaporanFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'pengaturan_laporan';
}


