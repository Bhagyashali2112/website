<?php
session_start();
include "connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user = $_SESSION['user'];
    $place = $_POST['place'];
    $review = $_POST['review'];

    mysqli_query($conn, "INSERT INTO reviews (user_email, place, review)
                         VALUES ('$user','$place','$review')");

    header("Location: destination.php?place=".$place);
}
?>