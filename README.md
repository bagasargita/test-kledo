# Test Kledo - Invoice Transformation

Class PHP untuk mengubah data sistem eksternal (transactions, transaction_items, customers, products) menjadi struktur tagihan/invoice internal.

## Persyaratan

- PHP >= 7.4
- Composer

## Instalasi

```bash
composer install
```

## Struktur Project

```
test-kledo/
├── solution.class.php    # Class utama transformasi invoice
├── payload.json          # Data sumber dari sistem eksternal
├── run.php               # Script untuk menjalankan solution
├── soal.md               # Spesifikasi soal
├── tests/
│   └── SolutionTest.php  # Unit tests
├── phpunit.xml           # Konfigurasi PHPUnit
└── composer.json
```

## Penggunaan

### Menggunakan payload.json

```php
<?php
require 'solution.class.php';

$s = new Solution();
$payload = json_decode(file_get_contents('payload.json'), true);
$result = $s->handle($payload);

print_r($result);
```

### Menjalankan via CLI

```bash
php run.php
```

### Payload Format

Payload harus berisi:

| Key | Deskripsi |
|-----|-----------|
| `products` | Daftar produk (versi 1: description, base_price / versi 2: name, variant, price) |
| `customers` | Daftar customer |
| `transactions` | Daftar transaksi |
| `transaction_items` | Item per transaksi |
| `number` | Kode transaksi untuk lookup (e.g. "YVi2ZscEu9js5q7") |

## Unit Test

```bash
./vendor/bin/phpunit
```

Atau dengan path lengkap:

```bash
php vendor/bin/phpunit
```

Jalankan test tertentu:

```bash
./vendor/bin/phpunit tests/SolutionTest.php
./vendor/bin/phpunit --filter testHandleReturnsInvoiceByTransactionCode
```

## Output Format

Struktur tagihan yang dihasilkan:

```json
{
  "id": 1,
  "number": "INV0001",
  "date": "2026-01-01",
  "customer": {
    "id": 1,
    "name": "Luna",
    "email": "luna@example.com"
  },
  "items": [
    {
      "id": 1,
      "sku": "SKU0001",
      "name": "Pena - Hitam",
      "price": 9000,
      "quantity": 1
    }
  ],
  "total": 25000
}
```
