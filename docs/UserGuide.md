# User Guide

---

## Customer Guide

### Browsing the Store

1. Open `http://localhost/DBMS-PROJECT/` — you land on the **Home** page
2. The page shows featured product cards with names and an **Order Now** button
3. Click **Products** in the navigation bar to see the full catalogue

On the Products page (`products.php`):
- Products are displayed in a responsive grid (4 columns on large screens, fewer on mobile)
- Each card shows: product name, price (Rs.), expiry date
- Products past their expiry date show an **Expired** badge — these cannot be ordered
- Click **View Details** to open the individual product page

---

### Viewing a Product

On the product detail page (`viewpro.php`):
- Left column: product image
- Right column: name, price (Rs.), expiry date
- Click **Place Order** to go to the order form
- Click **← Back** to return to the catalogue

---

### Placing an Order

1. Go to **Order Now** (from home page) or click the order link from the Products page
2. The order form shows all available (non-expired) products as checkboxes
3. **Select** one or more products you want to order
4. Enter the **quantity** for each selected product
5. Fill in your details:
   - Full Name
   - Email Address (used for order tracking)
   - Phone Number
   - Delivery Address
6. Click **Place Order**

What happens on submission:
- The server verifies each product is not expired
- Each valid product-quantity combination is saved as a separate row in the `orders` table
- Total price is calculated as `price × quantity`
- You are redirected to the **Thank You** page on success

If all selected products are expired, an error message is shown.

---

### Tracking Your Order

1. Click **Track Order** in the navigation bar
2. Enter the **email address** you used when placing the order
3. Click **Track**
4. Your orders are listed in reverse chronological order, showing: product name, quantity, total, date, and order ID

---

### Contacting the Store

1. Click **Contact** in the navigation bar
2. Fill in: Name, Email, Subject, Message
3. Click **Send Message**
4. Your mail client opens with a pre-filled email — send it from there

---

## Admin Guide

### Logging In

1. Go to `http://localhost/DBMS-PROJECT/admin_login.html`
2. Enter credentials: username `admin`, password `admin123`
3. You are redirected to the **Admin Dashboard**

If the credentials are wrong, the login page reloads with an error message.

---

### Admin Dashboard

The dashboard has 5 cards:

| Card | Link |
|---|---|
| View Store | Opens the customer-facing home page |
| Products | Manage the product catalogue |
| Orders | View all placed orders |
| Sales Chart | Bar chart of revenue per product |
| Customers | Customer order report via SQL view |

---

### Managing Products

From **Products** → `admin/view_products.php`:
- All products are listed with ID, name, price, expiry date, and action buttons
- Click **Update** to edit a product
- Click **Delete** to remove a product (with confirmation page)
- Click **Add New Product** to open the add form

**Adding a product:**
- Enter Name, Price (Rs.), and Expiry Date
- Click **Add Product**
- The product is INSERTed via a prepared statement and appears in the catalogue immediately

**Updating a product:**
- The form pre-fills with current values
- Change any field and click **Update**
- Prices are stored as `DECIMAL(10,2)` — enter numeric values (e.g., `45.99`)

**Deleting a product:**
- After clicking Delete, a confirmation page shows the result
- Existing orders referencing the product retain `product_name` because it is stored denormalized

---

### Viewing Orders

From **Orders** → `admin/view_orders.php`:
- **4 stat cards** at the top: Total Orders, Total Revenue, Unique Customers, Units Sold
- Full table below: order ID, product, quantity, total, customer, email, phone, address, date
- **Live search bar**: type any text to instantly filter rows (searches all visible columns)
- Customer emails are clickable `mailto:` links

---

### Sales Chart

From **Sales Chart** → `admin/chat_fetch.php`:
- Executes: `SELECT product_name, SUM(total_price) AS total_sales FROM orders GROUP BY product_name`
- Results are rendered as a **Chart.js bar chart**
- X-axis: product names
- Y-axis: total sales in Rs.
- Hover over bars to see exact values

---

### Customer Orders View

From **Customers** → `admin/view_customer_orders.php`:
- Queries the `customer_orders` SQL VIEW instead of the `orders` table directly
- Columns: Order ID, Name, Email, Order Date, Total Amount
- **4 stat cards**: Unique Customers, Total Orders, Total Revenue, Avg. Order Value
- **Live search**: filter by name or email in real time

---

### Logging Out

Click **Logout** in the admin navigation bar. Your session is destroyed and you are redirected to the login page.
