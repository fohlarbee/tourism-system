<?php
session_start();
require_once("db.php");

// Only allow admins
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

// Delete booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id'");
    header("Location: admin_bookings.php");
    exit();
}

// Fetch all bookings
$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY created_at DESC");
$bookings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center">Manage Bookings</h2>
  <table class="table table-bordered table-striped mt-4">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Destination</th>
        <th>Date</th>
        <th>People</th>
        <th>Booked At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td><?php echo $b['id']; ?></td>
          <td><?php echo $b['name']; ?></td>
          <td><?php echo $b['email']; ?></td>
          <td><?php echo $b['phone']; ?></td>
          <td><?php echo $b['destination']; ?></td>
          <td><?php echo $b['booking_date']; ?></td>
          <td><?php echo $b['people']; ?></td>
          <td><?php echo $b['created_at']; ?></td>
          <td>
            <a href="admin_bookings.php?delete=<?php echo $b['id']; ?>" 
               onclick="return confirm('Delete this booking?')" 
               class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="admin.php" class="btn btn-dark">⬅ Back to Dashboard</a>
</div>

</body>
</html>
