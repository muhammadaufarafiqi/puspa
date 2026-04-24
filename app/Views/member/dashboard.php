<?php include APPPATH . 'Views/member/layout.php'; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        ✅ <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <div class="page-eyebrow" style="text-transform: uppercase; letter-spacing: 1px; font-size: 12px; color: var(--muted); font-weight: bold;">Anggota</div>
        <h1 class="page-title" style="margin: 5px 0; font-size: 28px;">Dashboard Saya</h1>
    </div>
    <a href="/member/katalog" class="btn btn-primary" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
        📚 Pinjam Buku
    </a>
</div>

<div class="stats-row" style="display: grid; grid-template-cols: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 4px solid var(--muted);">
        <div class="stat-label" style="color: var(--muted); font-size: 14px;">Buku Tersedia</div>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; margin-top: 5px;"><?= $buku_tersedia ?></div>
    </div>
    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 4px solid var(--green);">
        <div class="stat-label" style="color: var(--muted); font-size: 14px;">Total Peminjaman</div>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; margin-top: 5px;"><?= $total_pinjam ?></div>
    </div>
    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 4px solid var(--accent);">
        <div class="stat-label" style="color: var(--muted); font-size: 14px;">Sedang Dipinjam</div>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; margin-top: 5px; color: var(--accent);"><?= $sedang_pinjam ?></div>
    </div>
    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 4px solid var(--yellow);">
        <div class="stat-label" style="color: var(--muted); font-size: 14px;">Menunggu</div>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; margin-top: 5px; color: var(--yellow);"><?= $menunggu ?></div>
    </div>
</div>

<?php if (!empty($notifikasi)): ?>
<div class="card" style="margin-bottom: 30px; background: white; border-radius: 12px; overflow: hidden;">
    <div class="card-header" style="padding: 15px 20px; border-bottom: 1px solid var(--cream); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div class="card-title" style="font-weight: bold;">🔔 Notifikasi Terbaru</div>
            <div class="card-subtitle" style="font-size: 12px; color: var(--muted);">Update dari admin</div>
        </div>
        <a href="/member/notifikasi" class="btn btn-secondary btn-sm" style="font-size: 12px;">Lihat Semua</a>
    </div>
    <?php
    $colors = ['sukses'=>'green', 'error'=>'red', 'peringatan'=>'yellow', 'info'=>'orange'];
    foreach (array_slice($notifikasi, 0, 3) as $n):
        $c = $colors[$n['tipe']] ?? 'orange';
    ?>
    <div style="padding: 15px 22px; border-bottom: 1px solid var(--cream); display: flex; gap: 15px;">
        <div style="width: 10px; height: 10px; border-radius: 50%; background: var(--<?= $c ?>); margin-top: 6px;"></div>
        <div>
            <div style="font-weight: 600; font-size: 14px;"><?= esc($n['judul']) ?></div>
            <div style="font-size: 13px; color: var(--muted); margin: 4px 0;"><?= esc($n['pesan']) ?></div>
            <div style="font-size: 11px; color: var(--muted); opacity: 0.7;"><?= date('d M Y, H:i', strtotime($n['created_at'])) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (!empty($aktif)): ?>
<div class="card" style="margin-bottom: 30px; background: white; border-radius: 12px; overflow: hidden;">
    <div class="card-header" style="padding: 15px 20px; border-bottom: 1px solid var(--cream);">
        <div class="card-title" style="font-weight: bold;">⚡ Pinjaman Aktif</div>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Buku</th>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Batas Kembali</th>
                    <th style="padding: 12px 20px; text-align: center; font-size: 13px;">Status</th>
                    <th style="padding: 12px 20px; text-align: right; font-size: 13px;">Estimasi Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aktif as $p): 
                    $late = $p['sisa_hari'] < 0; 
                ?>
                <tr style="border-bottom: 1px solid var(--cream);">
                    <td style="padding: 15px 20px;"><div style="font-weight: 600;"><?= esc($p['judul_buku']) ?></div></td>
                    <td style="padding: 15px 20px;">
                        <div><?= date('d M Y', strtotime($p['tgl_kembali_rencana'])) ?></div>
                        <small style="color: <?= $late ? 'var(--red)' : 'var(--green)' ?>; font-weight: bold;">
                            <?= $late ? '⚠️ Terlambat '.abs($p['sisa_hari']).' hari' : '✅ '.$p['sisa_hari'].' hari lagi' ?>
                        </small>
                    </td>
                    <td style="padding: 15px 20px; text-align: center;">
                        <span class="badge badge-<?= $late ? 'red' : 'orange' ?>"><?= $late ? 'Terlambat' : 'Dipinjam' ?></span>
                    </td>
                    <td style="padding: 15px 20px; text-align: right; color: <?= $late ? 'var(--red)' : 'inherit' ?>; font-weight: 600;">
                        <?= $late ? 'Rp '.number_format(abs($p['sisa_hari']) * 1000, 0, ',', '.') : '—' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card" style="background: white; border-radius: 12px; overflow: hidden;">
    <div class="card-header" style="padding: 15px 20px; border-bottom: 1px solid var(--cream); display: flex; justify-content: space-between; align-items: center;">
        <div class="card-title" style="font-weight: bold;">📋 Riwayat Peminjaman</div>
        <a href="/member/peminjaman" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Kode</th>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Buku</th>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Tgl Pinjam</th>
                    <th style="padding: 12px 20px; text-align: left; font-size: 13px;">Tgl Kembali</th>
                    <th style="padding: 12px 20px; text-align: center; font-size: 13px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($riwayat)): ?>
                    <?php foreach (array_slice($riwayat, 0, 5) as $p): ?>
                    <tr style="border-bottom: 1px solid var(--cream);">
                        <td style="padding: 15px 20px; font-family: monospace; font-size: 12px; color: var(--muted);"><?= esc($p['kode_pinjam']) ?></td>
                        <td style="padding: 15px 20px;"><div style="font-weight: 600;"><?= esc($p['judul_buku']) ?></div></td>
                        <td style="padding: 15px 20px; font-size: 13px;"><?= date('d M Y', strtotime($p['tgl_pinjam'])) ?></td>
                        <td style="padding: 15px 20px; font-size: 13px;"><?= date('d M Y', strtotime($p['tgl_kembali_rencana'])) ?></td>
                        <td style="padding: 15px 20px; text-align: center;">
                            <?php if ($p['status'] == 'dikembalikan'): ?>
                                <span class="badge badge-gray">✅ Kembali</span>
                            <?php elseif ($p['status'] == 'menunggu'): ?>
                                <span class="badge badge-yellow">⏳ Menunggu</span>
                            <?php elseif ($p['status'] == 'ditolak'): ?>
                                <span class="badge badge-red">❌ Ditolak</span>
                            <?php elseif ($p['sisa_hari'] < 0): ?>
                                <span class="badge badge-red">🔴 Terlambat</span>
                            <?php else: ?>
                                <span class="badge badge-green">📖 Dipinjam</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center;">
                            <div class="empty-state">
                                <div style="font-size: 40px; margin-bottom: 10px;">📭</div>
                                <p style="color: var(--muted);">Belum ada riwayat. <a href="/member/katalog" style="color: var(--accent); font-weight: bold; text-decoration: underline;">Pinjam buku sekarang</a>.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main>
</body>
</html>