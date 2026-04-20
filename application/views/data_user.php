<!DOCTYPE html>
<html>
<head>
<title>Data User</title>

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

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand">
📚 Admin Perpustakaan
</span>

<div>

<a href="<?php echo base_url('index.php/Admin'); ?>" 
class="btn btn-light">

Data Buku

</a>

<a href="<?php echo base_url('index.php/Admin/data_user'); ?>" 
class="btn btn-light">

Data User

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

<h4>Data User</h4>

<table class="table table-bordered">

<tr class="table-primary">

<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>

</tr>

<?php 
$no=1;
foreach($user as $u){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $u->nama; ?></td>
<td><?php echo $u->username; ?></td>
<td><?php echo $u->role; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>