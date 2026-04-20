<!DOCTYPE html>
<html>
<head>
<title>Kelola Transaksi</title>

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

.table thead{
background:#cfe2ff;
font-weight:bold;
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

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand fw-bold">
🔄 Kelola Transaksi
</span>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light fw-bold">
← Dashboard
</a>

</div>
</nav>

<div class="container mt-4">

<div class="title-box text-center mb-4">
<h4>Kelola Transaksi</h4>
</div>

<!-- =========================
FORM TAMBAH (FIX + TGL KEMBALI)
========================= -->
<div class="card-box">

<h5 class="mb-3 fw-bold">
Tambah Transaksi
</h5>

<form method="post" action="<?php echo base_url('index.php/Admin/tambah_transaksi'); ?>">

<div class="row">

<div class="col-md-3">
<label>User</label>
<select name="user_id" class="form-control" required>
<option value="">-- Pilih User --</option>
<?php foreach($user as $u){ ?>
<option value="<?php echo $u->id; ?>">
<?php echo $u->nama; ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-3">
<label>Buku</label>
<select name="buku_id" class="form-control" required>
<?php foreach($buku as $b){ ?>
<option value="<?php echo $b->id; ?>">
<?php echo $b->judul; ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-2">
<label>Tgl Pinjam</label>
<input type="date" name="tgl_pinjam" class="form-control" required>
</div>

<!-- 🔥 TAMBAHAN TANGGAL KEMBALI -->
<div class="col-md-2">
<label>Tgl Kembali</label>
<input type="date" name="tgl_kembali" class="form-control">
</div>

<div class="col-md-2">
<label>Status</label>
<select name="status" class="form-control">
<option value="dipinjam">Dipinjam</option>
<option value="dikembalikan">Dikembalikan</option>
</select>
</div>

<div class="col-md-2 mt-2">
<label>&nbsp;</label>
<button class="btn btn-primary w-100">
Simpan
</button>
</div>

</div>

</form>

</div>

<!-- =========================
FILTER (SEARCH BERFUNGSI)
========================= -->
<div class="card-box mt-4">

<h5>Pencarian Transaksi</h5>

<form method="post" action="<?php echo base_url('index.php/Admin/transaksi'); ?>">

<div class="row">

<div class="col-md-8">
<input type="text" 
name="keyword" 
class="form-control" 
placeholder="Cari nama user / judul buku...">
</div>

<div class="col-md-2">
<button class="btn btn-success w-100">
Cari
</button>
</div>

<div class="col-md-2">
<a href="<?php echo base_url('index.php/Admin/transaksi'); ?>" 
class="btn btn-secondary w-100">
Reset
</a>
</div>

</div>

</form>

</div>

<!-- =========================
TABEL
========================= -->
<div class="card-box mt-4">

<table class="table table-bordered table-hover">

<thead>
<tr>
<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
<th>Denda</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($transaksi as $t){ ?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $t->nama; ?></td>
<td><?php echo $t->judul; ?></td>
<td><?php echo $t->tgl_pinjam; ?></td>
<td><?php echo $t->tgl_kembali ? $t->tgl_kembali : "-"; ?></td>

<td>
<?php 
if($t->status == 'dipinjam'){
echo "<span class='badge bg-warning text-dark'>Dipinjam</span>";
}else{
echo "<span class='badge bg-success'>Dikembalikan</span>";
}
?>
</td>

<td>
Rp <?php echo isset($t->denda) ? number_format($t->denda,0,',','.') : '0'; ?>
</td>

<td>

<a href="<?php echo base_url('index.php/Admin/detail_transaksi/'.$t->id); ?>"
class="btn btn-info btn-sm">
Detail
</a>

<?php if($t->status == 'dipinjam'){ ?>
<a href="<?php echo base_url('index.php/Admin/setujui_kembali/'.$t->id); ?>"
class="btn btn-success btn-sm">
Dikembalikan
</a>
<?php } ?>

<a href="<?php echo base_url('index.php/Admin/hapus_transaksi/'.$t->id); ?>"
class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>