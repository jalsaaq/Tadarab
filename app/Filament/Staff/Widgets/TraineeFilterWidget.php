<?php

namespace App\Filament\Staff\Widgets;

use App\Filament\Staff\Support\TraineeScope;
use Filament\Widgets\Widget;

/**
 * Dashboard trainee picker. Persists to session so widgets stay in sync with resource tables.
 */
class TraineeFilterWidget extends Widget
{
    protected string $view = 'filament.staff.widgets.trainee-filter-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -100;

    /**
     * Untyped: Livewire binds the raw select value ("" when empty) before the updater runs.
     */
    public $selectedTraineeId = null;

    public function mount(): void
    {
        $this->selectedTraineeId = TraineeScope::selectedTraineeId(auth()->user());
    }

    /**
     * @return array<int, string>
     */
    public function getTraineeOptions(): array
    {
        return TraineeScope::options(auth()->user());
    }

    public function updatedSelectedTraineeId(mixed $value): void
    {
        $this->selectedTraineeId = filled($value) ? (int) $value : null;

        TraineeScope::setSelectedTraineeId($this->selectedTraineeId);

        $this->redirect(request()->fullUrl());
    }
}
