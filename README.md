# ApexPlanet Task 4 – Online Bookstore Management System

A PHP + MySQL full-stack project for the ApexPlanet 60-day internship, Task 4.

## Technology
PHP 8+, MySQL, HTML5, CSS3, Bootstrap 5, JavaScript, Chart.js.

## Features
- Registration, login, logout and hashed passwords
- Forgot/reset password flow (local demo link; production should send reset link by email)
- Session authentication and User/Admin roles
- Online bookstore catalogue with search
- Place orders and view order history
- Stock updates when an order is placed
- Admin dashboard: user/product/order counts, active users in last 30 days, revenue
- Orders-per-day analytics using Chart.js
- Product CRUD, order status management, task CRUD and user listing
- Prepared statements and basic output escaping

## Run with XAMPP
1. Extract the folder into `C:\xampp\htdocs\apexplanet_task4`.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Check `config/db.php` credentials (default XAMPP: root with blank password).
5. Visit `http://localhost/apexplanet_task4/`.
6. Register an account.
7. Promote your account to admin in phpMyAdmin:
   ```sql
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
   ```
8. Log out and log in again. The Admin link appears in the navigation.

## Important demo notes
- The forgot-password flow displays a reset link on the local page so it can be tested without configuring SMTP. In a real deployment, send the link privately by email and never display it on screen.
- This is an internship learning project, not production-ready. Before public deployment add CSRF protection, rate limiting, secure cookie settings, email delivery, stronger upload handling if profile uploads are added, and HTTPS.
- Change demo data and test all flows before recording your presentation.

## Suggested 10-minute demo
1. Introduction and project objective (1 min)
2. Register, login and forgot-password demo (2 min)
3. Browse/search books and place an order (2 min)
4. User order history (1 min)
5. Admin dashboard and analytics (1 min)
6. Product, order and task management (2 min)
7. Database and GitHub repository overview (1 min)
