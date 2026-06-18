# 🛒 Radin Shop

A simple e-commerce website developed with PHP and MySQL.

## 📖 About

Radin Shop is a learning project that simulates a basic online store. The project includes user authentication, product management, shopping cart functionality, and an admin dashboard for managing store data.

## ✨ Features

### Customer Features

- User Registration
- User Login & Logout
- Browse Products
- Product Detail Page
- Add Products to Cart
- View Shopping Cart
- Order Creation System

### Admin Features

- Admin Login
- Dashboard Statistics
- Product Management
  - Add Product
  - Edit Product
  - Delete Product
- User Management
  - Edit Users
  - Delete Users
- Order Management

## 🛠 Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- mysqli

## 📂 Project Structure

```text
Radin-shop
│
├── admin/
│   ├── index.php
│   ├── add_product.php
│   ├── edit_product.php
│   ├── delete_product.php
│   ├── users.php
│   ├── edit_user.php
│   ├── delete_user.php
│   ├── orders.php
│   ├── login.php
│   ├── logout.php
│   └── auth_check.php
│
├── auth/
│   ├── config.php
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── uploads/
│
├── CSS/
│
├── index.php
├── products.php
├── product_detail.php
└── cart.php
```

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/farhadiamirali403-lab/Radin_Shop.git
```

### 2. Move Project

Place the project inside your web server directory:

```text
XAMPP  -> htdocs
WAMP   -> www
Laragon -> www
```

### 3. Create Database

Create a MySQL database and import your SQL file.

### 4. Configure Database Connection

Edit:

```php
auth/config.php
```

Update:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "radin_shop";
```

### 5. Run Project

Start Apache and MySQL.

Open:

```text
http://localhost/Radin-shop
```

## 📸 Screenshots

Add screenshots here.

```md
![Home Page](screenshots/home.png)
![Admin Panel](screenshots/admin.png)
```

## 🎯 Future Improvements

- Product Categories
- Search Functionality
- Online Payment Gateway
- Responsive Design
- Product Reviews
- User Profile Page
- Order Status Tracking

## 👨‍💻 Developer

**Amir Ali Farhadi**

GitHub:
https://github.com/farhadiamirali403-lab

## 📄 License

This project was developed for learning and educational purposes.
