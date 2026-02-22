<?php

namespace App\Http\Services\Database;

use App\Models\Admin\InventorySerialNumber;
use Carbon\Carbon;

class InventorySerialNumberService
{
    /**
     * @return InventorySerialNumber
     */
    public static function query(): InventorySerialNumber
    {
        return new InventorySerialNumber();
    }

    /**
     * @return InventorySerialNumberService
     */
    public static function build(): InventorySerialNumberService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getSerials(): mixed
    {
       return $this->query()->get();
    }

    /**
     * @param $serial_number
     * @return mixed
     */
    public function find($serial_number): mixed
    {
       return InventorySerialNumber::withTrashed()

            ->where('serial_number', $serial_number)
            ->first();
    }



    public function createSerials($inventory_item, $item, $per_unit_extra, $branch): void
    {
        $special_orders = $item['special_orders'];
        $base_serial_number = Carbon::now()->format('sv');
        $serial_index = 0;

        foreach (range(0, $item['received_quantity'] - 1) as $index) {
            $serial_number = $base_serial_number . ($serial_index + 1);

            // Find which special order this serial belongs to
            $current_quantity = 0;
            $applicable_special_order = null;

            foreach ($special_orders as $special_order) {
                $next_quantity = $current_quantity + $special_order['qty'];
                if ($index >= $current_quantity && $index < $next_quantity) {
                    $applicable_special_order = $special_order;
                    break;
                }
                $current_quantity = $next_quantity;
            }

            $this->query()->create([
                'serial_number' => $serial_number,
                'warranty' => $inventory_item->inventory->warranty,
                'inventory_item_id' => $inventory_item->id,
                'quote_item_id' => $applicable_special_order ? $applicable_special_order['quote_item_id'] : null,
                'purchase_order_item_id' => $item['purchase_order_item_id'],
                'business_branch_id' => $branch,
            ]);

            $serial_index++;
        }
    }


    public function storeSerialsForImport($inventory_item, $quantity, $branch)
    {
        $serials = $inventory_item->serial_numbers ?? [];
        if ($serials->isNotEmpty()) {
            foreach ($serials as $serial) {
                $this->query()->create([
                    'serial_number' => $serial['serial_number'],
                    'warranty' => $inventory_item->inventory->warranty ?? null,
                    'inventory_item_id' => $inventory_item->id,
                    'business_branch_id' => $branch->id,
                ]);
            }
        } else {
            $quantity = (int) $quantity;
            if ($quantity <= 0) {
                return;
            }

            $type = $inventory_item->inventory->type ?? 'product';
            $generatedSerialNumbers = generateSerialNumber([
                'quantity' => $quantity,
                'type' => $type,
            ]);


            $generatedSerialNumbers = is_array($generatedSerialNumbers)
                ? $generatedSerialNumbers
                : [$generatedSerialNumbers];

            $serialNumbersToStore = [];

            foreach ($generatedSerialNumbers as $serial_number) {
                if ($this->serialNumberAlreadyExists($serial_number, $serialNumbersToStore)) {
                    continue;
                }

                $serialNumbersToStore[] = $serial_number;
            }

            $maxAttempts = 1000;

            while (count($serialNumbersToStore) < $quantity) {
                $attempts = 0;
                do {
                    $candidate = generateSerialNumber([
                        'quantity' => 1,
                        'type' => $type,
                    ]);

                    $candidate = is_array($candidate) ? reset($candidate) : $candidate;
                    $attempts++;
                } while ($attempts < $maxAttempts && $this->serialNumberAlreadyExists($candidate, $serialNumbersToStore));

                if ($attempts >= $maxAttempts) {
                    throw new \RuntimeException('Unable to generate unique serial number for import.');
                }

                $serialNumbersToStore[] = $candidate;
            }

            foreach ($serialNumbersToStore as $serial_number) {
                $this->query()->create([
                    'serial_number' => $serial_number,
                    'warranty' => $inventory_item->inventory->warranty,
                    'inventory_item_id' => $inventory_item->id,
                    'business_branch_id' => $branch->id,
                ]);
            }
        }
    }

    /**
     * Determine if a serial number already exists in memory or storage.
     *
     * @param string|null $serialNumber
     * @param array $inMemory
     * @return bool
     */
    protected function serialNumberAlreadyExists(?string $serialNumber, array $inMemory = []): bool
    {
        if (empty($serialNumber)) {
            return true;
        }

        if (in_array($serialNumber, $inMemory, true)) {
            return true;
        }

        return InventorySerialNumber::withTrashed()
            ->where('serial_number', $serialNumber)
            ->exists();
    }
}
