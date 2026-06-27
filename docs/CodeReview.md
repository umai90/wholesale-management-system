# Code Review

**Project:** WHOLESALER v1.0  
**Reviewer:** Academic Self-Review  
**Scope:** Security, correctness, code quality, database practices

---

## Summary

Overall, the codebase is clean and functional for a university DBMS project. SQL injection and XSS attack surfaces are well-handled through prepared statements and output escaping. The main gaps are around password hashing and CSRF protection, which are acceptable trade-offs for an academic project but must be addressed before any real deployment.

**Rating:** ✅ Good for academic scope | ⚠️ Needs hardening for production

---

## Security Review

### SQL Injection — PASS ✅

Every database query that accepts user input uses `mysqli::prepare()` and `bind_param()`:

```php
// Example from admin_login.php
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
```

No user input is ever concatenated directly into a SQL string. The only dynamic queries (e.g., `SELECT * FROM products`) have no user-controlled parameters.

**One nuance worth noting:** `admin/delete_products.php` uses `(int)$_GET['id']` before the prepared statement. This is safe — the integer cast is a defense-in-depth measure; the prepared statement would handle it anyway.

---

### XSS (Cross-Site Scripting) — PASS ✅

All PHP variables rendered into HTML pass through `htmlspecialchars()`:

```php
echo htmlspecialchars($row['customer_name']);
echo htmlspecialchars($row['email']);
```

Product names, customer names, emails, and error messages are all escaped before rendering.

---

### Session Authentication — PASS ✅

All admin-only routes include:
```php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.html");
    exit();
}
```

`exit()` is called immediately after the redirect header so no admin content is sent before authentication.

`admin/order.php` and `admin/order_submit.php` intentionally have no session guard — these are customer-facing pages.

---

### Password Storage — FAIL ⚠️

```php
// admin_login.php — plain text comparison
if ($row['password'] === $password) { ... }
```

Passwords are stored and compared in plain text. In production this would be:
```php
// Store: password_hash($password, PASSWORD_BCRYPT)
// Check: password_verify($input, $row['password'])
```

**Impact:** If the database is compromised, all admin passwords are immediately exposed.  
**Mitigation for academic project:** The only credential is `admin/admin123` on a localhost-only server.

---

### CSRF Protection — MISSING ⚠️

Forms (add product, update product, place order) do not include CSRF tokens. A malicious site could craft a request that an authenticated admin's browser submits.

**Impact:** Medium — requires the admin to be logged in and visit a malicious page.  
**Fix:**
```php
// In session: $_SESSION['csrf'] = bin2hex(random_bytes(32));
// In form: <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
// On POST: if ($_POST['csrf'] !== $_SESSION['csrf']) die('CSRF check failed');
```

---

## Database Review

### Prepared Statements — PASS ✅

All INSERT/SELECT/UPDATE/DELETE statements use `bind_param()`. Type strings are correct:
- `"sds"` for `(name, price, expiry_date)` — `d` for DECIMAL price ✅
- `"isidssss"` for order INSERT — `d` for total_price DECIMAL ✅
- `"i"` for DELETE by ID ✅

Using `s` instead of `d` for a DECIMAL column is a common mistake that truncates decimal values; this is handled correctly.

---

### SQL VIEW Usage — PASS ✅

`customer_orders` VIEW is used correctly:
- Defined once in `database.sql`
- Queried with `SELECT * FROM customer_orders` — simple and clear
- Column aliases (`order_id`, `total_amount`) are used consistently in PHP

---

### Normalization — ACCEPTABLE ⚠️

`product_name` is stored in `orders` (3NF violation — transitive dependency through `product_id`). This is an intentional design choice: it preserves order history when products are renamed or deleted. Documented in `docs/DatabaseDesign.md`.

---

## Code Quality

### Strengths

- **Clean separation** — `database.php` centralizes the connection (used by most files)
- **Minimal footprint** — no framework, no unnecessary abstraction; each file does one thing
- **Inline CSS approach** — avoids stylesheet proliferation; styles are co-located with components
- **Consistent currency** — `Rs.` prefix and `number_format($value, 2)` used throughout
- **Responsive design** — mobile-friendly layouts with `@media` queries and CSS Grid

### Areas for Improvement

| Issue | Files | Suggestion |
|---|---|---|
| Duplicated DB connections | `view_products.php`, `update_products.php`, `delete_products.php`, `view_orders.php`, `chat_fetch.php` | Move to `include('../database.php')` in all admin files |
| No input validation on order qty | `order_submit.php` | Validate quantity is a positive integer server-side |
| `order_submit.php` inline connection | `admin/order_submit.php` | Use `include('../database.php')` |
| No error logging | All files | Add `error_log()` calls in catch paths for debugging |
| `update_products.php` price bind type | `admin/update_products.php` | Price bind uses `"sssi"` — price is bound as string `s`; should be `d` for DECIMAL consistency |

---

## Performance Notes

- All queries run on a single local MySQL instance — performance is not a concern for the academic scope
- `SUM() GROUP BY` query in `chat_fetch.php` would benefit from an index on `product_name` at scale
- Product images are loaded as static files — no dynamic resize; ensure images are reasonably sized

---

## Final Verdict

| Category | Status |
|---|---|
| SQL Injection Prevention | ✅ Pass |
| XSS Prevention | ✅ Pass |
| Session Authentication | ✅ Pass |
| Password Security | ⚠️ Needs hashing |
| CSRF Protection | ⚠️ Not implemented |
| Database Design | ✅ Solid for academic scope |
| Code Readability | ✅ Good |
| Code Consistency | ✅ Good |
| Production Readiness | ❌ Not without security hardening |
