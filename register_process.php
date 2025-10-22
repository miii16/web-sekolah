<?php
include "koneksi.php";

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // enkripsi password

    // Cek apakah username sudah ada
    $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($cek->num_rows > 0){
        header("Location: regist.php?error=Username sudah digunakan!");
        exit;
    }

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if($conn->query($sql)){
        header("Location: login.php?success=Registrasi berhasil, silahkan login!");
        exit;
    } else {
        header("Location: regist.php?error=Gagal mendaftar, coba lagi!");
        exit;
    }
} else {
    header("Location: regist.php?error=Isi semua field!");
    exit;
}
?>
