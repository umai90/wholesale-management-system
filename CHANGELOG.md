# Changelog

All notable changes to WHOLESALER are documented here.  
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [1.0.0] — 2025-12-01

### Added

**Customer Side**
- `home.html` — Static landing page with Tailwind CSS hero and responsive 4-column product grid using native CSS Grid
- `products.php` — Dynamic product catalogue fetched from MySQL, with expiry badge detection
- `viewpro.php` — Individual product detail page with image and price, fetched via prepared statement
- `view_order.php` — Order tracking by customer email (SELECT WHERE email = ?, ordered by date)
- `contact.html` — Contact form with `mailto:` action, `method="post"`, `enctype="text/plain"`
- `thankyou.php` — Order confirmation page with navigation back to shop and order tracking

**Admin Panel**
- `admin_login.html` — Centered dark-theme login card with error display on `?error=1`
- `admin_login.php` — Login handler using prepared statement, sets `$_SESSION['admin_logged_in']`
- `admin.php` — Dashboard with 5 navigation cards (Store, Products, Orders, Sales Chart, Customers)
- `logout.php` — `session_unset()` + `session_destroy()` + redirect to login
- `admin/view_products.php` — Product listing table with Update/Delete action links
- `admin/add_products.php` — INSERT product form with `bind_param("sds")` for price DECIMAL
- `admin/update_products.php` — Pre-filled edit form, UPDATE prepared statement
- `admin/delete_products.php` — Safe DELETE via `(int)$_GET['id']` prepared statement
- `admin/order.php` — Public multi-product order form (no session guard)
- `admin/order_submit.php` — Order processing with expiry check, INSERT per product, `bind_param("isidssss")`
- `admin/view_orders.php` — Full order list with 4 stat cards and JavaScript live search
- `admin/view_customer_orders.php` — Customer report via `customer_orders` SQL VIEW with 4 stat cards
- `admin/chat_fetch.php` — `SUM(total_price) GROUP BY product_name` rendered as Chart.js bar chart

**Infrastructure**
- `database.php` — Shared `mysqli` connection module
- `database.sql` — Full setup: CREATE DATABASE, CREATE TABLE ×3, INSERT sample data, CREATE VIEW
- `src/input.css` — Tailwind CSS v3 source with custom component classes
- `src/output.css` — Compiled Tailwind output (committed; no build step required to run)
- `tailwind.config.js` — Content paths for HTML + PHP files
- `package.json` — Tailwind build/watch scripts

**Documentation**
- `README.md` — Academic project README with schema, setup guide, CRUD map
- `docs/` — Architecture, Database Design, Installation, User Guide, SRS, API Overview, Module Docs, Roadmap, Code Review
- `diagrams/` — Mermaid ER, Architecture, Use Case, Sequence, Activity, DFD L0/L1, Flowchart
- `LICENSE` — MIT License
- `CHANGELOG.md` — This file
- `CONTRIBUTING.md` — Contribution guidelines
- `CODE_OF_CONDUCT.md` — Community standards
- `SECURITY.md` — Security policy and known limitations

### Security
- SQL injection prevention: every database query uses `mysqli::prepare()` + `bind_param()`
- XSS prevention: all PHP output passed through `htmlspecialchars()`
- Session guard on all admin routes (`$_SESSION['admin_logged_in'] !== true` → redirect)
- Session cleanly destroyed on logout
- Expiry validation at order time prevents orders for expired products

### Fixed
- `customer_orders` VIEW — removed duplicate `o.id AS customer_id` column; view now has exactly 5 columns
- `admin/view_customer_orders.php` — updated row access to use `$row['order_id']`
- `admin/add_products.php` — `bind_param` type string corrected from `"sss"` to `"sds"` for DECIMAL price
- `admin/order_submit.php` — bind_param type string corrected to `"isidssss"` (d for total_price DECIMAL)
- `home.html` — product grid fixed from Tailwind grid classes (not in compiled CSS) to native CSS Grid
- `contact.html` — added missing `method="post"` and `enctype="text/plain"` so form data is passed
- Admin dashboard — added Customers card linking to `view_customer_orders.php`
- `admin/order.php` and `admin/order_submit.php` — session guard removed (these are customer-facing pages)

### Removed
- `product-detail.html` — AJAX product lookup page (orphaned, no longer linked)
- `product-detail.php` — JSON API for the above
- Unused admin files with dead code
