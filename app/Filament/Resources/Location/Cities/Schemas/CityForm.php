<?php

namespace App\Filament\Resources\Location\Cities\Schemas;

use App\Models\Location\State;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('state_id')
                    ->label('Şehir Seç')
                    ->options(State::query()->pluck('name', 'id'))
                    ->searchable()
                    ->relationship(name: 'state', titleAttribute: 'name')
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Şehir Adı')
                            ->required(),
                        TextInput::make('state_code')
                            ->label('Plaka Kodu')
                            ->numeric()
                            ->length(2)
                            ->minValue(1)
                            ->maxValue(81)
                            ->required(),
                        TextInput::make('phone_code')
                            ->label('Telefon Alan Kodu')
                            ->numeric()
                            ->length(3),
                        Toggle::make('is_big_state')
                            ->label('Büyük Şehir mi?')
                            ->inline(false)
                            ->required(),
                        Select::make('region')
                            ->label('Bölgesi')
                            ->options([
                                'marmara' => 'Marmara Bölgesi',
                                'Ege' => 'Ege Bölgesi',
                            ])
                            ->native(false),
                        Toggle::make('is_active')
                            ->label('Durum')
                            ->inline(false)
                            ->required(),
                    ]),
                TextInput::make('name')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
