<h2>Daftar Buku</h2>

<a href="/buku/tambah">Tambah Buku</a>

<table border="1" cellpadding="10">
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Kategori</th>
    <th>Stok</th>
</tr>

<?php foreach ($buku as $b) : ?>
<tr>
    <td><?= $b['judul']; ?></td>
    <td><?= $b['penulis']; ?></td>
    <td><?= $b['penerbit']; ?></td>
    <td><?= $b['tahun']; ?></td>
    <td><?= $b['kategori_id']; ?></td>
    <td><?= $b['stok']; ?></td>
</tr>
<?php endforeach; ?>

</table>