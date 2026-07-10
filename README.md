# AB30 — VastPay Wallet Transfers

A small Laravel service for moving money between wallets. The scaffolding, wallets,
and a stubbed external ledger are provided. **Your job is to implement `POST /transfers`.**

The app is layered the same way throughout: **routes → controllers → services → repositories**,
with a central `AppException` rendered as JSON.

---

## Your task

Implement `POST /transfers` so it moves funds from a source wallet to a destination wallet.

- [ ] Atomically **debit** the source and **credit** the destination — all-or-nothing.
- [ ] Never allow a balance to go **negative** (insufficient funds).
- [ ] Reject: unknown wallet, **currency mismatch**, non-positive / non-integer amount.
- [ ] **Concurrency:** two simultaneous transfers from the same wallet must not overdraw it.
- [ ] **Idempotency:** repeated requests with the same `Idempotency-Key` header must not move
      money twice — return the original result.
- [ ] On success, record the completed transfer in the ledger (`POST /ledger/entries` via
      `App\Services\LedgerClient`).
- [ ] Return clear, consistent JSON errors with sensible status codes.

> **All amounts are in minor units (integer cents).** `$50.00` is `5000`.
> A correct, well-reasoned core beats a broad, half-working solution — and please think out loud.

The interesting logic lives in `app/Services/TransferService.php` (currently a stub). The
HTTP entry point is `app/Http/Controllers/TransferController.php`.

## What's already provided

- Seeded `wallets` table and read-only endpoints to inspect balances.
- A **stubbed external ledger** at `POST /ledger/entries` (see `LedgerController`) with
  failure/latency injection for the failure-mode discussion. Treat it as a system you don't own.
- `App\Services\LedgerClient` — the HTTP seam to call the ledger. How you handle timeouts and
  failures is up to you.

---

## Requirements

- PHP 8.3+, Composer
- Docker (for MySQL) — **MySQL is required**, not SQLite: this exercise depends on real
  row-level locking, which SQLite does not provide.

## Setup

```bash
# 1. Start MySQL 8
docker compose up -d

# 2. Configure and install
cp .env.example .env
composer install
php artisan key:generate

# 3. Create schema + seed wallets
php artisan migrate --seed

# 4. Run the API (port must match LEDGER_URL in .env)
php artisan serve --port=3000
```

Sanity check: `curl http://localhost:3000/health` → `{"status":"ok"}`.

## Seeded wallets

| id | name    | currency | balance (minor) | intended use                                  |
|----|---------|----------|-----------------|-----------------------------------------------|
| 1  | Alpha   | USD      | 100000 ($1,000) | general source                                |
| 2  | Bravo   | USD      | 25000 ($250)    | general destination                           |
| 3  | Charlie | EUR      | 100000 (€1,000) | currency-mismatch cases                       |
| 4  | Delta   | USD      | 5000 ($50)      | exact-balance edge for the concurrency test   |

## Endpoints

| Method | Path               | Purpose                                        |
|--------|--------------------|------------------------------------------------|
| GET    | `/health`          | liveness                                       |
| GET    | `/wallets`         | list wallets (inspect balances)                |
| GET    | `/wallets/{id}`    | one wallet                                      |
| POST   | `/transfers`       | **your task**                                  |
| POST   | `/ledger/entries`  | stubbed external ledger (don't modify)         |
| GET    | `/ledger/entries`  | inspect recorded ledger entries                |

See `requests.http` or `postman_collection.json` for ready-made calls.

## Simulating a flaky ledger

Set these in `.env` (restart `php artisan serve` after changing):

```
LEDGER_SIMULATE_FAILURE=true   # every ledger call returns 500
LEDGER_LATENCY_MS=6000         # every ledger call sleeps 6s (simulate a timeout)
```

## Verifying the concurrency requirement

Fire two transfers out of wallet **#4** (balance `5000`) at the same time, each for `5000`.
Exactly one should succeed; the wallet must never end up negative. For example:

```bash
curl -s -XPOST http://localhost:3000/transfers -H 'Content-Type: application/json' \
  -H 'Idempotency-Key: race-a' \
  -d '{"sourceWalletId":4,"destWalletId":2,"amount":5000,"currency":"USD"}' &
curl -s -XPOST http://localhost:3000/transfers -H 'Content-Type: application/json' \
  -H 'Idempotency-Key: race-b' \
  -d '{"sourceWalletId":4,"destWalletId":2,"amount":5000,"currency":"USD"}' &
wait
curl -s http://localhost:3000/wallets/4
```
