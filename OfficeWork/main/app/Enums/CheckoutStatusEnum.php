<?php

namespace App\Enums;
enum CheckoutStatusEnum:string
{
    case PICKUP = 'pickup';
    case SHIPPING = 'shipping';
    case READY_FOR_PICKUP = 'ready for pickup';
    case READY_FOR_SHIPPING = 'ready for shipping';
    case PICKED_UP = 'picked up';
    case SHIPPED = 'shipped';

    /**
     * @return array|string[]
     */
    public static function values(): array
    {
         return array_map(fn($case) => $case->value, self::cases());
     }
}
