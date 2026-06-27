# Contributing to WHOLESALER

Thank you for your interest in improving this project! As a university DBMS project, contributions that improve educational clarity, fix bugs, or extend functionality are welcome.

---

## Getting Started

1. **Fork** the repository on GitHub
2. **Clone** your fork:
   ```bash
   git clone https://github.com/<your-username>/DBMS-PROJECT.git
   ```
3. **Set up locally** — follow [docs/Installation.md](docs/Installation.md)
4. **Create a branch** for your change:
   ```bash
   git checkout -b feature/your-feature-name
   # or
   git checkout -b fix/bug-description
   ```
5. **Make your changes** following the guidelines below
6. **Test** thoroughly on XAMPP before submitting
7. **Commit** with a clear message:
   ```bash
   git commit -m "Add: describe what you added"
   git commit -m "Fix: describe what you fixed"
   ```
8. **Push** to your fork and open a **Pull Request** against `main`

---

## Code Guidelines

### PHP
- 4-space indentation
- Single quotes for strings unless interpolation is needed
- **All database queries must use prepared statements** — `prepare()` + `bind_param()` + `execute()`. Never concatenate user input into SQL strings.
- All output to the browser must pass through `htmlspecialchars()` to prevent XSS
- Session guard (`$_SESSION['admin_logged_in'] !== true`) required on every admin-only page
- No raw `die()` or `echo` of internal error messages in user-facing paths

### HTML / CSS
- 2-space indentation
- Use Tailwind utility classes for layout; use inline `<style>` blocks for complex custom components
- If you add new Tailwind classes, run `npm run build` to recompile `src/output.css` and commit both `input.css` and `output.css`

### SQL
- Use `DECIMAL(10,2)` for any monetary columns
- Use `VARCHAR` sizes appropriate to the data (not just `TEXT` everywhere)
- Any new table should include `AUTO_INCREMENT PRIMARY KEY`
- Update `database.sql` if you add tables, columns, or views

### JavaScript
- Vanilla JS only — no jQuery or other libraries unless Chart.js is already in scope
- Escape dynamic content before setting `innerHTML`; prefer `textContent` for plain text

---

## Pull Request Checklist

Before submitting:

- [ ] Changes tested locally on XAMPP
- [ ] No SQL injection vectors introduced (prepared statements everywhere)
- [ ] No XSS vectors introduced (`htmlspecialchars()` on all output)
- [ ] `database.sql` updated if schema changed
- [ ] Relevant documentation in `docs/` updated if behavior changed
- [ ] `CHANGELOG.md` updated with a brief description of your change

---

## Reporting Bugs

Open a GitHub Issue and include:

- Steps to reproduce the issue
- Expected vs. actual behavior
- Your environment: PHP version, MySQL version, XAMPP version, browser

---

## License

By contributing, you agree that your changes will be licensed under the [MIT License](LICENSE).
