# GitHub repo setup — run once after pushing
# Requires: GitHub CLI (gh) — https://cli.github.com/

Write-Host "Setting up GitHub repository..." -ForegroundColor Cyan

# Set description
gh repo edit umai90/wholesale-management-system `
  --description "Full-stack PHP/MySQL Wholesale Management System — university DBMS project demonstrating CRUD, prepared statements, SQL views, aggregate functions, and session-based authentication." `
  --homepage "" `
  --enable-issues `
  --enable-wiki=false

# Set topics
gh repo edit umai90/wholesale-management-system `
  --add-topic php `
  --add-topic mysql `
  --add-topic tailwind-css `
  --add-topic chart-js `
  --add-topic crud `
  --add-topic xampp `
  --add-topic dbms-project `
  --add-topic wholesale-management `
  --add-topic university-project `
  --add-topic prepared-statements

# Create v1.0.0 release
gh release create v1.0.0 `
  --repo umai90/wholesale-management-system `
  --title "v1.0.0 — Initial Release" `
  --notes "## Wholesale Management System — v1.0.0

**University DBMS Project — First Complete Release**

### What's included
- Customer storefront: product catalogue, order form, order tracking
- Admin panel: product CRUD, order management, sales chart, customer report
- MySQL database: 3 tables, 1 SQL VIEW, 12 sample products
- Full documentation: 9 docs, 8 Mermaid diagrams, README, LICENSE

### Setup
1. Import \`database.sql\` in phpMyAdmin
2. Copy project to \`C:\xampp\htdocs\wholesale-management-system\`
3. Open \`http://localhost/wholesale-management-system/\`

### Default login
- Username: \`admin\` | Password: \`admin123\`"

Write-Host ""
Write-Host "Done! Visit: https://github.com/umai90/wholesale-management-system" -ForegroundColor Green
