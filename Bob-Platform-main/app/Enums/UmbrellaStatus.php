<?php

namespace App\Enums;

enum UmbrellaStatus: string
{
    case AVAILABLE = 'available';
    case RESERVED = 'reserved';
    case OCCUPIED = 'occupied';

    /**
     * Get a user-friendly label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::RESERVED => 'Reserved',
            self::OCCUPIED => 'Occupied',
        };
    }

    /**
     * Get the corresponding image path for the status.
     */
    public function imagePath(): string
    {
        return match ($this) {
            self::AVAILABLE => asset('assets/images/_green_umb.png'),
            self::RESERVED => asset('assets/images/_red_umb.png'),
            self::OCCUPIED => asset('assets/images/_yellow_umb.png'),
        };
    }
}
