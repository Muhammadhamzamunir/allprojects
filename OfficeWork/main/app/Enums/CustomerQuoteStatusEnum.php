<?php

namespace App\Enums;
enum CustomerQuoteStatusEnum:string
{
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case DRAFT = 'draft';
    case AWAITING_APPROVAL = 'awaiting approval';
    case CONVERTED = 'converted';
    public static function values()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
