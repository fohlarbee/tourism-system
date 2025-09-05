<?php
// Connect to database
require_once("db.php");

// Choose your password
$password = "admin123";

// Hash it securely
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert admin into DB
$sql = "INSERT INTO users (name, email, password, is_admin) 
        VALUES ('Admin User', 'admin@example.com', '$hashedPassword', 1)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Admin created successfully. Email: admin@example.com, Password: admin123";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
