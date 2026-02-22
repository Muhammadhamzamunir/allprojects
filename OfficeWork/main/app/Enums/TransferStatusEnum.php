<?php

namespace App\Enums;
enum TransferStatusEnum:string
{
    case DRAFT = 'draft';
    case IN_TRANSIT = 'in transit';
    case RECEIVED = 'received';
}
