<!DOCTYPE html>
<html>
<head>
<title>Cetak Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@media print {
    .no-print {
        display: none;
    }
}

h3{
text-align:center;
}

</style>

</head>

<body onload="window.print()">

<div class="container mt-4">

<h3>
LAPORAN PEMINJAMAN PERPUSTAKAAN
</h3>

<br>

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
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

<td>
<?php 
echo $t->tgl_kembali ? $t->tgl_kembali : '-';
?>
</td>

<td><?php echo $t->status; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>