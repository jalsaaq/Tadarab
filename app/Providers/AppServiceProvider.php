<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\View;

/**
 * Application-wide Filament chrome, brand colors, and Azure Socialite.
 */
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
        // Azure Socialite driver.
        Event::listen(
            \SocialiteProviders\Manager\SocialiteWasCalled::class,
            [\SocialiteProviders\Azure\AzureExtendSocialite::class, 'handle']
        );

        FilamentColor::register([
            'brand-green' => Color::hex('#005952'),
            'brand-gold' => Color::hex('#C49A6C'),
        ]);

        // Full-screen loader on initial load and Livewire navigation.
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_START,
            fn (): string => View::make('components.tadarab-loader')->render(),
        );

        // Livewire host for sidebar Settings modals.
        FilamentView::registerRenderHook(
            PanelsRenderHook::SIDEBAR_FOOTER,
            fn (): string => auth()->check()
                ? Blade::render('@livewire("sidebar-user-menu")')
                : '',
        );

        // Sidebar chrome, dark-mode background asset, hide native topbar collapse.
        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => <<<'HTML'
                <style>
                    /* Dark sidebar — override Filament Slate/blue tint */
                    html.dark .fi-sidebar,
                    html.dark .fi-sidebar-header,
                    html.dark aside.fi-sidebar,
                    html.dark .fi-main-sidebar.fi-sidebar {
                        background-color: #09090b !important;
                    }

                    /* Remove default html/body gap above the header */
                    html, body {
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    /* Dark mode global background — pin to top (no gap) */
                    html.dark body,
                    html.dark .fi-body {
                        background-image: url('/images/login_bg_dark.png') !important;
                        background-size: cover !important;
                        background-position: center top !important;
                        background-attachment: fixed !important;
                    }

                    html.dark .fi-topbar {
                        margin-top: 0 !important;
                        top: 0 !important;
                    }

                    html.dark body::before {
                        background-image: url('/images/login_bg_dark.png') !important;
                        background-size: cover !important;
                        background-position: center top !important;
                    }

                    /* Sidebar as a separate panel from the main canvas */
                    aside.fi-sidebar,
                    .fi-main-sidebar.fi-sidebar,
                    .fi-sidebar.fi-main-sidebar {
                        background-color: #ffffff !important;
                        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
                        border-inline-end: 1px solid rgba(0, 89, 82, 0.08);
                    }

                    [dir="rtl"] aside.fi-sidebar,
                    [dir="rtl"] .fi-main-sidebar.fi-sidebar,
                    [dir="rtl"] .fi-sidebar.fi-main-sidebar {
                        box-shadow: -4px 0 20px rgba(0, 0, 0, 0.05);
                    }

                    html.dark aside.fi-sidebar,
                    html.dark .fi-main-sidebar.fi-sidebar,
                    html.dark .fi-sidebar.fi-main-sidebar {
                        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.45);
                        border-inline-end-color: rgba(149, 207, 198, 0.1);
                    }

                    html.dark[dir="rtl"] aside.fi-sidebar,
                    html.dark[dir="rtl"] .fi-main-sidebar.fi-sidebar,
                    [dir="rtl"].dark .fi-sidebar.fi-main-sidebar {
                        box-shadow: -4px 0 24px rgba(0, 0, 0, 0.45);
                    }

                    .fi-main-sidebar {
                        display: flex;
                        flex-direction: column;
                    }

                    .fi-main-sidebar .fi-sidebar-nav {
                        flex: 1 1 auto;
                        min-height: 0;
                    }

                    /* Hide native topbar collapse / expand controls */
                    .fi-topbar-open-sidebar-btn,
                    .fi-topbar-close-sidebar-btn,
                    .fi-topbar-open-collapse-sidebar-btn,
                    .fi-topbar-close-collapse-sidebar-btn,
                    .fi-topbar-collapse-sidebar-btn-ctn,
                    .fi-topbar button[x-on\:click*="sidebar"] {
                        display: none !important;
                    }

                    /* Footer profile card — padding is Alpine-driven (p-4 / p-2) */
                    .tadarab-sidebar-user-menu {
                        margin-top: auto;
                        flex-shrink: 0;
                        position: sticky;
                        bottom: 0;
                        z-index: 10;
                        background: linear-gradient(180deg, rgba(0, 89, 82, 0.03), rgba(0, 89, 82, 0.08));
                    }

                    .dark .tadarab-sidebar-user-menu {
                        background: linear-gradient(180deg, rgba(0, 89, 82, 0.15), rgba(0, 89, 82, 0.28));
                    }

                    .tadarab-sidebar-user-menu--collapsed .tadarab-sidebar-user-menu__card {
                        width: auto;
                        max-width: 100%;
                        padding: 0.5rem;
                    }

                    .tadarab-sidebar-user-menu__card {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 0.5rem;
                        padding: 0.625rem 0.75rem;
                        border-radius: 0.75rem;
                        background: #ffffff;
                        border: 1px solid rgba(0, 89, 82, 0.1);
                        box-shadow: 0 1px 2px rgba(0, 89, 82, 0.06);
                    }

                    .dark .tadarab-sidebar-user-menu__card {
                        background: rgba(15, 23, 42, 0.55);
                        border-color: rgba(149, 207, 198, 0.15);
                    }

                    .tadarab-sidebar-user-menu__identity {
                        display: flex;
                        align-items: center;
                        gap: 0.625rem;
                        min-width: 0;
                        flex: 1;
                    }

                    .tadarab-sidebar-user-menu__meta {
                        min-width: 0;
                        flex: 1;
                    }

                    .tadarab-sidebar-user-menu__name {
                        margin: 0;
                        font-size: 0.8125rem;
                        font-weight: 700;
                        color: #005952;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        font-family: 'Cairo', sans-serif;
                    }

                    .dark .tadarab-sidebar-user-menu__name {
                        color: #95cfc6;
                    }

                    .tadarab-sidebar-user-menu__email {
                        margin: 0.125rem 0 0;
                        font-size: 0.6875rem;
                        color: #6b7280;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    }

                    .dark .tadarab-sidebar-user-menu__email {
                        color: #9ca3af;
                    }

                    .tadarab-sidebar-user-menu__actions {
                        display: flex;
                        align-items: center;
                        gap: 0.25rem;
                        flex-shrink: 0;
                    }

                    .tadarab-sidebar-user-menu__actions--stacked {
                        flex-direction: column;
                    }

                    .tadarab-sidebar-user-menu--collapsed .tadarab-sidebar-user-menu__card {
                        flex-direction: column;
                        align-items: center;
                        padding: 0.5rem;
                        gap: 0.5rem;
                    }

                    .tadarab-sidebar-user-menu--collapsed .tadarab-sidebar-user-menu__identity {
                        justify-content: center;
                        flex: 0;
                    }

                    .tadarab-sidebar-user-menu--collapsed .tadarab-sidebar-user-menu__meta {
                        display: none;
                    }

                    html.tadarab-compact-ui .fi-ta-cell {
                        padding-top: 0.375rem !important;
                        padding-bottom: 0.375rem !important;
                    }

                    /* Hide nprogress — Tadarab loader is the only indicator */
                    #nprogress {
                        display: none !important;
                    }

                    /* Prevent light+dark logos stacking during SPA theme class lag */
                    .fi-logo-light {
                        display: block;
                    }

                    .dark .fi-logo-light,
                    html.dark .fi-logo-light {
                        display: none !important;
                    }

                    .fi-logo-dark {
                        display: none !important;
                    }

                    .dark .fi-logo-dark,
                    html.dark .fi-logo-dark {
                        display: block !important;
                    }
                </style>
            HTML,
        );

        // Polyfill $store.sidebar.toggle() + rehydrate theme/compact from session.
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            function (): string {
                $compact = auth()->check() && session('compact_ui') ? 'true' : 'false';
                $hasTheme = auth()->check() && session()->has('theme')
                    && in_array(session('theme'), ['light', 'dark'], true);
                $themeJs = json_encode(session('theme', 'light'), JSON_THROW_ON_ERROR);
                $applyTheme = $hasTheme ? 'true' : 'false';

                return <<<HTML
                    <script>
                        document.addEventListener('alpine:initialized', function () {
                            var store = window.Alpine && window.Alpine.store('sidebar');
                            if (store && typeof store.toggle !== 'function') {
                                store.toggle = function () {
                                    this.isOpen ? this.close() : this.open();
                                };
                            }
                        });

                        (function () {
                            if ({$applyTheme}) {
                                localStorage.setItem('theme', {$themeJs});
                                window.dispatchEvent(new CustomEvent('theme-changed', { detail: {$themeJs} }));
                            }
                            document.documentElement.classList.toggle('tadarab-compact-ui', {$compact});
                        })();
                    </script>
                HTML;
            },
        );
    }
}
