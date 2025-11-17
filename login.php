<?php include 'config.php'; ?>
<!DOCTYPE html><html><head><title>Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head><body class="bg-light">
<div class="container mt-5"><div class="col-md-4 mx-auto"><div class="card shadow">
<div class="card-header bg-success text-white">Login</div><div class="card-body">
<?php
if (isset($_GET['msg'])) {
    if ($_GET['msg']=='fail') echo "<div class='alert alert-danger'>Login gagal!</div>";
    if ($_GET['msg']=='logout') echo "<div class='alert alert-info'>Logout berhasil!</div>";
    if ($_GET['msg']=='belumlogin') echo "<div class='alert alert-warning'>Belum login!</div>";
    if ($_GET['msg']=='registered') echo "<div class='alert alert-success'>Registrasi berhasil!</div>";
}
if (isset($_POST['login'])) {
    $user=$_POST['username']; $pass=$_POST['password'];
    $q=mysqli_query($koneksi,"SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $d=mysqli_fetch_assoc($q);
    if($d){ $_SESSION['login']=true; $_SESSION['nama']=$d['nama_lengkap']; header("Location: index.php"); }
    else header("Location: login.php?msg=fail");
}
?>
<form method="POST">
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<button class="btn btn-success w-100" name="login">LOGIN</button>
</form>
<a href="register.php" class="d-block mt-3 text-center">Belum punya akun?</a>
</div></div></div></div></body></html>
