<div align="center">

# WHOLESALER

**Wholesale Management System**

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v3-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Chart.js](https://img.shields.io/badge/Chart.js-v4-FF6384?style=flat-square&logo=chart.js&logoColor=white)](https://www.chartjs.org)
[![License: MIT](https://img.shields.io/badge/License-MIT-22c55e?style=flat-square)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Complete-22c55e?style=flat-square)](#)

A full-stack web-based **Wholesale Management System** built as a university Database Management Systems (DBMS) project. Demonstrates relational database design, CRUD operations, prepared statements, SQL views, aggregate functions, and session-based access control — all through a working PHP/MySQL application.

[Database Design](docs/DatabaseDesign.md) &nbsp;·&nbsp; [Architecture](docs/Architecture.md) &nbsp;·&nbsp; [Installation Guide](docs/Installation.md) &nbsp;·&nbsp; [Diagrams](diagrams/)

</div>

---

## Overview

WHOLESALER is a dual-sided system:

- **Customer side** — browse the product catalogue, view product details, place multi-product orders, track orders by email
- **Admin panel** — secure login, full product CRUD, order management with stats, sales analytics chart, customer reporting via SQL view

---

## Features

| Customer Side | Admin Panel |
|---|---|
| Responsive product catalogue | Session-based admin authentication |
| Individual product detail pages | Add / Edit / Delete products |
| Multi-product order form | Expiry date enforcement at order time |
| Order tracking by email | Order list with stat cards and live search |
| Contact form | Sales analytics bar chart (Chart.js) |
| — | Customer orders via SQL VIEW |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, Tailwind CSS v3, Vanilla JavaScript |
| Backend | PHP 8.x — `mysqli`, sessions, prepared statements |
| Database | MySQL 8.x |
| Visualization | Chart.js |
| CSS Pipeline | Node.js / `npx tailwindcss` → `src/output.css` committed |
| Local Server | XAMPP (Apache + MySQL) |

---

## Database Concepts Demonstrated

| Concept | Where Used |
|---|---|
| DDL — `CREATE TABLE`, `CREATE VIEW` | `database.sql` |
| DML — `INSERT`, `SELECT`, `UPDATE`, `DELETE` | All CRUD files |
| Prepared statements + `bind_param()` | Every query in the application |
| SQL VIEW (`customer_orders`) | `admin/view_customer_orders.php` |
| Aggregate functions — `SUM()`, `GROUP BY` | `admin/chat_fetch.php` (sales chart) |
| Constraints — `NOT NULL`, `UNIQUE`, `AUTO_INCREMENT` | Table definitions |
| `DECIMAL(10,2)` for currency | `products.price`, `orders.total_price` |
| `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | `orders.order_date` |
| Session-based access control | All `admin/` routes except order form |

---

## Entity-Relationship Diagram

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
```

> `product_name` is stored denormalized in `orders` so historical order data survives product edits or deletions.

---

## Project Structure

```
WHOLESALER/
├── home.html                       Landing page (static, Tailwind CSS)
├── products.php                    Product catalogue — SELECT FROM products
├── viewpro.php                     Product detail — SELECT WHERE id = ?
├── view_order.php                  Order tracking — SELECT WHERE email = ?
├── contact.html                    Contact form (mailto)
├── thankyou.php                    Order confirmation page
├── index.php                       Redirect to home.html
├── admin_login.html                Admin login UI
├── admin_login.php                 Login handler (SELECT admin, set session)
├── admin.php                       Admin dashboard (session guard)
├── logout.php                      session_destroy() + redirect
├── database.php                    Shared mysqli connection
├── database.sql                    Full DB setup — import this in phpMyAdmin
├── src/
│   ├── input.css                   Tailwind source + custom CSS classes
│   └── output.css                  Compiled CSS (committed — no build needed to run)
├── images/                         Product images (p1.jpeg – p12.jpeg + hero)
├── docs/                           Technical documentation
├── diagrams/                       Mermaid architecture diagrams
└── admin/
    ├── view_products.php           List products (READ)
    ├── add_products.php            Add product (CREATE)
    ├── update_products.php         Edit product (UPDATE)
    ├── delete_products.php         Delete product (DELETE)
    ├── order.php                   Customer order form (public — no auth)
    ├── order_submit.php            Order processing + INSERT (public)
    ├── view_orders.php             All orders — stat cards + live search
    ├── view_customer_orders.php    Customer report via customer_orders VIEW
    └── chat_fetch.php              SUM + GROUP BY → Chart.js bar chart
```

---

## Quick Start

**Prerequisite:** [XAMPP](https://www.apachefriends.org/) with Apache and MySQL

**1. Clone the repository**
```bash
git clone https://github.com/umai90/wholesale-management-system.git
```

**2. Copy to XAMPP web root**
```
C:\xampp\htdocs\wholesale-management-system\
```

**3. Import the database**
- Start XAMPP → enable **Apache** and **MySQL**
- Open `http://localhost/phpmyadmin`
- Select **Import** → choose `database.sql` → click **Go**

This creates the `project` database with all three tables, the `customer_orders` view, one admin account, and 12 sample products.

**4. Open the application**
```
http://localhost/DBMS-PROJECT/
```

> See [docs/Installation.md](docs/Installation.md) for troubleshooting and configuration options.

---

## Default Credentials

| Role | Username | Password | Login URL |
|---|---|---|---|
| Admin | `admin` | `admin123` | `/admin_login.html` |

> **Note:** The password is stored in plain text for academic simplicity. Hash it with `password_hash()` before any real deployment.

---

## Key SQL Queries

```sql
-- Product catalogue
SELECT * FROM products ORDER BY id ASC;

-- Single product detail (prepared)
SELECT * FROM products WHERE id = ?;

-- Customer order tracking (prepared)
SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC;

-- Insert new order — 8 bound parameters (prepared)
INSERT INTO orders (product_id, product_name, quantity, total_price,
                    customer_name, email, phone, address)
VALUES (?, ?, ?, ?, ?, ?, ?, ?);

-- Sales analytics (aggregate)
SELECT product_name, SUM(total_price) AS total_sales
FROM orders GROUP BY product_name;

-- Customer orders via VIEW
SELECT * FROM customer_orders ORDER BY order_date DESC;
```

---

## CRUD Map

| Operation | File | SQL |
|---|---|---|
| Create product | `admin/add_products.php` | `INSERT INTO products` |
| Read all products | `admin/view_products.php` | `SELECT * FROM products` |
| Update product | `admin/update_products.php` | `UPDATE products SET ... WHERE id=?` |
| Delete product | `admin/delete_products.php` | `DELETE FROM products WHERE id=?` |
| Create order | `admin/order_submit.php` | `INSERT INTO orders` |
| Read all orders | `admin/view_orders.php` | `SELECT ... FROM orders` |
| Read via SQL VIEW | `admin/view_customer_orders.php` | `SELECT * FROM customer_orders` |

---

## Documentation

| Document | Description |
|---|---|
| [Architecture](docs/Architecture.md) | System layers, component interaction, request flow |
| [Database Design](docs/DatabaseDesign.md) | Schema, normalization, VIEW definition, sample queries |
| [Installation](docs/Installation.md) | Complete XAMPP setup with troubleshooting |
| [User Guide](docs/UserGuide.md) | Customer and admin usage walkthroughs |
| [Software Requirements](docs/SoftwareRequirements.md) | Functional and non-functional requirements |
| [API Overview](docs/APIOverview.md) | All PHP endpoints — method, input, output |
| [Module Documentation](docs/ModuleDocumentation.md) | Per-file breakdown of every PHP module |
| [Future Roadmap](docs/FutureRoadmap.md) | Planned enhancements and known gaps |
| [Code Review](docs/CodeReview.md) | Quality assessment, security notes, suggestions |

| Diagram | Description |
|---|---|
| [ER Diagram](diagrams/ERDiagram.md) | Entity-Relationship model |
| [System Architecture](diagrams/SystemArchitecture.md) | Component layers |
| [Use Case Diagram](diagrams/UseCaseDiagram.md) | Actor interactions |
| [Sequence Diagram](diagrams/SequenceDiagram.md) | Order placement message flow |
| [Activity Diagram](diagrams/ActivityDiagram.md) | Order process activity flow |
| [DFD Level 0](diagrams/DFD-Level0.md) | Context (system boundary) diagram |
| [DFD Level 1](diagrams/DFD-Level1.md) | Decomposed data-flow diagram |
| [Flowchart](diagrams/FlowChart.md) | Admin authentication flowchart |

---

## License

MIT — see [LICENSE](LICENSE) for details.

---

## Author

**Umair Ali**  
University DBMS Project — 2025
