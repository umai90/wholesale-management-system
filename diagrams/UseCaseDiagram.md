# Use Case Diagram

Shows what each actor (Customer and Admin) can do in the WHOLESALER system.

```mermaid
graph LR
    Customer(["👤 Customer\n(Anonymous)"])
    Admin(["🔐 Admin\n(Authenticated)"])

    subgraph CustomerUseCases["Customer Use Cases"]
        UC1[Browse Product Catalogue]
        UC2[View Product Details]
        UC3[Place Order]
        UC4[Track Order by Email]
        UC5[Contact Store]
    end

    subgraph AdminUseCases["Admin Use Cases"]
        UC6[Login]
        UC7[View Dashboard]
        UC8[Manage Products]
        UC9[View All Orders]
        UC10[Place Order on Behalf]
        UC11[View Sales Chart]
        UC12[View Customer Orders Report]
        UC13[Logout]
    end

    subgraph ProductCRUD["Product Management"]
        UC8a[Add Product]
        UC8b[Update Product]
        UC8c[Delete Product]
        UC8d[List All Products]
    end

    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Customer --> UC5

    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13

    UC8 --> UC8a
    UC8 --> UC8b
    UC8 --> UC8c
    UC8 --> UC8d
```

---

## Use Case Descriptions

### Customer

| Use Case | Description | File |
|---|---|---|
| Browse Product Catalogue | View all products in a responsive grid with price and expiry info | `products.php` |
| View Product Details | See individual product page with image and details | `viewpro.php` |
| Place Order | Select multiple products + quantities, fill in details, submit | `admin/order.php` + `admin/order_submit.php` |
| Track Order by Email | Enter email to retrieve all associated orders | `view_order.php` |
| Contact Store | Submit a contact message (opens mail client) | `contact.html` |

### Admin

| Use Case | Description | File |
|---|---|---|
| Login | Authenticate with username + password to start a session | `admin_login.html` + `admin_login.php` |
| View Dashboard | See 5-card navigation dashboard | `admin.php` |
| Add Product | INSERT new product with name, price, expiry | `admin/add_products.php` |
| Update Product | Edit existing product via UPDATE WHERE id=? | `admin/update_products.php` |
| Delete Product | Remove product via DELETE WHERE id=? | `admin/delete_products.php` |
| List All Products | SELECT all products table view | `admin/view_products.php` |
| View All Orders | SELECT orders with stat cards and live search | `admin/view_orders.php` |
| Place Order on Behalf | Use the same order form as customers | `admin/order.php` |
| View Sales Chart | See SUM/GROUP BY query as Chart.js bar chart | `admin/chat_fetch.php` |
| View Customer Orders | Query the `customer_orders` SQL VIEW | `admin/view_customer_orders.php` |
| Logout | Destroy session + redirect to login | `logout.php` |

---

## Access Control Matrix

| Feature | Customer | Admin |
|---|---|---|
| Home page | ✅ | ✅ |
| Products catalogue | ✅ | ✅ |
| Place order | ✅ | ✅ |
| Track order | ✅ | ✅ |
| Contact form | ✅ | ✅ |
| Admin dashboard | ❌ | ✅ |
| Product CRUD | ❌ | ✅ |
| View all orders | ❌ | ✅ |
| Sales chart | ❌ | ✅ |
| Customer report | ❌ | ✅ |
