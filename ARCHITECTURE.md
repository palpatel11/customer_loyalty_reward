# Architecture

## Stack and rationale
- **PHP 8 + PDO:** server-side processing, prepared statements and transactions; runs directly in XAMPP.
- **MySQL / InnoDB:** relational integrity, unique constraints, foreign keys and row-level locking for one-time code redemption.
- **HTML/CSS/JavaScript:** lightweight responsive user interface without a build step.

## Main components
- `includes/bootstrap.php`: session, CSRF, authentication, output escaping, layout helpers.
- `config/`: database connection and local configuration.
- Customer pages: registration, login, wallet, code redemption, history and rewards.
- `admin/`: owner dashboard, products/code generation, QR labels, reward/customer management, monitoring, content/settings and customer support inbox.
- Public information pages: About, FAQ and Contact; customer account settings.
- `site_settings`, `site_pages`, `contact_messages`: configurable branding, editable public content and support enquiries.
- `database/schema.sql`: relational schema and sample rewards.

## Data model
- `users`: customer/admin identity, password hash and account status.
- `products`: product name and points per box.
- `product_codes`: product reference, unique SHA-256 code hash, last-four hint, points and redemption state.
- `point_transactions`: immutable-style ledger entries for earning and spending points.
- `rewards`: reward catalogue, point cost and stock.
- `redemptions`: customer reward claims and fulfilment status.
- `fraud_logs`: failed or reused code attempts for owner review.

## ER diagram

```mermaid
erDiagram
  USERS ||--o{ POINT_TRANSACTIONS : owns
  USERS ||--o{ PRODUCT_CODES : redeems
  PRODUCTS ||--o{ PRODUCT_CODES : contains
  USERS ||--o{ REDEMPTIONS : claims
  REWARDS ||--o{ REDEMPTIONS : selected
  USERS ||--o{ FRAUD_LOGS : triggers
  SITE_PAGES {
    varchar page_key UK
    varchar title
    mediumtext content
  }
  CONTACT_MESSAGES {
    bigint id PK
    varchar email
    enum status
  }
  USERS {
    bigint id PK
    varchar email UK
    varchar password_hash
    enum role
  }
  PRODUCTS {
    bigint id PK
    varchar name
    int points_per_box
  }
  PRODUCT_CODES {
    bigint id PK
    bigint product_id FK
    char code_hash UK
    enum status
  }
  POINT_TRANSACTIONS {
    bigint id PK
    bigint user_id FK
    int points
    enum type
  }
  REWARDS {
    bigint id PK
    varchar name
    int points_cost
    int stock
  }
  REDEMPTIONS {
    bigint id PK
    bigint user_id FK
    bigint reward_id FK
    int points_spent
  }
```

## Product-code redemption flow

```mermaid
flowchart TD
  A[Customer signs in] --> B[Enters code]
  B --> C[Validate format and hash code]
  C --> D[Find code row with transaction lock]
  D --> E{Unused and valid?}
  E -- No --> F[Write fraud log]
  F --> G[Show rejection]
  E -- Yes --> H[Mark code redeemed]
  H --> I[Insert points ledger entry]
  I --> J[Commit transaction]
  J --> K[Show updated wallet]
```

## Fraud controls
1. Random code generation using PHP `random_bytes()`.
2. Unique database constraint on `code_hash`.
3. Store only SHA-256 hash; show plaintext once at generation.
4. `SELECT ... FOR UPDATE` and state check inside a transaction to serialize simultaneous claims.
5. Prepared statements, output escaping, CSRF tokens and server-side role checks.
6. Record failed/reused code attempts for admin monitoring.

## Important limitation
A valid code proves possession of a code placed in packaging; it cannot independently prove that the box was purchased from an authorised seller. Retail POS integration or receipt verification is recommended before a real commercial launch.
