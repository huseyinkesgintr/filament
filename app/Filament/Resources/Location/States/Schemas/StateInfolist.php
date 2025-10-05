<?php

namespace App\Filament\Resources\Location\States\Schemas;

use App\Models\Location\State;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('state_code'),
                TextEntry::make('phone_code')
                    ->placeholder('-'),
                IconEntry::make('is_big_state')
                    ->boolean(),
                TextEntry::make('region')
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (State $record): bool => $record->trashed()),
            ]);
    }
}
