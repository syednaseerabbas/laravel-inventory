# Laravel 11 Inventory Management System

A complete RESTful API inventory management system built with Laravel 11, featuring authentication, role-based access control (RBAC), and comprehensive inventory tracking.

## Features

### 🔐 Authentication & Authorization
- **Laravel Sanctum** for API authentication
- **Three user roles**: Admin, Manager, Viewer
- **Role-based permissions** for all endpoints
- **Secure password hashing** with bcrypt

### 📦 Core Modules
- **Products** - Full CRUD with SKU tracking, stock levels, categories
- **Suppliers** - Manage supplier information and relationships
- **Categories** - Organize products with hierarchical categories
- **Transactions** - Track stock movements (in/out/adjustments)
- **Users** - Admin-only user management interface
- **Dashboard** - Analytics and insights API endpoints

### 📊 Analytics & Reporting
- Dashboard statistics (total products, low stock, inventory value)
- Category distribution analysis
- Transaction trends over time
- Top products by value
- Low stock alerts

## Tech Stack

- **Laravel 11** - PHP framework
- **MySQL/SQLite** - Database
- **Laravel Sanctum** - API authentication
- **RESTful API** - JSON responses
- **Eloquent ORM** - Database abstraction

## Prerequisites

- PHP >= 8.2
- Composer
- MySQL 8.0+ or SQLite
- (Optional) Node.js & NPM for frontend

## Installation

### 1. Clone or Download the Project

```bash
cd laravel-inventory
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

**Option A: SQLite (Recommended for development)**
```env
DB_CONNECTION=sqlite
```

Create the database file:
```bash
touch database/database.sqlite
```

**Option B: MySQL**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This will create all tables and populate them with sample data including 3 default users.

### 6. Start the Development Server

```bash
php artisan serve
```

Your API will be available at `http://localhost:8000`

## Default User Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@inventory.com | admin123 |
| Manager | manager@inventory.com | manager123 |
| Viewer | viewer@inventory.com | viewer123 |

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication

All endpoints (except login) require authentication using Laravel Sanctum tokens.

**Login**
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@inventory.com",
  "password": "admin123"
}

Response:
{
  "user": { ... },
  "token": "1|abc123..."
}
```

**Use Token in Requests**
```http
Authorization: Bearer {token}
```

### Endpoints

#### Authentication
- `POST /api/login` - Login and get token
- `POST /api/logout` - Logout (invalidate token)
- `GET /api/me` - Get current user info

#### Dashboard & Analytics
- `GET /api/dashboard/stats` - Overall statistics
- `GET /api/dashboard/category-distribution` - Products by category
- `GET /api/dashboard/transaction-trends?days=30` - Transaction trends
- `GET /api/dashboard/top-products?limit=10` - Top products by value
- `GET /api/dashboard/low-stock-alert` - Products below reorder level

#### Products
- `GET /api/products` - List all products
- `GET /api/products?search=mouse` - Search products
- `GET /api/products/{id}` - Get single product
- `POST /api/products` - Create product (Admin/Manager)
- `PUT /api/products/{id}` - Update product (Admin/Manager)
- `DELETE /api/products/{id}` - Delete product (Admin only)
- `GET /api/products/low-stock` - Get low stock products

#### Suppliers
- `GET /api/suppliers` - List all suppliers
- `GET /api/suppliers/{id}` - Get single supplier
- `POST /api/suppliers` - Create supplier (Admin/Manager)
- `PUT /api/suppliers/{id}` - Update supplier (Admin/Manager)
- `DELETE /api/suppliers/{id}` - Delete supplier (Admin only)

#### Categories
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}` - Get single category
- `POST /api/categories` - Create category (Admin/Manager)
- `PUT /api/categories/{id}` - Update category (Admin/Manager)
- `DELETE /api/categories/{id}` - Delete category (Admin only)

#### Transactions
- `GET /api/transactions` - List all transactions
- `GET /api/transactions/{id}` - Get single transaction
- `GET /api/transactions/recent` - Transactions in last 24 hours
- `POST /api/transactions` - Create transaction (Admin/Manager)

#### Users (Admin Only)
- `GET /api/users` - List all users
- `GET /api/users/{id}` - Get single user
- `POST /api/users` - Create user
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

### Request Examples

**Create Product**
```http
POST /api/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Wireless Keyboard",
  "sku": "ELEC-003",
  "category_id": 1,
  "quantity": 50,
  "reorder_level": 15,
  "unit_price": 49.99,
  "supplier_id": 1,
  "description": "Bluetooth mechanical keyboard"
}
```

**Create Transaction**
```http
POST /api/transactions
Authorization: Bearer {token}
Content-Type: application/json

{
  "product_id": 1,
  "type": "in",
  "quantity": 100,
  "reason": "New stock arrival"
}

Types: "in" (stock in), "out" (stock out), "adjustment" (set quantity)
```

## Role Permissions

| Resource | Admin | Manager | Viewer |
|----------|-------|---------|--------|
| **Products** | CRUD | CRU | R |
| **Suppliers** | CRUD | CRU | R |
| **Categories** | CRUD | CRU | R |
| **Transactions** | CR | CR | R |
| **Users** | CRUD | R | - |
| **Analytics** | R | R | R |

Legend: C=Create, R=Read, U=Update, D=Delete

## Project Structure

```
laravel-inventory/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── ProductController.php
│   │       ├── SupplierController.php
│   │       ├── CategoryController.php
│   │       ├── TransactionController.php
│   │       ├── UserController.php
│   │       └── DashboardController.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Supplier.php
│       ├── Category.php
│       └── Transaction.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   └── api.php
├── config/
├── .env.example
└── composer.json
```

## Testing the API

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"admin123"}'

# Get Products (use token from login)
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Using Postman

1. Import the API endpoints
2. Set up an environment variable for the token
3. Add token to Authorization header: `Bearer {{token}}`

## Frontend Integration

This is a backend API. You can build a frontend using:
- **React** / **Next.js** (recommended - matches original project)
- **Vue.js** / **Nuxt**
- **Angular**
- **Mobile apps** (React Native, Flutter)

Connect your frontend to these API endpoints.

## Deployment

### Deploying to Production

1. **Update .env for production:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
DB_CONNECTION=mysql
# ... other production settings
```

2. **Optimize Laravel:**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Set proper permissions:**
```bash
chmod -R 755 storage bootstrap/cache
```

4. **Use a proper web server:**
- Apache with mod_php
- Nginx with PHP-FPM
- Laravel Forge (easiest)

### Deploying to Laravel Forge

1. Connect your Git repository
2. Create a new site
3. Point to `public` directory
4. Run migrations: `php artisan migrate --seed`
5. Done!

### Deploying to Heroku

```bash
# Install Heroku CLI and login
heroku create your-app-name
heroku addons:create jawsdb:kitefin
git push heroku main
heroku run php artisan migrate --seed
```

## Security Best Practices

- Change default passwords immediately
- Use HTTPS in production
- Keep Laravel and dependencies updated
- Use environment variables for sensitive data
- Implement rate limiting
- Enable CORS appropriately
- Use prepared statements (Eloquent does this)
- Validate all input

## Troubleshooting

**Issue: "Class not found"**
```bash
composer dump-autoload
```

**Issue: Permission denied on storage**
```bash
chmod -R 775 storage bootstrap/cache
```

**Issue: Token mismatch**
```bash
php artisan config:clear
php artisan cache:clear
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

MIT License - feel free to use for personal or commercial projects

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs/11.x
- Laravel Sanctum: https://laravel.com/docs/11.x/sanctum

---

**Built with ❤️ using Laravel 11**
