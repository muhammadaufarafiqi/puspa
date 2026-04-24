<<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">✅ <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Manajemen Anggota</div>
            <h1 class="page-title">Data Anggota</h1>
        </div>
        <a href="/admin/anggota/tambah" class="btn btn-primary">＋ Tambah Anggota</a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Anggota Perpustakaan</div>
                <div class="card-subtitle"><?= count($anggota) ?> anggota terdaftar</div>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No. Identitas</th>
                    <th>Jenis ID</th>
                    <th>No. HP</th>
                    <th>Riwayat Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($anggota)): ?>
                    <?php foreach ($anggota as $a): ?>
                    <tr>
                        <td><strong><?= esc($a['nama']) ?></strong></td>
                        <td style="font-family:monospace;font-size:13px"><?= esc($a['no_identitas']) ?></td>
                        <td><span class="badge badge-orange"><?= esc($a['jenis_identitas']) ?></span></td>
                        <td style="color:var(--muted)"><?= esc($a['no_hp'] ?? '-') ?></td>
                        <td>
                            <span style="font-size:13px"><?= $a['total_pinjam'] ?? 0 ?> kali</span>
                            <?php if (($a['sedang_pinjam'] ?? 0) > 0): ?>
                                <span class="badge badge-yellow" style="margin-left:5px">Sedang pinjam</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $a['status'] == 'aktif' ? 'badge-green' : 'badge-gray' ?>">
                                <?= ucfirst($a['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="/admin/anggota/edit/<?= $a['id'] ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
                                <a href="/admin/anggota/hapus/<?= $a['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus anggota ini?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon">👥</div>
                            <p>Belum ada anggota. <a href="/admin/anggota/tambah" style="color:var(--accent)">Tambah sekarang</a>.</p>
                        </div>
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
</body>
</html>