# User Authentication System

## Technologies Used
- PHP
- MySQL
- XAMPP
- HTML, CSS

## Features
- User Registration
- Secure Login
- Edit Profile
- Change Password
- Logout
- Session-based Authentication

## How to Run
1. Install XAMPP
2. Clone this repo into `htdocs`
3. Import database
4. Run on `http://localhost/auth-system/`

Database:
CREATE DATABASE auth_system;

USE auth_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
select * from users;

## Author
Pranjal Bodke
