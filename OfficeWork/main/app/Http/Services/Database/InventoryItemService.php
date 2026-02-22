<?php

namespace App\Http\Services\Database;

use App\Models\Admin\InventoryItem;
use App\Models\Admin\Invoice;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class InventoryItemService
{
    /**
     * @return InventoryItem
     */
    public static function query(): InventoryItem
    {
        return new InventoryItem();
    }

    /**
     * @return InventoryItemService
     */
    public static function build(): InventoryItemService
    {
        return new self();
    }

}
