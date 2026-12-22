# UR-Plastic E-Commerce Website

A collaborative academic e-commerce project for cosmetic and medical packaging products, developed for the E-Business course at Universitas Multimedia Nusantara.

## Project Overview

The project explores how a packaging supplier can reach business and individual customers through an online storefront. It combines product discovery, purchasing workflows, customer account management, and administrative operations in a single web application.

| Detail | Information |
| --- | --- |
| Course | E-Business |
| Semester | 4 |
| Year | 2026 |
| Project type | Group academic project |
| Platform | Web application |

## Features

### Customer Interface
- Product catalog with search, categories, and product details.
- Registration, login, and customer profile management.
- Shopping cart, shipping information, order notes, and promotional codes.
- Simulated QRIS and virtual account checkout.
- Order history, notifications, product reviews, and product requests.

### Administration
- Dashboard for monitoring store activities.
- Product, category, and promotion management.
- Customer and order management, including order status updates.
- Customer notification management.

## Technology Stack

| Layer | Tools |
| --- | --- |
| Backend | PHP, Laravel 9 |
| Frontend | Blade, HTML, CSS, JavaScript |
| Database | MySQL, Eloquent ORM |
| Design | Figma |
| Development | Composer, Laravel Mix, VS Code |

## Application Workflow

```text
Browse catalog → Select product → Add to cart → Checkout
    → Simulate payment → View order history

Administrator → Manage catalog, promotions, customers and orders
```

## Project Scope

This website was developed as a team-based academic prototype, not as a production storefront. The payment workflow is a simulation and does not process real transactions.

The repository now includes a sanitized copy of the Laravel source code, database migrations, Blade templates, selected product images and sample seed data. Original credentials, customer records, academic submissions, local logs, unreviewed uploads, and development tunnel executables are excluded. Contact details have been replaced with demonstration placeholders, and payment screens must not be used for real transactions.


## Local setup

This is a coursework prototype for local demonstration only. Use PHP compatible with the locked Composer dependencies, Composer, and a local MySQL database. Do not expose the application to the public internet.

1. Clone the repository and install its PHP dependencies.
   ```bash
   git clone https://github.com/kevinaugusta/ur-plastic-ecommerce.git
   cd ur-plastic-ecommerce
   composer install
   ```
2. Copy `.env.example` to `.env` (PowerShell: `Copy-Item .env.example .env`). Generate an application key.
   ```bash
   php artisan key:generate
   ```
3. Create an empty local MySQL database named `ur_plastic_demo` and configure its credentials in your local `.env`. If you need administrator access, set `DEMO_ADMIN_EMAIL` and a strong `DEMO_ADMIN_PASSWORD` before seeding.
4. Create the schema and populate the synthetic catalog, users and orders.
   ```bash
   php artisan migrate --seed
   php artisan serve --host=127.0.0.1
   ```
5. Open `http://127.0.0.1:8000`. Register a new demonstration customer account using synthetic details.

The main stylesheet and selected catalog assets are included in `public/`. If editing the Laravel Mix assets, use `npm install` and `npm run dev`.

## Source structure

| Directory | Purpose |
| --- | --- |
| `app/` | Models, controllers, middleware and application logic |
| `resources/views/` | Customer and administration Blade templates |
| `routes/` | Application routes |
| `database/` | Schema migrations and synthetic demonstration seed data |
| `public/` | Stylesheets, branding and selected catalog images |
| `tests/` | Original project test scaffold |

PHP source syntax was checked while preparing this portfolio copy. Database migrations, the full application, browser workflows and automated tests have not been run against the sanitized version. It is not production-ready.

## Project documentation

The following documentation is based on the original final report and contains only public-safe summaries of the group project:

- [System design, conceptual object relationships and user workflow](docs/system-design.md)
- [Customer and administrator feature map](docs/interface-feature-map.md)
- [Functional testing scope and security boundaries](docs/testing-and-scope.md)

The original academic submission contains personal identifiers and is not included. The diagrams above and in the linked documents are explanatory summaries, not original UML exports.
