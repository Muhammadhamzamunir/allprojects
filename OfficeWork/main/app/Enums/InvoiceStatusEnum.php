<?php

namespace App\Enums;
enum InvoiceStatusEnum:string
{
    case DRAFT = 'draft';
    case AWAITING_PAYMENT = 'awaiting payment';
    case PAID = 'paid';
    case OVERDUE = 'overdue';
    case BAD_DEBT = 'bad debt';

    public static function values()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
