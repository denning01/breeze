# Mini Shop Lite - Laravel Full-Stack Application

This is a simple e-commerce skeleton built with **Laravel 10**, demonstrating a full-stack setup including authentication, admin panel, CRUD operations, and a customer catalog with cart functionality.

---

## Features

### Admin
- View all products (`/admin/products`)
- Add new products
- Edit existing products
- Delete products
- View all orders (`/admin/orders`)
- Admin-only access is enforced

### Customer
- Browse product catalog (`/catalog`)
- Add products to cart
- Update or remove items from cart
- Checkout
- View individual orders

### Common
- User authentication (login/register)
- Profile management
- Role-based access control (admin vs customer)

---

## Folder Structure

- `app/Http/Controllers/` – Controllers for Admin, Products, Orders, and Customer functionality
- `resources/views/` – Blade templates for Admin UI and Customer catalog
- `routes/web.php` – All web routes for the app
- `public/storage/` – Uploaded product images
- `database/migrations/` – Database schema for products, orders, users, etc.

---

## Setup Instructions

### Requirements
- PHP >= 8.1
- Composer
- MySQL or SQLite
- Node.js & npm (optional for compiling assets)

### Installation

1. Clone the repository:
   ```bash
   git clone <your-repo-url>
   cd laravel-minishop
