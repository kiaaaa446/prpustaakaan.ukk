<!DOCTYPE html>
<html>
<head>
<title>Laporan Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== WARNA SAMA KAYAK KELOLA BUKU ===== */

body{
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

.navbar{
background:#2c3e50;
}

/* CARD */
.card{
background:white;
border-radius:20px;
padding:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

/* TABLE */
.table{
background:white;
border-radius:15px;
overflow:hidden;
}

.table th{
background:#cfe2ff;
color:black;
font-weight:bold;
}

.table td{
color:black;
}

/* BUTTON */
.btn-primary{
background:#5aa9ff;
border:none;
border-radius:12px;
font-weight:bold;
}

.btn-success{
background:#22c55e;
border:none;
border-radius:12px;
font-weight:bold;
}

.btn-secondary{
background:#94a3b8;
border:none;
border-radius:12px;
font-weight:bold;
}

/* TITLE BOX biar mirip */
.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* PRINT */
@media print {
.no-print{
display:none;
}

body{
background:white;
}
}

</style>

</head>

<body>

<nav class="navbar navbar-dark no-print">
<div class="container-fluid">

<span class="navbar-brand fw-bold">
🧾 Laporan Peminjaman
</span>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light">
← Dashboard
</a>

</div>
</nav>

<div class="container mt-4">

<!-- TITLE -->
<div class="title-box text-center mb-4">
<h4>Laporan Peminjaman</h4>
</div>

<!-- FORM FILTER -->
<div class="card mb-4 no-print">

<h5 class="mb-3"> Filter Laporan</h5>

<form method="post"
action="<?php echo base_url('index.php/Admin/laporan'); ?>">

<div class="row">

<div class="col-md-3">

<label>Tanggal Pinjam</label>

<input 
type="date"
name="tgl_pinjam"
class="form-control">

</div>

<div class="col-md-3">

<label>Tanggal Kembali</label>

<input 
type="date"
name="tgl_kembali"
class="form-control">

</div>

<div class="col-md-6">

<label>&nbsp;</label>
<br>

<button type="submit" class="btn btn-primary">
 Cari
</button>

<a href="<?php echo base_url('index.php/Admin/laporan'); ?>" 
class="btn btn-secondary">
Reset
</a>

<button type="button" onclick="window.print()" class="btn btn-success">
🖨 Cetak
</button>

</div>

</div>

</form>

</div>

<!-- TABEL -->
<div class="card">

<h5 class="mb-3">📋 Data Laporan</h5>

<table class="table table-bordered table-hover">

<thead>

<tr>
<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php 
$no=1;

if(!empty($transaksi)){

foreach($transaksi as $t){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $t->nama; ?></td>
<td><?php echo $t->judul; ?></td>
<td><?php echo $t->tgl_pinjam; ?></td>

<td>
<?php echo $t->tgl_kembali ? $t->tgl_kembali : '-'; ?>
</td>

<td>
<?php 
if($t->status == 'dipinjam'){
echo "<span class='badge bg-warning text-dark'>Dipinjam</span>";
}else{
echo "<span class='badge bg-success'>Dikembalikan</span>";
}
?>
</td>

</tr>

<?php } } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>