<?php
// db.php - database connection file

$host = "localhost";
$user = "root";      // default username in XAMPP
$pass = "";          // default password is empty
$dbname = "tourism_db"; // database name you created in phpMyAdmin

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
