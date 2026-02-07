<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Solution;

class SolutionTest extends TestCase
{
    private Solution $solution;

    protected function setUp(): void
    {
        $this->solution = new Solution();
    }

    public function testHandleReturnsInvoiceByTransactionCode(): void
    {
        $result = $this->solution->handle(['number' => 'YVi2ZscEu9js5q7']);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);

        $invoice = $result[0];
        $this->assertEquals(1, $invoice['id']);
        $this->assertEquals('INV0001', $invoice['number']);
        $this->assertEquals('2026-01-01', $invoice['date']);
        $this->assertEquals(25000, $invoice['total']);
    }

    public function testHandleReturnsInvoiceByTransactionId(): void
    {
        $result = $this->solution->handle(['transaction_id' => 2]);

        $this->assertCount(1, $result);
        $invoice = $result[0];

        $this->assertEquals(2, $invoice['id']);
        $this->assertEquals('INV0002', $invoice['number']);
        $this->assertEquals('2026-01-02', $invoice['date']);
        $this->assertEquals(24000, $invoice['total']);
        $this->assertEquals('Sophia', $invoice['customer']['name']);
    }

    public function testHandleUsesDefaultNumberWhenPayloadEmpty(): void
    {
        $result = $this->solution->handle([]);

        $this->assertCount(1, $result);
        $this->assertEquals('INV0001', $result[0]['number']);
    }

    public function testHandleReturnsEmptyArrayForInvalidTransaction(): void
    {
        $result = $this->solution->handle(['number' => 'INVALID_CODE']);
        $this->assertSame([], $result);

        $result = $this->solution->handle(['transaction_id' => 999]);
        $this->assertSame([], $result);
    }

    public function testInvoiceStructureMatchesExpectedFormat(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $invoice = $result[0];

        $this->assertArrayHasKey('id', $invoice);
        $this->assertArrayHasKey('number', $invoice);
        $this->assertArrayHasKey('date', $invoice);
        $this->assertArrayHasKey('customer', $invoice);
        $this->assertArrayHasKey('items', $invoice);
        $this->assertArrayHasKey('total', $invoice);

        $this->assertArrayHasKey('id', $invoice['customer']);
        $this->assertArrayHasKey('name', $invoice['customer']);
        $this->assertArrayHasKey('email', $invoice['customer']);
    }

    public function testInvoiceItemsHaveCorrectStructure(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $items = $result[0]['items'];

        $this->assertCount(3, $items);

        foreach ($items as $item) {
            $this->assertArrayHasKey('id', $item);
            $this->assertArrayHasKey('sku', $item);
            $this->assertArrayHasKey('name', $item);
            $this->assertArrayHasKey('price', $item);
            $this->assertArrayHasKey('quantity', $item);
        }
    }

    public function testProductVersion1UsesDescriptionAndBasePrice(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $items = $result[0]['items'];

        $penaItem = $this->findItemByName($items, 'Pena - Hitam');
        $this->assertNotNull($penaItem);
        $this->assertEquals('SKU0001', $penaItem['sku']);
        $this->assertEquals(9000, $penaItem['price']); // Overridden by transaction_items
    }

    public function testProductVersion2UsesNameAndVariant(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $items = $result[0]['items'];

        $penggarisItem = $this->findItemByName($items, 'Penggaris Besi');
        $this->assertNotNull($penggarisItem);
        $this->assertEquals('SKU0003', $penggarisItem['sku']);
        $this->assertEquals(8000, $penggarisItem['price']);
    }

    public function testNullPriceInTransactionItemUsesProductPrice(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $items = $result[0]['items'];

        $penghapusItem = $this->findItemByName($items, 'Penghapus Pensil');
        $this->assertNotNull($penghapusItem);
        $this->assertEquals(4000, $penghapusItem['price']); // From product base_price
        $this->assertEquals(2, $penghapusItem['quantity']);
    }

    public function testTotalIsCorrectlyCalculated(): void
    {
        $result = $this->solution->handle(['transaction_id' => 1]);
        $invoice = $result[0];

        $expectedTotal = 9000 * 1 + 4000 * 2 + 8000 * 1; // 9000 + 8000 + 8000 = 25000
        $this->assertEquals($expectedTotal, $invoice['total']);
    }

    public function testTransaction3ReturnsAliceCustomer(): void
    {
        $result = $this->solution->handle(['transaction_id' => 3]);

        $this->assertEquals('Alice', $result[0]['customer']['name']);
        $this->assertEquals('alice@example.com', $result[0]['customer']['email']);
    }

    public function testInvoiceNumberFormat(): void
    {
        $result1 = $this->solution->handle(['transaction_id' => 1]);
        $result2 = $this->solution->handle(['transaction_id' => 3]);

        $this->assertEquals('INV0001', $result1[0]['number']);
        $this->assertEquals('INV0003', $result2[0]['number']);
    }

    public function testHandleWithJsonPayload(): void
    {
        $jsonPath = dirname(__DIR__) . '/payload.json';
        $this->assertFileExists($jsonPath, 'payload.json should exist');

        $payload = json_decode(file_get_contents($jsonPath), true);
        $this->assertIsArray($payload, 'JSON should decode to array');
        $this->assertArrayHasKey('products', $payload);
        $this->assertArrayHasKey('customers', $payload);
        $this->assertArrayHasKey('transactions', $payload);
        $this->assertArrayHasKey('transaction_items', $payload);
        $this->assertArrayHasKey('number', $payload);

        $result = $this->solution->handle($payload);

        $this->assertCount(1, $result);
        $this->assertEquals(1, $result[0]['id']);
        $this->assertEquals('INV0001', $result[0]['number']);
        $this->assertEquals('Luna', $result[0]['customer']['name']);
        $this->assertEquals(25000, $result[0]['total']);
    }

    private function findItemByName(array $items, string $name): ?array
    {
        foreach ($items as $item) {
            if ($item['name'] === $name) {
                return $item;
            }
        }
        return null;
    }
}
