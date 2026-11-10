<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\User;
use App\Services\JadwalService;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait ManagesAgenda
{
    /**
     * Get shared data for the agenda create/edit form.
     *
     * @return array<string, mixed>
     */
    protected function agendaFormOptions(bool $isAdmin, ?int $includeUserId = null): array
    {
        $cutiQuery = Cuti::query()->disetujui()->with('user:id,name,nip');
        if (! $isAdmin && auth()->check()) {
            $cutiQuery->where('user_id', auth()->id());
        }

        $daftarCuti = $cutiQuery
            ->orderBy('tanggal_mulai')
            ->get(['id', 'user_id', 'tanggal_mulai', 'tanggal_selesai', 'jenis_cuti', 'keterangan'])
            ->map(fn (Cuti $c): array => [
                'id' => $c->id,
                'user_id' => (string) $c->user_id,
                'pegawai' => $c->user?->name ?? '—',
                'nip' => $c->user?->nip ?? '—',
                'mulai' => $c->tanggal_mulai->format('Y-m-d'),
                'selesai' => $c->tanggal_selesai->format('Y-m-d'),
                'mulai_label' => $c->tanggal_mulai->translatedFormat('d M Y'),
                'selesai_label' => $c->tanggal_selesai->translatedFormat('d M Y'),
                'jenis_cuti' => $c->jenis_cuti,
                'keterangan' => $c->keterangan ?? '',
            ])
            ->values()
            ->all();

        $agendaQuery = Agenda::query()->with([
            'kegiatan:id,nama,tim_id',
            'kegiatan.tim:id,nama',
            'kecamatan:id,nama',
            'user:id,name,nip',
        ]);
        if (! $isAdmin && auth()->check()) {
            $agendaQuery->where('user_id', auth()->id());
        }

        $daftarAgendaEksisting = $agendaQuery
            ->orderBy('tanggal_mulai')
            ->get(['id', 'user_id', 'kegiatan_id', 'kecamatan_id', 'tujuan_lain', 'tanggal_mulai', 'tanggal_selesai', 'no_surat_tugas', 'keterangan'])
            ->map(fn (Agenda $a): array => [
                'id' => $a->id,
                'user_id' => (string) $a->user_id,
                'pegawai' => $a->user?->name ?? '—',
                'nip' => $a->user?->nip ?? '—',
                'kegiatan_nama' => $a->kegiatan?->nama ?? 'Kegiatan Tanpa Nama',
                'tim_nama' => $a->kegiatan?->tim?->nama ?? '—',
                'lokasi' => $a->kecamatan?->nama ? 'Kecamatan '.$a->kecamatan->nama : ($a->tujuan_lain ?: 'Dalam Kabupaten / Kantor BPS'),
                'mulai' => $a->tanggal_mulai->format('Y-m-d'),
                'selesai' => $a->tanggal_selesai->format('Y-m-d'),
                'mulai_label' => $a->tanggal_mulai->translatedFormat('d M Y'),
                'selesai_label' => $a->tanggal_selesai->translatedFormat('d M Y'),
                'rentang_label' => $a->tanggal_mulai->translatedFormat('d M Y') . ($a->tanggal_mulai->ne($a->tanggal_selesai) ? ' s.d. ' . $a->tanggal_selesai->translatedFormat('d M Y') : ''),
                'no_surat_tugas' => $a->no_surat_tugas ?? '',
                'keterangan' => $a->keterangan ?? '',
            ])
            ->values()
            ->all();

        return [
            'isAdmin' => $isAdmin,
            'daftarKegiatan' => Kegiatan::query()
                ->aktif()
                ->with('tim')
                ->orderBy('tim_id')
                ->orderBy('nama')
                ->get(),
            'daftarJenisKepentingan' => JenisKepentingan::query()
                ->aktif()
                ->orderBy('nama')
                ->get(),
            'daftarKecamatan' => Kecamatan::query()
                ->orderBy('kode')
                ->get(['id', 'kode', 'nama']),
            'pegawaiOptions' => $isAdmin
                ? $this->pegawaiSelectOptions($includeUserId)
                : [],
            'daftarCuti' => $daftarCuti,
            'daftarAgendaEksisting' => $daftarAgendaEksisting,
        ];
    }

    /**
     * Get searchable employee options for admin forms.
     *
     * @return array<int, array{value: string, label: string, nip: string, search: string}>
     */
    protected function pegawaiSelectOptions(?int $includeUserId = null): array
    {
        return User::query()
            ->where('role', Role::Pegawai->value)
            ->where(function ($query) use ($includeUserId): void {
                $query->where('is_active', true);

                if ($includeUserId !== null) {
                    $query->orWhereKey($includeUserId);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'nip'])
            ->map(fn (User $user): array => [
                'value' => (string) $user->id,
                'label' => $user->name.' - '.$user->nip,
                'nip' => (string) $user->nip,
                'search' => $user->name.' '.$user->nip,
            ])
            ->values()
            ->all();
    }

    /**
     * Build safe create-form defaults from calendar query parameters.
     *
     * @return array{prefillTanggalMulai: ?string, prefillTanggalSelesai: ?string, prefillUserId: ?int}
     */
    protected function agendaFormPrefill(Request $request, bool $isAdmin): array
    {
        $userId = null;

        if ($isAdmin) {
            $inputUserId = filter_var($request->query('user_id'), FILTER_VALIDATE_INT);

            if (
                is_int($inputUserId)
                && $inputUserId > 0
                && User::query()
                    ->whereKey($inputUserId)
                    ->where('role', Role::Pegawai->value)
                    ->where('is_active', true)
                    ->exists()
            ) {
                $userId = $inputUserId;
            }
        }

        return [
            'prefillTanggalMulai' => $this->parseTanggalPrefill($request->query('tanggal_mulai')),
            'prefillTanggalSelesai' => $this->parseTanggalPrefill($request->query('tanggal_selesai')),
            'prefillUserId' => $userId,
        ];
    }

    /**
     * Validate a strict Y-m-d query-string date without throwing.
     */
    private function parseTanggalPrefill(mixed $nilai): ?string
    {
        if (! is_string($nilai) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai) !== 1) {
            return null;
        }

        $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai);

        if ($tanggal === false || $tanggal->format('Y-m-d') !== $nilai) {
            return null;
        }

        return $nilai;
    }

    /**
     * Delete an agenda, its physical document files, and database records.
     */
    protected function deleteAgendaWithDokumentasi(Agenda $agenda): void
    {
        $agenda->loadMissing('dokumentasi');
        $paths = $agenda->dokumentasi->pluck('path')->filter()->values()->all();
        $directory = 'dokumentasi/'.$agenda->id;

        if ($paths !== []) {
            Storage::disk('dokumentasi')->delete($paths);
        }

        Storage::disk('dokumentasi')->deleteDirectory($directory);

        DB::transaction(fn () => $agenda->delete());
    }

    /**
     * Redirect after saving an agenda and include the period warning when needed.
     */
    protected function redirectAfterAgendaSave(Agenda $agenda, bool $isAdmin, bool $baru): RedirectResponse
    {
        $agenda->loadMissing('kegiatan');

        $diLuarPeriode = app(JadwalService::class)->diLuarPeriodeKegiatan(
            $agenda->kegiatan,
            $agenda->tanggal_mulai,
            $agenda->tanggal_selesai,
        );

        $route = $isAdmin ? 'admin.agenda.show' : 'agenda.show';
        $redirect = redirect()->route($route, $agenda);

        if ($diLuarPeriode) {
            return $redirect->with(
                'warning',
                'Agenda berhasil disimpan, tetapi tanggal pelaksanaan berada di luar periode kegiatan yang dipilih.'
            );
        }

        return $redirect->with(
            'success',
            $baru ? 'Agenda berhasil ditambahkan.' : 'Agenda berhasil diperbarui.'
        );
    }
}
