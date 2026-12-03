<?php

namespace App\Providers\Filament;

use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use App\Filament\Trainee\Pages\Auth\TraineeLogin;
use App\Filament\Trainee\Pages\Auth\TraineeRegister;
use App\Filament\Trainee\Pages\MyEvaluation;
use App\Filament\Trainee\Widgets\PersonalProgressChart;
use App\Filament\Trainee\Widgets\PersonalTrainingStats;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;

/**
 * Filament Trainee panel (`/trainee`): cooperative-training students.
 */
class TraineePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('trainee')
            ->path('trainee')
            ->font('Cairo')
            ->spa()
            ->sidebarCollapsibleOnDesktop()
            ->login(TraineeLogin::class)
            ->registration(TraineeRegister::class)
            ->passwordReset()
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): string => Blade::render('@livewire(\'global-header-widget\')'),
            )
            // No Vite theme on this panel; FullCalendar buttons need inline brand colors.
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render(<<<'HTML'
                    <style>
                        .fc .fc-button-primary {
                            background-color: #005952 !important;
                            border-color: #005952 !important;
                        }
                        .fc .fc-button-primary:hover {
                            background-color: #003d38 !important;
                            border-color: #003d38 !important;
                        }
                        .fc .fc-button-primary:not(:disabled).fc-button-active,
                        .fc .fc-button-primary:not(:disabled):active {
                            background-color: #002d29 !important;
                            border-color: #002d29 !important;
                        }
                        .fc .fc-button {
                            color: #ffffff !important;
                        }
                    </style>
                HTML),
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): string => Blade::render('
                    <style>
                        body::before {
                            content: "";
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100vw;
                            height: 100vh;
                            background-image: url("{{ asset(\'images/login-bg.png\') }}");
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            z-index: -1;
                        }
                    </style>
                ')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => Blade::render('
                    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.875rem; color: #6b7280;">
                        {{ __(\'filament-panels::auth/pages/login.actions.register.before\') }}
                        <a href="{{ filament()->getRegistrationUrl() }}" style="font-weight: 700; color: #005952; text-decoration: none; margin-inline-start: 0.25rem;" onmouseover="this.style.textDecoration=\'underline\'" onmouseout="this.style.textDecoration=\'none\'">
                            {{ __(\'filament-panels::auth/pages/login.actions.register.label\') }}
                        </a>
                    </div>

                    <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
                        @if(app()->getLocale() === "ar")
                            <a href="{{ url(\'set-lang\') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor=\'#005952\'; this.style.color=\'#005952\'; this.style.backgroundColor=\'#f3f4f6\'" onmouseout="this.style.borderColor=\'#d1d5db\'; this.style.color=\'#4b5563\'; this.style.backgroundColor=\'#ffffff\'" dir="ltr">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                English
                            </a>
                        @else
                            <a href="{{ url(\'set-lang\') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor=\'#005952\'; this.style.color=\'#005952\'; this.style.backgroundColor=\'#f3f4f6\'" onmouseout="this.style.borderColor=\'#d1d5db\'; this.style.color=\'#4b5563\'; this.style.backgroundColor=\'#ffffff\'" dir="rtl">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                العربية
                            </a>
                        @endif
                    </div>
                ')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_AFTER,
                fn (): string => Blade::render('
                    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.875rem; color: #6b7280;">
                        {{ __(\'filament-panels::auth/pages/register.actions.login.before\') }}
                        <a href="{{ filament()->getLoginUrl() }}" style="font-weight: 700; color: #005952; text-decoration: none; margin-inline-start: 0.25rem;" onmouseover="this.style.textDecoration=\'underline\'" onmouseout="this.style.textDecoration=\'none\'">
                            {{ __(\'filament-panels::auth/pages/register.actions.login.label\') }}
                        </a>
                    </div>

                    <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
                        @if(app()->getLocale() === "ar")
                            <a href="{{ url(\'set-lang\') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor=\'#005952\'; this.style.color=\'#005952\'; this.style.backgroundColor=\'#f3f4f6\'" onmouseout="this.style.borderColor=\'#d1d5db\'; this.style.color=\'#4b5563\'; this.style.backgroundColor=\'#ffffff\'" dir="ltr">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                English
                            </a>
                        @else
                            <a href="{{ url(\'set-lang\') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor=\'#005952\'; this.style.color=\'#005952\'; this.style.backgroundColor=\'#f3f4f6\'" onmouseout="this.style.borderColor=\'#d1d5db\'; this.style.color=\'#4b5563\'; this.style.backgroundColor=\'#ffffff\'" dir="rtl">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                العربية
                            </a>
                        @endif
                    </div>
                ')
            )
            ->userMenu(false)
            ->userMenuItems([
                MenuItem::make()
                    ->label(__('العودة للبوابة / Portal'))
                    ->url('/')
                    ->icon('heroicon-o-arrow-right-on-rectangle'),
            ])
            ->colors([
                'primary' => \Filament\Support\Colors\Color::hex('#005952'),
                'danger' => \Filament\Support\Colors\Color::Rose,
                'gray' => \Filament\Support\Colors\Color::Zinc,
                'info' => \Filament\Support\Colors\Color::hex('#148676'),
                'success' => \Filament\Support\Colors\Color::Emerald,
                'warning' => \Filament\Support\Colors\Color::hex('#C49A6C'),
            ])
            ->brandName('Tadarab')
            ->brandLogo(asset('images/1.png'))
            ->darkModeBrandLogo(asset('images/2-removebg-preview.png'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/1-removebg-preview.png'))
            ->darkMode(true)
            ->themeSwitcher(false)
            ->discoverResources(in: app_path('Filament/Trainee/Resources'), for: 'App\Filament\Trainee\Resources')
            ->pages([
                Dashboard::class,
                MyEvaluation::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Trainee/Widgets'), for: 'App\Filament\Trainee\Widgets')
            ->widgets([
                PersonalTrainingStats::class,
                PersonalProgressChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                \App\Http\Middleware\SetLocale::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\RedirectPendingUsers::class,
            ])
            ->plugin(
                FilamentFullCalendarPlugin::make()
                    ->selectable(false)
                    ->editable(false)
                    ->timezone(config('app.timezone'))
                    ->locale(fn (): string => app()->getLocale())
                    ->plugins(['dayGrid', 'timeGrid', 'list', 'interaction'])
                    ->config([
                        'initialView' => 'timeGridWeek',
                    ])
            );
    }
}
