<?php

namespace App\Filament\Trainee\Resources\DailyLogs;

use App\Filament\Trainee\Resources\DailyLogs\Pages\CreateDailyLog;
use App\Filament\Trainee\Resources\DailyLogs\Pages\ListDailyLogs;
use App\Models\DailyLog;
use BackedEnum;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Trainee-panel daily logs, limited to the authenticated trainee.
 */
class DailyLogResource extends Resource
{
    protected static ?string $model = DailyLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'log_date';

    protected static ?int $navigationSort = 1;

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
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => auth()->id()),

                Forms\Components\DatePicker::make('log_date')
                    ->label(__('Date'))
                    ->default(now())
                    ->required(),

                Forms\Components\TextInput::make('week_number')
                    ->label(__('Week'))
                    ->required(),

                Forms\Components\Select::make('department_id')
                    ->relationship('department', 'name')
                    ->label(__('Department'))
                    ->searchable(false)
                    ->required(),

                Forms\Components\Textarea::make('training_content')
                    ->label(__('Content'))
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('activities_outputs')
                    ->label(__('Outputs'))
                    ->columnSpanFull(),

                Forms\Components\TimePicker::make('session_time')
                    ->label(__('Time')),

                Forms\Components\TextInput::make('duration_hours')
                    ->label(__('Hours'))
                    ->numeric()
                    ->inputMode('decimal')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
                    ->wrap(),

                Tables\Columns\TextColumn::make('activities_outputs')
                    ->label(__('Outputs'))
                    ->wrap(),

                Tables\Columns\TextColumn::make('session_time')
                    ->label(__('Time'))
                    ->time('h:i A'),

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
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->modal()
                    ->slideOver(),

                EditAction::make()
                    ->modal()
                    ->slideOver()
                    ->visible(fn (DailyLog $record): bool => $record->status === 'pending'),
                \Filament\Actions\DeleteAction::make()
                    ->visible(fn (DailyLog $record): bool => $record->status === 'pending'),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    // Abort the whole batch if any selected log is already reviewed.
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            $hasReviewedLogs = $records->contains(
                                fn (DailyLog $record): bool => $record->status !== 'pending'
                            );

                            if ($hasReviewedLogs) {
                                Notification::make()
                                    ->title(__('You cannot delete reviewed logs.'))
                                    ->body(__('One or more selected logs have already been approved or rejected. Deselect them and try again.'))
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $records->each->delete();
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
            'create' => CreateDailyLog::route('/create'),
        ];
    }
}
