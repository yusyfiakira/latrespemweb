<?php include 'config.php'; ?>
<!DOCTYPE html><html><head><title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head><body class="bg-light">
<div class="container mt-5"><div class="col-md-5 mx-auto"><div class="card shadow">
<div class="card-header bg-primary text-white">Register</div><div class="card-body">
<?php
if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $q = mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password) VALUES ('$nama','$username','$password')");
    if ($q) header("Location: login.php?msg=registered");
    else echo "<div class='alert alert-danger'>Username sudah digunakan!</div>";
}
?>
<form method="POST">
<div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<button class="btn btn-primary w-100" name="register">REGISTER</button>
</form>
<a href="login.php" class="d-block mt-3 text-center">Sudah punya akun?</a>
</div></div></div></div></body></html>
