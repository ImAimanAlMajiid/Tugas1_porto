<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "porto_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8");

// Optional: untuk debugging (hapus nanti)
// echo "Koneksi berhasil"; 
?>