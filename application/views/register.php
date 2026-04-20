<!DOCTYPE html>
<html>
<head>
<title>Register User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(to right, #cfe8ff, #eaf4ff);
height:100vh;
}

.register-box{
width:420px;
margin:auto;
margin-top:40px;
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

<div class="register-box shadow">

<h3 class="title">Registrasi User</h3>

<form method="post"
action="<?php echo base_url('index.php/Auth/proses_register'); ?>">

<label>NIS</label>
<input type="text" name="nis" class="form-control" required>

<br>

<label>Nama</label>
<input type="text" name="nama" class="form-control" required>

<br>

<label>Kelas</label>
<input type="text" name="kelas" class="form-control" required>

<br>

<label>Jurusan</label>
<input type="text" name="jurusan" class="form-control" required>

<br>

<label>No Telp</label>
<input type="text" name="no_telp" class="form-control">

<br>

<label>Username</label>
<input type="text" name="username" class="form-control" required>

<br>

<label>Password</label>
<input type="password" name="password" class="form-control" required>

<br>

<button class="btn btn-primary w-100">
Daftar
</button>

</form>

<br>

<center>

<a href="<?php echo base_url('index.php/Auth'); ?>">
Kembali ke Login
</a>

</center>

</div>

</body>
</html>