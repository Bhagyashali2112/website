<?php
session_start();
include "connect.php";

/* LOGIN CHECK */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

/* GET DATA */
$type = $_GET['type'] ?? '';
$place = $_GET['place'] ?? '';
$title = $_GET['title'] ?? '';
$price = $_GET['price'] ?? 0;

/* SAVE IN DATABASE */
$sql = "INSERT INTO bookings (user_email, place, type, price)
        VALUES ('$user', '$place', '$type - $title', '$price')";

mysqli_query($conn, $sql);

/* REDIRECT TO SUCCESS PAGE */
header("Location: success.php");
?>