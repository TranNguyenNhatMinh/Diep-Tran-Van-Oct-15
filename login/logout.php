<?php 

if(isset($_POST[""]))
session_start();
session_unset(); // Xóa tất cả các biến trong session
session_destroy(); // Hủy session hiện tại

header("Location:login.php?message=Logged out successfully");
?>
