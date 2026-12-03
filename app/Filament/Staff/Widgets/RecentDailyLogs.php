<?php

namespace App\Filament\Staff\Widgets;

use App\Filament\Staff\Support\TraineeScope;
use App\Models\DailyLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Latest daily logs for the trainee currently selected on the Staff dashboard.
 */
class RecentDailyLogs extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $trainee = TraineeScope::selectedTrainee(auth()->user());
                $query = DailyLog::query();

                if (! $trainee) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where('user_id', $trainee->user_id)->latest('log_date')->limit(5);
            })
            ->heading(app()->getLocale() === 'ar' ? 'أحدث التقارير اليومية' : 'Recent Daily Logs')
            ->emptyStateHeading(fn () => TraineeScope::selectedTraineeId(auth()->user())
                ? (app()->getLocale() === 'ar' ? 'لا يوجد سجلات يومية' : 'No daily logs found')
                : __('Please select a Trainee.'))
            ->columns([
                Tables\Columns\TextColumn::make('log_date')
                    ->label(app()->getLocale() === 'ar' ? 'التاريخ' : 'Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(app()->getLocale() === 'ar' ? 'اسم المتدرب' : 'Trainee Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label(app()->getLocale() === 'ar' ? 'القسم' : 'Department')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('duration_hours')
                    ->label(app()->getLocale() === 'ar' ? 'الساعات' : 'Hours')
                    ->numeric()
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
