<?php include 'config.php'; if(!isset($_SESSION['login'])) header("Location: login.php?msg=belumlogin"); ?>
<!DOCTYPE html><html><head><title>Halaman Utama</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light"><div class="container mt-4">
<div class="d-flex justify-content-between">
<h3>Selamat datang, <?= $_SESSION['nama'] ?></h3>
<a href="logout.php" class="btn btn-danger">Logout</a></div><hr>
<a href="tambah_film.php" class="btn btn-primary mb-3">Tambah Film</a>
<table class="table table-bordered table-striped"><thead class="table-dark text-center">
<tr><th>ID</th><th>Judul Film</th><th>Sutradara</th><th>Harga Tiket</th><th>Aksi</th></tr></thead><tbody>
<?php
$q=mysqli_query($koneksi,"SELECT * FROM film"); $total=0;
while($r=mysqli_fetch_assoc($q)){ $total+=$r['harga_tiket']; ?>
<tr>
<td><?= $r['id_film'] ?></td>
<td><?= $r['judul_film'] ?></td>
<td><?= $r['sutradara'] ?></td>
<td>Rp <?= number_format($r['harga_tiket'],0,',','.') ?></td>
<td>
<a href="edit_film.php?id=<?= $r['id_film'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_film.php?id=<?= $r['id_film'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus film ini?')">Hapus</a>
</td></tr>
<?php } ?></tbody>
<tfoot><tr class="fw-bold"><td colspan="3">Total Harga Tiket</td>
<td colspan="2">Rp <?= number_format($total,0,',','.') ?></td></tr></tfoot>
</table></div></body></html>
