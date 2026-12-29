<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Register;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class LoginPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('login')
            ->path('admin')
            ->viteTheme('resources/css/filament/login/theme.css')
            ->defaultThemeMode(ThemeMode::Light)
            ->brandName('MASIF')
            ->brandLogo(fn (): HtmlString => new HtmlString(
                '<div class="masif-brand">'.
                '<img src="'.e(asset('assets/logo-masif-dashboard.png').'?v=20261227b').'" alt="Logo MASIF">'.
                '<span>MASIF</span>'.
                '</div>'
            ))
            ->brandLogoHeight('64px')
            ->font('Inter')
            
            ->colors([
             'primary' => [
                50 => '#eaf5ff',
                100 => '#d5eaff',
                200 => '#add8ff',
                300 => '#75bdff',
                400 => '#369bfa',
                500 => '#0878e8',
                600 => '#005fc7',
                700 => '#064da1',
                800 => '#0b4082',
                900 => '#102f5e',
                950 => '#091a3a',
              ],
            ])
            ->login()
            ->registration(Register::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
