# eshopper Technical Documentation

## Project Goal

Build a Laravel ecommerce application with two portal experiences:

- Customer portal on `eshopper.test`
- Admin portal on `admin.eshopper.test`

Both portals use separate Laravel session cookie names through `PortalSessionMiddleware`, so admin and customer browser sessions do not collide.

## Local Runtime

Use the existing XAMPP stack:

- PHP: `D:\Xampp\php\php.exe`
- MySQL: XAMPP MySQL
- Database name: `eshopper`

No separate PHP or MySQL installation is required.

## Domain Setup

Add these host entries when ready to preview domains:

```text
127.0.0.1 eshopper.test
127.0.0.1 admin.eshopper.test
```

The app also has non-domain fallback routes for previewing customer pages on localhost.

## Architecture

- `routes/web.php`: customer routes, admin routes, domain routes, Ajax endpoint
- `app/Http/Middleware/PortalSessionMiddleware.php`: switches session cookie names per portal
- `app/Http/Controllers/CustomerController.php`: customer pages
- `app/Http/Controllers/AdminController.php`: admin pages
- `app/Http/Controllers/AjaxController.php`: all Ajax submissions and exports
- `public/css/style.css`: full design system and page styling
- `public/js/app.js`: Ajax form handling and admin action requests
- `resources/views/layouts`: separate customer/admin layout shells
- `resources/views/customer`: customer portal pages
- `resources/views/admin`: admin portal pages

## Ajax Rule

All form-like actions submit through:

```text
/ajax/{action}
```

Current Ajax actions:

- `login`
- `signup`
- `forgot-password`
- `save-resource`
- `trash-resource`
- `restore-resource`
- `delete-resource`
- `bulk-delete`
- `ban-resource`
- `save-legal`
- `save-settings`
- `export`

## Design System

The design system is centralized in `public/css/style.css`.

- Customer portal: editorial ecommerce storefront style, product grids, category/brand tiles, social icons, legal footer links
- Admin portal: dense operational layout with sidebar navigation, cards, tables, status pills, editor panels, and action bars
- Blade templates do not contain `<style>` tags

## Completed Checklist

- [x] Laravel application scaffold created as `eshopper`
- [x] XAMPP PHP selected as runtime
- [x] Separate admin/customer domain config added
- [x] Separate admin/customer session cookie middleware added
- [x] Customer Home page added
- [x] Customer Products page added
- [x] Customer Categories page added
- [x] Customer Brands page added
- [x] Customer Login page added
- [x] Customer Sign Up page added
- [x] Customer Forgot Password page added
- [x] Customer legal pages added: Privacy Policy, Terms of Services, Return Policy
- [x] Customer social media icons added
- [x] Admin dashboard with cards added
- [x] Admin Products page added: list, add/edit panel, trash, permanent delete, bulk delete, export controls
- [x] Admin Customers page added: list, add/edit panel, trash, ban, permanent delete, export controls
- [x] Admin Categories page added: list, add/edit panel, trash, ban, permanent delete, export controls
- [x] Admin Brands page added: list, add/edit panel, trash, ban, permanent delete, export controls
- [x] Admin legal content manager added
- [x] Admin Transactions page added
- [x] Admin Order Management page added
- [x] Admin Users Management page added for Administrators and Managers
- [x] Admin Settings page added for logo, social media, currencies, countries, delivery charges
- [x] `AjaxController.php` added for all Ajax submissions
- [x] External CSS file added
- [x] Technical documentation added

## Backend Progress

- [x] Finish Composer install/autoload generation
- [x] Generate application key
- [x] Create MySQL database `eshopper`
- [x] Add migrations for products, customers, categories, brands, legal pages, orders, transactions, users, settings, and audit logs
- [x] Add Eloquent models for products, customers, categories, brands, legal pages, orders, transactions, settings, and audit logs
- [x] Add starter seed data for catalogue, legal pages, one customer, one order, one transaction, and storefront settings
- [x] Connect customer/admin listing pages to Eloquent reads with static fallback before migration
- [x] Add PHPUnit feature coverage for migration, seed data, and database-backed page rendering
- [ ] Add authentication and authorization
- [ ] Add validation classes for Ajax actions
- [ ] Add file upload storage for logo and product images
- [ ] Add export filters and real CSV/XLSX export data
- [ ] Preview pages before final design approval
- [ ] Git/GitHub commit flow, intentionally deferred

## Suggested Missing Features

- Product inventory and stock alerts
- Product image gallery and variant management
- Coupons, promotions, and campaign scheduling
- Cart, checkout, and payment gateway integration
- Address book and customer order history
- Shipment tracking and return merchandise authorization
- Role-based permissions for administrators and managers
- Admin activity audit logs
- Email/SMS notification templates
- SEO metadata controls for products, categories, brands, and legal pages
- Multi-currency pricing rules
- Tax configuration
- Reports for sales, customers, inventory, and abandoned carts
- API rate limiting and CSRF/session hardening for production
