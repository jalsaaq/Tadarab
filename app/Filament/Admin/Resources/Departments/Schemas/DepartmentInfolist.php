<?php

namespace App\Filament\Admin\Resources\Departments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

/**
 * Read-only department details for the Admin view page.
 */
class DepartmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label(__('Name')),
                TextEntry::make('parent.name')
                    ->label(__('Parent Department'))
                    ->placeholder(__('None (top-level department)')),
                TextEntry::make('children.name')
                    ->label(__('Child Departments'))
                    ->badge()
                    ->placeholder(__('None')),
                TextEntry::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label(__('Updated At'))
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
