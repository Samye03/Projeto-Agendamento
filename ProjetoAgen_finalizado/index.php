<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_tipo'] === 'admin') {
        header("Location: view/admin.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
} else {
    header("Location: view/login.php");
    exit();
}
?>

