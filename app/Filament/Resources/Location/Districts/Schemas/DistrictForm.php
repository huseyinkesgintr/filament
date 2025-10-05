<?php

namespace App\Filament\Resources\Location\Districts\Schemas;

use Filament\Schemas\Schema;
use App\Models\Location\City;
use App\Models\Location\State;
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
                    ->live() // Bu alan değiştiğinde formu günceller
                    ->searchable()
                    ->afterStateUpdated(fn (callable $set) => $set('city_id', null)) // İl değiştiğinde ilçe seçimini sıfırla
                    ->dehydrated(false), // Bu alanı veritabanına kaydetme

                Select::make('city_id')
                    ->label('İlçe Seç')
                    // state_id'den gelen değere göre ilçeleri filtrele
                    ->options(fn (Get $get): Collection => City::query()
                        ->where('state_id', $get('state_id'))
                        ->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live(), // Diğer alanları etkilemesi gerekirse diye live() kalabilir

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
