<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Register;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\RoleDashboard;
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
                '<img src="'.e(asset('assets/logo-masif-login.png').'?v=20261229').'" alt="Logo MASIF">'.
                '<span>MASIF</span>'.
                '</div>'
            ))
            ->brandLogoHeight('64px')
            ->font('Inter')
            
            ->colors([
             'primary' => [
                50 => '#eef9ff',
                100 => '#d9f1ff',
                200 => '#b6e3ff',
                300 => '#7cc8ff',
                400 => '#3db4ff',
                500 => '#0391dd',
                600 => '#0878e8',
                700 => '#005fc7',
                800 => '#064da1',
                900 => '#102f5e',
                950 => '#08112a',
              ],
            ])
            ->login()
            ->registration(Register::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                RoleDashboard::class,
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
