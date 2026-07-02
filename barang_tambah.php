<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$error = "";

if (isset($_POST['simpan'])) {
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    if (empty($kode_barang) || empty($nama_barang)) {
        $error = "Kode Barang dan Nama Barang wajib diisi!";
    } else {
        $cek = mysqli_query($conn, "SELECT id_barang FROM barang WHERE kode_barang='$kode_barang'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode Barang sudah ada!";
        } else {
            $sql = "INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, keterangan)
                    VALUES ('$kode_barang', '$nama_barang', '$kategori', '$harga', '$stok', '$keterangan')";
            if (mysqli_query($conn, $sql)) {
                header("Location: barang.php?success=tambah");
                exit();
            } else {
                $error = "Gagal menyimpan data: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Project UAS | Tambah Barang</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item mr-3 mt-1">
        <strong><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']); ?></strong>
      </li>
      <li class="nav-item">
        <a href="logout.php" class="btn btn-danger btn-sm"
           onclick="return confirm('Apakah Anda yakin ingin logout?')">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['username']); ?></a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item has-treeview menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-table"></i>
              <p>Data Master <i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="user.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Data User</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="barang.php" class="nav-link active">
                  <i class="far fa-circle nav-icon"></i><p>Data Barang</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Tambah Barang</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="barang.php">Data Barang</a></li>
              <li class="breadcrumb-item active">Tambah</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-10">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Form Tambah Data Barang</h3>
              </div>
              <?php if ($error != ""): ?>
                <div class="alert alert-danger ml-3 mr-3 mt-2"><?= htmlspecialchars($error); ?></div>
              <?php endif; ?>
              <form action="barang_tambah.php" method="post">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" name="kode_barang" class="form-control"
                               placeholder="Contoh: BRG001" required
                               value="<?= isset($_POST['kode_barang']) ? htmlspecialchars($_POST['kode_barang']) : ''; ?>">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control"
                               placeholder="Nama barang" required
                               value="<?= isset($_POST['nama_barang']) ? htmlspecialchars($_POST['nama_barang']) : ''; ?>">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control"
                               placeholder="Kategori barang"
                               value="<?= isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : ''; ?>">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control"
                               placeholder="0" min="0"
                               value="<?= isset($_POST['harga']) ? (int)$_POST['harga'] : ''; ?>">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control"
                               placeholder="0" min="0"
                               value="<?= isset($_POST['stok']) ? (int)$_POST['stok'] : ''; ?>">
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"
                              placeholder="Keterangan tambahan (opsional)"><?= isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : ''; ?></textarea>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Data
                  </button>
                  <a href="barang.php" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2019 <a href="http://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
  </footer>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
