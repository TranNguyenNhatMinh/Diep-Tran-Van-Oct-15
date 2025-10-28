<?php
session_start();
session_unset(); // Xóa tất cả các biến trong session
session_destroy(); // Hủy session hiện tại


if (session_status() == PHP_SESSION_NONE) {
    echo "Session has been cleared and destroyed.";
} else {
    echo "Failed to clear the session.";
}
?>