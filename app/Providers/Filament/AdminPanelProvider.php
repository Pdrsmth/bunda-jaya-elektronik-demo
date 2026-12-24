<?php

namespace App\Providers\Filament;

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
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Auth\Login;
use Filament\Enums\ThemeMode;
use Filament\Navigation\NavigationGroup;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandname('Bunda Jaya Elektronik')

            // Pencarian global dimatikan supaya tidak dobel
            // dengan pencarian di tiap tabel.
            ->globalSearch(false)

            // Palet Bunda Jaya: navy dan indigo, mode gelap
            // sebagai bawaan, warna status dari palet Pedro.
            ->colors([
            'primary' => Color::hex('#4F46E5'),
            'success' => Color::hex('#10B981'),
            'warning' => Color::hex('#F59E0B'),
            'danger' => Color::hex('#EF4444'),
            'gray' => Color::Slate,
])
->defaultThemeMode(ThemeMode::Dark)

            // Sidebar bisa dilipat di desktop buat layar POS
            // sempit, grup menu accordion seperti referensi
            // Pedro, tanpa efek kaca supaya teks tetap jelas.
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->font('Poppins')
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Data Master')
                    ->icon('heroicon-o-archive-box')
                    ->collapsible(),
                NavigationGroup::make()
                    ->label('Transaksi')
                    ->icon('heroicon-o-arrows-right-left')
                    ->collapsible(),
                NavigationGroup::make()
                    ->label('Laporan')
                    ->icon('heroicon-o-chart-bar')
                    ->collapsible(),
])

            ->databaseTransactions()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
           
            // Polesan gerak halus di semua halaman panel.
// Pengguna yang mematikan animasi di perangkatnya
// tetap dihormati lewat prefers-reduced-motion.
->renderHook(
    PanelsRenderHook::BODY_END,
    fn (): HtmlString => new HtmlString(<<<'HTML'
        <style>
            .fi-btn, .fi-sidebar-item-button, .fi-ta-row, .fi-wi-stats-overview-stat {
                transition: background-color .15s ease, transform .1s ease, border-color .15s ease;
            }
            .fi-btn:active, .fi-sidebar-item-button:active {
                transform: scale(.98);
            }
            .fi-ta-row:hover {
                background-color: rgba(79, 70, 229, .08);
            }
            @media (prefers-reduced-motion: reduce) {
                .fi-btn, .fi-sidebar-item-button, .fi-ta-row, .fi-wi-stats-overview-stat {
                    transition: none;
                }
                .fi-btn:active, .fi-sidebar-item-button:active {
                    transform: none;
                }
            }
        </style>
        <script>
            // Shortcut garis miring: fokus ke pencarian
            // POS tanpa mengganggu saat sedang mengetik.
            document.addEventListener('keydown', function (event) {
                if (event.key !== '/') return;
                const tag = document.activeElement?.tagName;
                if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
                const cari = document.querySelector('input[placeholder^="Cari barang"]');
                if (!cari) return;
                event.preventDefault();
                cari.focus();
            });
        </script>
    HTML),
)

            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
