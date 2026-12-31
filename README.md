# Mini Inventory Management

A lightweight, modern web-based **Mini Inventory Management** application built with **Laravel** and **Bootstrap 5**. Designed for clarity, fast performance, smooth micro-interactions, and clean MVC architecture without heavy frontend dependencies.

**Desktop Screenshot**

![Login Form](public/assets/ss/login-form.png)

![Dashboard](public/assets/ss/dashboard.png)

![Stock Form](public/assets/ss/stock-form.png)

**Mobile Screenshot**

![Login Form](public/assets/ss/mobile-login.jpeg)

![Dashboard](public/assets/ss/mobile-dashboard.jpeg)

![Stock Form](public/assets/ss/mobile-stock-form.jpeg)

---

## Key Features

- **User Authentication**
  - Session-based **Sign In**, **Create Account (Register)**, and **Sign Out** with Form Request validation, password visibility toggle, and `auth` / `guest` route protection.
- **Real-Time Inventory Dashboard**
  - KPI summary cards for **Total Categories**, **Total Products**, **Units in Stock & Total Valuation**, and **Low Stock Items**.
  - **Low Stock Watchlist** highlighting items at or below their minimum stock threshold, alongside **Recent Stock Movements**.
- **Category Management (CRUD)**
  - Create, update, and delete product categories with automatic unique `slug` generation.
  - Search by category name or description, Bootstrap 5 pagination, product count badges, and foreign-key deletion protection when a category still has products.
- **Product Management (CRUD)**
  - Manage SKU codes (automatically normalized to uppercase), searchable category selection, unit suggestions, unit pricing, stock valuation, and minimum stock alert thresholds.
  - Multi-criteria filtering (search by name/SKU, filter by category, filter by stock status: *Low Stock* / *Out of Stock*) with query-string-preserving pagination.
  - Dedicated **Product Details** page displaying item specifications and chronological stock movement history.
  - Automatic initial *Stock In* audit entry when creating a product with initial stock greater than zero.
- **Stock In & Stock Out Tracking**
  - Record incoming stock replenishments (**Stock In**) and outgoing deductions (**Stock Out**) with reference numbers, dates, and notes.
  - Atomic stock updates using `DB::transaction()` and `lockForUpdate()` row locking, with server-side and live client-side validation preventing negative stock balances.
  - Searchable product selector (by name or SKU) with live **Projected Stock Balance** calculation, plus history filtering and pagination.
- **Bilingual Localization (EN / ID) & Exchange Rate Master Data**
  - Instant top-bar toggle between **English (`EN · $`)** and **Bahasa Indonesia (`ID · Rp`)**, translating all menus, forms, flash alerts, pagination, validation messages, dates, and error pages.
  - Automatic currency formatting and bidirectional conversion between **US Dollar (`$1,250.50`)** and **Indonesian Rupiah (`Rp 20.008.000`)**.
  - Dedicated **Exchange Rates Master Data** module (`USD → IDR`) featuring CRUD management, one-click active rate switching, and an interactive two-way currency calculator.
- **Lightweight Micro-Animations & Custom Error Pages**
  - Zero-dependency CSS & Vanilla JS enhancements: staggered card entrances, tactile button ripples, double-submit prevention spinners, custom searchable dropdowns with keyboard navigation, and animated confirmation modals.
  - Clean, user-friendly custom error views for `403`, `404`, `419`, `500`, and `503` HTTP responses.
- **Realistic Database Seeders**
  - Pre-configured seeders generating 2 demo user accounts, default active exchange rate, 5 inventory categories, **20 realistic products** (including low-stock items), and synchronized initial stock movement records.

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade Templates, Bootstrap 5.3, Bootstrap Icons, Vanilla CSS & JavaScript
- **Database:** MySQL / MariaDB (or SQLite)

---

## Project Structure Highlights

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   ├── ExchangeRateController.php
│   │   ├── LocaleController.php
│   │   ├── ProductController.php
│   │   └── StockMovementController.php
│   ├── Middleware/
│   │   └── SetLocale.php
│   └── Requests/
│       ├── Auth/            (LoginRequest, RegisterRequest)
│       ├── Category/        (StoreCategoryRequest, UpdateCategoryRequest)
│       ├── ExchangeRate/    (StoreExchangeRateRequest, UpdateExchangeRateRequest)
│       ├── Product/         (StoreProductRequest, UpdateProductRequest)
│       └── StockMovement/   (StoreStockMovementRequest)
├── Models/
│   ├── Category.php
│   ├── ExchangeRate.php
│   ├── Product.php
│   ├── StockMovement.php
│   └── User.php
└── Support/
    └── Currency.php
database/
├── migrations/              (Users, Categories, Products, Stock Movements, Exchange Rates)
└── seeders/                 (User, ExchangeRate, Category, 20 realistic Products, StockMovement)
lang/
├── id/                      (Indonesian validation & pagination messages)
└── id.json                  (Indonesian UI translations)
public/assets/
├── css/app.css              (Modern theme & GPU-accelerated transitions)
└── js/app.js                (Ripples, searchable selects, modals, form guards)
resources/views/
├── auth/                    (Login & Register)
├── categories/              (Index, Create, Edit, Form partial)
├── dashboard/               (KPI overview, watchlist, recent movements)
├── errors/                  (403, 404, 419, 500, 503 custom pages)
├── exchange-rates/          (Master exchange rate CRUD & simulator)
├── layouts/                 (Authenticated app shell & guest layout)
├── partials/                (Flash alerts & language/currency switcher)
├── products/                (Index, Create, Edit, Show, Form partial)
└── stock-movements/         (History list & live-preview entry form)
```

---

## Database Schema Overview

| Table | Key Columns | Purpose |
| :--- | :--- | :--- |
| `users` | `id`, `name`, `email`, `password` | Authenticated staff & admin accounts |
| `categories` | `id`, `name`, `slug`, `description` | Product classification groups |
| `products` | `id`, `category_id`, `sku`, `name`, `unit`, `price`, `stock`, `min_stock`, `description` | Master product catalog & current stock balance |
| `stock_movements` | `id`, `product_id`, `user_id`, `type` (`in`/`out`), `quantity`, `reference`, `movement_date`, `notes` | Chronological stock in/out audit trail |
| `exchange_rates` | `id`, `base_currency`, `target_currency`, `rate`, `effective_date`, `is_active`, `notes`, `updated_by` | Master USD to IDR conversion rates |

---

## Requirements

- **PHP** >= 8.3 (with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` extensions)
- **Composer** 2.x
- **MySQL** 8.0+ / **MariaDB** 10.4+ (e.g., via XAMPP, Laragon, or standalone MySQL)

---

## Installation Guide

### 1. Clone the Repository

```bash
git clone <your-repository-url> inventory-pos
cd inventory-pos
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment Variables

Copy `.env.example` to `.env` and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

*(On Windows Command Prompt / PowerShell, you can use `copy .env.example .env`.)*

Update your database credentials in `.env`:

```env
APP_NAME="Mini Inventory"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory-pos
DB_USERNAME=root
DB_PASSWORD=

USD_TO_IDR_RATE=16000
```

Create an empty MySQL database named `inventory-pos` (via phpMyAdmin or MySQL CLI).

### 4. Run Migrations and Seed Dummy Data

Run all database migrations and populate the **20 realistic dummy products**, categories, exchange rate, stock movements, and demo accounts:

```bash
php artisan migrate --seed
```

### 5. Start the Application

**Option A — Using Laravel's Built-in Development Server:**

```bash
php artisan serve
```

Open **`http://localhost:8000`** in your browser.

**Option B — Using XAMPP Apache:**

Place the project inside `htdocs/inventory-pos`, ensure **Apache** and **MySQL** are running in the XAMPP Control Panel, set `APP_URL=http://localhost/inventory-pos/public` in `.env`, and visit:

**`http://localhost/inventory-pos/public`**

---

## Default Demo Credentials

After running `php artisan migrate --seed`, you can sign in using either demo account (or register a new account from `/register`):

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@inventory.test` | `password` |
| **Warehouse Staff** | `staff@inventory.test` | `password` |

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
