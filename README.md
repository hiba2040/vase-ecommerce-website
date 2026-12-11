# VASE — Home Decor E-Commerce Website

VASE is an academic full-stack e-commerce project for a home decor store, developed as part of the Web Programming course at An-Najah National University (2025–2026).

## Features

- Customer registration and login
- Product browsing, categories, search, favorites and shopping cart
- Checkout, order management, ratings and product reviews
- Manager dashboard for products, inventory, orders and users
- Admin and manager roles, with manager approval
- Email verification and password recovery (optional SMTP configuration)

## Tech stack

HTML, CSS, JavaScript, PHP, MySQL/MariaDB, phpMyAdmin, XAMPP, PHPMailer.

## Project structure

```text
backend/         Manager-side PHP endpoints and bundled PHPMailer
imag/            Website assets
mainpage/        Customer storefront and frontend scripts
manager/         Manager dashboard and authentication UI
products_img/    Product images
vase_api/        Customer-facing PHP API
vase_db.sql      Database schema and sample product catalog
smtp_config.php  Optional SMTP configuration loader
```

## Run locally with XAMPP

1. Install XAMPP with Apache, PHP 8.2 (or a compatible PHP 8 release) and MySQL/MariaDB.
2. Place the repository contents in `C:\xampp\htdocs\webproject\`. The directory name `webproject` is important because the original frontend and product image paths use it.
3. Start Apache and MySQL in XAMPP.
4. Open `http://localhost/phpmyadmin/`, create a database named `vase_db`, and import `vase_db.sql` into it.
5. The original database configuration uses `localhost`, user `root` and an empty password for local XAMPP. If your local database differs, adjust both `backend/db.php` and `vase_api/db.php` locally. Do not commit credentials.
6. Open the storefront: `http://localhost/webproject/mainpage/mainpage.html`.
7. Open the manager login: `http://localhost/webproject/manager/manager_login.php`.

### Optional email configuration

Copy `smtp_config.example.php` to `smtp_config.local.php` and fill in your own Gmail account and app password. The local configuration file is ignored by Git. Alternatively set `VASE_SMTP_USERNAME` and `VASE_SMTP_PASSWORD` in the server environment. Restart Apache if needed. Without SMTP, email-dependent workflows will not send messages.

### Local administrator setup

The public SQL dump contains the database schema and demo product catalog, but no user accounts, manager accounts, orders or reset records. Create a manager account through the local registration workflow (SMTP is required for email verification). Then use phpMyAdmin on your local database to set that specific manager's `role` to `admin` and `is_approved` to `1`. Sign in with the manager name and password you registered. Do not add real account data to the public repository.

## Contributors

- Hiba Abu Alsoud
- Raghad Abu Khalil

This was a collaborative academic project (equal contribution according to the project report).

## Notes

- This is an academic demonstration intended for local development, not a production-ready deployment.
- The publication copy excludes original account/transaction data, IDE metadata and embedded SMTP credentials. Email configuration was adjusted to load local secrets instead.
- Third-party libraries retain their original license notices where supplied. Product and design imagery should only be redistributed where permission permits.
- Full end-to-end browser, database and email testing is not included in this publication preparation.
