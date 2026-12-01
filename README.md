# Customer Loyalty Rewards System

A PHP + MySQL web application for a factory loyalty programme. Customers register, enter a unique code found inside an eligible product box, earn points, view activity and redeem rewards. Factory administrators manage products, generate one-time codes, manage rewards and customers, and monitor suspicious code attempts.

## Tech stack
- PHP 8+ (PDO)
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- XAMPP for local development

## Features
- Customer registration and login with `password_hash()` / `password_verify()`
- Customer points wallet and transaction history
- Admin-generated random one-time product codes
- SHA-256 code hashes stored in the database; plaintext shown only once on generation
- Row locking (`SELECT ... FOR UPDATE`) and status check to prevent simultaneous duplicate redemption
- Rewards catalogue and points redemption in a database transaction
- Admin dashboards, customer activation, product/code batch creation, QR label rendering, rewards management, fraud log and redemption monitoring
- Public About, FAQ and Contact pages; customer profile and password settings; admin website branding/settings, editable page content and support inbox
- Clearly labelled illustrative customer journeys (not fabricated testimonials)
- Optional browser QR camera scan (requires a supported browser and localhost/HTTPS); manual code entry remains available
- CSRF tokens, prepared statements, output escaping and role checks

## Requirements
- XAMPP with PHP 8+ and MySQL/MariaDB
- A modern browser

## Setup (Windows / XAMPP)
1. Copy this repository folder into `C:\xampp\htdocs\customer-loyalty-rewards`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`. It creates and selects the `customer_loyalty_rewards` database and its tables.
5. Check `config/config.php`. The defaults are XAMPP's common local settings (`root` with an empty password). Change `DB_USER` and `DB_PASS` if your local MySQL credentials differ. Never commit real credentials.
6. Visit `http://localhost/customer-loyalty-rewards/install.php` and create the first admin account with a strong password (12+ characters).
7. **Immediately delete `install.php` from the project after creating the admin account.**
8. Visit `http://localhost/customer-loyalty-rewards/` and register a customer account.
9. Sign in as admin. Open Admin → Products & code batches. Create a product and generate a small batch. Copy/save the plaintext codes securely; they are displayed only once.
10. Sign in as a customer, open Add points, and enter one of the generated codes. The wallet should increase by the configured points.
11. Open Rewards and redeem a reward if the wallet has enough points.

## Admin and customer URLs
- Home: `/`
- Register: `/register.php`
- Login: `/login.php`
- Customer dashboard: `/dashboard.php`
- Add product code: `/redeem-code.php`
- Rewards: `/rewards.php`
- Admin dashboard: `/admin/index.php`

## Tests
See [`tests/test-plan.md`](tests/test-plan.md). Run the manual test cases after installation and record actual results before submission.

## Security notes / limitations
- This is an educational starter, not a production-certified loyalty platform. Do not expose it publicly until you replace demo copy/support contacts, remove `install.php`, configure production secrets, enable HTTPS, add rate limiting and review privacy/security requirements.
- In production, serve over HTTPS, configure secrets outside source control, add rate limiting and monitoring, use a secure code-printing/packaging process, add password reset and email verification, and perform a security review.
- Codes are generated randomly and only their SHA-256 hashes are stored. A printed code is proof of possession of that code, not independent proof of a retail purchase. For stronger purchase verification, use retailer/POS integration or receipt validation.
- `config/config.php` is used for local settings in this starter. `.env.example` documents placeholders only; no actual `.env` file should be committed.

## Deployment
Not deployed yet. Add the public HTTPS URL here after deploying to a PHP/MySQL hosting provider.

## Repository
Add your public GitHub repository URL here after publishing.
