# Basket Bazaar — Backend & Database (`backend-database` branch)

PHP 8.2 / CodeIgniter 4 REST API & MySQL 10-table database layer for the **Basket Bazaar Official Supermarket Website** (Group 59 — EER4189).

## 1. Database Setup (XAMPP / MySQL)
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or MySQL CLI and import:
   ```
   backend-database/database/basket_bazar.sql
   ```
   This creates the `basket_bazar` database with all 10 tables (`customer`, `admin`, `category`, `product`, `promotion`, `cart`, `cartitem`, `order`, `orderitem`, `inquiry`) and initial seed data.

## 2. Run the PHP REST API on Port 8080
Option A — **Direct XAMPP PHP** (no Composer required):
```powershell
cd backend-database
C:\xampp\php\php.exe -S localhost:8080 -t public
```

Option B — **Full CodeIgniter 4 via Composer**:
```powershell
cd backend-database
composer install
php -S localhost:8080 -t public
```

## 3. Demo Credentials
- **Admin**: username `admin`, password `password`
- **Customer**: email `fernando@example.com` (or phone `0771234567`), password `password`
