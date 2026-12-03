<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Sidebar user menu: settings trigger, logout, and collapse control.
 */
class SidebarUserMenu extends Component
{
    /**
     * Named triggerSettings so wire:loading can target this button.
     */
    public function triggerSettings(): void
    {
        $this->dispatch('open-settings-modal');
    }

    public function render(): View
    {
        $user = filament()->auth()->user();

        return view('livewire.sidebar-user-menu', [
            'user' => $user,
            'userName' => $user ? filament()->getUserName($user) : '',
            'logoutUrl' => filament()->getLogoutUrl(),
            'isSidebarCollapsibleOnDesktop' => filament()->isSidebarCollapsibleOnDesktop(),
        ]);
    }
}
