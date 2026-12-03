<?php

namespace App\Livewire;

use App\Filament\Shared\Actions\LocaleSettingsAction;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Topbar date plus the Settings modal host. Lives outside the sidebar so the modal can mount.
 */
class GlobalHeaderWidget extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    public function localeSettingsAction(): Action
    {
        return LocaleSettingsAction::make();
    }

    #[On('open-settings-modal')]
    public function triggerSettings(): void
    {
        $this->mountAction('localeSettings');
    }

    public function gregorianDate(): string
    {
        return now()->translatedFormat('l, F j, Y');
    }

    public function render(): View
    {
        return view('livewire.global-header-widget', [
            'gregorianDate' => $this->gregorianDate(),
        ]);
    }
}
