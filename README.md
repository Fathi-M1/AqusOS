# AquaOS Kit Store

PHP + MySQL e-commerce site for AquaOS water-budget monitoring hardware kits. Plain PHP (PDO), Bootstrap 5, session-based cart, guest checkout, and order history.

## Requirements

- XAMPP (PHP 8+ and MariaDB/MySQL)
- Apache and MySQL running in XAMPP Control Panel

## Setup

1. Project lives at `C:\xampp\htdocs\aquaos-store`
2. Start **Apache** and **MySQL** in XAMPP
3. Import the database:
   ```bash
   mysql -u root < sql/schema.sql
   mysql -u root < sql/seed.sql
   ```
   Or use phpMyAdmin to import `sql/schema.sql` then `sql/seed.sql`
4. Database credentials are XAMPP defaults in `config/db.php`:
   - Host: `127.0.0.1`
   - Database: `aquaos_store`
   - User: `root`
   - Password: *(empty)*
5. Visit: [http://localhost/aquaos-store/](http://localhost/aquaos-store/)

## Features

- Product catalog with category filter, specs, and seeded reviews
- Session cart with live stock checks
- Register / login / logout
- About page with AquaOS mission and field deployment context
- Guest checkout (no forced login)
- Order confirmation and logged-in order history
- Tank Gauge stock indicator (design system from `docs/design.md`)

## Scope Cuts (intentional)

- **No admin panel** — products managed via `sql/seed.sql` or phpMyAdmin
- **No real payment gateway** — checkout simulates payment and marks orders as `paid`
- **No image upload UI** — product images are static SVG assets under `assets/images/products/`
- **Reviews are seeded only** — users cannot submit reviews in this MVP
- **Newsletter signup is visual-only** — shows a thank-you message in the browser; no email backend
- **Splash screen plays once per browser session** — logo water fill animation on first page load

## Suggested commit rhythm

1. `chore: scaffold project structure`
2. `feat(db): schema and seed data`
3. `feat: config, includes, design system css`
4. `feat(auth): register, login, logout`
5. `feat(catalog): home, shop, product detail`
6. `feat(cart): session cart view + updates`
7. `feat(checkout): orders, transaction, confirmation, history`
8. `style: accessibility + polish`
9. `docs: README setup and scope cuts`

## Project docs

- Architecture: `docs/aquaos-store-architecture.md`
- Design guardrails: `docs/design.md`
