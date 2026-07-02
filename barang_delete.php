<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: barang.php");
    exit();
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM barang WHERE id_barang = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Data barang berhasil dihapus'); window.location='barang.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data barang'); window.location='barang.php';</script>";
}
?>
