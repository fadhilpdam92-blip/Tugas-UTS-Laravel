<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\EditProfile;
use App\Filament\Pages\Logout;
use App\Filament\Pages\Register;
use Filament\Enums\UserMenuPosition;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Pemrograman Web Berbasis Framework') // Ubah tulisan Laravel
            ->login() // Login bawaan
            ->registration(Register::class) // Register custom
            ->profile(EditProfile::class) // Profil custom
            ->userMenu(false) // Matikan menu user default
            ->colors([
                'primary' => Color::Indigo, // Warna utama tombol/link
                'gray' => Color::Slate,     // Warna sidebar & background
                'danger' => Color::Rose,    // Warna untuk aksi berbahaya (hapus)
                'success' => Color::Emerald // Warna untuk status sukses
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->navigationItems([
                NavigationItem::make(EditProfile::getLabel())
                    ->icon(EditProfile::getNavigationIcon())
                    ->sort(EditProfile::getNavigationSort() ?? 3)
                    ->url(fn (): string => route('filament.admin.auth.profile')),
                NavigationItem::make(Logout::getNavigationLabel() ?? 'Logout')
                    ->icon(Logout::getNavigationIcon())
                    ->sort(Logout::getNavigationSort() ?? 4)
                    ->url(fn (): string => route('filament.admin.pages.logout')),
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
