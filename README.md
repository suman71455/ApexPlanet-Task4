# ApexPlanetTask4
#  PHP Blog Application with Authentication and Role Management

A simple and secure blog application built using **PHP** and **MySQL**, supporting:

-  CRUD operations for blog posts  
-  User authentication (Login/Register)  
-  Role-based access control (`admin` / `editor`)  
-  Client-side and server-side validations  
- Clean UI with modern embedded CSS styles  

---

##  Features

-  **Login/Register System** with secure password hashing  
-  **User Roles**:  
  - `admin` – can create, edit, delete posts  
  - `editor` – read-only access  
-  **Security**:
  - Uses **prepared statements** to prevent SQL injection
  - Form validation on both client and server sides  
-  **User Interface**:  
  - Clean and responsive design using embedded CSS (no external files)

---

##  Folder Structure

project-folder/
│
├── db.php # MySQL connection
├── login.php # Login form + validation
├── register.php # Registration form with role
├── index.php # Posts listing (read)
├── create.php # Create new post (admin only)
├── edit.php # Edit existing post (admin only)
├── delete.php # Delete post (admin only)
├── logout.php # Logout and destroy session



---

## Database Setup

1. **Create database**:
   ```sql
   CREATE DATABASE blog;


USE blog;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'editor') DEFAULT 'editor'
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
## How to Run
Start XAMPP+ MySQL environment.
Import the SQL from blog.sql or manually create the tables as above.
Open your browser and go to: http://localhost/project-folder/login.php
