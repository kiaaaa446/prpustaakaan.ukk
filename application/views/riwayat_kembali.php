<!DOCTYPE html>
<html>
<head>
<title>Riwayat Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background-color:#eaf4ff;}
.navbar{background-color:#5aa9ff;}
</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand">
📖 Riwayat Peminjaman
</span>

<a href="<?php echo base_url('index.php/User'); ?>" 
class="btn btn-light">

Kembali

</a>

</div>
</nav>

<div class="container mt-4">

<table class="table table-bordered">

<tr class="table-primary">

<th>No</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Aksi</th>

</tr>

<?php 
$no=1;
foreach($pinjam as $p){
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $p->judul; ?></td>

<td><?php echo $p->tgl_pinjam; ?></td>

<td>

<a href="<?php echo base_url('index.php/User/kembalikan/'.$p->id); ?>" 
class="btn btn-danger btn-sm">

Kembalikan

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>