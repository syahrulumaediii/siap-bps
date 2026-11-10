<?php

namespace App\Services;

use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MasterDataUsageService
{
    /**
     * Determine whether a team still has employees or activities.
     */
    public function isTimInUse(Tim $tim): bool
    {
        return $tim->users()->withTrashed()->exists()
            || $tim->kegiatan()->withTrashed()->exists();
    }

    /**
     * Determine whether a subdistrict is already used by an agenda.
     */
    public function isKecamatanInUse(Kecamatan $kecamatan): bool
    {
        return $this->agendaHasColumnValue('kecamatan_id', $kecamatan->getKey());
    }

    /**
     * Determine whether an importance type is already used by an agenda.
     */
    public function isJenisKepentinganInUse(JenisKepentingan $jenisKepentingan): bool
    {
        return $this->agendaHasColumnValue('jenis_kepentingan_id', $jenisKepentingan->getKey());
    }

    /**
     * Determine whether an activity is already used by an agenda.
     */
    public function isKegiatanInUse(Kegiatan $kegiatan): bool
    {
        return $this->agendaHasColumnValue('kegiatan_id', $kegiatan->getKey());
    }

    /**
     * Determine whether an employee is referenced by agenda or leave data.
     *
     * Agenda and cuti will be introduced in Stage 3. The schema checks keep
     * this guard usable without requiring those tables to exist yet.
     */
    public function isPegawaiInUse(User $user): bool
    {
        return $this->agendaHasColumnValue('user_id', $user->getKey())
            || $this->agendaHasColumnValue('created_by', $user->getKey())
            || $this->tableHasColumnValue('cuti', 'user_id', $user->getKey())
            || $this->tableHasColumnValue('tim', 'kepala_tim_id', $user->getKey());
    }

    /**
     * Check a foreign key value in the agenda table when it exists.
     */
    private function agendaHasColumnValue(string $column, int $id): bool
    {
        return $this->tableHasColumnValue('agenda', $column, $id);
    }

    /**
     * Check a foreign key value in a table when both table and column exist.
     */
    private function tableHasColumnValue(string $table, string $column, int $id): bool
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return false;
        }

        return DB::table($table)->where($column, $id)->exists();
    }
}
