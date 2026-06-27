# Data Flow Diagram — Level 0 (Context Diagram)

Level 0 shows the system as a single process (black box) and all external entities that interact with it.

```mermaid
graph LR
    Customer(["👤 Customer"])
    Admin(["🔐 Admin"])
    EmailClient(["📧 Email Client"])

    subgraph System["WHOLESALER System"]
        Process[["WHOLESALER\nWholesale Management\nSystem"]]
    end

    Customer -->|"Browse request\nOrder form data\nTracking email"| Process
    Process -->|"Product catalogue\nOrder confirmation\nOrder history"| Customer

    Admin -->|"Login credentials\nProduct data (CRUD)\nOrder queries"| Process
    Process -->|"Admin dashboard\nProduct tables\nOrder reports\nSales chart"| Admin

    Customer -->|"Contact form submission"| EmailClient
    EmailClient -->|"Email delivered to store"| Admin
```

---

## External Entities

| Entity | Interacts With System | Role |
|---|---|---|
| **Customer** | Sends: browse requests, order form data, tracking email; Receives: product pages, confirmation, order history | Anonymous user — no login required |
| **Admin** | Sends: login credentials, product CRUD, queries; Receives: dashboard, product list, orders, chart | Authenticated privileged user |
| **Email Client** | Receives form data via `mailto:` when customer submits contact form | Third-party — user's own email application |

---

## System Boundary

Everything inside the "WHOLESALER System" box:
- Web server (Apache)
- PHP application logic
- MySQL database
- Session store

Everything outside:
- The user's web browser (renders what the system returns)
- The user's email client (contact form only)
- The internet / network layer

---

## Data Flows Summary

| Flow | Direction | Description |
|---|---|---|
| Browse request | Customer → System | `GET /products.php`, `GET /viewpro.php?id=X` |
| Product catalogue | System → Customer | HTML with product list + details |
| Order submission | Customer → System | `POST /admin/order_submit.php` with product IDs and customer info |
| Order confirmation | System → Customer | Redirect to `thankyou.php` |
| Track request | Customer → System | `POST /view_order.php` with email |
| Order history | System → Customer | HTML table of matching orders |
| Admin login | Admin → System | `POST /admin_login.php` with credentials |
| Session grant | System → Admin | Session cookie + redirect to dashboard |
| Product data | Admin → System | Name, price, expiry for INSERT/UPDATE |
| Product list | System → Admin | HTML table of all products |
| Order data | System → Admin | All orders with stats |
| Sales data | System → Admin | Chart.js visualization of SUM/GROUP BY |
