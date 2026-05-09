<?php
$type = $_GET['type'];
$place = $_GET['place'];
$title = $_GET['title'];
$price = $_GET['price'];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title>Confirm Booking</title>

<style>
.confirm-box {
    max-width: 400px;
    margin: 60px auto;
    background: rgba(0,0,0,0.6);
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}
</style>

</head>

<body>

<h2 style="text-align:center;">Confirm Your Booking</h2>

<div class="confirm-box">

<h3><?php echo $title; ?></h3>
<p><?php echo $type; ?></p>
<p>📍 <?php echo $place; ?></p>
<p>💰 ₹<?php echo $price; ?></p>

<!-- ✅ NOW GOES TO PAYMENT -->
<a href="payment.php?type=<?php echo urlencode($type); ?>&place=<?php echo urlencode($place); ?>&title=<?php echo urlencode($title); ?>&price=<?php echo $price; ?>">
<button>Proceed to Payment</button>
</a>

</div>

</body>
</html>