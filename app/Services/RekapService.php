<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RekapService
{
    private const PER_PAGE = 15;

    /**
     * Cache filter options for the current request.
     *
     * @var array<string, mixed>|null
     */
    private ?array $opsiFilter = null;

    /**
     * Get the administrator dashboard summary.
     *
     * @return array<string, int>
     */
    public function getRingkasanDashboardAdmin(): array
    {
        $today = now();
        $mulaiBulan = $today->copy()->startOfMonth();
        $akhirBulan = $today->copy()->endOfMonth();
        $agendaBulan = Agenda::query()
            ->beririsanDengan($mulaiBulan->toDateString(), $akhirBulan->toDateString())
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        return [
            'total_pegawai_aktif' => User::query()
                ->aktif()
                ->where('role', Role::Pegawai->value)
                ->count(),
            'agenda_bulan_berjalan' => $agendaBulan->count(),
            'agenda_hari_ini' => Agenda::query()
                ->whereDate('tanggal_mulai', '<=', $today->toDateString())
                ->whereDate('tanggal_selesai', '>=', $today->toDateString())
                ->count(),
            'pegawai_cuti_hari_ini' => Cuti::query()
                ->disetujui()
                ->whereDate('tanggal_mulai', '<=', $today->toDateString())
                ->whereDate('tanggal_selesai', '>=', $today->toDateString())
                ->distinct()
                ->count('user_id'),
            'agenda_belum_laporan' => Agenda::query()->tanpaLaporan()->count(),
            'total_hari_kegiatan_bulan_berjalan' => $this->sumHari(
                $agendaBulan,
                ['mulai' => $mulaiBulan, 'selesai' => $akhirBulan]
            ),
        ];
    }

    /**
     * Get the five nearest agendas for the admin dashboard.
     *
     * @return EloquentCollection<int, Agenda>
     */
    public function getAgendaTerdekatAdmin(int $limit = 5): EloquentCollection
    {
        return Agenda::query()
            ->with(['user', 'kegiatan', 'jenisKepentingan', 'kecamatan'])
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the five nearest leave records for the admin dashboard.
     *
     * @return EloquentCollection<int, Cuti>
     */
    public function getCutiTerdekatAdmin(int $limit = 5): EloquentCollection
    {
        return Cuti::query()
            ->disetujui()
            ->with('user')
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the latest agendas that do not have a report.
     *
     * @return EloquentCollection<int, Agenda>
     */
    public function getAgendaTanpaLaporanTerbaruAdmin(int $limit = 5): EloquentCollection
    {
        return Agenda::query()
            ->with(['user', 'kegiatan'])
            ->tanpaLaporan()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get monthly agenda counts for a year, always returning twelve months.
     *
     * @return array<int, array{bulan: int, label: string, jumlah: int, persentase: float}>
     */
    public function getGrafikAgendaPerBulan(int $tahun): array
    {
        $mulaiTahun = Carbon::create($tahun, 1, 1, 0, 0, 0, config('app.timezone'))->startOfDay();
        $akhirTahun = Carbon::create($tahun, 12, 31, 0, 0, 0, config('app.timezone'))->startOfDay();
        $agenda = Agenda::query()
            ->whereDate('tanggal_mulai', '<=', $akhirTahun->toDateString())
            ->whereDate('tanggal_selesai', '>=', $mulaiTahun->toDateString())
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        $grafik = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $awalBulan = Carbon::create($tahun, $bulan, 1, 0, 0, 0, config('app.timezone'))->startOfDay();
            $akhirBulan = $awalBulan->copy()->endOfMonth();
            $jumlah = $agenda
                ->filter(
                    fn (Agenda $item): bool => $item->tanggal_mulai->lte($akhirBulan)
                        && $item->tanggal_selesai->gte($awalBulan)
                )
                ->count();

            $grafik[] = [
                'bulan' => $bulan,
                'label' => $awalBulan->translatedFormat('F'),
                'jumlah' => $jumlah,
                'persentase' => 0.0,
            ];
        }

        $nilaiMaksimal = max(array_column($grafik, 'jumlah'));

        return array_map(function (array $item) use ($nilaiMaksimal): array {
            $item['persentase'] = $nilaiMaksimal > 0
                ? round(($item['jumlah'] / $nilaiMaksimal) * 100, 2)
                : 0.0;

            return $item;
        }, $grafik);
    }

    /**
     * Get agenda counts by activity team, including teams with zero agendas.
     *
     * @return array<int, array{tim_id: int, nama: string, warna: string, jumlah: int, persentase: float}>
     */
    public function getGrafikAgendaPerTim(int $tahun): array
    {
        $mulaiTahun = Carbon::create($tahun, 1, 1, 0, 0, 0, config('app.timezone'))->startOfDay();
        $akhirTahun = Carbon::create($tahun, 12, 31, 0, 0, 0, config('app.timezone'))->startOfDay();
        $jumlahPerTim = Agenda::query()
            ->join('kegiatan', 'kegiatan.id', '=', 'agenda.kegiatan_id')
            ->whereDate('agenda.tanggal_mulai', '<=', $akhirTahun->toDateString())
            ->whereDate('agenda.tanggal_selesai', '>=', $mulaiTahun->toDateString())
            ->select('kegiatan.tim_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kegiatan.tim_id')
            ->pluck('jumlah', 'kegiatan.tim_id');

        $grafik = Tim::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'warna'])
            ->map(fn (Tim $tim): array => [
                'tim_id' => $tim->id,
                'nama' => $tim->nama,
                'warna' => $tim->warna ?: '#2563EB',
                'jumlah' => (int) ($jumlahPerTim[$tim->id] ?? 0),
                'persentase' => 0.0,
            ])
            ->values()
            ->all();

        $nilaiMaksimal = $grafik !== [] ? max(array_column($grafik, 'jumlah')) : 0;

        return array_map(function (array $item) use ($nilaiMaksimal): array {
            $item['persentase'] = $nilaiMaksimal > 0
                ? round(($item['jumlah'] / $nilaiMaksimal) * 100, 2)
                : 0.0;

            return $item;
        }, $grafik);
    }

    /**
     * Get the employee dashboard summary for one user only.
     *
     * @return array<string, int>
     */
    public function getRingkasanDashboardPegawai(User $user): array
    {
        $today = now();
        $mulaiBulan = $today->copy()->startOfMonth();
        $akhirBulan = $today->copy()->endOfMonth();
        $mulaiTahun = $today->copy()->startOfYear();
        $akhirTahun = $today->copy()->endOfYear();

        $agendaBulan = $user->agenda()
            ->beririsanDengan($mulaiBulan->toDateString(), $akhirBulan->toDateString())
            ->get(['tanggal_mulai', 'tanggal_selesai']);
        $cutiTahun = $user->cuti()
            ->whereDate('tanggal_mulai', '<=', $akhirTahun->toDateString())
            ->whereDate('tanggal_selesai', '>=', $mulaiTahun->toDateString())
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        return [
            'agenda_bulan_berjalan' => $agendaBulan->count(),
            'total_hari_kegiatan_bulan_berjalan' => $this->sumHari(
                $agendaBulan,
                ['mulai' => $mulaiBulan, 'selesai' => $akhirBulan]
            ),
            'total_hari_cuti_tahun_berjalan' => $this->sumHari(
                $cutiTahun,
                ['mulai' => $mulaiTahun, 'selesai' => $akhirTahun]
            ),
            'agenda_belum_laporan' => $user->agenda()->tanpaLaporan()->count(),
        ];
    }

    /**
     * Get the nearest agendas for one employee.
     *
     * @return EloquentCollection<int, Agenda>
     */
    public function getAgendaTerdekatPegawai(User $user, int $limit = 5): EloquentCollection
    {
        return $user->agenda()
            ->with(['kegiatan.tim', 'jenisKepentingan', 'kecamatan'])
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the nearest leave records for one employee.
     *
     * @return EloquentCollection<int, Cuti>
     */
    public function getCutiTerdekatPegawai(User $user, int $limit = 3): EloquentCollection
    {
        return $user->cuti()
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get options used by the recap filters.
     *
     * @return array<string, mixed>
     */
    public function getOpsiFilter(): array
    {
        if ($this->opsiFilter !== null) {
            return $this->opsiFilter;
        }

        return $this->opsiFilter = [
            'daftarTim' => Tim::query()->orderBy('nama')->get(['id', 'nama']),
            'daftarPegawai' => User::query()
                ->where('role', Role::Pegawai->value)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'nip']),
            'daftarKegiatan' => Kegiatan::query()
                ->orderBy('nama')
                ->get(['id', 'nama', 'tahun', 'kode', 'is_active']),
            'daftarJenisKepentingan' => JenisKepentingan::query()
                ->orderBy('nama')
                ->get(['id', 'nama', 'is_active']),
        ];
    }

    /**
     * Get agenda recap data by activity.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    public function getRekapKegiatan(array $filter): array
    {
        $periode = $this->resolvePeriode($filter);
        $base = $this->agendaBaseQuery($filter, $periode, 'kegiatan');
        $ringkasan = $this->ringkasanAgenda($base, $periode);
        $daftarAgenda = $this->paginateAgenda(
            (clone $base)->orderBy('tanggal_mulai')->orderBy('id'),
            $periode
        );

        return [
            'periode' => $this->periodeView($periode),
            'ringkasan' => $ringkasan,
            'daftarAgenda' => $daftarAgenda,
            'labelFilterTujuan' => $this->labelFilterTujuan($filter),
        ];
    }

    /**
     * Get agenda recap data by employee.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    public function getRekapPegawai(array $filter): array
    {
        $periode = $this->resolvePeriode($filter);
        $base = $this->agendaBaseQuery($filter, $periode, 'pegawai');
        $ringkasan = $this->ringkasanAgenda($base, $periode);

        $teratas = (clone $base)
            ->selectRaw('user_id, COUNT(*) as jumlah')
            ->groupBy('user_id')
            ->orderByDesc('jumlah')
            ->orderBy('user_id')
            ->first();

        $pegawaiTerbanyak = $teratas
            ? [
                'nama' => User::query()->whereKey($teratas->user_id)->value('name'),
                'jumlah' => (int) $teratas->jumlah,
            ]
            : null;

        $daftarAgenda = $this->paginateAgenda(
            (clone $base)
                ->orderBy(User::query()->select('name')->whereColumn('users.id', 'agenda.user_id'))
                ->orderBy('tanggal_mulai')
                ->orderBy('id'),
            $periode
        );

        return [
            'periode' => $this->periodeView($periode),
            'ringkasan' => [
                ...$ringkasan,
                'pegawai_terbanyak' => $pegawaiTerbanyak,
            ],
            'daftarAgenda' => $daftarAgenda,
        ];
    }

    /**
     * Get every activity-recap agenda for a Word export.
     *
     * @param  array<string, mixed>  $filter
     * @return EloquentCollection<int, Agenda>
     */
    public function getAgendaRekapKegiatan(array $filter): EloquentCollection
    {
        $periode = $this->resolvePeriode($filter);

        $agenda = $this->agendaBaseQuery($filter, $periode, 'kegiatan')
            ->with($this->relasiRekapAgenda())
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        return $this->tandaiDurasiEfektif($agenda, $periode);
    }

    /**
     * Get every employee-recap agenda for a Word export.
     *
     * @param  array<string, mixed>  $filter
     * @return EloquentCollection<int, Agenda>
     */
    public function getAgendaRekapPegawai(array $filter): EloquentCollection
    {
        $periode = $this->resolvePeriode($filter);

        $agenda = $this->agendaBaseQuery($filter, $periode, 'pegawai')
            ->with($this->relasiRekapAgenda())
            ->orderBy(User::query()->select('name')->whereColumn('users.id', 'agenda.user_id'))
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        return $this->tandaiDurasiEfektif($agenda, $periode);
    }

    /**
     * Get the monthly employee schedule matrix.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    public function getRekapPeriode(array $filter): array
    {
        $periode = $this->resolvePeriode($filter, true);
        $tampilkanHariIni = $periode['tahun'] === now()->year
            && $periode['bulan'] === now()->month;

        $pegawai = User::query()
            ->where('role', Role::Pegawai->value)
            ->where('is_active', true)
            ->with('tim:id,nama,warna')
            ->when(
                filled($filter['tim_id'] ?? null),
                fn (Builder $query) => $query->where('tim_id', (int) $filter['tim_id'])
            )
            ->when(
                filled($filter['pegawai_id'] ?? null),
                fn (Builder $query) => $query->whereKey((int) $filter['pegawai_id'])
            )
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'tim_id']);

        $tanggal = [];
        $tanggalHariIni = now()->toDateString();

        for ($date = $periode['mulai']->copy(); $date->lte($periode['selesai']); $date->addDay()) {
            $tanggal[] = [
                'tanggal' => $date->toDateString(),
                'hari_ke' => $date->day,
                'nama_hari' => $date->translatedFormat('D'),
                'akhir_pekan' => $date->isWeekend(),
                'hari_ini' => $tampilkanHariIni && $date->toDateString() === $tanggalHariIni,
            ];
        }

        $agendaPerPengguna = [];
        $cutiPerPengguna = [];
        $idPengguna = $pegawai->pluck('id')->all();

        if ($idPengguna !== []) {
            $agenda = Agenda::query()
                ->with(['kegiatan:id,nama,kode,warna', 'kecamatan:id,kode,nama'])
                ->whereIn('user_id', $idPengguna)
                ->whereDate('tanggal_mulai', '<=', $periode['selesai']->toDateString())
                ->whereDate('tanggal_selesai', '>=', $periode['mulai']->toDateString())
                ->get();

            foreach ($agenda as $item) {
                $mulai = $item->tanggal_mulai->lt($periode['mulai'])
                    ? $periode['mulai']->copy()
                    : $item->tanggal_mulai->copy();
                $selesai = $item->tanggal_selesai->gt($periode['selesai'])
                    ? $periode['selesai']->copy()
                    : $item->tanggal_selesai->copy();

                for ($hari = $mulai; $hari->lte($selesai); $hari->addDay()) {
                    $kunci = $hari->toDateString();

                    if (! isset($agendaPerPengguna[$item->user_id][$kunci])) {
                        $agendaPerPengguna[$item->user_id][$kunci] = $item;
                    }
                }
            }

            $cuti = Cuti::query()
                ->whereIn('user_id', $idPengguna)
                ->whereDate('tanggal_mulai', '<=', $periode['selesai']->toDateString())
                ->whereDate('tanggal_selesai', '>=', $periode['mulai']->toDateString())
                ->get();

            foreach ($cuti as $item) {
                $mulai = $item->tanggal_mulai->lt($periode['mulai'])
                    ? $periode['mulai']->copy()
                    : $item->tanggal_mulai->copy();
                $selesai = $item->tanggal_selesai->gt($periode['selesai'])
                    ? $periode['selesai']->copy()
                    : $item->tanggal_selesai->copy();

                for ($hari = $mulai; $hari->lte($selesai); $hari->addDay()) {
                    $kunci = $hari->toDateString();

                    if (! isset($cutiPerPengguna[$item->user_id][$kunci])) {
                        $cutiPerPengguna[$item->user_id][$kunci] = $item;
                    }
                }
            }
        }

        $baris = [];
        $totalHariAgenda = 0;
        $totalHariCuti = 0;
        $pegawaiDenganAgenda = 0;

        foreach ($pegawai as $orang) {
            $agendaTanggal = $agendaPerPengguna[$orang->id] ?? [];
            $cutiTanggal = $cutiPerPengguna[$orang->id] ?? [];
            $sel = [];

            foreach ($tanggal as $itemTanggal) {
                $kunci = $itemTanggal['tanggal'];
                $agenda = $agendaTanggal[$kunci] ?? null;
                $cuti = $cutiTanggal[$kunci] ?? null;

                if ($agenda === null && $cuti === null) {
                    $sel[$kunci] = null;

                    continue;
                }

                if ($agenda !== null && $cuti !== null) {
                    $sel[$kunci] = [
                        'label' => '!',
                        'warna' => '#DC2626',
                        'bentrok' => true,
                        'tooltip' => 'Bentrok: '.$agenda->kegiatan->nama
                            .' | Cuti: '.$cuti->jenis_cuti,
                    ];

                    continue;
                }

                if ($agenda !== null) {
                    $sel[$kunci] = [
                        'label' => filled($agenda->kegiatan->kode)
                            ? (string) $agenda->kegiatan->kode
                            : mb_substr($agenda->kegiatan->nama, 0, 8),
                        'warna' => $agenda->kegiatan->warna ?: '#2563EB',
                        'bentrok' => false,
                        'tooltip' => $agenda->kegiatan->nama
                            .' | Tujuan: '.$agenda->tujuanLabel()
                            .' | Tanggal: '.$agenda->tanggalLabel(),
                    ];

                    continue;
                }

                $sel[$kunci] = [
                    'label' => 'CT',
                    'warna' => '#9CA3AF',
                    'bentrok' => false,
                    'tooltip' => 'Cuti: '.$cuti->jenis_cuti
                        .' | Tanggal: '.$cuti->tanggalLabel(),
                ];
            }

            $jumlahHariAgenda = count($agendaTanggal);
            $jumlahHariCuti = count($cutiTanggal);
            $totalHariAgenda += $jumlahHariAgenda;
            $totalHariCuti += $jumlahHariCuti;
            $pegawaiDenganAgenda += $jumlahHariAgenda > 0 ? 1 : 0;

            $baris[] = [
                'pegawai' => $orang,
                'agenda_per_tanggal' => $agendaTanggal,
                'cuti_per_tanggal' => $cutiTanggal,
                'sel' => $sel,
                'total_hari_agenda' => $jumlahHariAgenda,
                'total_hari_cuti' => $jumlahHariCuti,
            ];
        }

        return [
            'periode' => $this->periodeView($periode),
            'tanggal' => $tanggal,
            'baris' => $baris,
            'ringkasan' => [
                'total_pegawai' => $pegawai->count(),
                'pegawai_dengan_agenda' => $pegawaiDenganAgenda,
                'total_hari_agenda' => $totalHariAgenda,
                'total_hari_cuti' => $totalHariCuti,
            ],
        ];
    }

    /**
     * Get recap data grouped by destination.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    public function getRekapTujuan(array $filter): array
    {
        $periode = $this->resolvePeriode($filter);
        $base = $this->agendaBaseQuery($filter, $periode, 'kegiatan');
        $records = (clone $base)
            ->with('kecamatan:id,kode,nama')
            ->get(['id', 'user_id', 'kecamatan_id', 'tujuan_lain', 'tanggal_mulai', 'tanggal_selesai']);

        $kelompok = [];

        foreach ($records as $record) {
            if ($record->kecamatan_id !== null) {
                $kunci = 'kecamatan-'.$record->kecamatan_id;
                $nama = $record->kecamatan?->nama ?? 'Tujuan Tidak Diketahui';
                $kode = $record->kecamatan?->kode ?? '-';
                $tambahan = ['tujuan_kecamatan_id' => $record->kecamatan_id];
            } elseif (filled($record->tujuan_lain)) {
                $tujuan = trim((string) $record->tujuan_lain);
                $kunci = 'luar-'.mb_strtolower($tujuan);
                $nama = 'Luar Kabupaten - '.$tujuan;
                $kode = '-';
                $tambahan = ['tujuan_lain' => $tujuan];
            } else {
                $kunci = 'tidak-diketahui';
                $nama = 'Tujuan Tidak Diketahui';
                $kode = '-';
                $tambahan = ['tanpa_tujuan' => 1];
            }

            if (! isset($kelompok[$kunci])) {
                $kelompok[$kunci] = [
                    'kunci' => $kunci,
                    'kode_kecamatan' => $kode,
                    'nama_tujuan' => $nama,
                    'jumlah_agenda' => 0,
                    'jumlah_pegawai' => 0,
                    'total_hari' => 0,
                    'persentase' => 0.0,
                    'persentase_label' => '0,0%',
                    'lihat_url' => route(
                        'admin.rekap.kegiatan',
                        $this->parameterRekapKegiatan($filter, $periode, $tambahan)
                    ),
                    '_pengguna' => [],
                ];
            }

            $kelompok[$kunci]['jumlah_agenda']++;
            $kelompok[$kunci]['_pengguna'][$record->user_id] = true;
            $kelompok[$kunci]['total_hari'] += $this->durasiEfektif($record, $periode);
        }

        $totalAgenda = $records->count();
        $semuaPengguna = $records->pluck('user_id')->unique();

        foreach ($kelompok as &$item) {
            $item['jumlah_pegawai'] = count($item['_pengguna']);
            $item['persentase'] = $totalAgenda > 0
                ? round(($item['jumlah_agenda'] / $totalAgenda) * 100, 1)
                : 0.0;
            $item['persentase_label'] = number_format($item['persentase'], 1, ',', '.').'%';
            unset($item['_pengguna']);
        }
        unset($item);

        usort($kelompok, function (array $a, array $b): int {
            return $b['jumlah_agenda'] <=> $a['jumlah_agenda']
                ?: strcmp($a['nama_tujuan'], $b['nama_tujuan']);
        });

        $totalTujuan = count($kelompok);
        $teratas = $kelompok[0] ?? null;

        return [
            'periode' => $this->periodeView($periode),
            'daftarTujuan' => $this->paginateKoleksi($kelompok),
            'ringkasan' => [
                'total_tujuan' => $totalTujuan,
                'total_agenda' => $totalAgenda,
                'total_pegawai' => $semuaPengguna->count(),
                'tujuan_terbanyak' => $teratas
                    ? ['nama' => $teratas['nama_tujuan'], 'jumlah' => $teratas['jumlah_agenda']]
                    : null,
            ],
        ];
    }

    /**
     * Get recap data grouped by importance type.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    public function getRekapJenisKepentingan(array $filter): array
    {
        $periode = $this->resolvePeriode($filter);
        $base = $this->agendaBaseQuery($filter, $periode, 'kegiatan');
        $records = (clone $base)
            ->with('jenisKepentingan:id,nama,is_active')
            ->get(['id', 'user_id', 'jenis_kepentingan_id', 'tanggal_mulai', 'tanggal_selesai']);

        $kelompok = [];

        foreach ($records as $record) {
            $id = (int) $record->jenis_kepentingan_id;

            if (! isset($kelompok[$id])) {
                $kelompok[$id] = [
                    'jenis_kepentingan_id' => $id,
                    'nama' => $record->jenisKepentingan?->nama ?? 'Tidak Diketahui',
                    'status_aktif' => $record->jenisKepentingan?->is_active ?? false,
                    'jumlah_agenda' => 0,
                    'jumlah_pegawai' => 0,
                    'total_hari' => 0,
                    'persentase' => 0.0,
                    'persentase_label' => '0,0%',
                    'lihat_url' => route(
                        'admin.rekap.kegiatan',
                        $this->parameterRekapKegiatan($filter, $periode, [
                            'jenis_kepentingan_id' => $id,
                        ])
                    ),
                    '_pengguna' => [],
                ];
            }

            $kelompok[$id]['jumlah_agenda']++;
            $kelompok[$id]['_pengguna'][$record->user_id] = true;
            $kelompok[$id]['total_hari'] += $this->durasiEfektif($record, $periode);
        }

        $totalAgenda = $records->count();
        $semuaPengguna = $records->pluck('user_id')->unique();

        foreach ($kelompok as &$item) {
            $item['jumlah_pegawai'] = count($item['_pengguna']);
            $item['persentase'] = $totalAgenda > 0
                ? round(($item['jumlah_agenda'] / $totalAgenda) * 100, 1)
                : 0.0;
            $item['persentase_label'] = number_format($item['persentase'], 1, ',', '.').'%';
            unset($item['_pengguna']);
        }
        unset($item);

        usort($kelompok, function (array $a, array $b): int {
            return $b['jumlah_agenda'] <=> $a['jumlah_agenda']
                ?: strcmp($a['nama'], $b['nama']);
        });

        $totalJenis = count($kelompok);
        $teratas = $kelompok[0] ?? null;

        return [
            'periode' => $this->periodeView($periode),
            'daftarJenisKepentingan' => $this->paginateKoleksi($kelompok),
            'ringkasan' => [
                'total_jenis' => $totalJenis,
                'total_agenda' => $totalAgenda,
                'total_pegawai' => $semuaPengguna->count(),
                'jenis_terbanyak' => $teratas
                    ? ['nama' => $teratas['nama'], 'jumlah' => $teratas['jumlah_agenda']]
                    : null,
            ],
        ];
    }

    /**
     * Build agenda query for recap pages.
     *
     * @param  array<string, mixed>  $filter
     * @param  array<string, mixed>  $periode
     */
    private function agendaBaseQuery(array $filter, array $periode, string $modeTim): Builder
    {
        $query = Agenda::query()
            ->whereDate('tanggal_mulai', '<=', $periode['selesai']->toDateString())
            ->whereDate('tanggal_selesai', '>=', $periode['mulai']->toDateString())
            ->when(
                filled($filter['pegawai_id'] ?? null),
                fn (Builder $q) => $q->where('user_id', (int) $filter['pegawai_id'])
            )
            ->when(
                filled($filter['kegiatan_id'] ?? null),
                fn (Builder $q) => $q->where('kegiatan_id', (int) $filter['kegiatan_id'])
            )
            ->when(
                filled($filter['jenis_kepentingan_id'] ?? null),
                fn (Builder $q) => $q->where('jenis_kepentingan_id', (int) $filter['jenis_kepentingan_id'])
            )
            ->when(
                filled($filter['tim_id'] ?? null),
                function (Builder $q) use ($filter, $modeTim): void {
                    $timId = (int) $filter['tim_id'];

                    if ($modeTim === 'pegawai') {
                        $q->whereHas('user', fn (Builder $user) => $user->where('tim_id', $timId));
                    } else {
                        $q->whereHas('kegiatan', fn (Builder $kegiatan) => $kegiatan->where('tim_id', $timId));
                    }
                }
            )
            ->when(
                filled($filter['tujuan_kecamatan_id'] ?? null),
                fn (Builder $q) => $q->where('kecamatan_id', (int) $filter['tujuan_kecamatan_id'])
            )
            ->when(
                filled($filter['tujuan_lain'] ?? null),
                fn (Builder $q) => $q
                    ->whereNull('kecamatan_id')
                    ->where('tujuan_lain', (string) $filter['tujuan_lain'])
            )
            ->when(
                ! empty($filter['tanpa_tujuan']),
                fn (Builder $q) => $q
                    ->whereNull('kecamatan_id')
                    ->where(fn (Builder $sub) => $sub
                        ->whereNull('tujuan_lain')
                        ->orWhere('tujuan_lain', ''))
            );

        return $query;
    }

    /**
     * Build recap summary from a filtered agenda query.
     *
     * @param  Builder<Agenda>  $base
     * @param  array<string, mixed>  $periode
     * @return array<string, int>
     */
    private function ringkasanAgenda(Builder $base, array $periode): array
    {
        $records = (clone $base)->get(['user_id', 'tanggal_mulai', 'tanggal_selesai', 'laporan']);
        $total = $records->count();
        $sudahLaporan = $records->filter(fn (Agenda $item): bool => filled($item->laporan))->count();

        return [
            'total_agenda' => $total,
            'total_pegawai' => $records->pluck('user_id')->unique()->count(),
            'total_hari' => $this->sumHari($records, $periode),
            'sudah_laporan' => $sudahLaporan,
            'belum_laporan' => $total - $sudahLaporan,
        ];
    }

    /**
     * Relations required by recap tables and Word exports.
     *
     * @return array<int, string>
     */
    private function relasiRekapAgenda(): array
    {
        return [
            'user:id,name,nip,tim_id',
            'user.tim:id,nama,warna',
            'kegiatan:id,nama,kode,warna,tim_id',
            'kegiatan.tim:id,nama,warna',
            'jenisKepentingan:id,nama,is_active',
            'kecamatan:id,kode,nama',
        ];
    }

    /**
     * Set the inclusive clipped duration on every agenda in the collection.
     *
     * @param  EloquentCollection<int, Agenda>  $agenda
     * @param  array<string, mixed>  $periode
     * @return EloquentCollection<int, Agenda>
     */
    private function tandaiDurasiEfektif(EloquentCollection $agenda, array $periode): EloquentCollection
    {
        return $agenda->each(function (Agenda $item) use ($periode): void {
            $item->setAttribute('durasi_efektif', $this->durasiEfektif($item, $periode));
        });
    }

    /**
     * Paginate an agenda query with relations and effective duration.
     *
     * @param  Builder<Agenda>  $query
     * @param  array<string, mixed>  $periode
     * @return LengthAwarePaginator<int, Agenda>
     */
    private function paginateAgenda(Builder $query, array $periode): LengthAwarePaginator
    {
        $paginator = $query
            ->with($this->relasiRekapAgenda())
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return $paginator->through(function (Agenda $agenda) use ($periode): Agenda {
            $agenda->setAttribute('durasi_efektif', $this->durasiEfektif($agenda, $periode));

            return $agenda;
        });
    }

    /**
     * Paginate an already grouped collection.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    private function paginateKoleksi(array $items): LengthAwarePaginator
    {
        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $data = collect($items)
            ->forPage($halaman, self::PER_PAGE)
            ->values()
            ->all();

        return new LengthAwarePaginator(
            $data,
            count($items),
            self::PER_PAGE,
            $halaman,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    /**
     * Resolve the selected year and month into an inclusive period.
     *
     * @param  array<string, mixed>  $filter
     * @return array<string, mixed>
     */
    private function resolvePeriode(array $filter, bool $wajibBulan = false): array
    {
        $tahun = (int) ($filter['tahun'] ?? now()->year);
        $tahun = $tahun >= 2020 && $tahun <= 2100 ? $tahun : (int) now()->year;
        $bulan = filled($filter['bulan'] ?? null) ? (int) $filter['bulan'] : null;

        if ($wajibBulan && $bulan === null) {
            $bulan = (int) now()->month;
        }

        $mulai = $bulan !== null
            ? Carbon::create($tahun, $bulan, 1, 0, 0, 0, config('app.timezone'))->startOfDay()
            : Carbon::create($tahun, 1, 1, 0, 0, 0, config('app.timezone'))->startOfDay();
        $selesai = $bulan !== null
            ? $mulai->copy()->endOfMonth()
            : Carbon::create($tahun, 12, 31, 0, 0, 0, config('app.timezone'))->startOfDay();

        return [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'label' => $bulan !== null
                ? $mulai->translatedFormat('F Y')
                : 'Tahun '.$tahun,
        ];
    }

    /**
     * Convert a resolved period into scalar view data.
     *
     * @param  array<string, mixed>  $periode
     * @return array{tahun: int, bulan: ?int, label: string, mulai: string, selesai: string}
     */
    private function periodeView(array $periode): array
    {
        return [
            'tahun' => $periode['tahun'],
            'bulan' => $periode['bulan'],
            'label' => $periode['label'],
            'mulai' => $periode['mulai']->toDateString(),
            'selesai' => $periode['selesai']->toDateString(),
        ];
    }

    /**
     * Sum inclusive calendar days clipped to the selected period.
     *
     * @param  iterable<Agenda|Cuti>  $records
     * @param  array<string, mixed>  $periode
     */
    private function sumHari(iterable $records, array $periode): int
    {
        $total = 0;

        foreach ($records as $record) {
            $total += $this->durasiEfektif($record, $periode);
        }

        return $total;
    }

    /**
     * Count inclusive days of one agenda/leave record inside a period.
     *
     * @param  array<string, mixed>  $periode
     */
    private function durasiEfektif(Agenda|Cuti $record, array $periode): int
    {
        $mulai = $record->tanggal_mulai->greaterThan($periode['mulai'])
            ? $record->tanggal_mulai->copy()
            : $periode['mulai']->copy();
        $selesai = $record->tanggal_selesai->lessThan($periode['selesai'])
            ? $record->tanggal_selesai->copy()
            : $periode['selesai']->copy();

        if ($mulai->greaterThan($selesai)) {
            return 0;
        }

        return (int) $mulai->diffInDays($selesai) + 1;
    }

    /**
     * Get a readable label for an active destination filter.
     *
     * @param  array<string, mixed>  $filter
     */
    private function labelFilterTujuan(array $filter): ?string
    {
        if (filled($filter['tujuan_kecamatan_id'] ?? null)) {
            return Kecamatan::query()
                ->whereKey((int) $filter['tujuan_kecamatan_id'])
                ->value('nama');
        }

        if (filled($filter['tujuan_lain'] ?? null)) {
            return 'Luar Kabupaten - '.$filter['tujuan_lain'];
        }

        if (! empty($filter['tanpa_tujuan'])) {
            return 'Tujuan Tidak Diketahui';
        }

        return null;
    }

    /**
     * Build query parameters for a cross-link to recap by activity.
     *
     * @param  array<string, mixed>  $filter
     * @param  array<string, mixed>  $periode
     * @param  array<string, mixed>  $tambahan
     * @return array<string, mixed>
     */
    private function parameterRekapKegiatan(array $filter, array $periode, array $tambahan = []): array
    {
        $parameter = [
            'tahun' => $periode['tahun'],
            'bulan' => $periode['bulan'],
            'tim_id' => $filter['tim_id'] ?? null,
            'pegawai_id' => $filter['pegawai_id'] ?? null,
            'kegiatan_id' => $filter['kegiatan_id'] ?? null,
            'jenis_kepentingan_id' => $filter['jenis_kepentingan_id'] ?? null,
            ...$tambahan,
        ];

        return array_filter(
            $parameter,
            fn (mixed $nilai): bool => $nilai !== null && $nilai !== ''
        );
    }
}
