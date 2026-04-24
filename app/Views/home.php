<!DOCTYPE html>
<html>
<head>
<title>PUSTA - Perpustakaan Kita</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="/">PUSTA</a>
<a href="/admin" class="btn btn-warning">Admin</a>
</div>
</nav>

<div class="container mt-4">
<h3>Daftar Buku</h3>
<table class="table table-bordered">
<tr>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
</tr>

<?php foreach($buku as $b): ?>
<tr>
<td><?= $b['judul']; ?></td>
<td><?= $b['penulis']; ?></td>
<td><?= $b['penerbit']; ?></td>
<td><?= $b['tahun']; ?></td>
<td><?= $b['stok']; ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>