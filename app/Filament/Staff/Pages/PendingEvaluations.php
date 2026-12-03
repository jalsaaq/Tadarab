<?php

namespace App\Filament\Staff\Pages;

use App\Filament\Shared\Schemas\FinalEvaluationInfolist;
use App\Models\Department;
use App\Models\FinalEvaluation;
use App\Models\Trainee;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

/**
 * Department Manager queue of Supervisor-submitted evaluations awaiting approval.
 */
class PendingEvaluations extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?int $navigationSort = 6;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public static function getNavigationLabel(): string
    {
        return __('Pending Evaluations');
    }

    public function getTitle(): string|Htmlable
    {
        return __('Pending Evaluations');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('Final Evaluations submitted by Supervisors, awaiting your approval.');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => FinalEvaluation::query()
                ->with(['trainee', 'supervisor'])
                ->where('status', FinalEvaluation::STATUS_PENDING_MANAGER)
                ->whereIn('trainee_id', $this->visibleTraineeUserIds()))
            ->columns([
                Tables\Columns\TextColumn::make('trainee.name')
                    ->label(__('Trainee'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('supervisor.name')
                    ->label(__('Supervisor'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_score')
                    ->label(__('Score'))
                    ->formatStateUsing(fn (?int $state): string => ($state ?? 0) . ' / ' . FinalEvaluation::MAX_SCORE)
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('Submitted At'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'asc')
            ->emptyStateHeading(__('No evaluations awaiting approval'))
            ->emptyStateDescription(__('Every Final Evaluation submitted by your Supervisors has already been reviewed.'))
            ->emptyStateIcon(Heroicon::OutlinedCheckCircle)
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(__('Final Evaluation'))
                    ->modal()
                    ->slideOver()
                    ->schema(fn (Schema $schema): Schema => FinalEvaluationInfolist::configure($schema)),

                Action::make('approve')
                    ->label(__('Approve'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalDescription(__('This evaluation will become visible to the Trainee, who will be able to export the official PDF.'))
                    ->action(function (FinalEvaluation $record): void {
                        $record->update([
                            'status' => FinalEvaluation::STATUS_APPROVED,
                            'manager_id' => auth()->id(),
                        ]);

                        Notification::make()
                            ->title(__('Evaluation approved'))
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedTable::make(),
        ]);
    }

    /**
     * User ids of trainees in the manager's IT hierarchy.
     *
     * @return array<int, int>
     */
    protected function visibleTraineeUserIds(): array
    {
        $departmentIds = Department::rootAndDescendantIds();

        if ($departmentIds === []) {
            return [];
        }

        return Trainee::query()
            ->whereIn('department_id', $departmentIds)
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->all();
    }
}
