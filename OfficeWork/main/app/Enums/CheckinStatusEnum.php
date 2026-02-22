<?php

namespace App\Enums;
enum CheckinStatusEnum:string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case REQUIRE_DIAGNOSTICS = 'requires diagnostics';
    case DIAGNOSTICS_IN_PROGRESS = 'diagnostics in progress';
    case CONVERTED = 'converted';

    /**
     * @return array|string[]
     */
    public static function values(): array
    {
         return array_map(fn($case) => $case->value, self::cases());
     }
}
