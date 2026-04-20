<!DOCTYPE html>
<html>
<head>
<title>Pinjam Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

.navbar{
background:#2c3e50;
}

.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
}

.table{
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.table thead{
background:#cfe2ff;
}

.btn{
border-radius:10px;
font-weight:bold;
}

/* TAMBAHAN COVER */
.cover-img{
width:60px;
height:80px;
object-fit:cover;
border-radius:8px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand fw-bold">📖 Pinjam Buku</span>

<a href="<?php echo base_url('index.php/User'); ?>" class="btn btn-light">
Dashboard
</a>

</div>
</nav>

<div class="container mt-4">

<div class="title-box mb-4">
<h4>Pinjam Buku Tersedia</h4>
</div>

<table class="table table-bordered table-hover">

<thead>
<tr>
<th>No</th>
<th>Cover</th> <!-- TAMBAHAN -->
<th>Nama Buku</th>
<th>Penerbit</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($buku as $b){ ?>

<tr>

<td><?php echo $no++; ?></td>

<!-- COVER -->
<td class="text-center">

<?php if($b->cover){ ?>

<img src="<?php echo base_url().'uploads/'.$b->cover; ?>" 
class="cover-img">

<?php } ?>

</td>

<td><?php echo $b->judul; ?></td>

<td><?php echo $b->penerbit; ?></td>

<td><?php echo isset($b->stok) ? $b->stok : '1'; ?></td>

<td>

<a href="<?php echo base_url('index.php/User/proses_pinjam/'.$b->id); ?>"
class="btn btn-success btn-sm">

Pinjam

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>