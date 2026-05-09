<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("connect.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Registered Successfully'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="auth-box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="register">Register</button>
    </form>

    <a href="login.php">Already have account? Login</a>
</div>

</body>
</html>