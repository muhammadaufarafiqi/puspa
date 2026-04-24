<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">✅ <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Perpustakaan Digital</div>
            <h1 class="page-title">Dashboard Admin</h1>
        </div>
        <a href="/admin/buku/tambah" class="btn btn-primary">＋ Tambah Buku</a>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Judul Buku</div>
            <div class="stat-value"><?= $total_buku ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Keseluruhan Stok</div>
            <div class="stat-value"><?= $total_stok ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value" style="color:var(--accent)"><?= $total_dipinjam ?></div>
        </div>
        <div class="stat-card" style="cursor:pointer" onclick="location.href='/admin/peminjaman'">
            <div class="stat-label">⏳ Request Masuk</div>
            <div class="stat-value" style="color:<?= $total_request > 0 ? '#b7791f' : 'var(--ink)' ?>">
                <?= $total_request ?>
            </div>
            <?php if ($total_request > 0): ?>
                <div style="font-size:11px;color:#b7791f;margin-top:4px">Perlu konfirmasi →</div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($request_masuk)): ?>
    <div class="card" style="margin-bottom:28px;border:2px solid #d69e2e">
        <div class="card-header" style="background:#fffbeb">
            <div>
                <div class="card-title">⏳ Request Peminjaman Masuk</div>
                <div class="card-subtitle"><?= count($request_masuk) ?> request menunggu konfirmasi kamu</div>
            </div>
            <a href="/admin/peminjaman" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Jaminan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($request_masuk as $r): ?>
                <tr>
                    <td>
                        <div style="font-weight:600"><?= esc($r['nama_anggota']) ?></div>
                        <div style="font-size:11px;color:var(--muted)"><?= esc($r['no_hp']) ?></div>
                    </td>
                    <td>
                        <div style="font-weight:500"><?= esc($r['judul_buku']) ?></div>
                        <div style="font-size:11px;color:var(--muted)">Stok tersedia: <?= $r['stok_tersedia'] ?></div>
                    </td>
                    <td style="font-size:13px"><?= date('d M Y', strtotime($r['tgl_pinjam'])) ?></td>
                    <td style="font-size:13px"><?= date('d M Y', strtotime($r['tgl_kembali_rencana'])) ?></td>
                    <td><span class="badge badge-orange"><?= esc($r['jaminan']) ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="/admin/peminjaman/approve/<?= $r['id'] ?>" class="btn btn-success btn-sm"
                               onclick="return confirm('Setujui request ini?')">✅ Approve</a>
                            <a href="/admin/peminjaman/tolak/<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Tolak request ini?')">❌ Tolak</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:28px">
        <div class="card-header">
            <div>
                <div class="card-title">Koleksi Buku</div>
                <div class="card-subtitle">Semua buku beserta status stok</div>
            </div>
            <a href="/admin/buku/tambah" class="btn btn-secondary btn-sm">＋ Tambah</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($buku)): ?>
                    <?php foreach ($buku as $b): ?>
                    <?php
                        $persen    = $b['stok_total'] > 0 ? ($b['stok_tersedia'] / $b['stok_total']) * 100 : 0;
                        $fillClass = $persen <= 0 ? 'empty' : ($persen <= 30 ? 'low' : '');
                        $dipinjam  = $b['sedang_dipinjam'];
                    ?>
                    <tr>
                        <td><strong><?= esc($b['judul']) ?></strong></td>
                        <td style="color:var(--muted)"><?= esc($b['penulis']) ?></td>
                        <td><span class="badge badge-orange"><?= esc($b['nama_kategori']) ?></span></td>
                        <td style="min-width:140px">
                            <div class="stok-bar">
                                <span style="font-size:13px;font-weight:600;min-width:32px"><?= $b['stok_tersedia'] ?>/<?= $b['stok_total'] ?></span>
                                <div class="stok-track">
                                    <div class="stok-fill <?= $fillClass ?>" style="width:<?= $persen ?>%"></div>
                                </div>
                            </div>
                            <?php if ($dipinjam > 0): ?>
                                <div style="font-size:11px; color:var(--accent); margin-top:3px; font-weight:600;">
                                    🔥 <?= $dipinjam ?> buku sedang dipinjam
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($b['stok_tersedia'] <= 0): ?>
                                <span class="badge badge-red">Habis</span>
                            <?php elseif ($b['stok_tersedia'] < $b['stok_total']): ?>
                                <span class="badge badge-yellow">Sebagian</span>
                            <?php else: ?>
                                <span class="badge badge-green">Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="/admin/buku/edit/<?= $b['id'] ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
                                <a href="/admin/buku/hapus/<?= $b['id'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus buku ini?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>Belum ada buku.</p>
                        </div>
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($peminjaman_aktif)): ?>
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">⚡ Peminjaman Aktif</div>
                <div class="card-subtitle">Buku yang sedang dipinjam</div>
            </div>
            <a href="/admin/peminjaman" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Kembali</th>
                    <th>Sisa Hari</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($peminjaman_aktif as $p): ?>
                <?php $late = $p['sisa_hari'] < 0; ?>
                <tr>
                    <td><strong><?= esc($p['nama_anggota']) ?></strong></td>
                    <td><?= esc($p['judul_buku']) ?></td>
                    <td><?= date('d M Y', strtotime($p['tgl_kembali_rencana'])) ?></td>
                    <td>
                        <?php if ($late): ?>
                            <span class="badge badge-red">Terlambat <?= abs($p['sisa_hari']) ?> hari</span>
                        <?php elseif ($p['sisa_hari'] <= 2): ?>
                            <span class="badge badge-yellow">⚠️ <?= $p['sisa_hari'] ?> hari lagi</span>
                        <?php else: ?>
                            <span class="badge badge-green"><?= $p['sisa_hari'] ?> hari lagi</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/admin/peminjaman/kembalikan/<?= $p['id'] ?>" class="btn btn-success btn-sm"
                           onclick="return confirm('Konfirmasi pengembalian?')">✅ Kembalikan</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</main>
</body>
</html>