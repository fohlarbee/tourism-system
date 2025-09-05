<?php
session_start();
session_destroy(); // Clear booking session
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Success</title>
</head>
<body>
<h2>✅ Payment Successful!</h2>
<p>Thank you for booking your tour. You will be contacted soon.</p>
<a href="index.php">Back to Home</a>
</body>
</html>
