<?php

namespace App\Enums;

enum ApprovalStatus: string
{
    case Draft = 'draft';
    case Diajukan = 'diajukan';
    case Diperiksa = 'diperiksa';
    case Revisi = 'revisi';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    /**
     * Get the human-readable status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Diajukan => 'Diajukan',
            self::Diperiksa => 'Diperiksa',
            self::Revisi => 'Revisi',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Get the Tailwind badge classes for the status.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-600 ring-slate-200',
            self::Diajukan => 'bg-blue-50 text-blue-700 ring-blue-200',
            self::Diperiksa => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::Revisi => 'bg-orange-50 text-orange-700 ring-orange-200',
            self::Disetujui => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            self::Ditolak => 'bg-red-50 text-red-700 ring-red-200',
            self::Selesai => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::Dibatalkan => 'bg-slate-100 text-slate-500 ring-slate-200',
        };
    }
}
