<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>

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
✏️ Edit Buku
</span>

<div>

<a href="<?php echo base_url('index.php/Admin/buku'); ?>" 
class="btn btn-light">

Kembali

</a>

<a href="<?php echo base_url('index.php/Auth/logout'); ?>" 
class="btn btn-danger">

Logout

</a>

</div>

</div>
</nav>

<div class="container mt-4">

<div class="card shadow p-4">

<h4>Edit Data Buku</h4>

<form method="post" action="<?php echo base_url('index.php/Admin/update_buku'); ?>">

<input type="hidden" name="id" value="<?php echo $buku->id; ?>">

<div class="row">

<div class="col-md-6">
<label>Judul</label>
<input type="text" name="judul" class="form-control"
value="<?php echo $buku->judul; ?>" required>
</div>

<div class="col-md-6">
<label>Pengarang</label>
<input type="text" name="pengarang" class="form-control"
value="<?php echo $buku->pengarang; ?>" required>
</div>

<div class="col-md-6 mt-3">
<label>Penerbit</label>
<input type="text" name="penerbit" class="form-control"
value="<?php echo $buku->penerbit; ?>" required>
</div>

<div class="col-md-6 mt-3">
<label>Tahun</label>
<input type="text" name="tahun" class="form-control"
value="<?php echo $buku->tahun; ?>" required>
</div>

<!-- ✅ TAMBAHAN EDIT STOK -->

<div class="col-md-6 mt-3">
<label>Stok Buku</label>
<input type="number" name="stok" class="form-control"
value="<?php echo $buku->stok; ?>" required>
</div>

</div>

<button class="btn btn-primary mt-3">
Update Buku
</button>

</form>

</div>

</div>

</body>
</html>