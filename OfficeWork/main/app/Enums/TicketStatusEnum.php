<?php

namespace App\Enums;

enum TicketStatusEnum:string
{
    case DEPOSIT = 'deposit';
    case INVOICE = 'invoice';
    case OPEN = 'open';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
}
