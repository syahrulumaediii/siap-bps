<?php

namespace App\Providers;

use App\Contracts\DigitalSignatureProviderInterface;
use App\Contracts\WhatsAppGatewayInterface;
use App\Models\Agenda;
use App\Models\Disposisi;
use App\Models\Dokumentasi;
use App\Models\Kuitansi;
use App\Models\PengeluaranRiil;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
use App\Models\User;
use App\Policies\AgendaPolicy;
use App\Policies\DisposisiPolicy;
use App\Policies\DokumentasiPolicy;
use App\Policies\KuitansiPolicy;
use App\Policies\PengeluaranRiilPolicy;
use App\Policies\SpjPolicy;
use App\Policies\SppdPolicy;
use App\Policies\SuratPolicy;
use App\Services\DigitalSignature\FakeDigitalSignatureProvider;
use App\Services\DigitalSignature\InternalDigitalSignatureProvider;
use App\Services\PermissionRegistry;
use App\Services\WhatsApp\Drivers\FakeWhatsAppGateway;
use App\Services\WhatsApp\Drivers\HttpWhatsAppGateway;
use App\Services\WhatsApp\Drivers\LogWhatsAppGateway;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(WhatsAppGatewayInterface::class, function () {
            $provider = strtolower((string) config('services.whatsapp.provider', 'log'));

            return match ($provider) {
                'fake' => new FakeWhatsAppGateway(),
                'http', 'api' => new HttpWhatsAppGateway(),
                default => new LogWhatsAppGateway(),
            };
        });

        $this->app->singleton(DigitalSignatureProviderInterface::class, function () {
            $provider = strtolower((string) config('services.digital_signature.provider', 'internal'));

            return match ($provider) {
                'fake' => new FakeDigitalSignatureProvider(),
                default => new InternalDigitalSignatureProvider(),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        Gate::policy(Agenda::class, AgendaPolicy::class);
        Gate::policy(Dokumentasi::class, DokumentasiPolicy::class);
        Gate::policy(Sppd::class, SppdPolicy::class);
        Gate::policy(PengeluaranRiil::class, PengeluaranRiilPolicy::class);
        Gate::policy(Kuitansi::class, KuitansiPolicy::class);
        Gate::policy(Spj::class, SpjPolicy::class);
        Gate::policy(Surat::class, SuratPolicy::class);
        Gate::policy(Disposisi::class, DisposisiPolicy::class);

        Relation::morphMap([
            'sppd' => Sppd::class,
            'spj' => Spj::class,
            'surat' => Surat::class,
            'disposisi' => Disposisi::class,
            'kuitansi' => Kuitansi::class,
        ]);

        Gate::before(fn (User $user): ?bool => $user->isSuperAdmin() ? true : null);

        foreach (PermissionRegistry::allNames() as $permission) {
            Gate::define($permission, fn (User $user): bool => $user->hasPermission($permission));
        }

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api-login', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->input('nip').'|'.$request->ip());
        });
    }
}
