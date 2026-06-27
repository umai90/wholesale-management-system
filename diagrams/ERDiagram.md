# Entity-Relationship Diagram

This ER diagram shows the three entities in the WHOLESALER database and their relationships.

```mermaid
erDiagram
    ADMINS {
        int id PK
        varchar username UK
        varchar password
    }

    PRODUCTS {
        int id PK
        varchar name
        decimal price
        date expiry_date
    }

    ORDERS {
        int id PK
        int product_id FK
        varchar product_name
        int quantity
        decimal total_price
        varchar customer_name
        varchar email
        varchar phone
        text address
        timestamp order_date
    }

    PRODUCTS ||--o{ ORDERS : "referenced by"
    ADMINS ||--o{ ORDERS : "manages"
```

---

## Entity Descriptions

### ADMINS
Stores administrator login credentials. Only one record exists in the default setup (`admin / admin123`). Used in `admin_login.php` to authenticate admin sessions.

### PRODUCTS
The product catalogue. Each row is one wholesale product with a price (`DECIMAL(10,2)` for exact decimal storage) and an expiry date. The expiry date is checked at order time — expired products cannot be ordered.

### ORDERS
Each row records one product-quantity line item. A single customer order may produce multiple rows (one per selected product). Key design decisions:
- `product_name` is denormalized (copied from `products.name` at order time) so historical records survive product edits or deletions
- `order_date` uses `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` — MySQL fills it automatically
- `total_price` is `price × quantity` computed in PHP at order time

---

## Relationships

| Relationship | Cardinality | Notes |
|---|---|---|
| PRODUCTS → ORDERS | One-to-many | One product can appear in many orders |
| ADMINS → ORDERS | Conceptual one-to-many | Admins manage the system; no FK constraint |

`product_id` in ORDERS references `products.id` but is **not enforced as a foreign key** — this allows product deletion without cascading order deletions. `product_name` is stored denormalized as a compensating control.

---

## View: `customer_orders`

```mermaid
erDiagram
    ORDERS {
        int id
        varchar customer_name
        varchar email
        timestamp order_date
        decimal total_price
    }

    CUSTOMER_ORDERS_VIEW {
        int order_id
        varchar name
        varchar email
        timestamp order_date
        decimal total_amount
    }

    ORDERS ||--|| CUSTOMER_ORDERS_VIEW : "projected by VIEW"
```

The `customer_orders` VIEW is a simplified projection of `ORDERS` — it renames columns for clarity and omits internal fields (`phone`, `address`, `product_id`, `product_name`, `quantity`).
