# Installation Guide

## Prerequisites

| Software | Version | Download |
|---|---|---|
| XAMPP | Any recent release | https://www.apachefriends.org/ |
| Web Browser | Chrome, Firefox, Edge, Safari | — |
| Git (optional) | Any | https://git-scm.com/ |

XAMPP bundles **Apache**, **MySQL**, and **PHP** together. No separate PHP or MySQL installation is needed.

---

## Step 1 — Get the Project Files

**Option A: Clone with Git**
```bash
git clone https://github.com/umai90/wholesale-management-system.git
```

**Option B: Download ZIP**
- Click **Code → Download ZIP** on GitHub
- Extract the folder

---

## Step 2 — Copy to XAMPP Web Root

Place the project folder inside XAMPP's `htdocs` directory:

```
C:\xampp\htdocs\wholesale-management-system\
```

The folder name (`DBMS-PROJECT`) becomes part of the URL.  
After this step you should see:

```
C:\xampp\htdocs\wholesale-management-system\
├── home.html
├── products.php
├── database.php
├── database.sql
└── ...
```

---

## Step 3 — Start XAMPP

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both rows should turn green

---

## Step 4 — Import the Database

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. In the left panel, click **New** to create a new database — or skip this; `database.sql` creates it automatically
3. Click the **Import** tab at the top
4. Click **Choose File** → select `database.sql` from the project folder
5. Scroll down and click **Go**

You should see: `Import has been successfully finished.`

This creates:
- Database: `project`
- Tables: `admins`, `products`, `orders`
- View: `customer_orders`
- Default admin: `admin` / `admin123`
- 12 sample products

---

## Step 5 — Open the Application

Go to: `http://localhost/DBMS-PROJECT/`

This redirects to `home.html` — the customer-facing storefront.

| Page | URL |
|---|---|
| Home | `http://localhost/DBMS-PROJECT/` |
| Products | `http://localhost/DBMS-PROJECT/products.php` |
| Admin Login | `http://localhost/DBMS-PROJECT/admin_login.html` |
| Admin Dashboard | `http://localhost/DBMS-PROJECT/admin.php` (after login) |

---

## Step 6 — Log In as Admin

1. Go to `http://localhost/DBMS-PROJECT/admin_login.html`
2. Enter username: `admin`, password: `admin123`
3. You should land on the Admin Dashboard

---

## Tailwind CSS (Optional — No Build Needed)

`src/output.css` is **already compiled and committed**. The project runs without any Node.js build step.

If you modify `src/input.css` and need to recompile:
```bash
# Install dependencies (once)
npm install

# Build once
npm run build

# Watch for changes
npm run watch
```

---

## Troubleshooting

### "Connection failed" error
- Verify MySQL is running in XAMPP Control Panel
- Check `database.php`: the connection uses `localhost`, user `root`, no password, database `project`
- Confirm you imported `database.sql` in step 4

### "403 Forbidden" or blank page
- Confirm the project is in `C:\xampp\htdocs\`, not a subfolder of a subfolder
- Ensure Apache is running

### "Database not found" / table doesn't exist
- Re-import `database.sql` in phpMyAdmin
- Verify the database name is exactly `project` (lowercase)

### Admin login always fails
- Confirm the database was imported (the `admins` table must exist with the sample row)
- Try: `SELECT * FROM admins;` in phpMyAdmin — you should see one row with username `admin`

### Products not showing on `products.php`
- The `products` table must have data — check phpMyAdmin
- If you accidentally deleted all products, re-run the INSERT statements in `database.sql`

### CSS looks unstyled
- `src/output.css` must exist and be linked in HTML/PHP files
- The link tag path varies: root files use `src/output.css`, admin files use `../src/output.css`

---

## Database Connection Reference

`database.php`:
```php
$conn = new mysqli("localhost", "root", "", "project");
```

| Parameter | Value | Notes |
|---|---|---|
| Host | `localhost` | Default XAMPP MySQL host |
| Username | `root` | Default XAMPP MySQL user |
| Password | `""` (empty) | Default XAMPP MySQL has no password |
| Database | `project` | Created by `database.sql` |

If your XAMPP MySQL uses a different password, update `database.php` and also update the inline connections in `admin/view_products.php`, `admin/update_products.php`, `admin/delete_products.php`, `admin/view_orders.php`, and `admin/chat_fetch.php`.
