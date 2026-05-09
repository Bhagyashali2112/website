<?php
session_start();
include "connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$result = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_email='$user'");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title>My Wishlist</title>
</head>

<body>

<header>
<h1>My Wishlist ❤️</h1>
<a href="../index.php">Home</a>
<a href="mybookings.php">My Bookings</a>
<a href="logout.php">Logout</a>
</header>

<h2>Saved Destinations</h2>

<div class="row">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<h3><?php echo $row['place']; ?></h3>

<a href="destination.php?place=<?php echo strtolower($row['place']); ?>">
View
</a>

</div>

<?php } ?>

</div>

</body>
</html>