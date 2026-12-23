<?php

namespace App\Enums;

enum EmissionScope: int
{
    case Scope1 = 1;
    case Scope2 = 2;
    case Scope3 = 3;

    public function label(): string
    {
        return match ($this) {
            self::Scope1 => 'Scope 1: Emisi Langsung',
            self::Scope2 => 'Scope 2: Emisi Tidak Langsung (Energi)',
            self::Scope3 => 'Scope 3: Emisi Tidak Langsung (Lainnya)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Scope1 => 'Scope 1',
            self::Scope2 => 'Scope 2',
            self::Scope3 => 'Scope 3',
        };
    }
}

