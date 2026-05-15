# UniStay Boarding House Management System

Laravel Web Development Final Project for Group 5.

## Team Members

- Engaña, Riel Jake
- Escala, Joshua G
- Reboquio Jr., Albert E

## Description

This system helps boarding house or dormitory owners manage rooms, tenants, billing, payments, maintenance requests, reports, and tenant self-service access.

## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Blade templates
- Tailwind CSS through Vite
- Eloquent ORM

## Setup

1. Install PHP dependencies:
   ```bash
   composer install
   ```

2. Install frontend dependencies:
   ```bash
   npm install
   ```

3. Copy and configure the environment file:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Set your database values in `.env`. Example:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravelpractice
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

5. Run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

6. Build assets:
   ```bash
   npm run build
   ```

7. Start the application:
   ```bash
   php artisan serve
   ```

## Demo Accounts to Use

Use these seeded accounts after running:

```bash
php artisan migrate:fresh --seed
```

| Role | Email | Password | Access |
| --- | --- | --- | --- |
| Admin / Owner | `admin@example.com` | `password` | Full access to dashboard, rooms, tenants, bills, payments, maintenance, reports, and users |
| Tenant | `tenant@example.com` | `password` | Tenant portal access to own bills, payments, and maintenance requests |

Login page:

```text
http://127.0.0.1:8000/login
```

If port `8000` is already in use, use the port shown by `php artisan serve`.

## Feature Checklist

- Room CRUD with status/type/floor filtering and photo upload
- Tenant CRUD with user account linking and room assignment
- Pending tenant registration approval from Admin Users
- Automatic reserved tenant record creation when a pending tenant user is approved
- Room capacity enforcement and automatic occupancy status updates
- Monthly bill creation and bulk monthly bill generation
- Partial and full payment tracking
- Automatic bill status updates for pending, paid, and overdue bills
- Tenant billing history
- Maintenance request filing and admin resolution workflow
- Admin dashboard with occupancy, revenue, overdue, and maintenance metrics
- Reports for room availability, income, tenants, billing, and maintenance
- Tenant and billing CSV exports
- Manual authentication with admin and tenant roles
- Role-based route middleware
- Admin user management

## Route Overview

Public:
- `/`
- `/login`
- `/register`

Admin:
- `/admin/dashboard`
- `/admin/rooms`
- `/admin/tenants`
- `/admin/bills`
- `/admin/payments`
- `/admin/maintenance-requests`
- `/admin/reports`
- `/admin/users`

Tenant:
- `/tenant/dashboard`
- `/tenant/bills`
- `/tenant/payments`
- `/tenant/maintenance-requests`

## Quality Check Commands

```bash
php artisan migrate:fresh --seed
php artisan route:list
php artisan test
npm run build
php artisan serve
```
"# Boarding-House-Management-System" 
