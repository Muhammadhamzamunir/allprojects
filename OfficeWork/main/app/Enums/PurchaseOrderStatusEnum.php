<?php

namespace App\Enums;
enum PurchaseOrderStatusEnum:string
{
    case DRAFT = 'draft';
    case ORDERED = 'ordered';
    case RECEIVED = 'received';
    case FINISHED = 'finished';
    case ARCHIVED = 'archived';

    /**
     * @param string $type
     * @return bool
     */
    public static function isVallid(string $type): bool
    {
        foreach (self::cases() as $case){
            if($case->value === $type){
                return true;
            }
        }
        return false;
    }
}
