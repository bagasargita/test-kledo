<?php

// Silakan tambahkan method, property, atau lainnya, jika diperlukan.
// Tetapi jangan mengubah struktur dasar ini.

class Solution
{

    public function handle(array $payload): array
    {
        $products = $payload['products'] ?? $this->products;
        $customers = $payload['customers'] ?? $this->customers;
        $transactions = $payload['transactions'] ?? $this->transactions;
        $transactionItems = $payload['transaction_items'] ?? $this->transaction_items;
        $number = $payload['number'] ?? $this->number;

        $transaction = $this->findTransaction($transactions, $number);
        if (!$transaction) {
            return [];
        }

        $customer = $this->findCustomer($customers, $transaction['customer_id']);
        if (!$customer) {
            return [];
        }

        $items = $this->buildInvoiceItems($transactionItems, $products, $transaction['id']);
        $total = $this->calculateTotal($items);

        return [$this->buildInvoice($transaction, $customer, $items, $total)];
    }

    private function findTransaction(array $transactions, string $number): ?array
    {
        foreach ($transactions as $transaction) {
            if ($transaction['code'] === $number) {
                return $transaction;
            }
        }
        return null;
    }

    private function buildInvoice(array $transaction, array $customer, array $items, int $total): array
    {
        return [
            "id" => $transaction['id'],
            "number" => "INV" . str_pad((string) $transaction['id'], 4, '0', STR_PAD_LEFT),
            "date" => $transaction['transaction_date'],
            "customer" => [
                "id" => $customer['id'],
                "name" => $customer['name'],
                "email" => $customer['email']
            ],
            "items" => $items,
            "total" => $total
        ];
    }

    private function findCustomer(array $customers, int $customerId): ?array
    {
        foreach ($customers as $customer) {
            if ($customer['id'] === $customerId) {
                return $customer;
            }
        }
        return null;
    }

    private function findProduct(array $products, int $productId): ?array
    {
        foreach ($products as $product) {
            if ($product['id'] === $productId) {
                return $product;
            }
        }
        return null;
    }

    private function getProductName(array $product): string
    {
        if (isset($product['description'])) {
            return $product['description'];
        }
        $name = $product['name'] ?? '';
        if (!empty($product['variant'])) {
            $name .= ' ' . $product['variant'];
        }
        return trim($name);
    }

    private function getProductPrice(array $product): int
    {
        return $product['base_price'] ?? $product['price'] ?? 0;
    }

    private function buildInvoiceItems(array $transactionItems, array $products, int $transactionId): array
    {
        $items = [];
        $skuCounter = 1;
        foreach ($transactionItems as $ti) {
            if ($ti['transaction_id'] !== $transactionId) {
                continue;
            }

            $product = $this->findProduct($products, $ti['item_id']);
            if (!$product) {
                continue;
            }

            $price = $ti['price'] !== null ? (int) $ti['price'] : $this->getProductPrice($product);

            $items[] = [
                "id" => $ti['id'],
                "sku" => "SKU" . str_pad((string) $skuCounter++, 4, '0', STR_PAD_LEFT),
                "name" => $this->getProductName($product),
                "price" => $price,
                "quantity" => (int) $ti['quantity']
            ];
        }
        return $items;
    }

    private function calculateTotal(array $items): int
    {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}
