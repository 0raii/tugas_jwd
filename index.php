<?php
// Debug dan koneksi
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "SELECT gambar FROM produk_unggulan WHERE id=$id");
    $data = mysqli_fetch_assoc($query);
    if ($data && file_exists('gambar/' . $data['gambar'])) {
        unlink('gambar/' . $data['gambar']);
    }
    mysqli_query($conn, "DELETE FROM produk_unggulan WHERE id=$id");
    header("Location: index.php");
    exit();
}

// Tambah produk 
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = 'gambar/' . $gambar;

    if (move_uploaded_file($tmp, $path)) {
        mysqli_query($conn, "INSERT INTO produk_unggulan (nama, deskripsi, gambar) VALUES ('$nama', '$deskripsi', '$gambar')");
        header("Location: index.php");
        exit();
    }
}

// Ambil data produk
$produk = mysqli_query($conn, "SELECT * FROM produk_unggulan ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk Kami - Sinar Teknologi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .container-layout { display: flex; min-height: 100vh; }
    .sidebar { width: 240px; background-color: #f0f2f5; padding: 20px; border-right: 1px solid #ccc; }
    .logo { max-width: 120px; margin-bottom: 20px; }
    .content { flex: 1; display: flex; flex-direction: column; }
    .topnav { background-color: #e9ecef; border-bottom: 1px solid #ccc; }
    .topnav a { padding: 12px 20px; display: inline-block; text-decoration: none; color: #000; }
    .topnav a:hover { background-color: #dee2e6; }
    .main-content { flex: 1; padding: 30px; }
    .site-title { text-align: center; font-size: 32px; font-weight: 600; padding: 20px 0 10px; }
    .product-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }
    .product-card:hover { transform: translateY(-5px); }
    footer {
      font-size: 14px;
      padding: 10px 20px;
      background-color: #f8f9fa;
      text-align: right;
      border-top: 1px solid #ccc;
    }
  </style>
</head>
<body>

<div class="container-layout">
  <!-- Sidebar -->
  <div class="sidebar">
    <img src="gambar/logo.png" alt="Logo" class="logo img-fluid d-block mx-auto">
    <h5 class="text-center">Artikel</h5>
    <div class="dropdown mb-3">
      <button class="btn btn-outline-secondary w-100 dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
        Kumpulan Artikel
      </button>
      <ul class="dropdown-menu w-100">
        <li><a class="dropdown-item" href="#">Konsep</a></li>
        <li><a class="dropdown-item" href="#">Teknologi</a></li>
        <li><a class="dropdown-item" href="#">Informasi</a></li>
      </ul>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link" href="event.html">Event</a></li>
      <li class="nav-item"><a class="nav-link" href="galeri.html">Galeri</a></li>
      <li class="nav-item"><a class="nav-link" href="klien.html">Foto Klien Kami</a></li>
      <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
      <li class="nav-item ms-3"><a class="nav-link small" href="login.html">Masuk</a></li>
      <li class="nav-item ms-3"><a class="nav-link small" href="signup.html">Daftar</a></li>
    </ul>
  </div>

  <!-- Konten Utama -->
  <div class="content">
    <div class="site-title">Sinar Teknologi</div>
    <div class="topnav text-center">
      <a href="index.php" class="fw-bold">Beranda</a>
      <a href="profile.html">Profil</a>
      <a href="visi.html">Visi dan Misi</a>
      <a href="produk.html">Produk Kami</a>
      <a href="kontak.html">Kontak</a>
      <a href="about.html">Tentang Kami</a>
    </div>

    <div class="main-content">
      <h2 class="mb-4">Produk Unggulan Kami</h2>
      <p>Kami menawarkan berbagai produk digital dan solusi teknologi yang inovatif untuk memenuhi kebutuhan bisnis Anda.</p>

      <button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Produk</button>

      <div class="row row-cols-1 row-cols-md-3 g-4 mt-3">
        <?php while($row = mysqli_fetch_assoc($produk)): ?>
        <div class="col">
          <div class="product-card">
            <img src="gambar/<?= htmlspecialchars($row['gambar']) ?>" class="img-fluid mb-3 rounded" alt="<?= htmlspecialchars($row['nama']) ?>">
            <h5><?= htmlspecialchars($row['nama']) ?></h5>
            <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
            <div class="d-grid gap-2 d-md-block">
              <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="btn btn-danger btn-sm">Hapus</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <footer>
      Design by: Muhammad Raihan
    </footer>
  </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label>Upload Gambar</label>
          <input type="file" name="gambar" class="form-control" accept="image/*" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>