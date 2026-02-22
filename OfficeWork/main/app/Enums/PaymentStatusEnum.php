<?php

namespace App\Enums;
enum PaymentStatusEnum:string
{
    case PAID = 'paid';
    case UN_PAID = 'un paid';
    case PARTIALLY_PAID = 'partially paid';
}
