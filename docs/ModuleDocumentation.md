# Module Documentation

Breakdown of every file in the project — purpose, dependencies, and key implementation details.

---

## Shared / Infrastructure

### `database.php`
**Purpose:** Single source of truth for the MySQL connection.

```php
$conn = new mysqli("localhost", "root", "", "project");
```

- Required by all root PHP files via `include('database.php')`
- Required by admin files via `include('../database.php')`
- No session logic; purely a connection factory
- **Dependency:** Used by `products.php`, `viewpro.php`, `view_order.php`, `admin_login.php`, `admin/view_customer_orders.php`, `admin/add_products.php`, `admin/order.php`

---

### `database.sql`
**Purpose:** Complete database setup script — run once in phpMyAdmin.

- Creates database `project` with `utf8mb4` charset
- Creates tables: `admins`, `products`, `orders`
- Inserts default admin account (username: `admin`, password: `admin123`)
- Inserts 12 sample wholesale products
- Creates `customer_orders` VIEW

---

### `src/input.css`
**Purpose:** Tailwind CSS source file with custom component classes.

Custom classes defined:
- `.logo`, `.btn-container`, `.order-btn`, `.products-btn-container`
- `.products-card-section`, `.product-card`, `.view`, `.btn`
- `.admin-panel`, `.admin-title`, `.admin-links`, `.admin-link`

Compiled to `src/output.css` via `npx tailwindcss -i ./src/input.css -o ./src/output.css`.

---

## Customer-Facing Pages

### `index.php`
**Purpose:** Entry point — redirects to `home.html`.

```php
header("Location: home.html"); exit();
```

---

### `home.html`
**Purpose:** Static landing page — hero banner, product grid preview, navigation.

- Responsive product grid via native CSS `.home-products-grid { display:grid; grid-template-columns: repeat(4,1fr); }`
- "Order Now" buttons link to `admin/order.php`
- "View Details" buttons link to `products.php`
- Contact number masked to `****`
- Links Tailwind CSS from `src/output.css`

---

### `products.php`
**Purpose:** Dynamic product catalogue from `products` table.

- `SELECT * FROM products ORDER BY id ASC` — no prepared statement needed (no user input)
- Expiry check: `strtotime($p['expiry_date']) < time()` → shows "Expired" badge
- Price displayed as `Rs. <?php echo number_format($p['price'], 2); ?>`
- Image fallback: checks `images/p{id}.jpeg`, defaults to `images/p1.jpeg`
- **Dependency:** `database.php`

---

### `viewpro.php`
**Purpose:** Individual product detail page.

- Input: `?id=<int>` from URL
- Query: `SELECT * FROM products WHERE id = ?` (prepared)
- Two-column layout: image left, details right
- Responsive: stacks vertically at `max-width:640px`
- **Dependency:** `database.php`

---

### `view_order.php`
**Purpose:** Order tracking by customer email.

- `GET`: shows empty search form
- `POST`: executes `SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC` (prepared)
- Displays order table with product name, quantity, total, date, order ID
- **Dependency:** `database.php`

---

### `contact.html`
**Purpose:** Contact form.

- `action="mailto:..."` with `method="post"` and `enctype="text/plain"`
- Opens user's mail client on submit — no server-side email processing
- No PHP dependency

---

### `thankyou.php`
**Purpose:** Order confirmation page shown after successful order.

- Static page with green checkmark SVG
- Buttons: "Continue Shopping" → `products.php`, "Track My Order" → `view_order.php`
- No database queries; no PHP dependencies beyond a `<html>` wrapper

---

## Authentication

### `admin_login.html`
**Purpose:** Admin login form UI.

- Dark-themed centered card
- Inline `<script>` reads `?error=1` from URL; displays "Invalid username or password." error div
- POSTs to `admin_login.php`

---

### `admin_login.php`
**Purpose:** Processes login POST; sets or rejects session.

- `SELECT * FROM admins WHERE username = ?` (prepared)
- Compares password directly (plain text — academic limitation)
- Success: `$_SESSION['admin_logged_in'] = true`, `$_SESSION['username'] = $row['username']`, redirect to `admin.php`
- Failure: redirect to `admin_login.html?error=1`
- **Dependency:** `database.php`

---

### `logout.php`
**Purpose:** Destroys admin session.

```php
session_unset();
session_destroy();
header("Location: admin_login.html");
exit();
```

---

## Admin Dashboard

### `admin.php`
**Purpose:** Admin home — 5-card navigation dashboard.

- Session guard at top: redirect if not logged in
- Dark theme (`background: #0f172a`)
- 5 cards: View Store, Products, Orders, Sales Chart, Customers
- CSS: `.menu-grid a:last-child:nth-child(odd) { grid-column: 1 / -1; }` — 5th card spans full width when odd count
- Displays logged-in username from `$_SESSION['username']`

---

## Admin — Product CRUD

### `admin/view_products.php`
**Purpose:** List all products with edit/delete links.

- Session guard
- Own inline `new mysqli(...)` connection
- `SELECT * FROM products`
- Price: `Rs. <?php echo htmlspecialchars($row['price']); ?>`
- Action links: `update_products.php?id=X`, `delete_products.php?id=X`

---

### `admin/add_products.php`
**Purpose:** Add new product.

- Session guard
- `include('../database.php')`
- `INSERT INTO products (name, price, expiry_date) VALUES (?, ?, ?)`
- bind_param: `"sds"` — `d` for DECIMAL price (critical: `s` would silently truncate decimal values)

---

### `admin/update_products.php`
**Purpose:** Edit existing product.

- Session guard; own inline connection
- `GET ?id`: `SELECT * FROM products WHERE id = ?` → pre-fill form
- `POST`: `UPDATE products SET name=?, price=?, expiry_date=? WHERE id=?` — bind_param `"sssi"`

---

### `admin/delete_products.php`
**Purpose:** Delete product by ID.

- Session guard; own inline connection
- `$id = (int)$_GET['id']` — integer cast before use
- `DELETE FROM products WHERE id = ?` (prepared)
- Shows success/failure card with back link

---

## Admin — Order Flow (Public)

### `admin/order.php`
**Purpose:** Customer-facing multi-product order form.

- **No session guard** — public endpoint
- `include('../database.php')`
- `SELECT * FROM products ORDER BY id ASC` → renders checkboxes
- POSTs to `order_submit.php`

---

### `admin/order_submit.php`
**Purpose:** Processes order form; inserts orders into DB.

- **No session guard** — public endpoint
- Own inline `new mysqli(...)` connection
- Loops `$_POST['products']` (selected product IDs):
  - `SELECT price, expiry_date FROM products WHERE id = ?`
  - Checks `strtotime($expiry) < time()` — skips expired products
  - Computes `$total = $price * $qty`
  - `INSERT INTO orders (product_id, product_name, quantity, total_price, customer_name, email, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)`
  - bind_param: `"isidssss"` (i=int, s=string, i=int, d=decimal, s×4)
- Any successful insert: `header("Location: ../thankyou.php"); exit();`
- All fail: shows `❌ Order Could Not Be Placed` with reason list

---

## Admin — Reporting

### `admin/view_orders.php`
**Purpose:** Full order list with statistics and live search.

- Session guard; own inline connection
- `SELECT id, order_date, total_price, quantity, customer_name, email, phone, address, product_name FROM orders ORDER BY order_date DESC`
- PHP computes: `$total_orders`, `$total_revenue`, `$unique_customers`, `$total_qty`
- 4 stat cards rendered before the table
- JS `filterTable()`: hides rows where `row.textContent.toLowerCase()` doesn't include the search term
- Emails rendered as `<a href="mailto:...">` links

---

### `admin/view_customer_orders.php`
**Purpose:** Customer order report via `customer_orders` SQL VIEW.

- Session guard; `include('../database.php')`
- `SELECT * FROM customer_orders ORDER BY order_date DESC`
- Columns from view: `order_id`, `name`, `email`, `order_date`, `total_amount`
- Stats: `$unique_customers`, `$unique_orders`, `$total_revenue`, avg order value
- Live search + stat cards (same pattern as `view_orders.php`)

---

### `admin/chat_fetch.php`
**Purpose:** Sales analytics bar chart.

- Session guard; own inline connection
- `SELECT product_name, SUM(total_price) AS total_sales FROM orders GROUP BY product_name`
- PHP encodes results as JSON arrays: `$labels` (product names), `$data` (totals)
- Chart.js `salesBarChart` rendered on `<canvas id="salesBarChart">`
- Y-axis formatter: `'Rs.' + val`; tooltip: `'Rs.' + parseFloat(item.raw).toFixed(2)`
