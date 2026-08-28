# Amelie Prints Management System

Lightweight PHP 8.x + MySQL + Bootstrap 5 management system based on the supplied Amelie Prints specification.

## Requirements
- PHP 8.x
- MySQL 5.7+
- PDO MySQL extension
- Apache/Nginx
- Standard shared hosting or VPS

## Installation with XAMPP
1. Copy `amelie-prints` into `htdocs`.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import `install.sql`.
5. If needed, edit `config/database.php`.
6. Open `http://localhost/amelie-prints/login.php`.

## Demo login
Username: `admin`
Password: `Admin@12345`

Change this password immediately after first login.

## Important
This package is a functional starter implementation covering authentication, dashboard, customers, orders, inventory, production overview, finance overview, reports and user management. Some advanced requirements from the specification—such as full PDF invoice generation, email delivery, purchase-order receiving workflows, complete production task CRUD, advanced P&L/COGS calculations, Excel export, and a complete API—are scaffold-level and should be completed and tested before production deployment.
