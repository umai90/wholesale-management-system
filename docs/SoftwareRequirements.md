# Software Requirements Specification

**Project:** WHOLESALER — Wholesale Management System  
**Version:** 1.0  
**Type:** University DBMS Course Project

---

## 1. Introduction

### 1.1 Purpose
WHOLESALER is a web-based application for managing a wholesale business. It provides a customer-facing storefront for browsing and ordering products, and an admin panel for managing inventory, viewing orders, and analyzing sales. This document defines the functional and non-functional requirements for the system.

### 1.2 Scope
The system covers:
- Product catalogue display and management
- Multi-product order placement and confirmation
- Order tracking by customer email
- Admin authentication and session management
- Sales analytics via aggregate SQL queries and Chart.js visualization
- Customer order reporting via an SQL VIEW

Out of scope: payment gateway integration, shipping tracking, email notifications, user registration, and inventory reservation.

### 1.3 Definitions

| Term | Definition |
|---|---|
| Admin | A privileged user who manages products and views orders |
| Customer | An anonymous user who browses and places orders |
| Order | One or more product-quantity pairs submitted by a customer |
| SKU | A product record in the `products` table |
| SQL VIEW | `customer_orders` — a stored query that presents order data in customer-centric format |

---

## 2. Functional Requirements

### 2.1 Customer Features

| ID | Requirement |
|---|---|
| FR-01 | The system shall display all active products in a responsive grid on `products.php` |
| FR-02 | Each product card shall show: product name, price (Rs.), expiry date |
| FR-03 | Products past their expiry date shall display an "Expired" badge |
| FR-04 | A customer shall be able to view individual product details on `viewpro.php` |
| FR-05 | A customer shall be able to select multiple products and quantities on the order form |
| FR-06 | The system shall prevent ordering of expired products at submission time |
| FR-07 | On successful order, the system shall redirect the customer to a confirmation page |
| FR-08 | A customer shall be able to retrieve their order history by entering their email address |
| FR-09 | Orders retrieved in FR-08 shall be sorted by order date, most recent first |
| FR-10 | A customer shall be able to submit a contact message via the contact page |

### 2.2 Admin Features

| ID | Requirement |
|---|---|
| FR-11 | An admin shall log in with a username and password |
| FR-12 | The system shall reject login attempts with incorrect credentials |
| FR-13 | All admin pages shall redirect unauthenticated users to the login page |
| FR-14 | An admin shall be able to view all products in a table |
| FR-15 | An admin shall be able to add a new product with name, price, and expiry date |
| FR-16 | An admin shall be able to update any field of an existing product |
| FR-17 | An admin shall be able to delete a product by ID |
| FR-18 | An admin shall be able to view all orders with customer details |
| FR-19 | The orders list shall display summary statistics: total orders, total revenue, unique customers, units sold |
| FR-20 | An admin shall be able to search/filter orders by typing in a search box |
| FR-21 | An admin shall be able to view a sales analytics chart showing revenue per product |
| FR-22 | An admin shall be able to view customer order data through the `customer_orders` SQL VIEW |
| FR-23 | An admin shall be able to place orders on behalf of customers |
| FR-24 | An admin shall be able to log out, destroying their session |

### 2.3 Database Requirements

| ID | Requirement |
|---|---|
| FR-25 | The system shall store all product data in the `products` table |
| FR-26 | The system shall store all order data in the `orders` table |
| FR-27 | All monetary values shall be stored as `DECIMAL(10,2)` |
| FR-28 | Order dates shall be recorded automatically via `DEFAULT CURRENT_TIMESTAMP` |
| FR-29 | A SQL VIEW (`customer_orders`) shall expose a simplified projection of the orders table |
| FR-30 | Sales analytics shall use a `SUM() GROUP BY` aggregate query |

---

## 3. Non-Functional Requirements

### 3.1 Security

| ID | Requirement |
|---|---|
| NFR-01 | All database queries must use prepared statements to prevent SQL injection |
| NFR-02 | All PHP output rendered into HTML must be escaped with `htmlspecialchars()` |
| NFR-03 | Admin session must be validated on every protected page load |
| NFR-04 | Session must be fully destroyed on logout |

### 3.2 Performance

| ID | Requirement |
|---|---|
| NFR-05 | Product catalogue page shall load within 2 seconds on a local XAMPP install |
| NFR-06 | Sales chart shall render within 1 second after page load |

### 3.3 Usability

| ID | Requirement |
|---|---|
| NFR-07 | The storefront shall be responsive — usable on screens from 320px to 1920px wide |
| NFR-08 | The admin panel shall display stat cards before the data table for at-a-glance overview |
| NFR-09 | Live search filtering shall update results without page reload |

### 3.4 Compatibility

| ID | Requirement |
|---|---|
| NFR-10 | The application shall run on PHP 8.x with the `mysqli` extension enabled |
| NFR-11 | The database shall be MySQL 8.x with InnoDB engine |
| NFR-12 | The application shall run correctly on XAMPP for Windows |
| NFR-13 | The frontend shall render correctly in Chrome, Firefox, and Edge |

### 3.5 Maintainability

| ID | Requirement |
|---|---|
| NFR-14 | The shared database connection shall be defined in a single file (`database.php`) |
| NFR-15 | All currency values shall be displayed with the "Rs." prefix |
| NFR-16 | The Tailwind CSS compiled output shall be committed so no build step is required to run the project |

---

## 4. Constraints

- **Platform:** Windows + XAMPP (Apache, PHP, MySQL bundled)
- **No external dependencies at runtime** — Chart.js is loaded from CDN; Tailwind CSS is pre-compiled
- **No framework** — plain PHP, no Laravel/Symfony/CodeIgniter
- **Academic scope** — no payment processing, email server, or user registration
