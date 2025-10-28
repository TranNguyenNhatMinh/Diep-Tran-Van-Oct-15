<?php
session_start();


if (!isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] !== true) {
    header("Location: login.php");
    exit;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?php echo"WELCOME ".$_SESSION['username']?></h2>
    <form action="logout.php" method="post">
        <button type="submit">LogOut</button>
    </form>
</body>
</html>