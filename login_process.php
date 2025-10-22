<?php
session_start();
include "koneksi.php";

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            // login sukses
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: projek.php"); // redirect ke halaman utama
            exit;
        } else {
            header("Location: login.php?error=Password salah!");
            exit;
        }
    } else {
        header("Location: login.php?error=Username tidak ditemukan!");
        exit;
    }
} else {
    header("Location: login.php?error=Isi username dan password!");
    exit;
}
?>
