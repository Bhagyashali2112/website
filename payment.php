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
<title>Payment</title>

<style>
.payment-box {
    max-width: 400px;
    margin: 50px auto;
    background: rgba(0,0,0,0.6);
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}

.payment-box input {
    width: 90%;
    padding: 10px;
    margin: 10px;
    border-radius: 6px;
    border: none;
}
</style>

</head>

<body>

<h2 style="text-align:center;">💳 Payment</h2>

<div class="payment-box">

<h3><?php echo $title; ?></h3>
<p><?php echo $type; ?></p>
<p>📍 <?php echo $place; ?></p>
<p>💰 ₹<?php echo $price; ?></p>

<form action="book.php" method="GET">

<input type="hidden" name="type" value="<?php echo $type; ?>">
<input type="hidden" name="place" value="<?php echo $place; ?>">
<input type="hidden" name="title" value="<?php echo $title; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">

<input type="text" placeholder="Card Number" required>
<input type="text" placeholder="Expiry Date" required>
<input type="text" placeholder="CVV" required>

<button type="submit">Pay Now</button>

</form>

</div>

</body>
</html>