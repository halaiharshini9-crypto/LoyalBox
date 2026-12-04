# Architecture

## Stack
- Laravel 12: HTTP routing, validation, authentication, authorization and business rules.
- MySQL: relational persistence and transactional updates.
- Blade: server-rendered customer and admin pages.
- CSS: responsive SaaS-style interface.

## Main data model
- `users`: customer/admin identity, role and current points balance.
- `products`: factory product catalogue and points per box.
- `product_codes`: one unique code hash per box, status and redemption ownership.
- `qr_redemptions`: immutable record connecting one customer to one redeemed code and points awarded.
- `reward_transactions`: points earned/redeemed ledger.
- `rewards`: active reward catalogue and points cost.

## Relationships
- Product has many product codes.
- User has many QR redemptions and reward transactions.
- Product code belongs to one product and may belong to one redeemer.
- QR redemption belongs to one user and one product code.
- Product code ID is unique in QR redemptions, preventing a second redemption record.

## Redemption flow
1. Customer submits the token over an authenticated, rate-limited POST route.
2. Application hashes the token and looks up its matching product code.
3. A database transaction locks the code row.
4. The application rejects missing or non-unused codes.
5. It marks the code redeemed, creates the redemption record, increments the customer's balance and creates a points ledger entry.
6. The transaction commits as one unit. If any write fails, the transaction rolls back.

## Diagram

```mermaid
flowchart TD
  A[Customer] --> B[Laravel Web App]
  C[Admin] --> B
  B --> D[Authentication and Authorization]
  D --> E[Controllers and Validation]
  E --> F[(MySQL Database)]
  F --> U[Users]
  F --> P[Products]
  F --> Q[Product Codes]
  F --> R[QR Redemptions]
  F --> T[Reward Transactions]
  F --> W[Rewards]
  E --> S[One-time Code Verification]
  S --> F
```

## Security notes
- Passwords are hashed by Laravel's model cast.
- Admin routes are protected by the `manage-system` gate.
- Product code tokens are random and stored as SHA-256 hashes.
- Code redemption is authenticated, rate-limited and transactional.
- A unique database constraint on redemption `product_code_id` provides a second layer of duplicate protection.
- Never commit `.env`, API keys, passwords or production secrets.
