<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

/* ===== SIMPLE LOGIN ===== */
if($username == "admin" && $password == "admin123") {

    $_SESSION['user'] = $username;

    header("Location: index.php");
    exit();

} else {
    header("Location: login.php?error=1");
}
?>