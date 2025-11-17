<?php include 'config.php'; $id=$_GET['id'];
$q=mysqli_query($koneksi,"SELECT * FROM film WHERE id_film=$id"); $d=mysqli_fetch_assoc($q); ?>
<!DOCTYPE html><html><head><title>Edit Film</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-4 col-md-6"><h3>Edit Film</h3><hr>
<?php
if(isset($_POST['update'])){
$judul=$_POST['judul']; $sut=$_POST['sutradara']; $harga=$_POST['harga'];
mysqli_query($koneksi,"UPDATE film SET judul_film='$judul', sutradara='$sut', harga_tiket='$harga' WHERE id_film=$id");
header("Location:index.php"); }
?>
<form method="POST">
<div class="mb-3"><label>ID</label><input value="<?= $d['id_film'] ?>" class="form-control" readonly></div>
<div class="mb-3"><label>Judul</label><input name="judul" value="<?= $d['judul_film'] ?>" class="form-control"></div>
<div class="mb-3"><label>Sutradara</label><input name="sutradara" value="<?= $d['sutradara'] ?>" class="form-control"></div>
<div class="mb-3"><label>Harga</label><input type="number" name="harga" value="<?= $d['harga_tiket'] ?>" class="form-control"></div>
<button class="btn btn-warning" name="update">UPDATE</button>
<a href="index.php" class="btn btn-secondary">Kembali</a></form></div></body></html>
