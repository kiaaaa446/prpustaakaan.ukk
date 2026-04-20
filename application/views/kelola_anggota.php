<!DOCTYPE html>
<html>
<head>
<title>Kelola Anggota</title>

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

.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.btn{
border-radius:12px;
font-weight:bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand">
👤 Kelola Anggota
</span>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light">
← Dashboard
</a>

</div>
</nav>

<div class="container mt-4">

<div class="title-box text-center mb-4">
<h4> Data Anggota</h4>
</div>

<!-- FORM TAMBAH -->
<div class="card-box mb-4">

<h5>Tambah Anggota</h5>

<form method="post" action="<?php echo base_url('index.php/Admin/tambah_anggota'); ?>">

<div class="row">

<div class="col-md-2">
<label>NIS</label>
<input type="text" name="nis" class="form-control">
</div>

<div class="col-md-2">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="col-md-2">
<label>Kelas</label>
<input type="text" name="kelas" class="form-control">
</div>

<div class="col-md-2">
<label>Jurusan</label>
<input type="text" name="jurusan" class="form-control">
</div>

<div class="col-md-2">
<label>No Telp</label>
<input type="text" name="no_telp" class="form-control">
</div>

<div class="col-md-2">
<label>&nbsp;</label>
<button class="btn btn-primary w-100">
Simpan
</button>
</div>

</div>

</form>

</div>

<!-- 🔥 FILTER (DI BAWAH FORM TAMBAH) -->
<div class="card-box mb-4">

<h5>Pencarian Anggota</h5>

<form method="post" action="<?php echo base_url('index.php/Admin/anggota'); ?>">

<div class="row">

<div class="col-md-8">
<input type="text" 
name="keyword" 
class="form-control" 
placeholder="Cari NIS / nama / kelas...">
</div>

<div class="col-md-2">
<button class="btn btn-success w-100">
Cari
</button>
</div>

<div class="col-md-2">
<a href="<?php echo base_url('index.php/Admin/anggota'); ?>" 
class="btn btn-secondary w-100">
Reset
</a>
</div>

</div>

</form>

</div>

<!-- TABEL -->
<div class="card-box">

<h5>📋 Data Anggota</h5>

<table class="table table-bordered table-hover">

<tr class="table-primary text-center">

<th>No</th>
<th>NIS</th>
<th>Nama</th>
<th>Kelas</th>
<th>Jurusan</th>
<th>No Telp</th>
<th>Aksi</th>

</tr>

<?php 
$no=1;
foreach($user as $u){
?>

<tr>

<td class="text-center"><?php echo $no++; ?></td>

<td><?php echo isset($u->nis)?$u->nis:'-'; ?></td>
<td><?php echo $u->nama; ?></td>
<td><?php echo isset($u->kelas)?$u->kelas:'-'; ?></td>
<td><?php echo isset($u->jurusan)?$u->jurusan:'-'; ?></td>
<td><?php echo isset($u->no_telp)?$u->no_telp:'-'; ?></td>

<td class="text-center">

<a href="<?php echo base_url('index.php/Admin/cetak_kartu/'.$u->id); ?>" 
class="btn btn-info btn-sm">
🖨 Cetak Kartu
</a>

<a href="<?php echo base_url('index.php/Admin/edit_user/'.$u->id); ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="<?php echo base_url('index.php/Admin/hapus_user/'.$u->id); ?>" 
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