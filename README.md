# 📘 README -- ApexPlanet Internship Task 5 (Final Project & Certification)

## 🔹 Project Overview

This is the **final integrated project** for the ApexPlanet internship.\
It is a fully functional **Blog Web Application** that combines all the
features developed in previous tasks into one cohesive system.

The project demonstrates: - CRUD operations (Create, Read, Update,
Delete posts)\
- Search functionality\
- Pagination\
- Authentication & Role-based access\
- Security enhancements

------------------------------------------------------------------------

## 🔹 Features

✅ **User Roles**\
- **User** → can only read posts\
- **Editor** → can create and edit posts\
- **Admin** → full control (create, edit, delete)

✅ **Authentication**\
- Register & login with password hashing\
- Session management\
- Secure logout

✅ **Blog Management**\
- Create new blog posts\
- Edit existing posts\
- Delete posts (admin only)\
- Search posts by title or content\
- Pagination (5 posts per page)

✅ **Security**\
- Prepared statements (SQL injection safe)\
- Role-based access restrictions\
- Password hashing (bcrypt)

------------------------------------------------------------------------

## 🔹 Tech Stack

-   **Frontend** → HTML, CSS, Bootstrap\
-   **Backend** → PHP (MySQLi + PDO)\
-   **Database** → MySQL

------------------------------------------------------------------------

## 🔹 Installation & Setup

1.  **Clone or copy project files** into your `htdocs` folder (XAMPP) or
    server directory.\
2.  Start **Apache** and **MySQL** in XAMPP.\
3.  Create the database:

``` sql
CREATE DATABASE blog;
USE blog;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','editor','admin') DEFAULT 'user'
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4.  Import the above schema in **phpMyAdmin**.\
5.  Open `http://localhost/blog/index.php` in your browser.

------------------------------------------------------------------------

## 🔹 File Structure

    📂 blog/
     ├── config.php       # DB connection (MySQLi)
     ├── db.php           # Alternative PDO connection
     ├── index.php        # Homepage (list, search, pagination)
     ├── create.php       # Create blog post (editor/admin)
     ├── edit.php         # Edit blog post (editor/admin)
     ├── delete.php       # Delete post (admin only)
     ├── login.php        # User login
     ├── register.php     # User registration
     ├── logout.php       # End session

------------------------------------------------------------------------

## 🔹 Testing Checklist

-   Register new user → login → view posts only\
-   Login as editor → create + edit post\
-   Login as admin → delete post\
-   Search posts with keywords\
-   Pagination works when \>5 posts\
-   Unauthorized access redirects to login\
-   Invalid login shows error message

------------------------------------------------------------------------
## 🔹 Conclusion

This project integrates **all required features** into a polished,
secure, and fully functional blog application. It covers functional,
usability, and security aspects, completing the **ApexPlanet Internship
Final Certification Task**.
