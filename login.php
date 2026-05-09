<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="form-box">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $_SESSION['user'] = $_POST['email'];
        header("Location: ../index.php");
    }
    ?>
</div>

</body>
</html>