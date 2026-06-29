# OneCart

OneCart is a single-vendor ecommerce web application built with Laravel for learning and portfolio use. It is designed like a practical online store where customers can browse products, view categories, track orders, and use a customer dashboard, while the admin side manages ecommerce operations.

## Project Goal

This project is not trying to copy a full marketplace like Amazon. It focuses on a simpler and realistic single-vendor flow: one store owner sells products across multiple categories, and customers can place and track their own orders.

## Main Features

- Modern customer homepage with hero banner, categories, deals, featured products, trust highlights, new arrivals, and footer
- Product, category, and brand browsing pages
- Customer dashboard with overview, order history, transaction history, profile, and settings pages
- Order details page with customer information, delivery address, ordered items, payment status, and order status
- Admin portal routes for dashboard, products, customers, categories, brands, legal pages, transactions, orders, users, and settings
- Payment precaution concept: an order ID is generated before payment so customer and admin can communicate even if payment fails or is interrupted

## Important User Flow

OneCart follows a safer checkout idea:

1. Customer clicks Pay Now.
2. System creates an order record first.
3. A unique order ID is generated, for example `OC-2026-0001`.
4. Order status becomes `Payment Pending`.
5. Customer continues to payment.
6. If payment succeeds, payment status becomes `Paid`.
7. If payment fails or closes, the saved order ID can still be used for support by phone or email.

## Tech Stack

- Laravel 12
- PHP 8.2
- MySQL
- HTML, Blade, CSS, JavaScript
- XAMPP on Windows 11

## Local URLs

When running through XAMPP with the project placed inside `htdocs/ecommercepage`, use:

```text
Customer site: http://localhost/ecommercepage/public
Admin portal:  http://localhost/ecommercepage/public/admin
Dashboard:     http://localhost/ecommercepage/public/dashboard
```

## Customer Dashboard Pages

```text
/dashboard
/dashboard/orders
/dashboard/orders/OC-2026-0001
/dashboard/transactions
/dashboard/profile
/dashboard/settings
```

## Setup on Windows with XAMPP

1. Place the project folder here:

```text
C:\xampp\htdocs\ecommercepage
```

2. Start Apache and MySQL from XAMPP Control Panel.

3. Create a MySQL database:

```text
onecartdb
```

4. Copy the environment file:

```powershell
copy .env.example .env
```

5. Update `.env` for XAMPP:

```env
APP_NAME=OneCart
APP_URL=http://localhost/ecommercepage/public
CUSTOMER_DOMAIN=localhost
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=onecartdb
DB_USERNAME=root
DB_PASSWORD=
```

6. Install PHP dependencies:

```powershell
D:\Xampp\php\php.exe composer.phar install
```

7. Generate Laravel app key:

```powershell
D:\Xampp\php\php.exe artisan key:generate
```

8. Run migrations if database tables are needed:

```powershell
D:\Xampp\php\php.exe artisan migrate
```

## Current Status

The current version is a portfolio-ready frontend and route structure for the customer shopping experience and customer dashboard. Some data is still sample/static data, which is useful for UI planning and learning before connecting the full login, cart, checkout, payment gateway, and database-backed order flow.

## Future Improvements

- Real customer authentication
- Database-backed cart
- Checkout form connected to orders table
- Payment gateway integration
- Admin order management workflow
- Email notifications for order and payment status
- Product image upload from admin panel
- Better search and filters

## Author

Built by Vivaan Kaushal as a Laravel ecommerce learning and portfolio project.
