# PHP Blog & Admin Panel

A simple panel system built with PHP and MySQL.

## Features

- Admin panel with secure login
- Rich text editor (TinyMCE) with image upload support
- MySQL database
- Responsive design with Bootstrap 5

## Requirements

- PHP 8.1 or higher
- MySQL or MariaDB
- Web server (e.g., Apache, Nginx, MAMP, XAMPP)

## Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/yourusername/panel-example.git
    cd panel-example
    ```

2.  **Create a MySQL database:**
    Create a new database in your MySQL server (e.g., using phpMyAdmin).

3.  **Import database schema:**
    Import the `database/schema.sql` file into the database you just created. This will set up the necessary tables and a default admin user.

4.  **Configure the application:**
    Open the `config.php` file and update the following lines with your database credentials:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'your_database_name');
    define('DB_USER', 'your_database_user');
    define('DB_PASS', 'your_database_password');
    ```

5.  **Set up web server:**
    Point your web server's document root to the project's main directory.

## Default Admin Login

-   **Username:** admin
-   **Password:** The password for the default admin is `Admin123!`, as set in `database/schema.sql`. You can change it in the `users` table.

## Security Notes

-   Change the default admin password after your first login.
-   Keep your `config.php` file secure and do not expose it publicly.