<?php
$host = "localhost";
$user = "root";    // default Laragon
$pass = "";        // default Laragon kosong
$db   = "db_smk";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
