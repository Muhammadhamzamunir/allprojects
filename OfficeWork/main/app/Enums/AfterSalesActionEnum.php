<?php

namespace App\Enums;
enum AfterSalesActionEnum:string
{
    case REFUND = 'refund';
    case EXCHANGE = 'exchange';
    case WARRANTY = 'warranty';

    /**
     * @return array|string[]
     */
    public static function getAfterSalesActionValues(): array
    {
        return array_map(fn($case) => $case->value, AfterSalesActionEnum::cases());
    }
}
