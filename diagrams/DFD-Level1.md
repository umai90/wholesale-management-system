# Data Flow Diagram — Level 1

Level 1 decomposes the WHOLESALER system into its major sub-processes, showing how data flows between them and the data stores.

```mermaid
graph TD
    Customer(["👤 Customer"])
    Admin(["🔐 Admin"])

    subgraph Processes["Processes"]
        P1["1.0\nAuthenticate\nAdmin"]
        P2["2.0\nManage\nProducts"]
        P3["3.0\nProcess\nOrders"]
        P4["4.0\nTrack\nOrders"]
        P5["5.0\nGenerate\nReports"]
    end

    subgraph DataStores["Data Stores"]
        D1[("D1: admins")]
        D2[("D2: products")]
        D3[("D3: orders")]
        D4[("D4: customer_orders\nVIEW")]
    end

    %% Auth flow
    Admin -->|"username + password"| P1
    P1 <-->|"SELECT WHERE username=?"| D1
    P1 -->|"Session token / error"| Admin

    %% Product management
    Admin -->|"Product data\n(name, price, expiry)"| P2
    P2 <-->|"INSERT / UPDATE / DELETE / SELECT"| D2
    P2 -->|"Product table\nsuccess/error"| Admin

    %% Order processing
    Customer -->|"Selected products\nqty, name, email\nphone, address"| P3
    P3 <-->|"SELECT price/expiry"| D2
    P3 -->|"INSERT INTO orders"| D3
    P3 -->|"Confirmation / error"| Customer
    Admin -->|"Order form data"| P3

    %% Order tracking
    Customer -->|"Email address"| P4
    P4 <-->|"SELECT WHERE email=?"| D3
    P4 -->|"Order history table"| Customer

    %% Reporting
    Admin -->|"Report request"| P5
    P5 <-->|"SELECT * FROM orders"| D3
    P5 <-->|"SELECT * FROM customer_orders"| D4
    D4 -.->|"backed by"| D3
    P5 -->|"Stats + tables\nSales chart"| Admin
```

---

## Process Descriptions

### Process 1.0 — Authenticate Admin
- **Input:** Username + password from login form
- **Query:** `SELECT * FROM admins WHERE username = ?` (prepared)
- **Output:** PHP session set (`$_SESSION['admin_logged_in'] = true`) or error redirect
- **Files:** `admin_login.php`

### Process 2.0 — Manage Products
- **Input:** Product data (create/update) or product ID (delete)
- **Queries:** `INSERT`, `UPDATE`, `DELETE`, `SELECT` on `products` table
- **Output:** Success/error confirmation; updated product list
- **Files:** `admin/add_products.php`, `update_products.php`, `delete_products.php`, `view_products.php`

### Process 3.0 — Process Orders
- **Input:** Selected product IDs, quantities, and customer details
- **Queries:** `SELECT price/expiry` per product; `INSERT INTO orders` per valid product
- **Output:** Redirect to `thankyou.php` on success; error list on failure
- **Files:** `admin/order.php`, `admin/order_submit.php`

### Process 4.0 — Track Orders
- **Input:** Customer email address
- **Query:** `SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC`
- **Output:** HTML table of matching orders
- **Files:** `view_order.php`

### Process 5.0 — Generate Reports
- **Input:** Admin navigation request
- **Queries:**
  - All orders: `SELECT ... FROM orders ORDER BY order_date DESC`
  - Sales chart: `SELECT product_name, SUM(total_price) GROUP BY product_name`
  - Customer view: `SELECT * FROM customer_orders ORDER BY order_date DESC`
- **Output:** Stat cards, searchable tables, Chart.js bar chart
- **Files:** `admin/view_orders.php`, `admin/view_customer_orders.php`, `admin/chat_fetch.php`

---

## Data Store Descriptions

| Store | Type | Contents |
|---|---|---|
| D1: admins | Table | Admin credentials (id, username, password) |
| D2: products | Table | Product catalogue (id, name, price, expiry_date) |
| D3: orders | Table | All order records (9 columns including customer info) |
| D4: customer_orders | VIEW | Projection of D3: order_id, name, email, order_date, total_amount |
