<?php

namespace App\Filament\Staff\Resources\TrainingSchedules;

use App\Filament\Staff\Resources\TrainingSchedules\Pages\CreateTrainingSchedule;
use App\Filament\Staff\Resources\TrainingSchedules\Pages\TrainingScheduleCalendarPage;
use App\Filament\Staff\Resources\TrainingSchedules\Schemas\TrainingScheduleForm;
use App\Filament\Staff\Resources\TrainingSchedules\Tables\TrainingSchedulesTable;
use App\Filament\Staff\Support\TraineeScope;
use App\Models\TrainingSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Staff-panel training schedules, scoped to visible trainees.
 */
class TrainingScheduleResource extends Resource
{
    protected static ?string $model = TrainingSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('Training Schedules');
    }

    public static function getModelLabel(): string
    {
        return __('Training Schedules');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Training Schedules');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['trainee.user', 'department', 'mentors', 'creator']);
        $traineeIds = TraineeScope::visibleTrainees(auth()->user())->pluck('id');

        return $traineeIds->isEmpty()
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('trainee_id', $traineeIds);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasAnyRole([
            'Department Manager',
            'Unit Head',
            'Supervisor',
        ]) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return TrainingScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrainingSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => TrainingScheduleCalendarPage::route('/'),
            'create' => CreateTrainingSchedule::route('/create'),
        ];
    }
}
