<?php

namespace App\Filament\Staff\Resources\DailyLogs;

use App\Filament\Staff\Resources\DailyLogs\Pages\ListDailyLogs;
use App\Filament\Staff\Support\TraineeScope;
use App\Models\DailyLog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Staff-panel daily logs: review and approve entries for visible trainees.
 */
class DailyLogResource extends Resource
{
    protected static ?string $model = DailyLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'log_date';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return __('Daily Logs');
    }

    public static function getModelLabel(): string
    {
        return __('Daily Logs');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Daily Logs');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['trainee.user', 'user', 'department']);
        $userIds = TraineeScope::visibleTrainees(auth()->user())->pluck('user_id')->filter();

        return $userIds->isEmpty()
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('user_id', $userIds);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    protected static function canApprove(): bool
    {
        return auth()->user()?->hasRole(['Mentor', 'Department Manager']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('Trainee'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('log_date')
                    ->label(__('Date'))
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('week_number')
                    ->label(__('Week')),

                Tables\Columns\TextColumn::make('department.name')
                    ->label(__('Department'))
                    ->badge(),

                Tables\Columns\TextColumn::make('training_content')
                    ->label(__('Content'))
                    ->wrap()
                    ->limit(60),

                Tables\Columns\TextColumn::make('activities_outputs')
                    ->label(__('Outputs'))
                    ->wrap()
                    ->limit(60),

                Tables\Columns\TextColumn::make('duration_hours')
                    ->label(__('Hours'))
                    ->numeric(2)
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label(__('Total Hours')),
                    ]),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __(ucfirst($state)))
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->defaultGroup('log_date')
            ->defaultSort('log_date', 'desc')
            ->emptyStateHeading(fn () => TraineeScope::selectedTraineeId(auth()->user())
                ? __('No daily logs found')
                : __('Please select a Trainee.'))
            ->filters([
                TraineeScope::selectFilter('user_id'),
            ], layout: FiltersLayout::AboveContent)
            ->deferFilters(false)
            ->recordActions([
                ViewAction::make()
                    ->modal()
                    ->slideOver(),

                Action::make('approve')
                    ->label(__('Approve'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (DailyLog $record): bool => static::canApprove() && $record->status !== 'approved')
                    ->action(function (DailyLog $record): void {
                        $record->update(['status' => 'approved']);

                        Notification::make()
                            ->title(__('Daily log approved'))
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label(__('Reject'))
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (DailyLog $record): bool => static::canApprove() && $record->status !== 'rejected')
                    ->action(function (DailyLog $record): void {
                        $record->update(['status' => 'rejected']);

                        Notification::make()
                            ->title(__('Daily log rejected'))
                            ->danger()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve_all')
                        ->label(__('اعتماد المحدد'))
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (): bool => static::canApprove())
                        ->action(function (Collection $records): void {
                            DailyLog::query()
                                ->whereIn('id', $records->modelKeys())
                                ->update(['status' => 'approved']);

                            Notification::make()
                                ->title(__('Selected daily logs approved'))
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDailyLogs::route('/'),
        ];
    }
}
