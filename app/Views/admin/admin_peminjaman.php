<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">✅ <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Sirkulasi Buku</div>
            <h1 class="page-title">Peminjaman</h1>
        </div>
        <?php if (!empty($total_request)): ?>
            <span class="badge badge-yellow" style="font-size:14px;padding:8px 16px">
                ⏳ <?= $total_request ?> Request Menunggu
            </span>
        <?php endif; ?>
    </div>

    <!-- Filter Status -->
    <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
        <a href="?" class="btn btn-secondary btn-sm <?= !isset($_GET['status']) ? 'btn-primary' : '' ?>">Semua</a>
        <a href="?status=menunggu" class="btn btn-secondary btn-sm" style="<?= ($_GET['status'] ?? '') == 'menunggu' ? 'background:var(--accent);color:#fff' : '' ?>">⏳ Menunggu</a>
        <a href="?status=dipinjam" class="btn btn-secondary btn-sm" style="<?= ($_GET['status'] ?? '') == 'dipinjam' ? 'background:var(--accent);color:#fff' : '' ?>">📖 Dipinjam</a>
        <a href="?status=dikembalikan" class="btn btn-secondary btn-sm" style="<?= ($_GET['status'] ?? '') == 'dikembalikan' ? 'background:var(--accent);color:#fff' : '' ?>">✅ Dikembalikan</a>
        <a href="?status=ditolak" class="btn btn-secondary btn-sm" style="<?= ($_GET['status'] ?? '') == 'ditolak' ? 'background:var(--accent);color:#fff' : '' ?>">❌ Ditolak</a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Riwayat Peminjaman</div>
                <div class="card-subtitle"><?= count($peminjaman) ?> transaksi</div>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Periode</th>
                    <th>Jaminan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $filter = $_GET['status'] ?? '';
                $filtered = $filter ? array_filter($peminjaman, fn($p) => $p['status'] === $filter) : $peminjaman;
                ?>
                <?php if (!empty($filtered)): ?>
                    <?php foreach ($filtered as $p): ?>
                    <?php $late = $p['status'] == 'dipinjam' && $p['sisa_hari'] < 0; ?>
                    <tr>
                        <td style="font-family:monospace;font-size:12px;color:var(--muted)"><?= esc($p['kode_pinjam']) ?></td>
                        <td>
                            <div style="font-weight:600"><?= esc($p['nama_anggota']) ?></div>
                            <div style="font-size:11px;color:var(--muted)"><?= esc($p['jenis_identitas']) ?>: <?= esc($p['no_identitas']) ?></div>
                        </td>
                        <td>
                            <div style="font-weight:500"><?= esc($p['judul_buku']) ?></div>
                            <div style="font-size:11px;color:var(--muted)"><?= esc($p['nama_kategori']) ?></div>
                        </td>
                        <td style="font-size:12px">
                            <div><?= date('d M Y', strtotime($p['tgl_pinjam'])) ?></div>
                            <div style="color:var(--muted)">s/d <?= date('d M Y', strtotime($p['tgl_kembali_rencana'])) ?></div>
                            <?php if ($p['status'] == 'dipinjam'): ?>
                                <div style="font-size:11px;color:<?= $late ? 'var(--red)' : 'var(--muted)' ?>;margin-top:2px">
                                    <?= $late ? '⚠️ Terlambat '.abs($p['sisa_hari']).' hari' : $p['sisa_hari'].' hari lagi' ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-orange"><?= esc($p['jaminan']) ?></span></td>
                        <td>
                            <?php if ($p['status'] == 'menunggu'): ?>
                                <span class="badge badge-yellow">⏳ Menunggu</span>
                            <?php elseif ($p['status'] == 'dipinjam'): ?>
                                <span class="badge badge-orange"><?= $late ? '🔴 Terlambat' : '📖 Dipinjam' ?></span>
                            <?php elseif ($p['status'] == 'dikembalikan'): ?>
                                <span class="badge badge-green">✅ Kembali</span>
                                <?php if ($p['denda'] > 0): ?>
                                    <div style="font-size:11px;color:var(--red);margin-top:3px">Denda: Rp <?= number_format($p['denda'],0,',','.') ?></div>
                                <?php endif; ?>
                            <?php elseif ($p['status'] == 'ditolak'): ?>
                                <span class="badge badge-red">❌ Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap">
                                <a href="/admin/peminjaman/detail/<?= $p['id'] ?>" class="btn btn-secondary btn-sm">👁️</a>
                                <?php if ($p['status'] == 'menunggu'): ?>
                                    <a href="/admin/peminjaman/approve/<?= $p['id'] ?>" class="btn btn-success btn-sm"
                                       onclick="return confirm('Setujui request ini?')">✅</a>
                                    <a href="/admin/peminjaman/tolak/<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Tolak request ini?')">❌</a>
                                <?php elseif ($p['status'] == 'dipinjam'): ?>
                                    <a href="/admin/peminjaman/kembalikan/<?= $p['id'] ?>" class="btn btn-success btn-sm"
                                       onclick="return confirm('Konfirmasi pengembalian?')">↩️ Kembalikan</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon">🔄</div>
                            <p>Tidak ada data peminjaman.</p>
                        </div>
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
</body>
</html>