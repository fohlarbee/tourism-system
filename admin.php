<?php
session_start();
require_once("db.php");

// Only allow admins
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center">Welcome, Admin <?php echo $_SESSION['user_name']; ?> 👋</h2>
  <p class="text-center">Choose a section to manage:</p>

  <div class="row text-center mt-4">
    <div class="col-md-4">
      <a href="admin_facilities.php" class="btn btn-primary w-100 p-3">🏨 Manage Facilities</a>
    </div>
    <div class="col-md-4">
      <a href="admin_users.php" class="btn btn-success w-100 p-3">👤 Manage Users</a>
    </div>
    <div class="col-md-4">
      <a href="admin_bookings.php" class="btn btn-warning w-100 p-3">📖 Manage Bookings</a>
    </div>
  </div>
</div>

</body>
</html>
