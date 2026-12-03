<?php

namespace App\Filament\Staff\Resources\FinalEvaluations;

use App\Filament\Staff\Resources\FinalEvaluations\Pages\CreateFinalEvaluation;
use App\Filament\Staff\Resources\FinalEvaluations\Pages\ListFinalEvaluations;
use App\Filament\Staff\Resources\FinalEvaluations\Schemas\FinalEvaluationForm;
use App\Filament\Staff\Resources\FinalEvaluations\Tables\FinalEvaluationsTable;
use App\Models\Department;
use App\Models\FinalEvaluation;
use App\Models\Trainee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Supervisor (and Manager) final evaluations. Manager approval lives on PendingEvaluations.
 */
class FinalEvaluationResource extends Resource
{
    protected static ?string $model = FinalEvaluation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return __('Final Evaluations');
    }

    public static function getModelLabel(): string
    {
        return __('Final Evaluation');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Final Evaluations');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['trainee', 'supervisor', 'manager']);
        $user = auth()->user();

        if ($user?->hasRole('Department Manager')) {
            $departmentIds = Department::rootAndDescendantIds();
            $traineeUserIds = Trainee::query()
                ->whereIn('department_id', $departmentIds)
                ->whereNotNull('user_id')
                ->pluck('user_id');

            return $traineeUserIds->isEmpty()
                ? $query->whereRaw('1 = 0')
                : $query->whereIn('trainee_id', $traineeUserIds);
        }

        if ($user?->hasRole('Supervisor')) {
            return $query->where('supervisor_id', $user->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole(['Supervisor', 'Department Manager']) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        if ($user?->hasRole('Department Manager')) {
            return $record->manager_id === $user->id;
        }

        return $record->status === FinalEvaluation::STATUS_DRAFT
            && $record->supervisor_id === auth()->id();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function form(Schema $schema): Schema
    {
        return FinalEvaluationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FinalEvaluationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinalEvaluations::route('/'),
            'create' => CreateFinalEvaluation::route('/create'),
        ];
    }
}
