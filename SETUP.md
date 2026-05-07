# Skatemandu – Setup Guide

## Requirements

- XAMPP or Laragon (PHP 8+ recommended)
- MySQL / MariaDB

## Installation

1. Copy the `skatemandu` folder into your web root, e.g.:
   - `c:/xampp/htdocs/skatemandu` or `c:/xampp/htdocs/ecommerce/skatemandu`

2. Create a database in phpMyAdmin called `skatemandu` (or your preferred name).

3. Import the SQL file:
   - Open phpMyAdmin → select the `skatemandu` database → Import
   - Choose `database/skatemandu.sql` and execute.

4. Configure database credentials in `backend/config/db.php`:

```php
$DB_CONFIG = [
    'host' => '127.0.0.1',
    'dbname' => 'skatemandu',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
];
```

5. Visit the site in your browser:

- `http://localhost/ecommerce/skatemandu/frontend/index.php` (or adjust path as needed)

## Admin Login

Admin credentials:
- Email: `admin@skatemandu.local`
- Password: `admin123`

## Database Update

If you already have a database, run the update script:
1. Open phpMyAdmin → select `skatemandu` database → Import
2. Choose `database/update_schema.sql` and execute
3. Import `database/skatemandu.sql` for full schema and sample data

## Features

- User registration/login system
- Product catalog with sizes and variations
- Shopping cart and checkout
- Product reviews and ratings
- Admin dashboard (products, orders, users, coupons)
- Responsive design with Nepali/English toggle
- NPR currency formatting
- SEO meta tags
- Size selection for products

## Testing URLs

- Frontend: `http://localhost/ecommerce/skatemandu/frontend/index.php`
- Admin: `http://localhost/ecommerce/skatemandu/admin/login.php`
- Products: `http://localhost/ecommerce/skatemandu/frontend/products.php`
- Cart: `http://localhost/ecommerce/skatemandu/frontend/cart.php`
