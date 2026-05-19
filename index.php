<?php

session_start();

// If user is logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// If not logged in
header("Location: login.php");
exit;

?>