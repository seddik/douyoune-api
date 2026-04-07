# Douyoune API

Douyoune API is a Laravel 12 backend for the Douyoune debt-ledger application. It handles account creation, token-based login, debt storage, and legacy-code access so a family member can review the ledger without the original account password.

## What the API currently does

### Account endpoints

- `POST /api/register` creates a user with name, email, and password
- `POST /api/login` authenticates the user, creates a Sanctum token, and returns a legacy code (`lcode`)
- `POST /api/logout` revokes the current Sanctum token

### Debt endpoints

- `GET /api/debts/list` returns the authenticated user's debts
- `POST /api/debts/add` adds a debt record for the authenticated user
- `POST /api/debts/guest` returns a user's debt list when a valid legacy code is supplied

### Utility endpoint

- `GET /api/check` returns a simple health string (`wink`)

## Stack

- PHP 8.2+
- Laravel 12
- Laravel Sanctum for API tokens
- MySQL (based on the committed `.env.example`)
- Vite / Tailwind packages included with the Laravel scaffold

## Local setup

### Prerequisites

- PHP 8.2 or newer
- Composer
- MySQL
- Node.js LTS and npm

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Create the environment file

```bash
copy .env.example .env
```

Then set your database credentials in `.env`.

### 3. Generate the app key

```bash
php artisan key:generate
```

### 4. Review the current migration caveats

The repository is still partly scaffold-level and the committed migrations do **not** fully match the code in `AccountController` and `MainController`.

#### Missing schema expected by the code

The current controllers expect:

- a nullable `users.lcode` column
- a `debt` table with at least:
  - `id`
  - `user_id`
  - `name`
  - `amount`
  - `notes`
  - timestamps

If you are using MySQL, the current code can work with a minimal schema like this:

```sql
ALTER TABLE users
  ADD COLUMN lcode VARCHAR(14) NULL UNIQUE AFTER password;

CREATE TABLE debt (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  notes VARCHAR(255) NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'unpaid',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT debt_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### Duplicate Sanctum migration

Two identical `personal_access_tokens` migrations are committed:

- `database/migrations/2026_01_03_092348_create_personal_access_tokens_table.php`
- `database/migrations/2026_01_03_164100_create_personal_access_tokens_table.php`

On a clean database, keep only one of them active before running `php artisan migrate`, or Laravel will try to create the same table twice.

### 5. Run migrations

After resolving the schema notes above:

```bash
php artisan migrate
```

### 6. Serve the API on the port expected by the frontend

The Angular app is hard-coded to call `http://localhost:6010`, so start Laravel on that port:

```bash
php artisan serve --host=127.0.0.1 --port=6010
```

## Available scripts

| Command | Description |
| --- | --- |
| `composer run dev` | Starts the Laravel server, queue listener, and Vite dev process together |
| `composer test` | Clears config and runs the Laravel test suite |
| `npm run dev` | Starts Vite |
| `npm run build` | Builds frontend assets for the Laravel app shell |

## Request reference

| Method | Path | Auth | Purpose |
| --- | --- | --- | --- |
| `GET` | `/api/check` | No | Simple health check |
| `POST` | `/api/register` | No | Create an account |
| `POST` | `/api/login` | No | Return Sanctum token and legacy code |
| `POST` | `/api/debts/guest` | No | Load ledger by legacy code |
| `GET` | `/api/debts/list` | Bearer token | List the signed-in user's debts |
| `POST` | `/api/debts/add` | Bearer token | Add a debt entry |
| `POST` | `/api/logout` | Bearer token | Revoke the current token |

## Example payloads

### Register

```json
{
  "name": "Ahmed Benali",
  "email": "ahmed@example.com",
  "password": "secret123"
}
```

### Login

```json
{
  "email": "ahmed@example.com",
  "password": "secret123"
}
```

### Add debt

```json
{
  "name": "Cousin Omar",
  "amount": 1000,
  "notes": "Borrowed for car repair"
}
```

### Guest debt lookup

```json
{
  "gcode": "AB12-CD34-EF56"
}
```

## Current repository notes

- The frontend stores the returned bearer token in local storage and sends it as `Authorization: Bearer <token>`.
- The guest/guardian flow depends on `lcode`, which is generated and returned during login.
- The committed tests are still the default Laravel example tests, so they do not yet cover the project-specific account or debt flows.
