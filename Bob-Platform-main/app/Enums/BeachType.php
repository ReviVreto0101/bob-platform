<?php

namespace App\Enums;

enum BeachType: string
{
    case SANDY = 'sandy';
    case SHINGLE = 'shingle';

    public static function options(): array
    {
        return [
            self::SANDY->value => 'Ranor',
            self::SHINGLE->value => 'Zallor',
        ];
    }

    public static function imageMap(): array
    {
        return [
            self::SANDY->value => asset('assets/images/plazh_ranor.png'),
            self::SHINGLE->value => asset('assets/images/plazh_zanor.png'),
            // Add more mappings as needed
        ];
    }
}
