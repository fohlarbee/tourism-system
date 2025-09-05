<?php
session_start();

if (!isset($_SESSION['booking_id'])) {
    header("Location: booking.php");
    exit();
}

$amount = $_SESSION['amount'] * 100; // Paystack expects amount in kobo
$email  = $_SESSION['email'];
$publicKey = "YOUR_PAYSTACK_PUBLIC_KEY"; // Replace with your test public key
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complete Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://js.paystack.co/v1/inline.js"></script>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 text-center" style="max-width: 500px; width: 100%;">
        <h3 class="mb-3">💳 Complete Your Payment</h3>
        <p class="lead">Booking Email: <strong><?php echo $email; ?></strong></p>
        <p class="lead">Amount to Pay: <strong>₦<?php echo number_format($amount / 100, 2); ?></strong></p>

        <button class="btn btn-success btn-lg w-100" onclick="payWithPaystack()">
            Pay Now
        </button>

        <p class="mt-3 text-muted">Safe and secure payment powered by Paystack</p>
        <a href="booking.php" class="btn btn-link mt-2">⬅ Back to Booking</a>
    </div>
</div>

<script>
function payWithPaystack(){
    var handler = PaystackPop.setup({
        key: '<?php echo $publicKey; ?>',
        email: '<?php echo $email; ?>',
        amount: '<?php echo $amount; ?>',
        currency: "NGN",
        callback: function(response){
            alert('✅ Payment successful! Reference: ' + response.reference);
            window.location.href = "payment_success.php";
        },
        onClose: function(){
            alert('Payment was not completed.');
        }
    });
    handler.openIframe();
}
</script>

</body>
</html>
