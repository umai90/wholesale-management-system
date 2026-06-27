# API Overview

WHOLESALER uses **server-side rendering** — each PHP file is both a route handler and a view renderer. This document lists every PHP endpoint, its HTTP method, inputs, and outputs.

> "Public" = no authentication required. "Admin" = requires `$_SESSION['admin_logged_in'] === true`.

---

## Customer-Facing Endpoints

### `products.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Public |
| Input | None |
| Query | `SELECT * FROM products ORDER BY id ASC` |
| Output | HTML — responsive product grid |

---

### `viewpro.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Public |
| Input | `?id=<int>` — product ID |
| Query | `SELECT * FROM products WHERE id = ?` (prepared) |
| Output | HTML — product detail page; 404 redirect if not found |

---

### `view_order.php`
| Attribute | Value |
|---|---|
| Method | `GET` (form display) / `POST` (search) |
| Auth | Public |
| Input (POST) | `email` — customer email address |
| Query | `SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC` (prepared) |
| Output | HTML — order tracking results table |

---

### `admin/order.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | **Public** (customer-facing order form) |
| Input | None |
| Query | `SELECT * FROM products ORDER BY id ASC` (to populate checkboxes) |
| Output | HTML — multi-product order form |

---

### `admin/order_submit.php`
| Attribute | Value |
|---|---|
| Method | `POST` |
| Auth | **Public** (customer-facing submission) |
| Input (POST) | `products[]` (array of product IDs), `qty_<id>` per product, `customer_name`, `email`, `phone`, `address` |
| Query per product | `SELECT price, expiry_date FROM products WHERE id = ?` then `INSERT INTO orders (...)` |
| bind_param | `"isidssss"` (int, str, int, decimal, str×4) |
| Output | Redirect to `/thankyou.php` on success; HTML error page on failure |

---

### `contact.html`
| Attribute | Value |
|---|---|
| Method | `POST` |
| Auth | Public |
| Action | `mailto:` (opens mail client — no server processing) |
| Output | User's email client opens with pre-filled message |

---

## Admin Endpoints

### `admin_login.php`
| Attribute | Value |
|---|---|
| Method | `POST` |
| Auth | Public |
| Input (POST) | `username`, `password` |
| Query | `SELECT * FROM admins WHERE username = ?` (prepared) |
| Output | Redirect to `admin.php` on success; redirect to `admin_login.html?error=1` on failure |

---

### `admin.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Output | HTML — dashboard with 5 navigation cards |

---

### `admin/view_products.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Query | `SELECT * FROM products` |
| Output | HTML — product list table with Update/Delete links |

---

### `admin/add_products.php`
| Attribute | Value |
|---|---|
| Method | `GET` (form) / `POST` (submit) |
| Auth | Admin |
| Input (POST) | `name`, `price`, `expiry_date` |
| Query | `INSERT INTO products (name, price, expiry_date) VALUES (?, ?, ?)` |
| bind_param | `"sds"` (str, decimal, str) |
| Output | Success/error card with back link |

---

### `admin/update_products.php`
| Attribute | Value |
|---|---|
| Method | `GET` (pre-fill form) / `POST` (submit) |
| Auth | Admin |
| Input (GET) | `?id=<int>` |
| Input (POST) | `name`, `price`, `expiry_date`, `id` |
| Query GET | `SELECT * FROM products WHERE id = ?` |
| Query POST | `UPDATE products SET name=?, price=?, expiry_date=? WHERE id=?` |
| bind_param POST | `"sssi"` |
| Output | Success/error card |

---

### `admin/delete_products.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input (GET) | `?id=<int>` |
| Sanitization | `(int)$_GET['id']` before use |
| Query | `DELETE FROM products WHERE id = ?` (prepared) |
| Output | Success/error card with back link |

---

### `admin/view_orders.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Query | `SELECT id, order_date, total_price, quantity, customer_name, email, phone, address, product_name FROM orders ORDER BY order_date DESC` |
| Output | HTML — stat cards + searchable order table |

---

### `admin/view_customer_orders.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Query | `SELECT * FROM customer_orders ORDER BY order_date DESC` (via SQL VIEW) |
| Output | HTML — stat cards + searchable customer table |

---

### `admin/chat_fetch.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Query | `SELECT product_name, SUM(total_price) AS total_sales FROM orders GROUP BY product_name` |
| Output | HTML — Chart.js bar chart |

---

### `logout.php`
| Attribute | Value |
|---|---|
| Method | `GET` |
| Auth | Admin |
| Input | None |
| Action | `session_unset()` + `session_destroy()` |
| Output | Redirect to `admin_login.html` |
