<?php

namespace App\Filament\Staff\Resources\FinalEvaluations\Schemas;

use App\Models\Department;
use App\Models\FinalEvaluation;
use App\Models\Trainee;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Supervisor/Manager final evaluation form. Official document branding applies to the PDF export only.
 */
class FinalEvaluationForm
{
    /**
     * 1 (Poor) - 4 (Excellent), shared by every criterion Select below.
     *
     * @return array<int, string>
     */
    protected static function scoreOptions(): array
    {
        return [
            1 => __('Poor'),
            2 => __('Fair'),
            3 => __('Good'),
            4 => __('Excellent'),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Trainee'))
                    ->description(__('Select the trainee you are submitting a final evaluation for.'))
                    ->schema([
                        Select::make('trainee_id')
                            ->label(__('Trainee'))
                            // trainee_id stores users.id, not trainees.id.
                            ->options(function (): array {
                                $user = auth()->user();

                                $query = Trainee::query()->whereNotNull('user_id')->with('user');

                                if ($user?->hasRole('Department Manager')) {
                                    $departmentIds = Department::rootAndDescendantIds();
                                    $query = $departmentIds !== []
                                        ? $query->whereIn('department_id', $departmentIds)
                                        : $query->whereRaw('1 = 0');
                                } else {
                                    $query->where('supervisor_id', $user?->id);
                                }

                                return $query->get()
                                    ->mapWithKeys(fn (Trainee $trainee): array => [
                                        $trainee->user_id => $trainee->university_id
                                            ? "{$trainee->user?->name} ({$trainee->university_id})"
                                            : $trainee->user?->name,
                                    ])
                                    ->filter()
                                    ->all();
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->helperText(fn (): string => auth()->user()?->hasRole('Department Manager')
                                ? __('Every trainee in your department hierarchy appears here.')
                                : __('Only trainees assigned to you as Supervisor appear here.')),
                    ]),

                Section::make(__('Evaluation Criteria'))
                    ->description(__('Score every criterion from 1 (Poor) to 4 (Excellent).'))
                    ->schema([
                        Grid::make(3)
                            ->schema(
                                collect(FinalEvaluation::CRITERIA)
                                    ->map(fn (string $criterion) => Radio::make($criterion)
                                        ->label(__(ucwords(str_replace('_', ' ', $criterion))))
                                        ->options(static::scoreOptions())
                                        ->inline()
                                        ->inlineLabel(false)
                                        ->required())
                                    ->all()
                            ),
                    ]),

                Section::make(__('Comments'))
                    ->schema([
                        Textarea::make('comments')
                            ->label(__('Supervisor Comments'))
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Hidden::make('supervisor_id')->default(fn (): int => auth()->id()),
                Hidden::make('status')->default(FinalEvaluation::STATUS_DRAFT),
            ]);
    }
}
