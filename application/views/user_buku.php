<!DOCTYPE html>
<html>
<head>
<title>Daftar Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

.navbar{
background:#2c3e50;
}

/* CARD SEARCH */
.search-box{
background:white;
padding:20px;
border-radius:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

/* TABLE */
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

.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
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

<span class="navbar-brand fw-bold">📚 Daftar Buku</span>

<a href="<?php echo base_url('index.php/User'); ?>" class="btn btn-light">
Dashboard
</a>

</div>
</nav>

<div class="container mt-4">

<div class="title-box mb-4">
<h4>Daftar Buku Tersedia</h4>
</div>

<!-- SEARCH -->
<div class="search-box mb-4">

<h5>Pencarian Buku</h5>

<form method="post" action="<?php echo base_url('index.php/User/buku'); ?>">

<div class="row align-items-center">

<div class="col-md-5">
<input type="text" name="keyword" class="form-control"
placeholder="Cari judul / pengarang / penerbit">
</div>

<div class="col-md-3 mt-2 mt-md-0">
<button class="btn btn-success">Cari</button>
<a href="<?php echo base_url('index.php/User/buku'); ?>" class="btn btn-secondary">Reset</a>
</div>

</div>

</form>

</div>

<!-- TABLE -->
<table class="table table-bordered table-hover">

<thead>
<tr>

<th>No</th>
<th>Cover</th> <!-- TAMBAHAN -->
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Tahun</th>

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
<td><?php echo $b->pengarang; ?></td>
<td><?php echo $b->penerbit; ?></td>
<td><?php echo $b->tahun; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>