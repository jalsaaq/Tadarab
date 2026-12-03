<?php

namespace App\Filament\Staff\Resources\FinalEvaluations\Tables;

use App\Filament\Shared\Schemas\FinalEvaluationInfolist;
use App\Models\FinalEvaluation;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Staff table of final evaluations with view, edit, submit, and PDF export actions.
 */
class FinalEvaluationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('trainee.name')
                    ->label(__('Trainee'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('supervisor.name')
                    ->label(__('Supervisor'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('total_score')
                    ->label(__('Score'))
                    ->numeric()
                    ->formatStateUsing(fn (?int $state): string => $state === null
                        ? '-'
                        : "{$state} / " . FinalEvaluation::MAX_SCORE)
                    ->sortable(),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        FinalEvaluation::STATUS_DRAFT => __('Draft'),
                        FinalEvaluation::STATUS_PENDING_MANAGER => __('Pending Manager'),
                        FinalEvaluation::STATUS_APPROVED => __('Approved'),
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        FinalEvaluation::STATUS_APPROVED => 'success',
                        FinalEvaluation::STATUS_PENDING_MANAGER => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(__('Final Evaluation'))
                    ->modal()
                    ->slideOver()
                    ->schema(fn (Schema $schema): Schema => FinalEvaluationInfolist::configure($schema)),

                EditAction::make()
                    ->modal()
                    ->slideOver()
                    ->visible(fn (FinalEvaluation $record): bool => auth()->user()?->hasRole('Department Manager')
                        ? $record->manager_id === auth()->id()
                        : ($record->status === FinalEvaluation::STATUS_DRAFT
                            && $record->supervisor_id === auth()->id()))
                    // Manager edits stay approved immediately; they own the record as manager.
                    ->using(function (FinalEvaluation $record, array $data): FinalEvaluation {
                        if (auth()->user()?->hasRole('Department Manager')) {
                            $data['manager_id'] = auth()->id();
                            $data['status'] = FinalEvaluation::STATUS_APPROVED;
                        }

                        $record->update($data);

                        return $record;
                    }),

                DeleteAction::make()
                    ->visible(fn (FinalEvaluation $record): bool => auth()->user()?->hasRole('Department Manager')
                        ? $record->manager_id === auth()->id()
                        : ($record->status === FinalEvaluation::STATUS_DRAFT
                            && $record->supervisor_id === auth()->id())),

                Action::make('export_pdf')
                    ->label(__('تصدير التقييم (PDF)'))
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('gray')
                    ->visible(fn (FinalEvaluation $record): bool => $record->status === FinalEvaluation::STATUS_APPROVED)
                    ->url(fn (FinalEvaluation $record): string => route('final-evaluations.pdf', ['finalEvaluation' => $record->id]))
                    ->openUrlInNewTab(),

                Action::make('submitToManager')
                    ->label(__('Submit to Manager'))
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalDescription(__('Once submitted, you will no longer be able to edit this evaluation.'))
                    ->visible(fn (FinalEvaluation $record): bool => $record->status === FinalEvaluation::STATUS_DRAFT
                        && $record->supervisor_id === auth()->id())
                    ->action(function (FinalEvaluation $record): void {
                        if (! $record->isComplete()) {
                            Notification::make()
                                ->title(__('Incomplete evaluation'))
                                ->body(__('Please score every criterion before submitting to the Department Manager.'))
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->update(['status' => FinalEvaluation::STATUS_PENDING_MANAGER]);

                        Notification::make()
                            ->title(__('Evaluation submitted to the Department Manager'))
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([]);
    }
}
