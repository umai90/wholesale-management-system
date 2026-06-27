# System Architecture

## Overview

WHOLESALER follows a classic **three-tier architecture** running entirely on a single XAMPP server:

| Tier | Components |
|---|---|
| Presentation | HTML5, Tailwind CSS v3 (`src/output.css`), Vanilla JavaScript, Chart.js |
| Application | PHP 8.x (server-side rendering via Apache mod_php) |
| Data | MySQL 8.x (via `mysqli` extension) |

The application uses **server-side rendering (SSR)** — PHP generates complete HTML pages on every request. There is no API layer or SPA framework; the browser receives finished HTML.

---

## Component Diagram

```mermaid
graph TB
    subgraph Client["Client — Web Browser"]
        HTML[Rendered HTML / CSS / JS]
    end

    subgraph XAMPP["XAMPP Server (localhost)"]
        Apache[Apache HTTP Server]
        PHP[PHP 8.x Engine]
        Session[PHP Session Store]
        subgraph Assets["Static Assets"]
            CSS[src/output.css — Tailwind CSS]
            JS[Chart.js CDN]
            Images[images/]
        end
    end

    subgraph DB["Database — MySQL 8.x"]
        admins[(admins)]
        products[(products)]
        orders[(orders)]
        view[(customer_orders VIEW)]
    end

    Client -->|HTTP Request| Apache
    Apache -->|Execute| PHP
    PHP <-->|mysqli| DB
    PHP -->|Read/Write| Session
    PHP -->|Generate| HTML
    HTML -->|HTTP Response| Client
    CSS --> Client
    JS --> Client
    Images --> Client
```

---

## Request Flow

### Customer Page Request
```
Browser GET /products.php
  → Apache routes to PHP engine
  → PHP executes: include('database.php') → mysqli connect
  → PHP prepares + executes: SELECT * FROM products ORDER BY id ASC
  → PHP renders HTML with product data
  → Apache sends HTML response
  → Browser renders page
```

### Admin Login
```
Browser POST /admin_login.php (username, password)
  → PHP: prepare "SELECT * FROM admins WHERE username = ?"
  → PHP: fetch row, compare password
  → If match: $_SESSION['admin_logged_in'] = true; redirect to admin.php
  → If no match: redirect to admin_login.html?error=1
```

### Order Submission
```
Browser POST /admin/order_submit.php (product IDs, qty, customer data)
  → PHP loops selected products:
      → SELECT product (price + expiry_date) WHERE id = ?
      → Check expiry: if expired, skip this product
      → INSERT INTO orders (8 params) via bind_param("isidssss")
  → If any order inserted: redirect to /thankyou.php
  → If all failed: show error list
```

---

## File Layout by Role

```
Root PHP Pages       — home.html, products.php, viewpro.php,
                       view_order.php, contact.html, thankyou.php
Auth Pages           — admin_login.html, admin_login.php, logout.php
Admin Dashboard      — admin.php
Admin CRUD           — admin/view_products.php, add_products.php,
                       update_products.php, delete_products.php
Order Flow           — admin/order.php, admin/order_submit.php
Reporting            — admin/view_orders.php, admin/view_customer_orders.php
Analytics            — admin/chat_fetch.php (Chart.js)
Shared               — database.php
Schema               — database.sql
```

---

## Session State Machine

```
[No session]
    │
    ▼  POST admin_login.php (valid credentials)
[admin_logged_in = true]
    │
    ▼  Access any admin/ page
[Dashboard / CRUD / Reports]
    │
    ▼  GET logout.php
[No session]
```

Any admin page that finds `$_SESSION['admin_logged_in'] !== true` immediately redirects to `admin_login.html`.

---

## Technology Decisions

| Decision | Rationale |
|---|---|
| `mysqli` over PDO | Simpler API for an academic project; `bind_param()` maps cleanly to DBMS bind-parameter concepts |
| Tailwind CSS | Utility-first CSS avoids writing a separate stylesheet for every component; compiled output.css committed so no Node.js build step is needed to run the project |
| Server-side rendering | Appropriate for a DBMS course project; keeps all SQL in PHP where it can be read clearly |
| Chart.js via CDN | Minimal dependency; produces a professional-looking sales chart with no backend changes |
| Denormalized `product_name` in orders | Preserves order history if a product is later renamed or deleted |
