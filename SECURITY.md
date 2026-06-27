# Security Policy

## Supported Versions

| Version | Supported |
|---|---|
| 1.0.x | ✅ Active |

---

## Known Academic Limitations

This is a **university DBMS project** built to demonstrate database concepts. Several security simplifications were made intentionally for academic clarity. These **must be addressed** before any real-world or public deployment.

| Issue | Risk Level | Recommended Fix |
|---|---|---|
| Admin password stored as plain text | **High** | Replace with `password_hash()` on save and `password_verify()` on login |
| No CSRF protection on forms | **Medium** | Add a per-session CSRF token as a hidden input, validate on POST |
| No HTTPS enforcement | **Medium** | Enable SSL in Apache (`httpd-ssl.conf`) or deploy behind an HTTPS proxy |
| No login rate limiting | **Medium** | Track failed attempts in `$_SESSION`; block after N failures |
| Inline DB credentials in some admin files | **Low** | Consolidate all connection code into `database.php` using constants |
| `contact.html` uses `mailto:` form | **Informational** | `mailto:` opens the user's email client; no server-side email sending occurs |

---

## What IS Secure

Despite the above limitations, the following security controls are implemented:

- **SQL injection prevention** — every database query uses `mysqli::prepare()` and `bind_param()`. No user input is ever concatenated into a SQL string.
- **XSS prevention** — all PHP output rendered into HTML is passed through `htmlspecialchars()`.
- **Session-based authentication** — admin routes check `$_SESSION['admin_logged_in'] === true`; any other value redirects to the login page.
- **Session destruction** — `logout.php` calls both `session_unset()` and `session_destroy()` to fully clear the session.
- **Integer casting** — `delete_products.php` casts the GET parameter as `(int)` before use, preventing non-integer injection even in the URL.
- **Expiry enforcement** — `order_submit.php` validates product expiry server-side before inserting any order.

---

## Reporting a Vulnerability

If you discover a security issue in this project, please:

1. Open a GitHub Issue with the title prefix `[SECURITY]`
2. Describe the vulnerability and steps to reproduce it
3. Do **not** include working exploit code in public issues

Response time for this academic project: within **7 days**.
