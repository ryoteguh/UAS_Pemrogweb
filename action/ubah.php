<?php
session_start();
require_once "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $id          = (int) $_POST['id_user'];
    $username    = mysqli_real_escape_string($conn, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $password    = trim($_POST['password']);

    if (!empty($password)) {
        // Update termasuk password
        $pass_escaped = mysqli_real_escape_string($conn, $password);
        $sql = "UPDATE users SET username='$username', password='$pass_escaped', nama_lengkap='$nama_lengkap' WHERE id='$id'";
    } else {
        // Update tanpa mengubah password
        $sql = "UPDATE users SET username='$username', nama_lengkap='$nama_lengkap' WHERE id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data user berhasil diupdate'); window.location='../user.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($conn) . "'); window.location='../user.php';</script>";
    }
} else {
    header("Location: ../user.php");
    exit();
}
?>
