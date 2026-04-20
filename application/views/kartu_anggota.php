<!DOCTYPE html>
<html>
<head>
<title>Kartu Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background-color:#eaf4ff;
}

/* KARTU */

.kartu{
width:350px;
height:200px;

/* 🔵 WARNA BIRU DASAR (bukan gradasi biar print stabil) */
background:#5aa9ff;

color:white;

border-radius:15px;

padding:15px;

margin:auto;

box-shadow:0 4px 8px rgba(0,0,0,0.2);

/* 🔥 WAJIB supaya warna ikut ke print */
-webkit-print-color-adjust: exact;
print-color-adjust: exact;
}

/* JUDUL */

.kartu h5{
margin-bottom:10px;
font-weight:bold;
}

.kartu p{
margin:2px 0;
font-size:14px;
}

.logo{
font-size:20px;
font-weight:bold;
margin-bottom:5px;
}

/* PRINT */

@media print {

.no-print{
display:none;
}

body{
background:white;
}

/* 🔥 paksa warna tetap */
.kartu{
background:#5aa9ff !important;
color:white !important;

-webkit-print-color-adjust: exact;
print-color-adjust: exact;
}

}

</style>

</head>

<body>

<div class="container mt-5 text-center">

<h3 class="mb-4 no-print">
🎫 Kartu Anggota Perpustakaan
</h3>

<!-- KARTU -->

<div class="kartu">

<div class="logo">
📚 PERPUSTAKAAN
</div>

<h5>KARTU ANGGOTA</h5>

<p><b>NIS :</b> <?php echo $user->nis; ?></p>

<p><b>Nama :</b> <?php echo $user->nama; ?></p>

<p><b>Kelas :</b> <?php echo $user->kelas; ?></p>

<p><b>Jurusan :</b> <?php echo $user->jurusan; ?></p>

</div>

<!-- BUTTON -->

<div class="mt-4 no-print">

<button 
onclick="window.print()" 
class="btn btn-success">

🖨 Cetak Kartu

</button>

<a href="<?php echo base_url('index.php/Admin/anggota'); ?>" 
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</body>
</html>