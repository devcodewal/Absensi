<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationGroup;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('absensi')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->profile(\App\Filament\Pages\CustomProfile::class)
            ->emailVerification()
            ->brandLogo(fn() => view('filament.sidebar-brand'))
            ->brandName('Sistem Absensi SMK BINUSA')
            ->colors([
                'primary' => Color::Blue,
                'danger' => Color::Red,
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'success' => Color::Green,
                'warning' => Color::Amber,
            ])
            ->favicon(asset('images/binusa.png') . '?v=1')
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                $user = auth()->user();

                // MENU GURU
                if ($user && $user->role === 'guru') {
                    return $builder
                        ->items([
                            NavigationItem::make('Beranda')
                                ->icon('heroicon-o-home')
                                ->url('/absensi'),
                            NavigationItem::make('Data Siswa')
                                ->icon('heroicon-o-users')
                                ->url('/absensi/siswa'),
                        ])
                        ->groups([
                            NavigationGroup::make('Absensi Siswa')
                                ->icon('heroicon-o-clipboard-document-check')
                                ->items([
                                    NavigationItem::make('Kelola Absen')
                                        ->icon('heroicon-o-clipboard-document-list')
                                        ->url('/absensi/absensi'),
                                    NavigationItem::make('Rekap Absen')
                                        ->icon('heroicon-o-chart-bar')
                                        ->url('/absensi/rekap-absensi'),
                                ]),
                        ]);
                }

                // MENU SISWA
                if ($user && $user->role === 'siswa') {
                    return $builder->items([
                        NavigationItem::make('Beranda')
                            ->icon('heroicon-o-home')
                            ->url('/absensi'),
                        NavigationItem::make('Absensi Saya')
                            ->icon('heroicon-o-clipboard-document-check')
                            ->url('/absensi/absensi-saya'),
                    ]);
                }

                // MENU ADMIN (default)
                return $builder
                    ->items([
                        NavigationItem::make('Beranda')
                            ->icon('heroicon-o-home')
                            ->url('/absensi'),
                    ])
                    ->groups([
                        NavigationGroup::make('Data Akademik')
                            ->icon('heroicon-o-academic-cap')
                            ->items([
                                NavigationItem::make('Data Wali Kelas')
                                    ->icon('heroicon-o-user-group')
                                    ->url('/absensi/wali-kelas'),
                                NavigationItem::make('Data Kelas')
                                    ->icon('heroicon-o-academic-cap')
                                    ->url('/absensi/kelas'),
                                NavigationItem::make('Data Siswa')
                                    ->icon('heroicon-o-users')
                                    ->url('/absensi/siswa'),
                                NavigationItem::make('Data Jurusan')
                                    ->icon('heroicon-o-briefcase')
                                    ->url('/absensi/jurusan'),
                            ]),
                        NavigationGroup::make()
                            ->items([
                                NavigationItem::make('Rekap Absen')
                                    ->icon('heroicon-o-chart-bar')
                                    ->url('/absensi/rekap-absensi'),
                                NavigationItem::make('Kelola Admin')
                                    ->icon('heroicon-o-shield-check')
                                    ->url('/absensi/pengelola'),
                            ]),
                    ]);
            })
            ->renderHook('panels::footer', fn() => auth()->check() ? view('filament.footer') : '')
            ->renderHook('panels::head.end', fn() => view('filament.custom-login-styles'))
            ->renderHook('panels::head.end', fn() => view('filament.prevent-419-popup'))
            ->renderHook('panels::head.end', fn() => view('filament.navigation-group-color'))
            ->renderHook('panels::head.end', fn() => view('filament.compact-sidebar'))
            ->renderHook('panels::head.end', fn() => view('filament.show-username'))
            ->renderHook('panels::body.end', fn() => view('filament.fix-dashboard-heading'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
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
                \App\Http\Middleware\EnsureAuthenticated::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->font('Inter');
    }

    public function boot(): void
    {
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Verifikasi Alamat Email')
                ->line('Silakan klik tombol di bawah untuk memverifikasi alamat email Anda.')
                ->action('Verifikasi Alamat Email', $url)
                ->line('Jika Anda tidak membuat akun, abaikan email ini.');
        });
    }
}