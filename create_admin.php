<?php
require_once("db.php");

// Admin credentials
$name = "Admin User";
$email = "admin@example.com";
$password = "admin123"; // Plain text password
$is_admin = 1;

// Generate a secure hash
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert into database
$sql = "INSERT INTO users (name, email, password, is_admin) 
        VALUES ('$name', '$email', '$hashedPassword', $is_admin)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Admin account created successfully.<br>";
    echo "Email: $email<br>";
    echo "Password: $password<br>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>
