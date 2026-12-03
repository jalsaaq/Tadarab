<?php

namespace App\Filament\Trainee\Pages;

use App\Filament\Shared\Schemas\FinalEvaluationInfolist;
use App\Models\FinalEvaluation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Trainee view of an approved final evaluation. Drafts and pending reviews are never shown.
 */
class MyEvaluation extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return __('My Final Evaluation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('My Final Evaluation');
    }

    protected function getEvaluation(): ?FinalEvaluation
    {
        return FinalEvaluation::query()
            ->where('trainee_id', auth()->id())
            ->where('status', FinalEvaluation::STATUS_APPROVED)
            ->with(['supervisor', 'manager'])
            ->latest('updated_at')
            ->first();
    }

    public function content(Schema $schema): Schema
    {
        $evaluation = $this->getEvaluation();

        if (! $evaluation) {
            return $schema->components([
                EmptyState::make(__('Evaluation Pending'))
                    ->icon(Heroicon::OutlinedClock)
                    ->description(__('Your final evaluation is currently pending review by your supervisor and department manager. It will be available here once approved.')),
            ]);
        }

        return FinalEvaluationInfolist::configure($schema, showParticipants: false)
            ->record($evaluation);
    }

    protected function getHeaderActions(): array
    {
        $evaluation = $this->getEvaluation();

        return [
            Action::make('exportEvaluation')
                ->label(__('Export Official Evaluation'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('primary')
                ->visible((bool) $evaluation)
                ->url(fn (): string => route('final-evaluations.pdf', ['finalEvaluation' => $evaluation->id]))
                ->openUrlInNewTab(),
        ];
    }
}
