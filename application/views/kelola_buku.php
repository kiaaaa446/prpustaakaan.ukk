<!DOCTYPE html>
<html>
<head>
<title>Kelola Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

.navbar{
background:#2c3e50;
}

.card-box{
background:white;
border-radius:20px;
padding:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

.table{
background:white;
border-radius:15px;
overflow:hidden;
}

.btn{
border-radius:12px;
font-weight:bold;
}

.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.cover-img{
width:60px;
height:80px;
object-fit:cover;
border-radius:8px;
}

/* 🔥 Tambahan biar form lebih rapi */
.form-group{
margin-bottom:15px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand">
📚 Kelola Buku 
</span>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light">

← Dashboard

</a>

</div>
</nav>

<div class="container mt-4">

<!-- JUDUL -->

<div class="title-box text-center mb-4">

<h4>Data Buku</h4>

</div>

<!-- FORM TAMBAH BUKU -->

<div class="card-box mb-4">

<h5 class="mb-3">Tambah Buku</h5>

<form method="post"
enctype="multipart/form-data"
action="<?php echo base_url('index.php/Admin/tambah_buku'); ?>">

<div class="row">

<!-- Judul -->
<div class="col-md-4 form-group">

<label>Judul</label>

<input type="text" 
name="judul" 
class="form-control" 
required>

</div>

<!-- Pengarang -->
<div class="col-md-4 form-group">

<label>Pengarang</label>

<input type="text" 
name="pengarang" 
class="form-control" 
required>

</div>

<!-- Penerbit -->
<div class="col-md-4 form-group">

<label>Penerbit</label>

<input type="text" 
name="penerbit" 
class="form-control" 
required>

</div>

<!-- Tahun -->
<div class="col-md-3 form-group">

<label>Tahun</label>

<input type="text" 
name="tahun" 
class="form-control">

</div>

<!-- Stok -->
<div class="col-md-3 form-group">

<label>Stok</label>

<input type="number" 
name="stok" 
class="form-control" 
required>

</div>

<!-- Cover -->
<div class="col-md-4 form-group">

<label>Cover Buku</label>

<input type="file" 
name="cover" 
class="form-control">

</div>

<!-- Tombol -->
<div class="col-md-2 form-group d-grid">

<label>&nbsp;</label>

<button class="btn btn-primary">

Simpan

</button>

</div>

</div>

</form>

</div>

<!-- PENCARIAN -->

<div class="card-box mb-4">

<h5>Cari Buku</h5>

<form method="post" action="<?php echo base_url('index.php/Admin/buku'); ?>">

<div class="row">

<div class="col-md-6">

<input type="text" 
name="keyword" 
class="form-control" 
placeholder="Masukkan judul buku...">

</div>

<div class="col-md-6">

<button class="btn btn-success">

Cari

</button>

<a href="<?php echo base_url('index.php/Admin/buku'); ?>" 
class="btn btn-secondary">

Reset

</a>

</div>

</div>

</form>

</div>

<!-- TABEL BUKU -->

<div class="card-box">

<h5 class="mb-3"> 📋 Data Buku</h5>

<table class="table table-bordered table-hover">

<tr class="table-primary text-center">

<th>No</th>
<th>Cover</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

<?php 
$no=1;

foreach($buku as $b){
?>

<tr>

<td class="text-center">
<?php echo $no++; ?>
</td>

<td class="text-center">

<?php if($b->cover){ ?>

<img src="<?php echo base_url('uploads/'.$b->cover); ?>" 
class="cover-img">

<?php } ?>

</td>

<td>
<?php echo $b->judul; ?>
</td>

<td>
<?php echo $b->pengarang; ?>
</td>

<td>
<?php echo $b->penerbit; ?>
</td>

<td class="text-center">
<?php echo $b->tahun; ?>
</td>

<td class="text-center">

<span class="badge bg-info">

<?php echo $b->stok; ?>

</span>

</td>

<td class="text-center">

<a href="<?php echo base_url('index.php/Admin/edit_buku/'.$b->id); ?>" 
class="btn btn-warning btn-sm">

Edit

</a>

<a href="<?php echo base_url('index.php/Admin/hapus_buku/'.$b->id); ?>" 
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>