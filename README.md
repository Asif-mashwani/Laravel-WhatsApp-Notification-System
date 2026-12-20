# WhatsApp Notifier / WASystem

WASystem is a Laravel 13 server-rendered application for managing customers and orders and recording WhatsApp-oriented notification logs. The repository implements customer/order CRUD screens and creates a local log record after an order is created, but it does **not** implement a verified WhatsApp API send operation.

## Project overview

The verified application provides:

- a dashboard with customer, order, and notification-log counts;
- customer list/create/update/delete flows;
- order list/create/update/delete flows;
- an order-to-local-log workflow;
- a WhatsApp log listing page.

The Twilio PHP SDK is declared in `composer.json`, but no Twilio credentials, SDK client construction, or API send call is present in application source. The project should not be described as a working Twilio/WhatsApp integration from source evidence alone.

## Business problem

The code is intended to organize customers and commercial orders and associate generated notification payloads with orders. It is presented as an alert/notification system, but the delivery mechanism is only represented by a database log with `status = sent`; no external delivery confirmation or network request is implemented.

## Verified features

### Implemented

- Dashboard counts for customers, orders, and `whatsapp_logs`.
- Customer index and create forms.
- Customer store, update, and delete controller actions.
- Order index and create/edit forms.
- Order store, update, and delete controller actions.
- Creating an order creates a `whatsapp_logs` row:
  - phone copied from the customer;
  - message assembled from order/customer fields;
  - status set to `sent`;
  - `sent_at` set to `now()`.
- WhatsApp logs index with message, recipient, status, and timestamp.
- Eloquent eager loading for order customer and log order.
- Flash success messages in the shared layout.

### Present in UI but not working or not verified

- Dashboard “12% increase”, “Last 24 hours”, and “99.8% Success Rate” are static text, not calculated metrics.
- Dashboard recent WhatsApp activity is hard-coded example rows.
- Export Report, Custom Broadcast, API Settings, and System Help are buttons/placeholders or non-functional controls.
- Customer view/direct-message icon buttons are not wired to routes/actions.
- Navbar “New Alert” links to `#`.
- Log refresh uses `window.location.reload()`.
- Twilio/WhatsApp is not called, so “Delivered” rendering for `sent`/`delivered` is presentation logic, not delivery evidence.

## Technologies

| Technology | Verified role |
|---|---|
| PHP 8.3 (`composer.json` constraint `^8.3`) | Application runtime |
| Laravel 13 (`laravel/framework ^13.8`) | Routing, MVC, Blade, Eloquent, validation, migrations |
| Blade | Server-rendered UI |
| Bootstrap 5.3 CDN / Bootstrap Icons | Layout and components |
| Vite 8 / Laravel Vite plugin | Frontend build configuration |
| Tailwind CSS 4 | Build/plugin dependency and `resources/css/app.css` |
| Twilio PHP SDK (`twilio/sdk ^8.11`) | Declared dependency only; no application use found |
| MySQL | Current checked `.env` database setting |
| PHPUnit 12 / Laravel test helpers | Placeholder tests |

Runtime audit reported Laravel 13.14.0 and PHP 8.3.14.

## Architecture

```text
Browser
  -> routes/web.php
  -> Laravel web middleware
  -> Controller
  -> inline request validation
  -> Eloquent model
  -> MySQL
  -> Blade redirect/view
```

No custom services, repositories, Form Requests, policies/gates, jobs, events/listeners, API routes, or external integration classes were found.

## Important source files

| Area | Files |
|---|---|
| Routes | `routes/web.php` |
| Dashboard | `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard/index.blade.php` |
| Customers | `app/Http/Controllers/CustomerController.php`, `app/Models/Customer.php`, `resources/views/customers/*` |
| Orders | `app/Http/Controllers/OrderController.php`, `app/Models/Order.php`, `resources/views/orders/*` |
| Logs | `app/Http/Controllers/WhatsappLogController.php`, `app/Models/WhatsappLog.php`, `resources/views/whatsapp/logs.blade.php` |
| Layout | `resources/views/layouts/app.blade.php` |
| Database | `database/migrations/*` |
| Frontend | `vite.config.js`, `package.json`, `resources/css/app.css`, `resources/js/app.js` |

## Routes

| Method | URI | Name | Controller action |
|---|---|---|---|
| GET/HEAD | `/` | — | `DashboardController@index` |
| resource | `/customers` | `customers.*` | `CustomerController` |
| resource | `/orders` | `orders.*` | `OrderController` |
| GET/HEAD | `/whatsapp-logs` | `whatsapp.logs` | `WhatsappLogController@index` |

Resource routes create standard index/create/store/show/edit/update/destroy routes. Controllers do not implement customer `show()` or an existing customer edit view:

- `customers/{customer}` show resolves to `CustomerController@show`, but `show()` is absent.
- `customers/{customer}/edit` resolves to a method that calls `resources/views/customers/edit.blade.php`, but that view is absent.
- `orders/{order}` show resolves to `OrderController@show`, but `show()` is absent.

Only the implemented links/routes should be treated as confirmed application behavior.

## Request flows

### Dashboard

1. Browser requests `/`.
2. `DashboardController@index` executes `Customer::count()`, `Order::count()`, and `WhatsappLog::count()`.
3. It passes the totals to `resources/views/dashboard/index.blade.php`.
4. The view displays totals plus static/illustrative text and hard-coded recent activity.

No date range, trend, success-rate, or recent-log database query is used.

### Customer creation

1. `GET /customers/create` reaches `CustomerController@create`.
2. `customers.create` posts to `customers.store`.
3. Inline validation requires `name`, `phone`, and optional valid `email`.
4. `Customer::create(...)` inserts the customer.
5. Success redirects to `customers.index` with a flash message.

The update action validates `name` and `phone` but not email. It uses `$customer->update($request->all())`.

### Order creation and notification-log generation

1. `GET /orders/create` loads all customers and renders `orders.create`.
2. The form posts to `orders.store`.
3. Validation requires:
   - `customer_id` present;
   - `product_name` present;
   - integer quantity at least 1;
   - numeric total price.
4. `Order::create(...)` creates a pending order.
5. `Customer::findOrFail(...)` loads the customer.
6. A text message is assembled in the controller.
7. `WhatsappLog::create(...)` creates a local row with status `sent` and current timestamp.
8. The application redirects with success.

No Twilio or other network send is called; “sent” and “WhatsApp log generated” describe the local database log. No database transaction is present, so an order may exist if log creation later fails.

### Order update/delete

- `OrderController@update` validates required fields, although quantity/price rules are weaker than store rules.
- It updates customer, product, quantity, price, and status.
- Delete calls `$order->delete()`.
- Cascades remove associated logs due to `whatsapp_logs.order_id` foreign-key `onDelete('cascade')`.

### Log listing

`WhatsappLogController@index` runs `WhatsappLog::with('order')->latest()->get()` and renders `whatsapp.logs`. The Blade view renders `sent`/`delivered` as Delivered and does not prove external delivery.

## Database

The repository application migrations define `customers`, `orders`, and `whatsapp_logs`. The current database also contains framework/cache/queue tables and `users`, but no users-table migration was found in the repository migration directory. `users` should be treated as live/pre-existing database evidence rather than as a migration-covered application table until migration source is confirmed.

### `customers`

| Column | Purpose |
|---|---|
| `id` | primary key |
| `name` | customer name |
| `phone` | phone/WhatsApp target |
| `email` | nullable email |
| `created_at`, `updated_at` | timestamps |

No unique constraints or format constraints are in the migration.

### `orders`

| Column | Purpose |
|---|---|
| `id` | primary key |
| `customer_id` | foreign key to `customers.id`, cascade delete |
| `product_name` | product description |
| `quantity` | quantity |
| `total_price` | decimal(10,2) |
| `status` | string, default `pending` |
| `created_at`, `updated_at` | timestamps |

### `whatsapp_logs`

| Column | Purpose |
|---|---|
| `id` | primary key |
| `order_id` | foreign key to `orders.id`, cascade delete |
| `phone` | recipient phone |
| `message` | text payload |
| `status` | string, default `sent` |
| `sent_at` | nullable timestamp |
| `created_at`, `updated_at` | timestamps |

### Relationships

- `Customer` currently has no declared Eloquent relationships.
- `Order::customer()` — belongs to `Customer`.
- `Order::whatsappLogs()` — has many `WhatsappLog`.
- `WhatsappLog::order()` — belongs to `Order`.

Application relationship direction:

- customer 1 — many orders;
- order 1 — many WhatsApp logs.

No customer has-many relationship is declared even though the database/order model relationship can be inferred.

```mermaid
erDiagram
    CUSTOMERS ||--o{ ORDERS : "places"
    ORDERS ||--o{ WHATSAPP_LOGS : "generates"

    CUSTOMERS {
        bigint id PK
        string name
        string phone
        string email
        timestamp created_at
        timestamp updated_at
    }
    ORDERS {
        bigint id PK
        bigint customer_id FK
        string product_name
        integer quantity
        decimal total_price
        string status
        timestamp created_at
        timestamp updated_at
    }
    WHATSAPP_LOGS {
        bigint id PK
        bigint order_id FK
        string phone
        text message
        string status
        timestamp sent_at
        timestamp created_at
        timestamp updated_at
    }
```

### Constraints and indexes

Verified migrations provide primary keys, foreign keys, cascade delete, and timestamps. Laravel foreign keys create supporting indexes on MySQL. No unique customer phone/email, status check/enum, quantity/price database constraints, or application-specific indexes are declared.

No transaction or locking is implemented.

## Authentication and authorization

No login routes, authentication middleware, policies, gates, or permission package usage were found. `routes/web.php` and `bootstrap/app.php` do not apply custom auth/authorization middleware. The `User` model/configuration may exist, but these application features are not wired to it.

## Middleware, validation, errors, and logging

- Standard Laravel web middleware is used; no application-specific middleware is configured.
- Controllers use inline `$request->validate(...)`.
- No Form Request classes or custom exception handlers/jobs are present.
- `bootstrap/app.php` has the Laravel default API JSON rendering rule for `api/*`, while no `api/*` application routes are defined.
- The layout displays `session('success')`.
- No custom application logging, retry, or error-handling flow was found.

## Frontend

Blade templates provide the UI. The layout loads Bootstrap and Bootstrap Icons from CDNs and contains custom CSS. `resources/js/app.js` is empty. `resources/css/app.css` contains Tailwind's framework import/source setup, while most styling is inline in Blade or the layout.

CDN availability and external asset loading should be considered deployment dependencies.

## Twilio / WhatsApp integration status

`twilio/sdk` is installed/declared. Application source does not:

- import or instantiate Twilio classes;
- read Twilio SID/token/from-number environment variables;
- call WhatsApp/Twilio APIs;
- process provider callbacks/webhooks;
- update delivery status from provider responses.

Therefore this is **not verified as an active WhatsApp notifier**. It is a customer/order application that records an attempted notification payload/status locally.

## Queues, jobs, events, APIs

No application jobs, events/listeners, notifications, API routes, webhooks, or broadcasts were found. Framework queue/cache tables may exist/configuration may reference database queues, but no application dispatch/listen code was found.

## Testing

Tests are placeholders:

- unit test asserts `true`;
- feature test requests `/` and asserts 200.

The feature test does not use `RefreshDatabase` or migrations. In this environment it failed against the test SQLite in-memory database because `customers` did not exist. One unit test passed. No tests cover customer/order CRUD, log creation, relationships, or validation.

## Project structure

```text
app/
  Http/Controllers/
  Models/
bootstrap/
config/
database/
  factories/
  migrations/
  seeders/
public/
resources/
  css/
  js/
  views/
routes/
tests/
```

## Setup

Requirements: PHP 8.3-compatible environment, Composer, Node/npm, and a reachable database.

The `.env.example` uses SQLite, while the checked `.env` used MySQL database `whatsapp_notifier`. Credentials are intentionally omitted here.

### Composer and frontend

```bash
cd "whatsapp-notifier"
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### SQLite example

Create `database/database.sqlite`, set:

```dotenv
DB_CONNECTION=sqlite
```

Then run migrations. The repository does not include a users-table migration, so seeder/migration completeness should be reviewed:

```bash
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

On Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

The bundled `database/database.sqlite` must not be assumed to contain the application schema; inspect/prepare it before use.

### MySQL example

Create a local database and set `.env` without committing credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<local_database>
DB_USERNAME=<local_user>
DB_PASSWORD=<local_password>
```

Then:

```bash
php artisan migrate
npm run build
php artisan serve
```

### Development

```bash
npm run dev
php artisan serve
```

Composer's `composer run dev` script starts the Laravel server, database queue listener, Pail, and Vite concurrently.

### Seeding

`DatabaseSeeder.php` creates a default `User` through a factory. Repository migrations do not include a users-table migration. Confirm users migration/schema availability before:

```bash
php artisan db:seed
```

Do not describe application data as seeded unless application seeders are added and verified.

### Tests

```bash
php artisan test
```

Current tests are placeholders and do not establish application behavior.

## Known limitations

- No verified external WhatsApp delivery.
- Twilio SDK dependency is unused.
- No authentication or authorization.
- Resource routes exist for unimplemented show/edit methods/views.
- Customer update does not validate email.
- Store/update customer_id rules do not guarantee a customer exists.
- Status fields are free text; no database enum/check.
- Order and log creation are not transactional.
- No provider callbacks or status reconciliation.
- Dashboard trends and success metrics are static.
- Placeholder tests.
- Repository migrations do not cover the live `users` table.
- CDN assets are external runtime dependencies.

## Future improvements

These are recommendations, not implemented features:

- integrate Twilio explicitly only after credentials/provider requirements are confirmed;
- add provider callback/webhook and delivery-state reconciliation;
- wrap order/log writes in a transaction;
- add `exists:customers,id`, stronger quantity/price/status rules and Form Requests;
- add customer Eloquent `hasMany(Order::class)`;
- implement or remove resource show/edit routes/views;
- add authentication/policies and ownership scoping;
- use database constraints/status enums and unique indexes where appropriate;
- add real dashboard queries and remove/label illustrative values;
- add refresh database tests and application feature tests;
- reconcile users migration/seeder.

## Developer Learning & Interview Preparation

### A. Project explanation

**30 seconds:** WASystem is a Laravel 13 customer-and-order application that also creates local WhatsApp notification log records. It uses Blade, Eloquent, MySQL, and MVC structure, but source audit does not verify an external WhatsApp/Twilio send.

**1 minute:** The app has dashboard, customer, order, and log modules. Resource routes connect to controllers and Eloquent models. Creating an order validates input, loads a customer, creates an order, assembles a message, and stores a `whatsapp_logs` row marked sent. No Twilio SDK call or provider callback is implemented. It has no verified auth/authorization and several placeholder/resource-route gaps.

**3 minutes:** Explain the request flow: `/` runs dashboard counts; customer and order CRUD use resource routes and inline controller validation; order creation uses `Order::create`, customer lookup, message assembly, and local log creation. The three application tables are customers, orders, and whatsapp_logs, with cascade foreign keys and 1-many relationships. Blade and CDN Bootstrap render views; JavaScript application code is empty. Twilio SDK is declared but not used, so cannot be claimed as an integration. The project should be described as notification-log/order management rather than confirmed WhatsApp delivery. Tests are placeholders and route/migration/auth gaps should be addressed.

### B. My technical responsibilities

Repository authorship cannot be established from source alone. Do not claim contribution to Twilio or security features that are not implemented. If personally true, you may describe responsibility for controllers/models/views/database/this workflow; verify ownership via Git history or ask a maintainer.

### C. Important concepts

For each concept: meaning, reason used, location, and actual example.

**Routing/resource routes:** Maps URLs to actions and standard CRUD routes. Used in `routes/web.php`; `Route::resource('orders', OrderController::class)`.

**MVC:** Controllers coordinate HTTP and models; Blade renders. Example: `/orders` -> `OrderController@index` -> `Order::with('customer')` -> `orders.index`.

**Eloquent ORM:** Maps models/tables. `Order::customer()` belongs to `Customer`; `WhatsappLog::order()` belongs to `Order`.

**Mass assignment:** Fillable fields allow selected bulk writes. Example `Customer` fillable name/phone/email.

**Implicit route binding:** Route parameters can resolve model instances in update/edit actions.

**Inline validation:** Controllers call `$request->validate(...)`; invalid input redirects back with errors.

**Foreign-key cascade:** deleting an order removes associated logs if foreign-key enforcement/cascade is active.

**Transactions:** An atomic operation was not implemented around order/log creation.

**Flash sessions:** controllers redirect with `success`, rendered by the layout.

**Blade:** server-side templates; `@extends('layouts.app')` composes pages.

**Eager loading:** `with('customer')`/`with('order')` loads relationships alongside primary records.

**CDNs:** Bootstrap/icons/fonts are loaded remotely in Blade; app has no local application JS.

### D. Technical interview questions

#### Project-specific (10)

1. **What does order creation do?** Creates order, loads customer, assembles message, creates local WhatsApp log, redirects.
2. **Does the app call WhatsApp/Twilio?** No verified application call exists.
3. **What is the meaning of log status `sent`?** It is a stored string/default/application value, not provider-confirmed delivery.
4. **What is eager loading used for?** Orders load customers and logs load orders.
5. **What dashboard values are real?** Counts are database counts; trend/success/recent rows contain static text.
6. **Which tables are related?** customers -> orders -> whatsapp_logs.
7. **What happens when an order is deleted?** associated logs should cascade-delete.
8. **What routes are broken/unverified?** customer/order show routes have no controller `show`; customer edit lacks a view.
9. **How are success messages shown?** session flash `success`, layout alert.
10. **Are any application jobs used?** No.

#### PHP/Laravel (5)

11. **What is mass assignment?** Laravel populates only fillable/unguarded fields.
12. **How does route-model binding work?** Laravel resolves a route parameter to an Eloquent model type-hinted by the action.
13. **What is `with()`?** Eager loading a relationship to reduce N+1 queries.
14. **How is validation handled?** Inline controller rules; no project Form Requests.
15. **What happens to invalid input?** Laravel redirects back with errors and old input generally, subject to normal framework behavior.

#### MySQL/database (5)

16. **What foreign keys exist?** orders.customer_id -> customers.id and whatsapp_logs.order_id -> orders.id.
17. **What does cascade delete mean?** dependent rows are deleted according to foreign-key action.
18. **What constraints are missing?** unique phone/email, status constraints, and stronger numeric/database checks.
19. **How should order/log creation be atomic?** proposed improvement: database transaction (not implemented).
20. **How can concurrent updates be controlled?** proposed improvement: locking/versioning/constraints based on intended invariant.

#### Real-world scenarios (5)

21. **External delivery fails after order creation:** possible improvement—log pending/failed, queue/retry, reconcile; not implemented.
22. **Two users edit same order:** no locking/versioning; proposed handling should define last-write wins or optimistic locking.
23. **Customer ID is invalid:** `exists` validation is not used; add it and handle validation.
24. **Provider returns delivered/failed:** no webhook/status model; add callback/auth and status update.
25. **Database grows:** add indexes/pagination/query review and archive strategy.

### E. Difficult interview questions

**Explain complete architecture:** Browser -> routes/web.php -> Laravel web stack -> controller -> inline validation -> Eloquent/MySQL -> Blade/redirect. No verified service/API/auth layers.

**Why Laravel?:** Say the project evidence uses Laravel MVC, routing, Blade, Eloquent, migrations, and validation. Do not claim a business reason unless you personally know it.

**Explain relationships:** Customer 1-many orders, order 1-many logs. `Order` and `WhatsappLog` reciprocal directions are declared; `Customer::orders()` is not.

**How validate input?:** Inline controller `$request->validate(...)`.

**How protect routes?:** They are not verified as protected; no app auth middleware/authorization is configured.

**How prevent unauthorized access?:** Cannot claim it; implement auth, middleware, policies/gates if requirements demand.

**How handle errors?:** Laravel/framework handling plus redirects/flash success; no custom application handling.

**How improve performance?:** indexes, eager loading, pagination, query review, caching; no project-specific performance evidence.

**What about simultaneous operations?:** no locking/transaction/constraint system for these flows.

**Most challenging part?:** only answer personally and truthfully; repository evidence cannot establish this.

### F. Weaknesses and improvements

| Issue | Risk | Improvement |
|---|---|---|
| No external WhatsApp/Twilio call | “notifier” claim unsupported | explicit provider integration, credentials/configuration, tests |
| No auth/authorization | public data mutations | auth, route middleware, policies/scoping |
| Missing show/edit implementations | route 500/missing-view risk | implement methods/views or remove resource routes |
| Weak/missing existence validation | orphan/invalid references | `exists:customers,id` and database foreign keys |
| Status free text | inconsistent states | enum/check plus allowed-value validation |
| No order/log transaction | partial writes | transaction around both writes |
| Placeholder tests | low confidence | `RefreshDatabase` and feature tests |
| Static dashboard metrics | misleading UI | real aggregate/query calculations |
| CDN assets | network/runtime dependency | local asset strategy |
| Live users vs migrations | setup/reproducibility risk | add/reconcile users migration |

## Audit discrepancies

- Twilio dependency vs no integration.
- Notification log status vs provider delivery.
- Dashboard static claims vs database counts.
- Resource routes vs missing controller/views.
- `.env.example` SQLite vs checked `.env` MySQL.
- Live `users` table vs no repository users migration.
- no application WhatsApp credentials or SDK calls found.

## Questions requiring confirmation

- Is MySQL or SQLite intended as canonical?
- Is a users/auth migration intentionally missing or should it be restored?
- Is Twilio intended; if so, which WhatsApp provider/configuration is used?
- Should missing customer/order show and customer edit routes be implemented or resource routes reduced?
- What are allowed order statuses and notification statuses?
- Who owns/contributes which parts for resume/interview claims?

## Framework documentation retained

This project uses Laravel's [routing](https://laravel.com/docs/routing), [container](https://laravel.com/docs/container), [Eloquent](https://laravel.com/docs/eloquent), [migrations](https://laravel.com/docs/migrations), [queues](https://laravel.com/docs/queues), and Blade conventions. Laravel's [documentation](https://laravel.com/docs) and [Learn](https://laravel.com/learn) resources are useful for framework concepts.

The Laravel framework is open source under the [MIT license](https://opensource.org/licenses/MIT).
