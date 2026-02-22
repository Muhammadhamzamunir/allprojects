<?php

namespace App\Enums;
enum WorkRequestStatusEnum:string
{
    case UNSCHEDULED = 'unscheduled';
    case SCHEDULED = 'scheduled';
    case OVERDUE = 'overdue';

    public static function values()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

}
