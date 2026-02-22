<?php

namespace App\Enums;
use App\Traits\HasLabelTrait;
enum InventoryStatusEnum:string
{
    case LOW_STOCK = 'low stock';
    case IN_STOCK = 'in stock';
    case OUT_OF_STOCK = 'out of stock';
}
