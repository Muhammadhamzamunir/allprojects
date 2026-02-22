<?php

namespace App\Enums;
enum WorkOrderStatusEnum:string
{
    case NEED_TO_ORDER = 'need to order';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
    case ARCHIVED = 'archived';

    public static function values()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
