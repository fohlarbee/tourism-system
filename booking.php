<?php
session_start();
require_once("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = trim($_POST['name']);
    $email       = trim($_POST['email']);
    $phone       = trim($_POST['phone']);
    $destination = trim($_POST['destination']);
    $date        = trim($_POST['booking_date']);
    $people      = trim($_POST['people']);
    $amount      = 5000 * $people; // Example: 5000 NGN per person

    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, destination, booking_date, people) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $email, $phone, $destination, $date, $people);

    if ($stmt->execute()) {
        // Booking saved → redirect to payment
        $_SESSION['booking_id'] = $stmt->insert_id;
        $_SESSION['amount'] = $amount;
        $_SESSION['email'] = $email;

        header("Location: paystack_payment.php");
        exit();
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Your Tour</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 450px; width: 100%;">
        <h3 class="text-center mb-3">📖 Book Your Tour</h3>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" required></div>
            <div class="mb-3"><label>Destination</label><input type="text" name="destination" class="form-control" required></div>
            <div class="mb-3"><label>Booking Date</label><input type="date" name="booking_date" class="form-control" required></div>
            <div class="mb-3"><label>Number of People</label><input type="number" name="people" class="form-control" min="1" required></div>
            <button type="submit" class="btn btn-primary w-100">Book Now</button>
        </form>

        <p class="text-center mt-3"><a href="index.php">⬅ Back to Home</a></p>
    </div>
</div>
</body>
</html>
