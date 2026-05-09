<?php
$conn = mysqli_connect("localhost", "root", "", "travel_world");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>