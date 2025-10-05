<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TurkiyeRegionsEnum: string implements HasLabel
{
    case MARMARA = 'marmara';
    case EGE = 'ege';
    case AKDENIZ = 'akdeniz';
    case KARADENIZ = 'karadeniz';
    case ICANADOLU = 'ic_anadolu';
    case DOGUANADOLU = 'dogu_anadolu';
    case GUNEYDOGU = 'guney_dogu';

    public function getLabel(): ?string
    {

        

        return match ($this) {
            self::MARMARA => 'Marmara Bölgesi',
            self::EGE => 'Ege Bölgesi',
            self::AKDENIZ => 'Akdeniz Bölgesi',
            self::KARADENIZ => 'Karadeniz Bölgesi',
            self::ICANADOLU => 'İç Anadolu Bölgesi',
            self::DOGUANADOLU => ' Doğu Anadolu Bölgesi',
            self::GUNEYDOGU => 'Güney Doğu Anadolu Bölgesi'
        };
    }
}
