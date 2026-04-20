<!DOCTYPE html>
<html>
<head>
<title>Login Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(to right, #cfe8ff, #eaf4ff);
    height:100vh;
}

.login-box{
    width:350px;
    margin:auto;
    margin-top:120px;
    background:white;
    padding:30px;
    border-radius:15px;
}

.btn-primary{
    background-color:#5aa9ff;
    border:none;
}

.title{
    color:#5aa9ff;
    font-weight:bold;
    text-align:center;
}

</style>

</head>

<body>

<div class="login-box shadow">

<h3 class="title">Login Perpustakaan</h3>

<form method="post" action="<?php echo base_url('index.php/Auth/proses_login'); ?>">

<label>Username</label>
<input type="text" name="username" class="form-control" required>

<br>

<label>Password</label>
<input type="password" name="password" class="form-control" required>

<br>

<button class="btn btn-primary w-100">
Login
</button>

</form>

<br>

<center>

<a href="<?php echo base_url('index.php/Auth/register'); ?>">
Belum punya akun? Daftar
</a>

</center>

</div>

</body>
</html>