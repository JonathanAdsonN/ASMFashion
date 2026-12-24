<?php

namespace App\Enums;

enum ProductCategory: string
{
    case Baju = 'baju';
    case Celana = 'celana';
    case Sepatu = 'sepatu';
    case Aksesori = 'aksesori';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Baju => 'Kemeja linen, outer tenun, dan atasan kurasi',
            self::Celana => 'Trousers tailored, wide-leg, dan chino hangat',
            self::Sepatu => 'Loafers kulit lokal, mules, dan sneakers bersih',
            self::Aksesori => 'Tas anyaman, scarf, dan belt minimalis',
        };
    }
}
