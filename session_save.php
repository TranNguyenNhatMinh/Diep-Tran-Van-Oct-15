<?php
session_start();

$_SESSION["username"] = "John";

echo"Username saved in session.";
?>