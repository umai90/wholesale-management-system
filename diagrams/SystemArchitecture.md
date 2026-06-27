# System Architecture Diagram

High-level view of the WHOLESALER system components and their interactions.

```mermaid
graph TB
    subgraph Browser["🌐 Client — Web Browser"]
        UI[HTML / CSS / JS]
    end

    subgraph XAMPP["🖥️ XAMPP Server — localhost"]
        Apache[Apache HTTP Server]
        PHP[PHP 8.x Engine]
        SessionStore[PHP Session Store]

        subgraph Static["Static Assets"]
            CSS[src/output.css\nTailwind CSS v3]
            ChartJS[Chart.js\nvia CDN]
            Images[images/\nProduct Photos]
        end
    end

    subgraph MySQL["🗄️ MySQL 8.x Database — project"]
        admins[(admins\ntable)]
        products[(products\ntable)]
        orders[(orders\ntable)]
        view[(customer_orders\nVIEW)]
    end

    Browser -->|HTTP GET/POST| Apache
    Apache -->|Execute PHP| PHP
    PHP -->|mysqli prepared statements| MySQL
    MySQL -->|Result sets| PHP
    PHP -->|Read/Write| SessionStore
    SessionStore -->|Auth state| PHP
    PHP -->|Rendered HTML| Apache
    Apache -->|HTTP Response| Browser
    CSS -->|Linked stylesheet| Browser
    ChartJS -->|Canvas chart| Browser
    Images -->|Product images| Browser

    view -.->|backed by| orders
```

---

## Layer Breakdown

### Client Layer
The web browser makes HTTP requests and renders HTML responses. JavaScript runs client-side for:
- Live search filtering (vanilla JS, no framework)
- Chart.js bar chart rendering
- Login error display (`?error=1` URL check)

### Application Layer (PHP)
Every PHP file is both a controller and a view — it executes queries and renders the HTML response in a single pass. There is no API layer or template engine.

Key PHP modules:
| Module | Role |
|---|---|
| `database.php` | Connection factory |
| `admin_login.php` | Authentication handler |
| `admin/order_submit.php` | Business logic — expiry check + INSERT |
| `admin/chat_fetch.php` | Analytics query + Chart.js data |

### Data Layer (MySQL)
MySQL stores all persistent data. The `customer_orders` VIEW provides a reporting abstraction over the `orders` table.

### Session Layer
PHP's built-in file-based session store (`$_SESSION`) holds admin authentication state between requests. The session is created on login and destroyed on logout.

---

## Request Lifecycle

```
1. Browser: GET /products.php
2. Apache: routes request to PHP engine
3. PHP: include('database.php') → new mysqli connection
4. PHP: prepare("SELECT * FROM products ORDER BY id ASC") → execute
5. MySQL: returns result set
6. PHP: fetch rows → build HTML string
7. Apache: send HTML response with 200 OK
8. Browser: parse HTML → request CSS → request images → render
```
