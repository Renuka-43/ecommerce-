
# 🛒 E-Commerce Website

A full-stack **E-Commerce Website** built using **PHP, MySQL, HTML, and CSS**. The application allows users to browse products, register/login, manage their shopping cart, and place orders. It also provides an admin interface for managing products and inventory through CRUD operations.

---

## 📌 Features

### 👤 User Module
- User Registration & Login Authentication
- Secure Session Management
- Browse Products
- Product Search
- Add to Cart
- Update Cart Quantity
- Remove Items from Cart
- Place Orders
- View Order Details

### 🛍️ Product Management
- View Product Catalog
- Product Categories
- Product Details
- Product Images
- Product Availability

### 🔧 Admin Module
- Add New Products
- Update Existing Products
- Delete Products
- Manage Inventory
- Manage Customer Orders

---

## 🛠️ Tech Stack

### Frontend
- HTML5
- CSS3

### Backend
- PHP

### Database
- MySQL

### Development Tools
- XAMPP/WAMP (Apache & MySQL)
- phpMyAdmin
- Visual Studio Code

---

## 📂 Project Structure

```
E-Commerce-Website/
│
├── css/
│   ├── style.css
│   └── admin.css
│
├── images/
│
├── database/
│   └── ecommerce.sql
│
├── includes/
│   ├── config.php
│   ├── db.php
│   └── functions.php
│
├── admin/
│   ├── dashboard.php
│   ├── add_product.php
│   ├── edit_product.php
│   └── delete_product.php
│
├── login.php
├── register.php
├── index.php
├── product.php
├── cart.php
├── checkout.php
├── orders.php
└── README.md
```

> *Note:* The folder structure may vary depending on your implementation.

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
https://github.com/Renuka-43/ecommerce-.git

```

### 2. Move the Project

Copy the project folder into your web server directory.

For XAMPP:

```
xampp/htdocs/
```

### 3. Import Database

- Open **phpMyAdmin**
- Create a database named

```
ecommerce
```

- Import the SQL file

```
database/ecommerce.sql
```

### 4. Configure Database

Update the database credentials in:

```php
config.php
```

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "ecommerce";
```

### 5. Start Server

Start:

- Apache
- MySQL

using **XAMPP Control Panel**.

### 6. Run the Project

Open your browser:

```
http://localhost/E-Commerce-Website
```

---

## 🗄️ Database

The project uses a relational MySQL database.

Typical tables include:

- Users
- Products
- Categories
- Cart
- Orders
- Order_Items
- Inventory

---

## 📸 Screenshots

You can add screenshots here.

```
screenshots/
│
├── home.png
├── login.png
├── products.png
├── cart.png
└── admin-dashboard.png
```

Example:

```markdown
## Home Page

![Home](screenshots/home.png)
```

---

## 🔒 Security Features

- User Authentication
- Session Management
- Form Validation
- Password Protection
- Secure Database Connectivity

---

## 🚀 Future Enhancements

- Online Payment Gateway
- Product Reviews and Ratings
- Wishlist
- Email Notifications
- Order Tracking
- Admin Analytics Dashboard
- Product Filtering and Sorting
- Responsive Mobile Design
- REST API Integration

---

## 🎯 Learning Outcomes

Through this project, I gained experience in:

- Full-Stack Web Development
- PHP Backend Development
- MySQL Database Design
- CRUD Operations
- Session Management
- User Authentication
- Responsive Web Design
- Database Connectivity
- Project Structure and Organization

