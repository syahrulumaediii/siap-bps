<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Database\Seeders\Concerns\ReadsCsv;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class KegiatanSeeder extends Seeder
{
    use ReadsCsv;

    /**
     * Seed activities from CSV while tolerating unresolved team leaders.
     */
    public function run(): void
    {
        $timByKode = Tim::query()->get()->keyBy(
            fn (Tim $tim): string => strtolower($tim->kode)
        );

        $rows = $this->readCsv('kegiatan.csv');
        $nipList = collect($rows)
            ->map(fn (array $row): string => $this->csvValue($row, 'nip_ketua_tim'))
            ->filter()
            ->unique()
            ->values();

        $pegawaiByNip = User::withTrashed()
            ->whereIn('nip', $nipList)
            ->get()
            ->keyBy('nip');

        foreach ($rows as $row) {
            $timKode = strtolower($this->csvValue($row, 'tim_kode'));
            $nama = $this->csvValue($row, 'nama');

            /** @var Tim|null $tim */
            $tim = $timByKode->get($timKode);

            if ($tim === null) {
                Log::warning('KegiatanSeeder: tim tidak ditemukan, kegiatan dilewati.', [
                    'tim_kode' => $timKode,
                    'nama' => $nama,
                ]);

                continue;
            }

            $nipKetua = $this->csvValue($row, 'nip_ketua_tim');
            $ketua = $nipKetua !== '' ? $pegawaiByNip->get($nipKetua) : null;

            if ($nipKetua !== '' && $ketua === null) {
                Log::warning('KegiatanSeeder: ketua tim tidak ditemukan, diisi null.', [
                    'nip_ketua_tim' => $nipKetua,
                    'nama' => $nama,
                ]);
            }

            $tahun = (int) $this->csvValue($row, 'tahun');
            $periodeMulai = $this->csvValue($row, 'periode_mulai');
            $periodeSelesai = $this->csvValue($row, 'periode_selesai');
            $kode = $this->csvValue($row, 'kode');

            $kegiatan = Kegiatan::withTrashed()->firstOrNew([
                'nama' => $nama,
                'tim_id' => $tim->id,
                'tahun' => $tahun,
            ]);

            $kegiatan->fill([
                'kode' => $kode !== '' ? $kode : null,
                'nama' => $nama,
                'tim_id' => $tim->id,
                'ketua_tim_id' => $ketua?->id,
                'tahun' => $tahun,
                'periode_mulai' => $periodeMulai !== '' ? $periodeMulai : null,
                'periode_selesai' => $periodeSelesai !== '' ? $periodeSelesai : null,
                'jadwal_teks' => $this->csvValue($row, 'jadwal_teks') ?: null,
                'warna' => $tim->warna,
                'is_active' => true,
            ]);

            $kegiatan->save();
        }
    }
}
