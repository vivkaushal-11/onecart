# OneCart Ecommerce Application Generation Prompt

Create a complete ecommerce web application with an admin panel, customer panel, product browsing pages, cart, checkout, thank-you page, and customer dashboard.

The application should be called OneCart.

Build a clean, modern, responsive ecommerce experience suitable for desktop and mobile users. The app should include both customer-facing pages and admin-facing management tools.

## Core Requirements

### 1. Public / Customer-Facing Pages

Create the following pages:

- Home page
- Product listing page
- Product detail page
- Cart page
- Checkout page
- Thank-you / order confirmation page
- Customer login page
- Customer registration page
- Customer dashboard
- Customer orders page
- Customer profile page
- Customer address management page
- Contact page
- About page
- FAQ page
- Privacy policy page
- Terms and conditions page

The home page should include:

- Header with logo, navigation, search bar, cart icon, login/account link
- Hero/banner section
- Featured categories
- Featured products
- New arrivals
- Best-selling products
- Promotional section
- Footer with useful links and contact details

The product listing page should include:

- Product grid
- Product image
- Product name
- Price
- Discount price if available
- Add to cart button
- View details button
- Category filter
- Price filter
- Search filter
- Sort by price, newest, popularity

The product detail page should include:

- Product images
- Product title
- Product price
- Discount price
- Product description
- Available stock
- Quantity selector
- Add to cart button
- Buy now button
- Related products section

### 2. Cart and Checkout Flow

The cart page should allow customers to:

- View added products
- Increase or decrease quantity
- Remove items
- See subtotal
- See shipping cost
- See total amount
- Proceed to checkout

The checkout page should collect:

- Customer name
- Email
- Phone number
- Shipping address
- Billing address
- Payment method
- Order notes

Important safety feature:

Before the customer makes payment, the system must create a pending order in the database.

Checkout flow should work like this:

1. Customer fills checkout form.
2. Customer clicks "Place Order".
3. System creates an order with status `pending_payment`.
4. System stores all order items, customer details, address, total amount, and selected payment method.
5. Customer is then redirected to payment.
6. If payment succeeds, update order status to `paid` or `processing`.
7. If payment fails, keep order status as `payment_failed`.
8. If customer abandons payment, keep order status as `pending_payment`.

This is important so the admin can see incomplete or abandoned checkout orders and contact the customer for support.

Order statuses should include:

- `pending_payment`
- `payment_failed`
- `paid`
- `processing`
- `shipped`
- `delivered`
- `cancelled`
- `refunded`

The thank-you page should show:

- Order number
- Order status
- Customer details
- Ordered products
- Total amount
- Payment status
- Message confirming the order

### 3. Customer Dashboard

Create a customer dashboard with:

- Dashboard overview
- Recent orders
- Order history
- Order details page
- Profile information
- Edit profile
- Saved addresses
- Change password
- Logout

Customer should be able to:

- View all orders
- View individual order details
- See payment status
- See shipping status
- Update profile
- Manage addresses

### 4. Admin Panel

Create a complete admin panel with secure login.

Admin dashboard should include:

- Total orders
- Pending payment orders
- Paid orders
- Processing orders
- Completed orders
- Total customers
- Total products
- Total revenue
- Recent orders
- Low stock products

Admin should be able to manage:

Products:

- Add product
- Edit product
- Delete product
- Upload product image
- Set price
- Set discount price
- Set stock quantity
- Assign category
- Mark product as active/inactive

Categories:

- Add category
- Edit category
- Delete category
- Category image
- Category status

Orders:

- View all orders
- View pending payment orders
- View failed payment orders
- View paid orders
- View order details
- Update order status
- Update payment status
- Cancel order
- Add admin notes
- Contact customer using stored phone/email

Customers:

- View all customers
- View customer profile
- View customer order history
- Block/unblock customer if needed

Admin order detail page should show:

- Order ID
- Customer name
- Email
- Phone
- Shipping address
- Billing address
- Products ordered
- Quantity
- Price
- Subtotal
- Shipping cost
- Total amount
- Payment method
- Payment status
- Order status
- Admin notes
- Date and time of order creation

### 5. Payment Safety and Recovery Features

Implement order-first payment flow.

The system must never wait until successful payment to create the order.

Every checkout attempt should create a trackable order record before payment starts.

Admin should have a dedicated page called "Pending Payments" where they can see customers who started checkout but did not complete payment.

Pending payment records should include:

- Customer name
- Phone number
- Email
- Cart items
- Total amount
- Created date/time
- Payment method
- Current status

Add a feature for admin notes so staff can write follow-up notes like:

- "Customer contacted"
- "Payment link resent"
- "Customer wants COD"
- "Order cancelled by customer"

### 6. Database Tables

Create database structure for:

- `users`
- `admins`
- `customers`
- `products`
- `categories`
- `carts`
- `cart_items`
- `orders`
- `order_items`
- `payments`
- `addresses`
- `admin_notes`

Suggested order fields:

- `id`
- `order_number`
- `customer_id`
- `customer_name`
- `customer_email`
- `customer_phone`
- `shipping_address`
- `billing_address`
- `subtotal`
- `shipping_cost`
- `total_amount`
- `payment_method`
- `payment_status`
- `order_status`
- `notes`
- `created_at`
- `updated_at`

Suggested payment fields:

- `id`
- `order_id`
- `payment_gateway`
- `transaction_id`
- `payment_status`
- `amount`
- `paid_at`
- `created_at`
- `updated_at`

### 7. Security Requirements

Add basic security features:

- Password hashing
- CSRF protection
- Form validation
- Admin authentication
- Customer authentication
- Role-based access control
- Input sanitization
- Secure order ownership checks so customers can only view their own orders
- Admin-only access for admin panel
- Do not expose sensitive payment details
- Validate stock before placing order
- Prevent negative quantities
- Prevent direct price manipulation from frontend

### 8. UI Requirements

Use a professional ecommerce layout.

Design should be:

- Clean
- Responsive
- Easy to navigate
- Mobile-friendly
- Fast-loading
- User-friendly for both customers and admins

Admin panel should be practical and dashboard-style, with sidebar navigation and tables for managing products, orders, and customers.

Customer panel should be simple and focused on orders, profile, and addresses.

### 9. Additional Features

Include:

- Search products
- Product categories
- Cart persistence for logged-in users
- Guest checkout if possible
- Order number generation
- Stock reduction after successful payment or confirmed order
- Email-ready structure for order confirmation
- Basic validation messages
- Empty cart state
- Empty order history state
- 404 page

### 10. Expected Output

Generate the complete application code with:

- Frontend pages
- Backend logic
- Database migrations/schema
- Models
- Controllers
- Routes
- Authentication
- Admin panel
- Customer dashboard
- Cart and checkout flow
- Order-first payment safety flow
- Clean folder structure
- Setup instructions

The final application should allow a customer to browse products, add products to cart, checkout, create an order before payment, complete or fail payment, view their dashboard, and allow admin to manage products, customers, orders, and pending payments.
