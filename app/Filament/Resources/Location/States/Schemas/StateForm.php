<?php

namespace App\Filament\Resources\Location\States\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('state_code')
                    ->required(),
                TextInput::make('phone_code')
                    ->tel(),
                Toggle::make('is_big_state')
                    ->required(),
                TextInput::make('region'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
