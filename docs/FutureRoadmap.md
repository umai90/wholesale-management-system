# Future Roadmap

This document outlines planned enhancements and improvements for WHOLESALER beyond the initial academic release (v1.0).

---

## Security Hardening (High Priority)

These items are required before any production or public deployment:

| Enhancement | Details |
|---|---|
| **Password hashing** | Replace plain-text `admin123` with `password_hash(PASSWORD_BCRYPT, ...)` on save and `password_verify()` on login |
| **CSRF protection** | Generate a per-session token on form load; validate it on POST submission |
| **HTTPS enforcement** | Configure Apache SSL or deploy behind an HTTPS reverse proxy |
| **Login rate limiting** | Track failed attempts in `$_SESSION`; lock out after 5 failures for 15 minutes |
| **Centralized DB config** | Move all connection credentials into a single `config.php` with `define()` constants |

---

## Version 1.1 — Quality of Life

- **Flash messages** — Replace redirect-based error/success signals (e.g., `?error=1`) with session-based flash messages that survive a redirect and display once
- **Product images upload** — Allow admins to upload product images through the UI instead of manually copying files to `/images/`
- **Pagination** — Add LIMIT/OFFSET pagination to order and product lists for large datasets
- **Print / export orders** — Add a "Download CSV" button on `view_orders.php` using `fputcsv()`
- **Admin profile** — Allow admin to change their password from the dashboard

---

## Version 1.2 — Customer Experience

- **Quantity validation** — Client-side and server-side maximum quantity per product
- **Order confirmation email** — Integrate PHP `mail()` or a service like Mailgun to send a confirmation email when an order is placed
- **Product search** — Live search/filter on the products catalogue page
- **Category filtering** — Add a `category` column to `products` and filter buttons on the frontend
- **Product stock tracking** — Add a `stock` column; decrement on order; hide out-of-stock products

---

## Version 2.0 — Architecture Upgrade

- **Password hashing migration** — Script to hash all existing plain-text passwords on upgrade
- **User registration** — Registered customers with order history in their account
- **RESTful JSON API** — Separate PHP API endpoints returning JSON, consumed by a frontend JavaScript framework (Vue.js or React)
- **Database migrations** — Version-controlled schema changes via migration files instead of a monolithic `database.sql`
- **Multi-admin support** — `admins` table roles: `superadmin`, `manager`, `viewer`
- **Inventory management** — Full stock tracking with reorder alerts
- **Dashboard analytics** — Revenue trends (weekly/monthly), best-selling products, customer retention metrics

---

## Technical Debt

| Item | Current State | Ideal State |
|---|---|---|
| Inline DB connections | 5 admin files have their own `new mysqli(...)` | All files use `include('../database.php')` |
| Mixed session guard styles | Slight inconsistency in guard messages | Unified `require_once` auth guard function |
| No unit tests | No automated tests | PHPUnit tests for order logic and DB queries |
| No input validation on order form | Relies on HTML `required` attributes | Server-side validation with meaningful error messages per field |
| Static admin credentials | Hardcoded in `database.sql` | Environment-variable-based or interactive first-run setup |
