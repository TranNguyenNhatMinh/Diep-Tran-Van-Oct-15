<?php
session_start();
if (isset($_SESSION["username"])){
    echo"Username". $_SESSION["username"]."<br>";
    $_SESSION["username"] = 'MINH';
}else{
    echo"Chua co username trong session";
}
?>