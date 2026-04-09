<?php
$conn = mysqli_connect("localhost", "root", "", "blog_app");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>