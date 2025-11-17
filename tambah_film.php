<?php include 'config.php'; ?>
<!DOCTYPE html><html><head><title>Tambah Film</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-4 col-md-6"><h3>Tambah Film</h3><hr>
<?php
if(isset($_POST['tambah'])){
$judul=$_POST['judul']; $sut=$_POST['sutradara']; $harga=$_POST['harga'];
mysqli_query($koneksi,"INSERT INTO film (judul_film,sutradara,harga_tiket) VALUES('$judul','$sut','$harga')");
header("Location:index.php"); }
?>
<form method="POST">
<div class="mb-3"><label>Judul</label><input name="judul" class="form-control" required></div>
<div class="mb-3"><label>Sutradara</label><input name="sutradara" class="form-control" required></div>
<div class="mb-3"><label>Harga</label><input type="number" name="harga" class="form-control" required></div>
<button class="btn btn-primary" name="tambah">SIMPAN</button>
<a href="index.php" class="btn btn-secondary">Kembali</a></form></div></body></html>
