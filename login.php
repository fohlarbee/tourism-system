<?php
session_start();
require_once("db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Debug: show query result
    // echo "DEBUG: rows found = " . $result->num_rows . "<br>";

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Debug: show is_admin and hashed password
        // echo "DEBUG: is_admin = " . $user['is_admin'] . "<br>";
        // echo "DEBUG: hash = " . $user['password'] . "<br>";

        if (password_verify($password, $user['password'])) {
            // Correct password → store session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['is_admin']  = $user['is_admin'];

            // Redirect based on role
            if ($user['is_admin'] == 1) {
                header("Location: admin.php"); // ✅ Admin Dashboard
            } else {
                header("Location: index.php"); // ✅ Normal User
            }
            exit();
        } else {
            $error = "❌ Password does not match!";
        }
    } else {
        $error = "❌ No user found with this email!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Plateau State Tourism</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
    <h3 class="text-center mb-3">🔑 Login</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="text-center mt-3">Don’t have an account? 
      <a href="signup.php">Sign up here</a>
    </p>
  </div>
</div>

</body>
</html>
