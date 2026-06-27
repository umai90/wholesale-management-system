# Database Design

## Overview

The database is named `project` and uses `utf8mb4` encoding (supports full Unicode including emoji).  
It contains **3 tables** and **1 view**.

---

## Tables

### `admins`

Stores system administrator credentials.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| `id` | `INT` | `AUTO_INCREMENT PRIMARY KEY` | System-generated identifier |
| `username` | `VARCHAR(50)` | `NOT NULL UNIQUE` | Login name |
| `password` | `VARCHAR(255)` | `NOT NULL` | Plain text (academic project) |

```sql
CREATE TABLE `admins` (
    `id`       INT          NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50)  NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

### `products`

The product catalogue. Each row represents one wholesale product.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| `id` | `INT` | `AUTO_INCREMENT PRIMARY KEY` | System-generated |
| `name` | `VARCHAR(100)` | `NOT NULL` | Product display name |
| `price` | `DECIMAL(10,2)` | `NOT NULL` | Pakistani Rupee price; fixed precision avoids float rounding |
| `expiry_date` | `DATE` | `NOT NULL` | Orders blocked for expired products |

```sql
CREATE TABLE `products` (
    `id`          INT           NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100)  NOT NULL,
    `price`       DECIMAL(10,2) NOT NULL,
    `expiry_date` DATE          NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Why `DECIMAL(10,2)` not `FLOAT`?**  
`FLOAT` is a binary floating-point type and cannot represent decimal fractions (like `45.99`) exactly. `DECIMAL(10,2)` stores the value exactly, which is critical for financial data.

---

### `orders`

Records every placed order. One row per product line item.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| `id` | `INT` | `AUTO_INCREMENT PRIMARY KEY` | |
| `product_id` | `INT` | — | References `products.id`; nullable to allow product deletion |
| `product_name` | `VARCHAR(100)` | — | Denormalized — copied at order time |
| `quantity` | `INT` | `NOT NULL DEFAULT 1` | Units ordered |
| `total_price` | `DECIMAL(10,2)` | `NOT NULL` | `price × quantity` computed in PHP at order time |
| `customer_name` | `VARCHAR(100)` | `NOT NULL` | |
| `email` | `VARCHAR(100)` | `NOT NULL` | Used for order tracking |
| `phone` | `VARCHAR(20)` | — | Optional |
| `address` | `TEXT` | — | Delivery address |
| `order_date` | `TIMESTAMP` | `NOT NULL DEFAULT CURRENT_TIMESTAMP` | Auto-recorded by MySQL |

```sql
CREATE TABLE `orders` (
    `id`            INT           NOT NULL AUTO_INCREMENT,
    `product_id`    INT,
    `product_name`  VARCHAR(100),
    `quantity`      INT           NOT NULL DEFAULT 1,
    `total_price`   DECIMAL(10,2) NOT NULL,
    `customer_name` VARCHAR(100)  NOT NULL,
    `email`         VARCHAR(100)  NOT NULL,
    `phone`         VARCHAR(20),
    `address`       TEXT,
    `order_date`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Why denormalize `product_name`?**  
If a product is later renamed or deleted, historical orders should still show what was ordered. Denormalizing the name at insertion time preserves this history without requiring a soft-delete strategy.

---

## View: `customer_orders`

A reporting view that presents the `orders` table in a customer-centric format. Used by `admin/view_customer_orders.php`.

```sql
CREATE OR REPLACE VIEW `customer_orders` AS
SELECT
    o.id              AS order_id,
    o.customer_name   AS name,
    o.email,
    o.order_date,
    o.total_price     AS total_amount
FROM `orders` o;
```

The view:
- Aliases `id` → `order_id` and `total_price` → `total_amount` for clarity
- Omits internal columns (`product_id`, `phone`, `address`) not needed for the customer report
- Demonstrates that a VIEW can expose a simplified projection of an underlying table

---

## Relationships

```
products  ──<  orders   (one product can appear in many orders)
admins    ──<  orders   (conceptual — admins manage the system)
```

`product_id` in `orders` is not enforced with a foreign key constraint (intentional for the academic project — it allows product deletion without cascade complexity). Instead, `product_name` is stored denormalized.

---

## Normalization

| Normal Form | Status |
|---|---|
| 1NF | ✅ All attributes are atomic; each row has a unique primary key |
| 2NF | ✅ No partial dependencies (all PKs are single-column) |
| 3NF | ⚠️ `product_name` in `orders` is a transitive dependency on `product_id → products.name`; accepted for history preservation |

---

## Key Queries

```sql
-- All products for catalogue
SELECT * FROM products ORDER BY id ASC;

-- Single product (prepared)
SELECT * FROM products WHERE id = ?;

-- Check expiry before ordering (prepared)
SELECT price, expiry_date FROM products WHERE id = ?;

-- Insert order (8 bound params; d for DECIMAL total_price)
INSERT INTO orders (product_id, product_name, quantity, total_price,
                    customer_name, email, phone, address)
VALUES (?, ?, ?, ?, ?, ?, ?, ?);
-- bind_param type string: "isidssss"
--   i = product_id (INT)
--   s = product_name (VARCHAR)
--   i = quantity (INT)
--   d = total_price (DECIMAL — must use 'd' not 's')
--   s,s,s,s = customer_name, email, phone, address

-- Track orders by email (prepared)
SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC;

-- Sales analytics aggregate
SELECT product_name, SUM(total_price) AS total_sales
FROM orders
GROUP BY product_name;

-- Admin login lookup (prepared)
SELECT * FROM admins WHERE username = ?;
```

---

## Sample Data

`database.sql` seeds the database with:
- **1 admin account** — username: `admin`, password: `admin123`
- **12 wholesale products** — rice, flour, cooking oil, sugar, salt, and more (prices in Pakistani Rupees)
