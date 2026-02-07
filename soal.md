## **Soal**

Telah tersedia struktur data tagihan seperti berikut:

```json
{
  "id": 1,
  "number": "INV0001",
  "date": "2026-01-01",
  "customer": {
    "id": 1,
    "name": "Baim",
    "email": "baim@example.com"
  },
  "items": [
    {
      "id": 1,
      "sku": "SKU0001",
      "name": "Pena Hitam",
      "price": 10000,
      "quantity": 1
    },
    {
      "id": 2,
      "sku": "SKU0002",
      "name": "Pensil",
      "price": 5000,
      "quantity": 2
    }
  ],
  "total": 20000
}

```

Sistem tagihan tidak hanya dihasilkan dari sistem internal, melainkan juga dari sistem eksternal. Untuk struktur data tagihan di atas, dapat dihasilkan dari struktur data sistem eksternal di bawah:

**transactions**

```json
[
  {
    "id": 1,
    "code": "YVi2ZscEu9js5q7",
    "transaction_date": "2026-01-01",
    "customer_id": 1
  }
]

```

**transaction_items**

```json
[
  {
    "id": 1,
    "transaction_id": 1,
    "item_id": 1,
    "quantity": 1,
    "price": 10000
  }
]

```

**customers**

```json
[
  {
    "id": 1,
    "code": "Jpifpryj68UhtQ1",
    "name": "Luna",
    "email": "luna@example.com"
  }
]

```

**products**

```json
[
  {
    "id": 1,
    "code": "BjJ6FqnKLJBz4LT",
    "description": "Pena - Hitam",
    "base_price": 10000,
    "version": 1
  },
  {
    "id": 2,
    "code": "ixVDMg2ok4MDFvP",
    "name": "Pena",
    "variant": "Biru",
    "price": 5000,
    "version": 2
  }
]

```

Berdasarkan contoh data di atas, buatlah sebuah class untuk menghasilkan struktur data tagihan dari struktur data sistem eksternal.