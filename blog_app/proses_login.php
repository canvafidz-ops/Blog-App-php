<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = MD5($_POST['password']);
$captcha  = $_POST['captcha'];

if ($captcha != $_SESSION['captcha']) {
    echo "<script>alert('Captcha salah!'); window.location='index.php';</script>";
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $_SESSION['login'] = true;
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Username / Password salah!'); window.location='index.php';</script>";
}
?>