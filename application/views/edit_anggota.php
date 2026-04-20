<!DOCTYPE html>
<html>
<head>
<title>Edit Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background-color:#eaf4ff;
}

.navbar{
background-color:#5aa9ff;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand">
✏️ Edit Anggota
</span>

<a href="<?php echo base_url('index.php/Admin/anggota'); ?>" 
class="btn btn-light">

Kembali

</a>

</div>
</nav>

<div class="container mt-4">

<div class="card shadow p-4">

<h4>Edit Data Anggota</h4>

<form method="post" action="<?php echo base_url('index.php/Admin/update_user'); ?>">

<input type="hidden" name="id" value="<?php echo $user->id; ?>">

<div class="row">

<div class="col-md-6">
<label>NIS</label>
<input type="text" name="nis" class="form-control"
value="<?php echo isset($user->nis)?$user->nis:''; ?>">
</div>

<div class="col-md-6">
<label>Nama</label>
<input type="text" name="nama" class="form-control"
value="<?php echo isset($user->nama)?$user->nama:''; ?>" required>
</div>

<div class="col-md-6 mt-3">
<label>Kelas</label>
<input type="text" name="kelas" class="form-control"
value="<?php echo isset($user->kelas)?$user->kelas:''; ?>">
</div>

<div class="col-md-6 mt-3">
<label>Jurusan</label>
<input type="text" name="jurusan" class="form-control"
value="<?php echo isset($user->jurusan)?$user->jurusan:''; ?>">
</div>

<div class="col-md-6 mt-3">
<label>No Telp</label>
<input type="text" name="no_telp" class="form-control"
value="<?php echo isset($user->no_telp)?$user->no_telp:''; ?>">
</div>

</div>

<button type="submit" class="btn btn-primary mt-3">
Update Anggota
</button>

</form>

</div>

</div>

</body>
</html>