# Order Management API

A RESTful API built with Laravel 13, PHP 8.3, and MySQL for managing products and orders.

## Requirements

- PHP 8.3
- Composer
- MySQL
- Laravel 13
- Redis

## Redis Setup

Make sure Redis server is running:
- For Laragon: Menu → Redis → Start
- Default host: `127.0.0.1:6379`
- Default port: `6379`

If Redis is not available, you can use:
```env
CACHE_STORE=file
```
*(for local development only)*

## Installation

1. Clone the repository
```bash
git clone <your-repo-url>
cd order-management
```

2. Install dependencies
```bash
composer install
```

3. Copy environment file
```bash
cp .env.example .env
```

4. Generate application key
```bash
php artisan key:generate
```

5. Configure `.env` file
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=order_management
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=redis
QUEUE_CONNECTION=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@ordermanagement.com
MAIL_FROM_NAME="Order Management"
```

6. Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed
```

7. Start the server
```bash
php artisan serve
```

8. Start queue worker
```bash
php artisan queue:work
```

## API Endpoints

### Authentication
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | /api/register | Register user | No |
| POST | /api/login | Login user | No |
| POST | /api/logout | Logout user | Yes |

### Products
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | /api/products | List products | Yes |
| POST | /api/products | Create product | Yes |
| GET | /api/products/{id} | Get product | Yes |
| PUT | /api/products/{id} | Update product | Yes |
| DELETE | /api/products/{id} | Delete product | Yes |

### Orders
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | /api/orders | Create order | Yes |
| GET | /api/orders | Get user orders | Yes |
| GET | /api/orders/{id} | Get order details | Yes |

### Authentication Usage

This API uses Laravel Sanctum for token-based authentication.
After login, a token is returned. This token must be included in request headers to access protected routes.

Header Format:
Authorization: Bearer {token}

Example:
Authorization: Bearer 1|abcxyz123token

Notes:
- Token is generated after login
- Required for all protected routes
- Logout will invalidate the token

### Business Logic
- Stock check before order placement
- Stock reduction after order
- Total price calculation
- Order items saved
- Order status: pending → processing → completed

## R&D Features

### 1. Redis Caching
Products are cached using Laravel Cache with dynamic cache keys based on search filters.
```php
$cacheKey = 'products_' . md5(json_encode($request->all()));
$products = Cache::remember($cacheKey, 60, function () { ... });
```

### 2. Rate Limiting
API is rate limited to 60 requests per minute per user/IP.
```php
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});
```

### 3. Queue for Order Processing
Orders are processed asynchronously using Laravel Queue.
```bash
php artisan queue:work
```

### 4. Email Notification
Email notification is sent after order is placed successfully via Queue Job.
Email is logged in `storage/logs/laravel.log` (MAIL_MAILER=log)

### 5. Product Search Filters

The products API supports filtering using query parameters.

These filters can be used individually or combined to refine the product list.

#### Available Filters:
- `search` → Filter products by name (partial match)
- `min_price` → Filter products with price greater than or equal to given value
- `max_price` → Filter products with price less than or equal to given value

#### Examples:

- GET /api/products?search=iPhone
- GET /api/products?min_price=1000
- GET /api/products?max_price=50000
- GET /api/products?search=phone&min_price=1000&max_price=50000

## Running Tests

```bash
php artisan test
```

### Test Coverage
- ✅ Product CRUD Tests
- ✅ Order Creation Test
- ✅ Insufficient Stock Test
- ✅ User Orders Test