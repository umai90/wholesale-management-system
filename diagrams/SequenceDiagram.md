# Sequence Diagrams

---

## 1. Admin Login Sequence

```mermaid
sequenceDiagram
    actor Admin
    participant Browser
    participant admin_login.html
    participant admin_login.php
    participant MySQL

    Admin->>Browser: Navigate to /admin_login.html
    Browser->>admin_login.html: GET admin_login.html
    admin_login.html-->>Browser: Render login form

    Admin->>Browser: Enter username + password → Submit
    Browser->>admin_login.php: POST (username, password)

    admin_login.php->>MySQL: prepare("SELECT * FROM admins WHERE username = ?")
    admin_login.php->>MySQL: bind_param("s", username) → execute()
    MySQL-->>admin_login.php: Result row (or empty)

    alt Credentials valid
        admin_login.php->>admin_login.php: password match confirmed
        admin_login.php->>admin_login.php: $_SESSION['admin_logged_in'] = true
        admin_login.php-->>Browser: HTTP 302 → Location: admin.php
        Browser->>Browser: Load admin dashboard
    else Credentials invalid
        admin_login.php-->>Browser: HTTP 302 → Location: admin_login.html?error=1
        Browser->>admin_login.html: GET admin_login.html?error=1
        admin_login.html-->>Browser: Render form + error message
    end
```

---

## 2. Customer Order Placement Sequence

```mermaid
sequenceDiagram
    actor Customer
    participant Browser
    participant order.php
    participant order_submit.php
    participant MySQL
    participant thankyou.php

    Customer->>Browser: Click "Order Now"
    Browser->>order.php: GET admin/order.php
    order.php->>MySQL: SELECT * FROM products ORDER BY id ASC
    MySQL-->>order.php: Product rows
    order.php-->>Browser: Render form with product checkboxes

    Customer->>Browser: Select products + quantities + fill details → Submit
    Browser->>order_submit.php: POST (products[], qty_X, customer info)

    loop For each selected product
        order_submit.php->>MySQL: SELECT price, expiry_date WHERE id = ? (prepared)
        MySQL-->>order_submit.php: Product row

        alt Product NOT expired
            order_submit.php->>MySQL: INSERT INTO orders (8 params, bind isidssss)
            MySQL-->>order_submit.php: Insert success
            order_submit.php->>order_submit.php: anyInserted = true
        else Product expired
            order_submit.php->>order_submit.php: Add to error messages, skip
        end
    end

    alt anyInserted = true
        order_submit.php-->>Browser: HTTP 302 → Location: /thankyou.php
        Browser->>thankyou.php: GET thankyou.php
        thankyou.php-->>Browser: Render confirmation page
    else All products failed
        order_submit.php-->>Browser: Render error HTML with reasons
    end
```

---

## 3. Order Tracking Sequence

```mermaid
sequenceDiagram
    actor Customer
    participant Browser
    participant view_order.php
    participant MySQL

    Customer->>Browser: Navigate to Track Order page
    Browser->>view_order.php: GET view_order.php
    view_order.php-->>Browser: Render empty email input form

    Customer->>Browser: Enter email → Submit
    Browser->>view_order.php: POST (email)
    view_order.php->>MySQL: prepare("SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC")
    view_order.php->>MySQL: bind_param("s", email) → execute()
    MySQL-->>view_order.php: Order rows

    alt Orders found
        view_order.php-->>Browser: Render order table (ID, product, qty, total, date)
    else No orders found
        view_order.php-->>Browser: Render "No orders found" message
    end
```

---

## 4. Sales Chart Sequence

```mermaid
sequenceDiagram
    actor Admin
    participant Browser
    participant chat_fetch.php
    participant MySQL
    participant ChartJS

    Admin->>Browser: Click "Sales Chart" on dashboard
    Browser->>chat_fetch.php: GET admin/chat_fetch.php

    chat_fetch.php->>chat_fetch.php: Session guard check
    chat_fetch.php->>MySQL: SELECT product_name, SUM(total_price) AS total_sales FROM orders GROUP BY product_name
    MySQL-->>chat_fetch.php: Aggregated rows

    chat_fetch.php->>chat_fetch.php: Build $labels[] and $data[] arrays
    chat_fetch.php->>chat_fetch.php: json_encode() both arrays
    chat_fetch.php-->>Browser: Render HTML with embedded JSON + Chart.js canvas

    Browser->>ChartJS: Initialize Bar chart with labels + data
    ChartJS-->>Browser: Render bar chart on canvas
```
