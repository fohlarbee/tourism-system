<?php
session_start();
require_once("db.php");

// Only allow admins
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: admin_users.php");
    exit();
}

// Fetch all users
$result = mysqli_query($conn, "SELECT id, name, email, is_admin, created_at FROM users");
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center">Manage Users</h2>
  <table class="table table-bordered table-striped mt-4">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Joined</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td><?php echo $user['id']; ?></td>
          <td><?php echo $user['name']; ?></td>
          <td><?php echo $user['email']; ?></td>
          <td><?php echo $user['is_admin'] ? "Admin" : "User"; ?></td>
          <td><?php echo $user['created_at']; ?></td>
          <td>
            <?php if ($user['is_admin'] != 1): ?>
              <a href="admin_users.php?delete=<?php echo $user['id']; ?>" 
                 onclick="return confirm('Delete this user?')" 
                 class="btn btn-danger btn-sm">Delete</a>
            <?php else: ?>
              <span class="badge bg-secondary">Protected</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="admin.php" class="btn btn-dark">⬅ Back to Dashboard</a>
</div>

</body>
</html>
