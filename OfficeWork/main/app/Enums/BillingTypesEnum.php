<?php

namespace App\Enums;

enum BillingTypesEnum:string
{
    case CHARGE = 'charge';
    case DEPOSIT = 'deposit';
    case INVOICE = 'invoice';
}
