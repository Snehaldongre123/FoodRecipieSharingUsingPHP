<?php
// admin_logout.php

session_start();

// Seller cookie clear karo
if (isset($_COOKIE['seller_id'])) {
    setcookie('seller_id', '', time() - 3600, '/');
}

// Session destroy
session_unset();
session_destroy();

// Redirect to login (inside auser_panel)
header("Location: ../auser_panel/index.php");
exit();
?>
