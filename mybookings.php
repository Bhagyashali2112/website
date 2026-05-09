<?php
session_start();
include "connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$result = mysqli_query($conn, "SELECT * FROM bookings WHERE user_email='$user'");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title>My Bookings</title>
</head>

<body>

<header>
<h1>My Bookings</h1>
<a href="../index.php">Home</a>
<a href="logout.php">Logout</a>
</header>

<h2>Your Trips ✈️</h2>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<div class="booking-card">
    <h3><?php echo $row['type']; ?></h3>
    <p>📍 <?php echo $row['place']; ?></p>
    <p>💰 ₹<?php echo $row['price']; ?></p>

    <a href="cancel.php?id=<?php echo $row['id']; ?>">❌ Cancel</a>
</div>
<?php } ?>

</body>
</html>