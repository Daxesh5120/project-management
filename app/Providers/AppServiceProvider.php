<?php

namespace App\Providers;

use App\Settings\GeneralSettings;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Filament\Support\Facades\FilamentView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureApp();

        Filament::serving(function () {
            // Register custom theme
            Filament::registerTheme(
                app(Vite::class)('resources/css/filament.scss')
            );

            // Register styles and scripts using FilamentAsset (Filament v3)
            FilamentAsset::register([
                'https://unpkg.com/tippy.js@6/dist/tippy.css',
                app(Vite::class)('resources/js/filament.js'),
            ]);
        Blade::anonymousComponentNamespace('filament-support::components', 'filament-support');
            // Add favicon
           FilamentView::registerRenderHook(
    'head.end',
    fn () => new HtmlString('<link rel="icon" type="image/x-icon" href="' . config('app.logo') . '">'),
);

            // Register navigation groups
            Filament::registerNavigationGroups([
                __('Management'),
                __('Referential'),
                __('Security'),
                __('Settings'),
            ]);
        });

        // Force HTTPS if enabled
        if (env('APP_FORCE_HTTPS')) {
            URL::forceScheme('https');
        }
    }

    private function configureApp(): void
    {
        try {
            $settings = app(GeneralSettings::class);

            Config::set('app.locale', $settings->site_language ?? config('app.fallback_locale'));
            Config::set('app.name', $settings->site_name ?? env('APP_NAME'));
            Config::set('filament.brand', $settings->site_name ?? env('APP_NAME'));
            Config::set(
                'app.logo',
                $settings->site_logo
                    ? asset('storage/' . $settings->site_logo)
                    : asset('favicon.ico')
            );
            Config::set('filament-breezy.enable_registration', $settings->enable_registration ?? false);
            Config::set('filament-socialite.registration', $settings->enable_registration ?? false);
            Config::set('filament-socialite.enabled', $settings->enable_social_login ?? false);
            Config::set('system.login_form.is_enabled', $settings->enable_login_form ?? false);
            Config::set('services.oidc.is_enabled', $settings->enable_oidc_login ?? false);

        } catch (QueryException $e) {
            // Database might not be configured yet – skip config override
        }
    }
}
