<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>

<h2>Daftar Peminjaman</h2>

<?php if (!empty($peminjaman)): ?>
    <ul>
        <?php foreach ($peminjaman as $row): ?>
            <li>
                <?= esc($row['nama_anggota']) ?> - 
                <?= esc($row['judul_buku']) ?>
                <a href="/admin/peminjaman/detail/<?= $row['id'] ?>">Detail</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Tidak ada data peminjaman.</p>
<?php endif; ?>