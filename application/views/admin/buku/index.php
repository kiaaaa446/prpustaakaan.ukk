<h2>Data Buku</h2>

<a href="<?= base_url('buku/tambah'); ?>">
    Tambah Buku
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php 
$no = 1;
foreach($buku as $b){ 
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $b->judul; ?></td>
    <td><?= $b->pengarang; ?></td>
    <td><?= $b->penerbit; ?></td>
    <td><?= $b->tahun; ?></td>
    <td><?= $b->stok; ?></td>

    <td>
        <a href="<?= base_url('buku/hapus/'.$b->id); ?>">
            Hapus
        </a>
    </td>

</tr>

<?php } ?>

</table>