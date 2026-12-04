# LoyalBox — Customer Loyalty Rewards System

A Laravel-based MVP for a factory loyalty programme. Customers register, submit a unique product code, earn points once per box, view their transaction history and redeem rewards. Administrators manage products, generate unique codes and review customers and redemptions.

## Technology
- Laravel 12 / PHP 8.2+
- MySQL
- Blade templates, custom responsive CSS
- Endroid QR Code dependency included for future QR image rendering

## Requirements
PHP 8.2+, Composer 2, MySQL 8 or MariaDB, and a PHP environment such as XAMPP.

## Setup
1. Create a MySQL database named `loyalbox`.
2. Copy `.env.example` to `.env`.
3. Set DB_DATABASE, DB_USERNAME and DB_PASSWORD in `.env`.
4. Install dependencies: `composer install`
5. Generate app key: `php artisan key:generate`
6. Run migrations and demo seed data: `php artisan migrate --seed`
7. Start the app: `php artisan serve`
8. Open http://127.0.0.1:8000

## Demo accounts
- Admin: `admin@loyalbox.test` / `ChangeMe123!`
- Customer: `customer@loyalbox.test` / `ChangeMe123!`

Change these demo passwords immediately before any public deployment. Demo credentials are for local development only.

## Product code workflow
1. Sign in as admin.
2. Open Products and add a product with points per box.
3. Generate one or more unique codes for that product.
4. Copy the generated raw code values at generation time. Only SHA-256 hashes are stored.
5. Sign out and sign in as a customer.
6. Open Scan product QR and submit one of the generated codes.
7. The application validates the code and awards the product's points in a database transaction. A unique redemption constraint and row lock help prevent reuse.

The generated values are secure tokens intended to be encoded into QR images by a production packaging workflow. The current UI provides code generation and manual code entry; camera scanning and printable QR image export are not yet implemented.

## Important scope and production work
This is a functional starter MVP, not a production-certified rewards platform. Before real deployment, add email verification, password reset, stronger admin account provisioning, audit logs, configurable reward expiry, rate-limit monitoring, QR image export/print workflow, automated feature tests, backup strategy, HTTPS, secure production environment variables and security review. The demo admin seeder password must be changed or removed.

## Git workflow
Use meaningful commits as work progresses, for example:
- `chore: create Laravel project structure`
- `feat: add customer registration and login`
- `feat: add product and unique code management`
- `feat: implement one-time code redemption`
- `feat: add points and reward redemption`
- `docs: add assignment documentation and test plan`
