<?php

namespace App\Filament\Shared\Schemas;

use App\Models\FinalEvaluation;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Shared read-only Final Evaluation infolist for Staff and Trainee views.
 */
class FinalEvaluationInfolist
{
    public static function configure(Schema $schema, bool $showParticipants = true): Schema
    {
        return $schema
            ->components([
                Section::make(__('Overview'))
                    ->visible($showParticipants)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('trainee.name')
                            ->label(__('Trainee')),
                        TextEntry::make('supervisor.name')
                            ->label(__('Supervisor')),
                        TextEntry::make('manager.name')
                            ->label(__('Department Manager'))
                            ->placeholder('-'),
                        TextEntry::make('status')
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
                    ]),

                Section::make(__('Evaluation Criteria'))
                    ->schema([
                        Grid::make(3)
                            ->schema(
                                collect(FinalEvaluation::CRITERIA)
                                    ->map(fn (string $criterion) => TextEntry::make($criterion)
                                        ->label(__(ucwords(str_replace('_', ' ', $criterion))))
                                        ->badge()
                                        ->formatStateUsing(fn (?int $state): string => match ($state) {
                                            1 => __('Poor'),
                                            2 => __('Fair'),
                                            3 => __('Good'),
                                            4 => __('Excellent'),
                                            default => '-',
                                        })
                                        ->color(fn (?int $state): string => match ($state) {
                                            4 => 'success',
                                            3 => 'info',
                                            2 => 'warning',
                                            1 => 'danger',
                                            default => 'gray',
                                        }))
                                    ->all()
                            ),
                    ]),

                Section::make(__('Total Score'))
                    ->columns(2)
                    ->schema([
                        TextEntry::make('total_score')
                            ->label(__('Total Score'))
                            ->formatStateUsing(fn (?int $state): string => ($state ?? 0) . ' / ' . FinalEvaluation::MAX_SCORE),
                        TextEntry::make('percentage')
                            ->label(__('Percentage'))
                            ->state(fn (FinalEvaluation $record): string => $record->percentage . '%'),
                    ]),

                Section::make(__('Comments'))
                    ->schema([
                        TextEntry::make('comments')
                            ->label(__('Supervisor Comments'))
                            ->placeholder(__('No comments provided.'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
