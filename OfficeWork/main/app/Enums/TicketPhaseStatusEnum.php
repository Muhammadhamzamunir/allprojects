<?php

namespace App\Enums;

enum TicketPhaseStatusEnum:string
{
    case WORK_REQUEST = 'work_request';
    case CHECKIN = 'checkin';
    case WORK_ORDER = 'work_order';
    case CUSTOMER_QUOTE = 'customer_quote';
    case INVOICE = 'invoice';

    /**
     * @return array|string[]
     */
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
