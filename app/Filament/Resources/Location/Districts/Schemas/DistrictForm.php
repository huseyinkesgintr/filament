<?php

namespace App\Filament\Resources\Location\Districts\Schemas;

use Filament\Schemas\Schema;
use App\Models\Location\City;
use App\Models\Location\State;
use App\Enums\TurkiyeRegionsEnum;
use Illuminate\Support\Collection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

class DistrictForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('state_id')
                    ->label('İl Seç')
                    ->options(State::query()->pluck('name', 'id'))
                    ->live()
                    ->searchable()
                    ->afterStateUpdated(fn (callable $set) => $set('city_id', null))
                    ->dehydrated(false)
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('İl Adı')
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
                            ->label('Büyükşehir mi?')
                            ->required(),
                        Select::make('region')
                            ->label('Bölgesi')
                            ->enum(TurkiyeRegionsEnum::class) // Enum'ı doğrudan kullan
                            ->options(TurkiyeRegionsEnum::class),
                        Toggle::make('is_active')
                            ->label('Durum')
                            ->default(true)
                            ->required(),
                    ])
                    ->createOptionUsing(function (array $data): int {
                        return State::create($data)->id;
                    }),

                Select::make('city_id')
                    ->label('İlçe Seç')
                    ->options(fn (Get $get): Collection => City::query()
                        ->where('state_id', $get('state_id'))
                        ->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('İlçe Adı')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Durum')
                            ->default(true)
                            ->required(),
                    ])
                    ->createOptionUsing(function (array $data, Get $get): int {
                        // Yeni ilçe oluşturulurken seçili olan 'state_id'yi de ekle
                        $data['state_id'] = $get('state_id');

                        return City::create($data)->id;
                    }),

                TextInput::make('name')
                    ->label('Mahalle Adı')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Durum')
                    ->default(true)
                    ->required(),
            ]);
    }
}
