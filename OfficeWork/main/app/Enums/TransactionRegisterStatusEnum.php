<?php

namespace App\Enums;
enum TransactionRegisterStatusEnum:string
{
    case OPEN = 'open';
    case CLOSED = 'closed';
}
