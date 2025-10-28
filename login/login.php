


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <h1>
        <?php 
            if(!empty($message)){
                echo $message;
            }
        ?>
    </h1>
</body>
</html>

<?php
session_start();
$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == 'admin123'&& $password == '123'){
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = 'admin';
        header("Location: welcome.php");  // Chuyển hướng đến trang welcome.php
        exit; //giúp PHP dừng lại — không thực hiện thêm lệnh nào phía sau.
    }else{
        $message = "Invalid Login";
    }

}
?>