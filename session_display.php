<?php

session_start();

if (isset($_SESSION["username"])){
    echo"Hello " . $_SESSION["username"];
} else {
    echo "No username found in session.";

}
?>