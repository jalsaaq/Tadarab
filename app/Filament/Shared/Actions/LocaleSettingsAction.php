<?php

namespace App\Filament\Shared\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Support\Enums\Alignment;
use Livewire\Component;

/**
 * Centered Settings modal: language, light/dark theme, compact UI, and notifications.
 */
    public static function make(): Action
    {
        return Action::make('localeSettings')
            ->label(__('Settings'))
            ->icon('heroicon-o-cog-6-tooth')
            ->modal()
            ->modalIcon('heroicon-o-cog-6-tooth')
            ->modalIconColor('primary')
            ->modalHeading(__('Settings'))
            ->modalDescription(__('Personalize your Tadarab workspace.'))
            ->modalWidth('md')
            ->modalAlignment(Alignment::Center)
            ->modalSubmitActionLabel(__('Save'))
            ->fillForm(function (): array {
                $theme = session('theme', 'light');

                if (! in_array($theme, ['light', 'dark'], true)) {
                    $theme = 'light';
                }

                return [
                    'language' => session('locale', app()->getLocale()),
                    'theme' => $theme,
                    'compact_ui' => (bool) session('compact_ui', false),
                    'notifications_enabled' => (bool) session('notifications_enabled', true),
                ];
            })
            ->form([
                Select::make('language')
                    ->label(__('Preferred Language'))
                    ->options([
                        'en' => 'English',
                        'ar' => 'عربي',
                    ])
                    ->native(false)
                    ->required(),

                ToggleButtons::make('theme')
                    ->label(__('Theme'))
                    ->options([
                        'light' => __('Light'),
                        'dark' => __('Dark'),
                    ])
                    ->icons([
                        'light' => 'heroicon-o-sun',
                        'dark' => 'heroicon-o-moon',
                    ])
                    ->colors([
                        'light' => 'warning',
                        'dark' => 'primary',
                    ])
                    ->inline()
                    ->grouped()
                    ->required(),

                Toggle::make('compact_ui')
                    ->label(__('Compact UI'))
                    ->helperText(__('Tighten table rows and panel spacing for denser screens.'))
                    ->onColor('primary'),

                Toggle::make('notifications_enabled')
                    ->label(__('Notifications'))
                    ->helperText(__('Receive in-app alerts for approvals and assignments.'))
                    ->onColor('primary'),
            ])
            ->action(function (array $data, Component $livewire): void {
                $language = in_array($data['language'] ?? null, ['en', 'ar'], true)
                    ? $data['language']
                    : 'ar';

                $theme = in_array($data['theme'] ?? null, ['light', 'dark'], true)
                    ? $data['theme']
                    : 'light';

                session()->put('locale', $language);
                session()->put('theme', $theme);
                session()->put('compact_ui', (bool) ($data['compact_ui'] ?? false));
                session()->put('notifications_enabled', (bool) ($data['notifications_enabled'] ?? true));

                app()->setLocale($language);

                $themeJs = json_encode($theme, JSON_THROW_ON_ERROR);
                $redirectJs = json_encode(
                    request()->header('Referer') ?: url()->current(),
                    JSON_THROW_ON_ERROR,
                );

                $livewire->js(<<<JS
                    localStorage.setItem('theme', {$themeJs});
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: {$themeJs} }));
                    window.location.assign({$redirectJs});
                JS);
            });
    }
}
