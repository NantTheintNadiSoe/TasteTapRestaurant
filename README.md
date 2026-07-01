# TasteTap Restaurant

TasteTap Restaurant is a PHP-based web application for browsing restaurant menus, making table reservations, placing food orders, and managing restaurant operations through an admin/staff dashboard.

## Overview

This project is designed for a restaurant website where customers can:

- browse menu categories and food items
- create an account and log in
- make table reservations
- place food orders
- submit feedback
- view restaurant information and services

The system also provides an admin/staff dashboard for managing restaurant data and generating reports.

## Features

- Customer registration and login
- Menu type browsing and food item display
- Online reservation system with reservation code generation
- Customer feedback form
- Staff dashboard with protected access
- Menu management: menu types and food items
- Reservation, order, and delivery reporting
- Responsive Bootstrap-based frontend

## Technologies Used

- PHP
- MySQL
- HTML, CSS, and JavaScript
- Bootstrap


## Installation

1. Place the project folder inside the XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create a database named `restaurant_db`.
4. Import the provided SQL database file (if available).
5. Update the database connection settings in `connect.php` if needed.
6. Open the project in your browser:

```
http://localhost/TasteTapRestaurant/
```


## Project Structure

- index.php - public landing page and menu display
- connect.php - database connection settings
- customer.php - customer registration page
- customerlogin.php - customer login page
- customerlogout.php - customer logout
- reservation.php - reservation booking page
- menuview.php - menu browsing page
- dashboard.php - staff/admin dashboard
- food.php and menutype.php - food and menu management pages
- customerfeedback.php - feedback submission page

