<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>

<?php
// Pastikan data ada
if (!$p) {
    echo "Data tidak ditemukan";
    return;
}

// Hitung sisa hari
if (!empty($p['tgl_kembali_rencana'])) {
    $today = date('Y-m-d');
    $tanggalKembali = $p['tgl_kembali_rencana'];
    $sisaHari = floor((strtotime($tanggalKembali) - strtotime($today)) / 86400);
} else {
    $sisaHari = 0;
}

$late = ($p['status'] == 'dipinjam' && $sisaHari < 0);
$statusLabel = $late ? 'terlambat' : $p['status'];
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Detail Transaksi</div>
    </div>
    <a href="/admin/peminjaman" class="btn btn-secondary">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:860px">

    <!-- Info Peminjam -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">👤 Data Peminjam</div>
        </div>
        <div style="padding:24px;display:flex;flex-direction:column;gap:14px">

            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Nama</div>
                <div style="font-size:16px;font-weight:600;margin-top:3px">
                    <?= esc($p['nama_anggota']) ?>
                </div>
            </div>

            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">
                    <?= esc($p['jenis_identitas']) ?>
                </div>
                <div style="font-family:monospace;margin-top:3px">
                    <?= esc($p['no_identitas']) ?>
                </div>
            </div>

            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">No. HP</div>
                <div style="margin-top:3px"><?= esc($p['no_hp'] ?? '-') ?></div>
            </div>

            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Jaminan</div>
                <div style="margin-top:5px">
                    <span class="badge badge-orange"><?= esc($p['jaminan']) ?></span>
                </div>
                <?php if (!empty($p['keterangan_jaminan'])): ?>
                    <div style="font-size:12px;color:var(--muted);margin-top:5px">
                        <?= esc($p['keterangan_jaminan']) ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Info Buku & Status -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <div class="card">
            <div class="card-header">
                <div class="card-title">📚 Buku Dipinjam</div>
            </div>
            <div style="padding:24px;display:flex;flex-direction:column;gap:12px">

                <div>
                    <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Judul</div>
                    <div style="font-weight:600;margin-top:3px">
                        <?= esc($p['judul_buku']) ?>
                    </div>
                </div>

                <div>
                    <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Penulis</div>
                    <div style="margin-top:3px"><?= esc($p['penulis']) ?></div>
                </div>

                <div>
                    <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Kategori</div>
                    <div style="margin-top:5px">
                        <span class="badge badge-orange"><?= esc($p['nama_kategori']) ?></span>
                    </div>
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">📅 Periode & Status</div>
            </div>
            <div style="padding:24px;display:flex;flex-direction:column;gap:12px">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Tgl Pinjam</div>
                        <div style="font-weight:600;margin-top:3px">
                            <?= date('d M Y', strtotime($p['tgl_pinjam'])) ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Tgl Kembali</div>
                        <div style="font-weight:600;margin-top:3px">
                            <?= date('d M Y', strtotime($p['tgl_kembali_rencana'])) ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($p['tgl_kembali_aktual'])): ?>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Dikembalikan</div>
                        <div style="font-weight:600;margin-top:3px;color:var(--green)">
                            <?= date('d M Y', strtotime($p['tgl_kembali_aktual'])) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div>
                    <div style="font-size:11px;text-transform:uppercase;color:var(--muted)">Status</div>
                    <div style="margin-top:6px">

                        <?php if ($statusLabel == 'terlambat'): ?>
                            <span class="badge badge-red">
                                🔴 Terlambat <?= abs($sisaHari) ?> hari
                            </span>

                        <?php elseif ($statusLabel == 'dipinjam'): ?>
                            <span class="badge badge-yellow">
                                🟡 Dipinjam — <?= $sisaHari ?> hari lagi
                            </span>

                        <?php else: ?>
                            <span class="badge badge-green">
                                🟢 Sudah Dikembalikan
                            </span>
                        <?php endif; ?>

                    </div>
                </div>

                <?php if (!empty($p['denda']) && $p['denda'] > 0): ?>
                    <div style="background:var(--red-light);padding:12px;border-radius:9px">
                        <div style="font-size:11px;text-transform:uppercase;color:var(--red)">Denda</div>
                        <div style="font-size:18px;font-weight:700;color:var(--red)">
                            Rp <?= number_format($p['denda'],0,',','.') ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php if ($statusLabel == 'dipinjam' || $statusLabel == 'terlambat'): ?>
<div style="margin-top:20px;max-width:860px">
    <a href="/admin/peminjaman/kembalikan/<?= $p['id'] ?>"
       class="btn btn-success"
       onclick="return confirm('Konfirmasi pengembalian buku ini?')">
        ✅ Proses Pengembalian Buku
    </a>
</div>
<?php endif; ?>

</main>
</body>
</html>