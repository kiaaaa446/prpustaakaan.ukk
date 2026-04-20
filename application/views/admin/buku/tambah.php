<h2>Tambah Buku</h2>

<form action="<?= base_url('buku/tambah_aksi'); ?>" method="post">

<div>
    <label>Judul Buku</label><br>
    <input type="text" name="judul" required>
</div>

<br>

<div>
    <label>Pengarang</label><br>
    <input type="text" name="pengarang" required>
</div>

<br>

<div>
    <label>Penerbit</label><br>
    <input type="text" name="penerbit" required>
</div>

<br>

<div>
    <label>Tahun Terbit</label><br>
    <input type="number" name="tahun" required>
</div>

<br>

<div>
    <label>Stok Buku</label><br>
    <input type="number" name="stok" required>
</div>

<br>

<button type="submit">Simpan</button>

</form>