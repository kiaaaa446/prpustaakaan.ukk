<!DOCTYPE html>
<html>
<head>
<title>Detail Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

.card{
border-radius:20px;
border:none;
}

.card h5{
font-weight:bold;
color:#2c3e50;
}

.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.denda-box{
background:#ffe5e5;
border-radius:15px;
}

.denda-text{
font-size:28px;
font-weight:bold;
color:#e74c3c;
}

.info-text{
font-size:16px;
margin-bottom:8px;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="title-box text-center mb-4">

<h3> Detail Transaksi Peminjaman</h3>

</div>

<div class="row">

<!-- INFORMASI PEMINJAM -->

<div class="col-md-6">

<div class="card shadow p-4">

<h5>Informasi Peminjam</h5>

<hr>

<p class="info-text">
<b>NIS :</b> <?php echo $transaksi->nis; ?>
</p>

<p class="info-text">
<b>Nama :</b> <?php echo $transaksi->nama; ?>
</p>

<p class="info-text">
<b>Kelas :</b> <?php echo $transaksi->kelas; ?>
</p>

<p class="info-text">
<b>Jurusan :</b> <?php echo $transaksi->jurusan; ?>
</p>

</div>

</div>

<!-- INFORMASI BUKU -->

<div class="col-md-6">

<div class="card shadow p-4">

<h5>Informasi Buku</h5>

<hr>

<p class="info-text">
<b>Judul Buku :</b> <?php echo $transaksi->judul; ?>
</p>

<p class="info-text">
<b>Penerbit :</b> <?php echo $transaksi->penerbit; ?>
</p>

</div>

</div>

</div>

<br>

<!-- INFORMASI PEMINJAMAN -->

<div class="card shadow p-4">

<h5 class="text-center">
 Informasi Peminjaman
</h5>

<hr>

<div class="row text-center">

<div class="col-md-4">

<b>Tanggal Pinjam</b>

<br><br>

<?php echo $transaksi->tgl_pinjam; ?>

</div>

<div class="col-md-4">

<b>Tanggal Kembali</b>

<br><br>

<?php 
echo $transaksi->tgl_kembali 
? $transaksi->tgl_kembali 
: "-";
?>

</div>

<div class="col-md-4">

<b>Status</b>

<br><br>

<?php echo ucfirst($transaksi->status); ?>

</div>

</div>

</div>

<br>

<!-- DENDA -->

<div class="card shadow p-4 denda-box">

<h5 class="text-center">
 Denda
</h5>

<hr>

<div class="text-center">

<div class="denda-text">

Rp <?php echo number_format($transaksi->denda,0,',','.'); ?>

</div>

</div>

</div>

<br>

<div class="text-center">

<a href="<?php echo base_url('index.php/Admin/transaksi'); ?>" 
class="btn btn-dark px-4">

← Kembali

</a>

</div>

</div>

</body>
</html>