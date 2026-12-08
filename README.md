# 🏠 Real Estate Property Portal

A PHP and MySQL-based web application that allows registered users to list, manage, and view real estate properties. The application provides secure authentication, property management, and a responsive Bootstrap 5 interface.

## 🚀 Features

- User Registration and Login
- Secure Password Hashing
- User Dashboard
- Add, Edit, and Delete Properties
- Upload Property Images
- Manage Property Listings
- User Management
- Responsive Bootstrap 5 Design
- Excel and PDF Export
- Session Management
- CSRF Protection
- Secure Database Operations

## 🛠️ Technologies Used

- HTML
- CSS
- Bootstrap 5
- PHP
- MySQL
- JavaScript

## 📋 Requirements

- PHP 7.4 or above
- MySQL / MariaDB
- XAMPP / WAMP / Laragon
- phpMyAdmin

## ⚙️ Installation

1. Download or clone this repository.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL from XAMPP.
4. Open phpMyAdmin.
5. Create/import the database using `database.sql`.
6. Update database credentials in `db.php`.
7. Open your browser and visit:

   `http://localhost/real-estate-portal/`

## 📁 Project Structure

```text
real-estate-portal/
│
├── uploads/
├── db.php
├── header.php
├── footer.php
├── register.php
├── login.php
├── logout.php
├── dashboard.php
├── add_property.php
├── manage_properties.php
├── edit_property.php
├── delete_property.php
├── user_management.php
├── edit_user.php
├── delete_user.php
├── ui_components.php
├── export_excel.php
├── export_pdf.php
└── database.sql
```

## 🗄️ Database Tables

**users**
- id
- full_name
- email
- password

**properties**
- id
- user_id
- property_name
- location
- price
- property_type
- image
- created_at

## 🔒 Security

- Password hashing using `password_hash()`
- Password verification using `password_verify()`
- PHP session authentication
- CSRF protection
- MySQL prepared statements

## 👨‍💻 Author

Developed as a PHP and MySQL web development project.
