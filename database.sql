-- Create database
CREATE DATABASE IF NOT EXISTS tourism_db;
USE tourism_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert one admin user
-- Email: admin@example.com
-- Password: admin123
INSERT INTO users (name, email, password, is_admin)
VALUES (
    'Admin User',
    'admin@example.com',
    '$2y$10$VqYZ9oYJQx7vCk5IocgFVu0bBFlgl1UWrU5M2Q3rK5nlxmbsncN7q',
    1
);

-- Create bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    people INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
