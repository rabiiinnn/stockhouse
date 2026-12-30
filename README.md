# Stockroom

Stockroom is a small multi-company inventory and billing app built with Laravel 13, PHP 8.3+, MySQL, Blade, Tailwind CSS, Sanctum, and database queues. It is a portfolio project that demonstrates tenant isolation, role-based access, stock movements, transactional sales, invoices, and a versioned JSON API.

## Features-check -check

- Company registration creates the first admin user.
- Admins manage everything. Managers manage products, stock, sales, and reports. Staff manage customers and sales.
- Categories, products, and customers are company-scoped. Product SKUs are unique within a company.
- Stock is changed through stock-in and adjustment movements. A sale records a movement for every sold product.
- Sales calculate prices on the server, keep price snapshots on sale items, and lock product rows during stock changes.
- Invoice PDFs can be downloaded. Invoice emails use a queued mailable and the database queue.
- The dashboard shows daily sales and low-stock products. Sales reports accept a date range.
- Sanctum personal access tokens protect the `/api/v1` API.

Money fields ending in `_minor` are integers in the smallest currency unit. The sample data uses minor units and the app does not assume a currency conversion rate.

## Requirements

- PHP 8.3 or later with the extensions required by Laravel and DomPDF
- Composer
- Node.js 20 or later and npm
- MySQL 8 or compatible MariaDB

## Setup

Create a MySQL database and a user that can access it. Then configure the connection in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockroom
DB_USERNAME=root
DB_PASSWORD=
```

Install dependencies and initialize the app:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Set `MAIL_MAILER`, `MAIL_HOST`, and related mail settings in `.env` to deliver invoice email. The default `log` mailer writes messages to `storage/logs/laravel.log` for local review. The default queue is `database`; start a worker to send queued mail:

```bash
php artisan queue:work
```

Run the app in another terminal:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open <http://127.0.0.1:8000>. If port 8000 is taken, choose another port, such as `--port=8001`, and open that address.

## Demo accounts

The seeder creates two companies with admin, manager, and staff users. Every demo account uses the password `password`.

| Company | Role | Email |
| --- | --- | --- |
| Northstar Supply | Admin | `admin@northstar.test` |
| Northstar Supply | Manager | `manager@northstar.test` |
| Northstar Supply | Staff | `staff@northstar.test` |
| Cedar Workshop | Admin | `admin@cedar.test` |
| Cedar Workshop | Manager | `manager@cedar.test` |
| Cedar Workshop | Staff | `staff@cedar.test` |

Each company has a demo category, product, and customer. These accounts are for local development only.

## Database design

```mermaid
erDiagram
    companies ||--o{ users : has
    companies ||--o{ categories : has
    companies ||--o{ products : has
    companies ||--o{ customers : has
    companies ||--o{ sales : has
    companies ||--o{ stock_movements : has
    categories o|--o{ products : groups
    customers o|--o{ sales : places
    users ||--o{ sales : records
    users ||--o{ stock_movements : records
    sales ||--|{ sale_items : contains
    products ||--o{ sale_items : references
    products ||--o{ stock_movements : tracks
    users ||--o{ personal_access_tokens : owns
```

`company_id` is stored on each tenant-owned table and indexed. Products have a unique `(company_id, sku)` constraint. Invoices have a unique `(company_id, invoice_number)` constraint. Foreign keys protect relationships, and company-aware validation rejects related IDs from another tenant.

## API

All API routes are prefixed with `/api/v1`. Login returns a bearer token. Send it as `Authorization: Bearer <token>` and include `Accept: application/json`.

```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"email":"admin@northstar.test","password":"password","device_name":"portfolio-demo"}'
```

Use the returned token to list products:

```bash
curl http://127.0.0.1:8000/api/v1/products \
  -H 'Accept: application/json' -H 'Authorization: Bearer YOUR_TOKEN'
```

Create a sale. The supplied total is ignored; the server reads product prices, calculates totals, and changes stock transactionally:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/sales \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -H 'Authorization: Bearer YOUR_TOKEN' \
  -d '{"customer_id":1,"items":[{"product_id":1,"quantity":2}]}'
```

Available endpoints:

| Method | Endpoint | Access |
| --- | --- | --- |
| POST | `/api/v1/auth/login` | Public, rate limited |
| POST | `/api/v1/auth/logout` | Authenticated |
| GET | `/api/v1/user` | Authenticated |
| GET, POST, GET id, PUT/PATCH id, DELETE id | `/api/v1/products` | Admin and manager |
| GET, POST, GET id, PUT/PATCH id, DELETE id | `/api/v1/customers` | Admin and staff |
| GET, POST, GET id | `/api/v1/sales` | All roles |

List endpoints return paginated Laravel API resources. The general API limit is 60 requests per minute per authenticated user or IP. Login is limited to 10 attempts per minute per IP.

## Design decisions

- Tenant filters live in a reusable Eloquent global scope. Policies check ownership and roles; form requests validate that related IDs belong to the signed-in company.
- The app keeps one company per user to keep the authorization model straightforward for a portfolio project.
- Product stock is not editable in the product update form. Stock-in and adjustments create an auditable movement with the actor, reason, and resulting quantity.
- `SaleService` and `StockService` hold the transactional logic. Other CRUD remains in conventional resource controllers.
- Sale creation locks products in a consistent ID order inside a database transaction. It snapshots unit prices, calculates totals from those snapshots, and rejects insufficient stock.
- Invoice numbers use ULIDs and a company-level unique constraint. This avoids a global counter and makes duplicate generation fail safely at the database layer.
- The API calls the same requests, policies, and services as the web app. API resources control which fields leave the server.
- There is no payment gateway integration in this project.

## Tests and checks

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

Feature tests cover registration, roles, company isolation, catalog validation, stock movements, sale totals and rollback, PDF/email delivery, reports, and API access. Tests use Laravel's isolated test database configuration.
