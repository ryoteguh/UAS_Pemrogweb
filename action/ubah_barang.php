<?php
session_start();
require_once "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $id_barang   = (int) $_POST['id_barang'];
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $sql = "UPDATE barang SET
                kode_barang = '$kode_barang',
                nama_barang = '$nama_barang',
                kategori    = '$kategori',
                harga       = '$harga',
                stok        = '$stok',
                keterangan  = '$keterangan'
            WHERE id_barang = '$id_barang'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data barang berhasil diperbarui'); window.location='../barang.php?success=ubah';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "'); window.location='../barang.php';</script>";
    }
} else {
    header("Location: ../barang.php");
    exit();
}
?>
