<?php

namespace Tests\Feature\Laporan;

use App\Models\User;

class LaporanUiTest extends LaporanTestCase
{
    public function test_detail_agenda_pegawai_dan_admin_menampilkan_tombol_laporan(): void
    {
        $admin = User::factory()->admin()->create();
        $data = $this->dataDasarLaporan();
        $agenda = $this->buatAgendaLaporan(
            $data['pegawai'],
            $data['kegiatan'],
            $data['jenis'],
            $data['kecamatan']
        );

        $this->actingAs($data['pegawai'])
            ->get(route('agenda.show', $agenda))
            ->assertOk()
            ->assertSee('Unduh Laporan Kegiatan')
            ->assertSee('Unduh Laporan Translok')
            ->assertSee(route('agenda.laporan-kegiatan', $agenda), false)
            ->assertSee(route('agenda.laporan-translok', $agenda), false);

        $this->actingAs($admin)
            ->get(route('admin.agenda.show', $agenda))
            ->assertOk()
            ->assertSee('Unduh Laporan Kegiatan')
            ->assertSee('Unduh Laporan Translok')
            ->assertSee(route('admin.agenda.laporan-kegiatan', $agenda), false)
            ->assertSee(route('admin.agenda.laporan-translok', $agenda), false);
    }

    public function test_sidebar_admin_menampilkan_pengaturan_dan_template_laporan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengaturan Laporan')
            ->assertSee('Template Laporan')
            ->assertSee(route('admin.pengaturan-laporan.edit'), false)
            ->assertSee(route('admin.template-laporan.index'), false);
    }

    public function test_sidebar_pegawai_tidak_menampilkan_pengaturan_dan_template_laporan(): void
    {
        $pegawai = $this->buatPegawai('Pegawai Sidebar Laporan');

        $this->actingAs($pegawai)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pengaturan Laporan')
            ->assertDontSee('Template Laporan')
            ->assertDontSee(route('admin.pengaturan-laporan.edit'), false)
            ->assertDontSee(route('admin.template-laporan.index'), false);
    }

    public function test_tiga_halaman_rekap_admin_memiliki_tombol_unduh_word(): void
    {
        $admin = User::factory()->admin()->create();
        $tahun = now()->year;
        $bulan = now()->month;

        $this->actingAs($admin)
            ->get(route('admin.rekap.kegiatan'))
            ->assertOk()
            ->assertSee('Unduh Word')
            ->assertSee(route('admin.rekap.kegiatan.word', ['tahun' => $tahun]), false);

        $this->actingAs($admin)
            ->get(route('admin.rekap.pegawai'))
            ->assertOk()
            ->assertSee('Unduh Word')
            ->assertSee(route('admin.rekap.pegawai.word', ['tahun' => $tahun]), false);

        $this->actingAs($admin)
            ->get(route('admin.rekap.periode'))
            ->assertOk()
            ->assertSee('Unduh Word')
            ->assertSee(route('admin.rekap.periode.word', [
                'tahun' => $tahun,
                'bulan' => $bulan,
            ]));
    }
}
