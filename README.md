# 🛍️ SIHAM STORE – E-commerce Website

## 📌 Project Overview

**SIHAM STORE** is a dynamic e-commerce web application developed to provide users with a simple and user-friendly online shopping experience.

The platform allows customers to browse products, create accounts, log in, add products to their shopping cart, and place orders. It also includes an administration dashboard for managing products and monitoring orders.

## 🎯 Objectives

- Develop a functional online shopping platform.
- Provide a simple and attractive user interface.
- Manage products and customer accounts.
- Facilitate shopping cart and order management.
- Store and manage data using MySQL.

## ✨ Features

### 👤 Customer Features
- User registration and login.
- Browse available products.
- View product details.
- Add products to the shopping cart.
- Remove products from the cart.
- Place orders.

### 🔐 Admin Features
- Access to the administration dashboard.
- Add and manage products.
- View products and customer orders.

## 🛠️ Technologies Used

| Technology | Description |
|---|---|
| PHP | Backend development |
| HTML5 | Web page structure |
| CSS3 | Interface design and styling |
| MySQL | Database management |
| PDO | Database connectivity |
| XAMPP | Local development environment |

## 📂 Project Structure

```text
SIHAM-STORE/
│
├── index.php
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── pages/
│   ├── products.php
│   ├── product-details.php
│   ├── cart.php
│   ├── login.php
│   ├── register.php
│   └── checkout.php
│
├── admin/
│   └── dashboard.php
│
└── assets/
    ├── css/
    │   └── style.css
    └── images/
```

## ⚙️ Installation and Setup

### 1. Requirements
- XAMPP
- PHP
- MySQL
- Web browser

### 2. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/SIHAM-STORE.git
```

### 3. Move the Project

Place the project folder inside:

```text
C:\xampp\htdocs\
```

### 4. Create the Database

- Start Apache and MySQL from XAMPP.
- Open phpMyAdmin.
- Create a database named `ecommerce_db`.
- Import or execute the SQL database structure.

### 5. Configure the Database

Update `config/database.php` with your local MySQL credentials and port.

### 6. Run the Application

Open your browser and visit:

```text
http://localhost/Ecommerce/index.php
```

## 🚀 Future Improvements

- Online payment integration.
- Product search and filtering.
- Product image upload.
- Order tracking.
- Improved administration features.
- Enhanced security and user experience.

## 👩‍💻 Author

**Siham El Khadir**

- GitHub: [@sihamelkhadir](https://github.com/sihamelkhadir)

⭐ Thank you for visiting **SIHAM STORE**!
