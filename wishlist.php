<?php
session_start();
include "connect.php";

/* LOGIN CHECK */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$place = $_GET['place'];

/* PREVENT DUPLICATE */
$check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_email='$user' AND place='$place'");

if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "INSERT INTO wishlist (user_email, place)
    VALUES ('$user','$place')");
}

/* REDIRECT BACK */
header("Location: ../index.php");
?>