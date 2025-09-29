<?php
include '../config/db.php';
session_start();

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = $db->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
if ($query->num_rows > 0) {
    $_SESSION['admin'] = true;
    header("Location: ../view/dashboard.php");
} else {
    echo "Login gagal. <a href='../view/login.php'>Coba lagi</a>";
}
