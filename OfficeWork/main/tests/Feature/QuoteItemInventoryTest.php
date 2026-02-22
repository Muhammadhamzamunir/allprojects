<?php

namespace Tests\Feature;

use App\Http\Services\Api\QuoteItemService;
use App\Models\Admin\QuoteItem;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Assert as Assert;
use Tests\TenantTestCase;

class QuoteItemInventoryTest extends TenantTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        DB::connection('tenant')->beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::connection('tenant')->rollBack();

        parent::tearDown();
    }

    // Note: If your project isn't using Laravel's base TestCase wiring, these tests
    // can be adapted to run as pure PHPUnit by seeding records directly.

    private function seedInventory(int $inStock, int $inOrder): array
    {
        $quoteItemId = env('TEST_QUOTE_ITEM_ID');

        if (!$quoteItemId) {
            $this->fail('TEST_QUOTE_ITEM_ID environment variable is not set.');
        }

        $quoteItem = QuoteItem::query()
            ->with(['inventory_item.branch_inventory', 'quote'])
            ->find($quoteItemId);

        if (!$quoteItem) {
            $this->fail(sprintf('Quote item [%s] not found.', $quoteItemId));
        }

        $inventoryItem = $quoteItem->inventory_item;

        if (!$inventoryItem) {
            $this->fail('Selected quote item is not linked to an inventory item.');
        }

        $branchInventory = $inventoryItem->branch_inventory;

        if (!$branchInventory) {
            $this->fail('Inventory item does not have an associated branch inventory.');
        }

        // Reset baseline state for deterministic tests (rolled back after each test)
        $branchInventory->update([
            'in_stock_quantity' => $inStock,
            'in_order_quantity' => $inOrder,
        ]);

        $quote = $quoteItem->quote;

        if (!$quote) {
            $this->fail('Quote item does not belong to a quote.');
        }

        app('request')->merge(['branch' => $quote->business_branch_id]);

        $quoteItem->update([
            'quantity' => 0,
            'reserved_quantity' => 0,
            'needed_quantity' => 0,
            'price' => 0,
        ]);

        return [$branchInventory->fresh(), $quoteItem->fresh(), $quote];
    }

    public function test_create_qty_2_from_empty_uses_stock_first()
    {
        [$branchInventory, $quoteItem] = $this->seedInventory(5, 0);

        $service = new QuoteItemService();

        $service->update([
            'quantity' => 2,
            'price' => 0,
            'special_order' => false,
        ], $quoteItem->fresh());

        $branchInventory->refresh();
        $quoteItem->refresh();

        Assert::assertSame(3, (int) $branchInventory->in_stock_quantity);
        Assert::assertSame(2, (int) $branchInventory->in_order_quantity);
        Assert::assertSame(2, (int) $quoteItem->reserved_quantity);
        Assert::assertSame(0, (int) $quoteItem->needed_quantity);
    }

    public function test_update_to_qty_10_from_2_mixes_reserved_and_needed()
    {
        [$branchInventory, $quoteItem] = $this->seedInventory(5, 0);
        $service = new QuoteItemService();

        // First to 2
        $service->update(['quantity' => 2, 'price' => 0, 'special_order' => false], $quoteItem->fresh());
        // Then to 10
        $service->update(['quantity' => 10, 'price' => 0, 'special_order' => false], $quoteItem->fresh());

        $branchInventory->refresh();
        $quoteItem->refresh();

        Assert::assertSame(-5, (int) $branchInventory->in_stock_quantity);
        Assert::assertSame(10, (int) $branchInventory->in_order_quantity);
        Assert::assertSame(5, (int) $quoteItem->reserved_quantity);
        Assert::assertSame(5, (int) $quoteItem->needed_quantity);
    }

    public function test_update_decrease_to_qty_9_from_10_reduces_needed_first()
    {
        [$branchInventory, $quoteItem] = $this->seedInventory(5, 0);
        $service = new QuoteItemService();

        // Go 0 -> 2 -> 10
        $service->update(['quantity' => 2, 'price' => 0, 'special_order' => false], $quoteItem->fresh());
        $service->update(['quantity' => 10, 'price' => 0, 'special_order' => false], $quoteItem->fresh());
        // Then 10 -> 9
        $service->update(['quantity' => 9, 'price' => 0, 'special_order' => false], $quoteItem->fresh());

        $branchInventory->refresh();
        $quoteItem->refresh();

        Assert::assertSame(-4, (int) $branchInventory->in_stock_quantity);
        Assert::assertSame(9, (int) $branchInventory->in_order_quantity);
        Assert::assertSame(5, (int) $quoteItem->reserved_quantity);
        Assert::assertSame(4, (int) $quoteItem->needed_quantity);
    }

    public function test_update_decrease_to_qty_7_from_10_reduces_needed_then_reserved()
    {
        [$branchInventory, $quoteItem] = $this->seedInventory(5, 0);
        $service = new QuoteItemService();

        // Go 0 -> 2 -> 10
        $service->update(['quantity' => 2, 'price' => 0, 'special_order' => false], $quoteItem->fresh());
        $service->update(['quantity' => 10, 'price' => 0, 'special_order' => false], $quoteItem->fresh());
        // Then 10 -> 7
        $service->update(['quantity' => 7, 'price' => 0, 'special_order' => false], $quoteItem->fresh());

        $branchInventory->refresh();
        $quoteItem->refresh();

        Assert::assertSame(-2, (int) $branchInventory->in_stock_quantity);
        Assert::assertSame(7, (int) $branchInventory->in_order_quantity);
        Assert::assertSame(5, (int) $quoteItem->reserved_quantity);
        Assert::assertSame(2, (int) $quoteItem->needed_quantity);
    }

    public function test_delete_with_restock_returns_all_to_stock()
    {
        [$branchInventory, $quoteItem] = $this->seedInventory(5, 0);
        $service = new QuoteItemService();

        // Create qty 10
        $service->update(['quantity' => 10, 'price' => 0, 'special_order' => false], $quoteItem->fresh());

        // Delete with re-stock
        $service->delete(['type' => 're-stock', 'quantity' => 10], $quoteItem->fresh());

        $branchInventory->refresh();

        Assert::assertSame(5, (int) $branchInventory->in_stock_quantity);
        Assert::assertSame(0, (int) $branchInventory->in_order_quantity);
    }
}


