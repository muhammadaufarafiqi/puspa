<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Sirkulasi Buku</div>
            <h1 class="page-title">Form Pinjam Buku</h1>
        </div>
        <a href="/admin/peminjaman" class="btn btn-secondary">← Kembali</a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:720px">
        <div class="card-header">
            <div>
                <div class="card-title">Transaksi Peminjaman Baru</div>
                <div class="card-subtitle">Pastikan identitas peminjam sudah diverifikasi</div>
            </div>
        </div>
        <form action="/admin/peminjaman/simpan" method="post">
            <div class="form-body">

                <!-- Peminjam -->
                <div style="padding-bottom:16px;border-bottom:1px dashed var(--border)">
                    <div style="font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:12px">👤 Data Peminjam</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pilih Anggota</label>
                            <select name="anggota_id" required>
                                <option value="" disabled selected>Pilih anggota...</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= esc($a['nama']) ?> — <?= esc($a['jenis_identitas']) ?>: <?= esc($a['no_identitas']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="display:flex;align-items:center;gap:6px">
                                Jaminan yang Diserahkan
                            </label>
                            <select name="jaminan" required>
                                <option value="" disabled selected>Pilih jaminan...</option>
                                <?php foreach (['KTP','SIM','KTM','Paspor','Kartu Pelajar','Uang Tunai'] as $j): ?>
                                    <option value="<?= $j ?>"><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:12px">
                        <label>Keterangan Jaminan (opsional)</label>
                        <input type="text" name="keterangan_jaminan" placeholder="cth. KTP atas nama Budi, no. 3271...">
                    </div>
                </div>

                <!-- Buku -->
                <div style="padding-bottom:16px;border-bottom:1px dashed var(--border)">
                    <div style="font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:12px">📚 Buku yang Dipinjam</div>
                    <div class="form-group">
                        <label>Pilih Buku</label>
                        <select name="buku_id" required>
                            <option value="" disabled selected>Pilih buku yang tersedia...</option>
                            <?php foreach ($buku as $b): ?>
                                <option value="<?= $b['id'] ?>">
                                    <?= esc($b['judul']) ?> — <?= esc($b['penulis']) ?>
                                    (Stok tersedia: <?= $b['stok_tersedia'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Tanggal -->
                <div>
                    <div style="font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:12px">📅 Periode Peminjaman</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Pinjam</label>
                            <input type="date" name="tgl_pinjam" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Kembali (Rencana)</label>
                            <input type="date" name="tgl_kembali" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        </div>
                    </div>
                    <div style="margin-top:10px;padding:12px 14px;background:var(--accent-light);border-radius:9px;font-size:12px;color:var(--accent)">
                        ⚠️ Denda keterlambatan: <strong>Rp 1.000/hari</strong> setelah tanggal kembali yang ditentukan.
                    </div>
                </div>

                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <textarea name="catatan" placeholder="Catatan tambahan..."></textarea>
                </div>

            </div>
            <div class="form-footer">
                <a href="/admin/peminjaman" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">📋 Catat Peminjaman</button>
            </div>
        </form>
    </div>

</main>
</body>
</html>