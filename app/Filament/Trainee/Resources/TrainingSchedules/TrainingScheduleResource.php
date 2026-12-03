<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules;

use App\Filament\Trainee\Resources\TrainingSchedules\Pages\CreateTrainingSchedule;
use App\Filament\Trainee\Resources\TrainingSchedules\Pages\TrainingScheduleCalendarPage;
use App\Filament\Trainee\Resources\TrainingSchedules\Schemas\TrainingScheduleForm;
use App\Models\TrainingSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Trainee-panel schedule, limited to the authenticated trainee.
 */
class TrainingScheduleResource extends Resource
{
    protected static ?string $model = TrainingSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('My Schedule');
    }

    public static function getModelLabel(): string
    {
        return __('My Schedule');
    }

    public static function getPluralModelLabel(): string
    {
        return __('My Schedule');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['department', 'mentors', 'creator', 'trainee.user']);
        $user = auth()->user();

        if ($user?->trainee) {
            return $query->where('trainee_id', $user->trainee->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public static function canCreate(): bool
    {
        return (bool) auth()->user()?->trainee;
    }

    public static function form(Schema $schema): Schema
    {
        return TrainingScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_type')
                    ->label(__('Type'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Rotation' => 'info',
                        'Meeting' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('creator.name')
                    ->label(__('Created By'))
                    ->badge()
                    ->color(fn (TrainingSchedule $record): string => $record->wasCreatedByTrainee()
                        ? 'gray'
                        : 'primary')
                    ->description(fn (TrainingSchedule $record): string => $record->wasCreatedByTrainee()
                        ? __('Trainee Logged')
                        : __('Staff Assigned'))
                    ->placeholder(__('Unknown')),

                TextColumn::make('department.name')
                    ->label(__('Department'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mentors.name')
                    ->label(__('Mentor')),

                TextColumn::make('start_date')
                    ->label(__('Start Date'))
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label(__('End Date'))
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('time')
                    ->label(__('Time'))
                    ->time('h:i A')
                    ->placeholder(__('All-Day')),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Upcoming' => 'gray',
                        'Active' => 'success',
                        'Completed' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('objectives')
                    ->label(__('Objectives / Notes'))
                    ->wrap()
                    ->toggleable(),
            ])
            ->defaultSort('start_date')
            ->filters([
                //
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => TrainingScheduleCalendarPage::route('/'),
            'create' => CreateTrainingSchedule::route('/create'),
        ];
    }
}
