<?php

namespace App\Filament\Staff\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

/**
 * Staff user table for Trainee and Mentor tabs. Trainee-only columns stay blank on Mentor rows.
 */
class UserTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('Email'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label(__('Phone'))
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label(__('Role'))
                    ->badge()
                    ->color('info'),
                TextColumn::make('trainee.university_id')
                    ->label(__('University id'))
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('trainee.major')
                    ->label(__('Major'))
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('trainee.mentor.name')
                    ->label(__('Mentor'))
                    ->badge()
                    ->toggleable(),
                TextColumn::make('trainee.status')
                    ->label(__('Trainee Status'))
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => $state ? __($state) : '-')
                    ->color(fn (?string $state): string => match ($state) {
                        'Active' => 'success',
                        'Pending' => 'danger',
                        'Completed' => 'gray',
                        'On Hold' => 'warning',
                        default => 'secondary',
                    }),
                TextColumn::make('approval_status')
                    ->label(__('Approval Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __($state))
                    ->color(fn (string $state): string => match ($state) {
                        'Approved' => 'success',
                        'Rejected' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->visible(fn (User $record): bool => auth()->user()?->hasRole('Department Manager')
                        && $record->hasRole('Trainee')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Only Trainee rows are deletable here; Mentors stay Admin-managed.
                    BulkAction::make('delete')
                        ->label(__('Delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false)
                        ->action(fn (Collection $records) => $records->each(
                            fn (User $record) => $record->hasRole('Trainee') && $record->delete()
                        ))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
