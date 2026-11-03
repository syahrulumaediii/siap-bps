<?php

namespace Tests\Feature\Kalender;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class KalenderFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_fullcalendar_dan_entry_vite_kalender_terdaftar(): void
    {
        $package = json_decode(File::get(base_path('package.json')), true, flags: JSON_THROW_ON_ERROR);
        $vite = File::get(base_path('vite.config.js'));
        $javascript = File::get(resource_path('js/kalender.js'));

        foreach ([
            '@fullcalendar/core',
            '@fullcalendar/daygrid',
            '@fullcalendar/interaction',
            '@fullcalendar/timegrid',
        ] as $namaPackage) {
            $this->assertArrayHasKey($namaPackage, $package['dependencies']);
            $this->assertStringContainsString($namaPackage, $javascript);
        }

        $this->assertStringContainsString('resources/js/kalender.js', $vite);
        $this->assertStringContainsString('refetchEvents', $javascript);
        $this->assertStringContainsString('dateClick', $javascript);
        $this->assertStringContainsString('eventClick', $javascript);
        $this->assertStringContainsString('eventDidMount', $javascript);
        $this->assertStringContainsString('dataset.eventsUrl', $javascript);
        $this->assertStringNotContainsString('/api/kalender/events', $javascript);
    }

    public function test_manifest_build_memuat_asset_kalender_lokal(): void
    {
        $manifestPath = public_path('build/manifest.json');

        $this->assertFileExists($manifestPath);

        $manifest = json_decode(File::get($manifestPath), true, flags: JSON_THROW_ON_ERROR);

        $this->assertArrayHasKey('resources/js/kalender.js', $manifest);
        $this->assertArrayHasKey('file', $manifest['resources/js/kalender.js']);
        $this->assertFileExists(public_path('build/'.$manifest['resources/js/kalender.js']['file']));
    }

    public function test_halaman_kalender_tidak_memakai_cdn_fullcalendar(): void
    {
        $this->withVite();

        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $admin = User::factory()->admin()->create();

        $halamanPegawai = $this->actingAs($pegawai)->get(route('kalender.index'));
        $halamanAdmin = $this->actingAs($admin)->get(route('admin.kalender.index'));

        $halamanPegawai->assertOk()->assertSee('/build/assets/kalender-', false);
        $halamanAdmin->assertOk()->assertSee('/build/assets/kalender-', false);

        foreach ([$halamanPegawai->getContent(), $halamanAdmin->getContent()] as $html) {
            $this->assertStringNotContainsString('cdn.jsdelivr.net', $html);
            $this->assertStringNotContainsString('cdnjs.cloudflare.com', $html);
            $this->assertStringNotContainsString('unpkg.com', $html);
            $this->assertStringNotContainsString('fullcalendar.io', $html);
        }

        foreach (File::allFiles(resource_path('views')) as $view) {
            $isi = File::get($view->getPathname());

            $this->assertStringNotContainsString('cdn.jsdelivr.net', $isi);
            $this->assertStringNotContainsString('cdnjs.cloudflare.com', $isi);
            $this->assertStringNotContainsString('unpkg.com', $isi);
            $this->assertStringNotContainsString('fullcalendar.io', $isi);
        }
    }

    public function test_halaman_kalender_memakai_endpoint_aplikasi_dan_tidak_membocorkan_path_dokumentasi(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $admin = User::factory()->admin()->create();

        $halamanPegawai = $this->actingAs($pegawai)->get(route('kalender.index'));
        $halamanAdmin = $this->actingAs($admin)->get(route('admin.kalender.index'));

        $halamanPegawai
            ->assertOk()
            ->assertSee('data-events-url="'.route('api.kalender.events').'"', false)
            ->assertSee('data-agenda-create-url="'.route('agenda.create').'"', false)
            ->assertDontSee('storage/app', false)
            ->assertDontSee('dokumentasi/', false);

        $halamanAdmin
            ->assertOk()
            ->assertSee('data-events-url="'.route('api.kalender.events').'"', false)
            ->assertSee('data-agenda-create-url="'.route('admin.agenda.create').'"', false)
            ->assertSee('data-cuti-create-url="'.route('admin.cuti.create').'"', false)
            ->assertDontSee('storage/app', false)
            ->assertDontSee('dokumentasi/', false);
    }
}
