<!DOCTYPE html>
<html>
<head>
<title>Kelola Transaksi</title>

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
🔄 Kelola Transaksi
</span>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light">

Kembali

</a>

</div>
</nav>

<div class="container mt-4">

<table class="table table-bordered">

<tr class="table-primary">

<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>

</tr>

<?php 
$no=1;
foreach($transaksi as $t){
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $t->nama; ?></td>

<td><?php echo $t->judul; ?></td>

<td><?php echo $t->tgl_pinjam; ?></td>

<td><?php echo $t->tgl_kembali; ?></td>

<td><?php echo $t->status; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>