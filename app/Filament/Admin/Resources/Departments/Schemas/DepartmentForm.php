<?php

namespace App\Filament\Admin\Resources\Departments\Schemas;

use App\Models\Department;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

/**
 * Structural department fields. Planned hours live on TrainingPlan, not here.
 */
class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('Name'))
                    ->required(),
                Select::make('parent_id')
                    ->label(__('Parent Department'))
                    ->relationship(
                        name: 'parent',
                        titleAttribute: 'name',
                        // Exclude self and existing children so the tree stays two levels deep.
                        modifyQueryUsing: fn (Builder $query, ?Department $record) => $query
                            ->when($record, fn (Builder $q) => $q->whereKeyNot($record->getKey()))
                            ->whereNull('parent_id'),
                    )
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->helperText(__('Leave empty to make this a top-level department.')),
            ]);
    }
}
