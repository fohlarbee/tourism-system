# Plateau State Tourism Management System - Setup Guide

## What's Installed

- **PHP 8.1.31** - For running the PHP application
- **Wampserver 3.3.7** - Complete web development environment with Apache, MySQL, and PHP
- **MySQL 9.1.0** - Database server

## Database Setup

The database `tourism_db` has been created with the following:

- **Users table** - For user authentication
- **Bookings table** - For tour bookings
- **Admin user** - Email: `admin@example.com`, Password: `admin123`

## How to Run the Application

### Method 1: Using PHP Development Server (Currently Running)

The application is currently running on: **http://localhost:8000**

To restart it manually:

```bash
C:\wamp64\bin\php\php8.1.31\php.exe -S localhost:8000
```

### Method 2: Using Wampserver (Recommended for Production)

1. Start Wampserver from the Start Menu
2. Wait for all services to turn green
3. Access the application at: **http://localhost/tourism-system/**

## Project Features

- **Homepage** - Beautiful landing page showcasing Plateau State tourism
- **User Authentication** - Sign up, login, and logout functionality
- **Booking System** - Tour booking with payment integration
- **Admin Panel** - Manage users, bookings, and facilities
- **Destinations** - Showcase popular tourist destinations

## Default Admin Credentials

- **Email:** admin@example.com
- **Password:** admin123

## File Structure

- `index.php` - Main homepage
- `login.php` - User login
- `signup.php` - User registration
- `booking.php` - Tour booking system
- `admin.php` - Admin dashboard
- `destinations.php` - Tourist destinations
- `db.php` - Database connection
- `database.sql` - Database schema

## Troubleshooting

1. If the application doesn't load, ensure PHP is running on port 8000
2. If database connection fails, check that MySQL is running in Wampserver
3. For production use, use Wampserver instead of the PHP development server

## Next Steps

1. Visit http://localhost:8000 to see the application
2. Test the booking functionality
3. Access the admin panel at http://localhost:8000/admin.php
4. Customize the content and styling as needed
