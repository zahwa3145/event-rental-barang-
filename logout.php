<?php
session_start();
include 'config/database.php';
if(isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'Logout', 'User logout dari sistem');
}
session_destroy();
header("Location: login.php");
?>