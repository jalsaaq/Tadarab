<?php

namespace App\Filament\Staff\Resources\TrainingPlans;

use App\Filament\Staff\Resources\TrainingPlans\Pages\CreateTrainingPlan;
use App\Filament\Staff\Resources\TrainingPlans\Pages\ListTrainingPlans;
use App\Filament\Staff\Resources\TrainingPlans\Schemas\TrainingPlanForm;
use App\Filament\Staff\Resources\TrainingPlans\Tables\TrainingPlansTable;
use App\Filament\Staff\Support\TraineeScope;
use App\Models\TrainingPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Planned hours and curriculum per trainee/department, separate from structural Department records.
 */
class TrainingPlanResource extends Resource
{
    protected static ?string $model = TrainingPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return __('Training Plans');
    }

    public static function getModelLabel(): string
    {
        return __('Training Plan');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Training Plans');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['trainee.user', 'department'])->withCompletedHours();
        $traineeIds = TraineeScope::visibleTrainees(auth()->user())->pluck('id');

        return $traineeIds->isEmpty()
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('trainee_id', $traineeIds);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function form(Schema $schema): Schema
    {
        return TrainingPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrainingPlansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrainingPlans::route('/'),
            'create' => CreateTrainingPlan::route('/create'),
        ];
    }
}
