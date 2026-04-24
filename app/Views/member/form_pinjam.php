<?php include APPPATH . 'Views/member/layout.php'; ?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --accent-soft: #fff4e6;
    }

    .form-container {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 30px;
        margin-top: 20px;
    }

    .book-preview-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: fit-content;
        position: sticky;
        top: 20px;
    }

    .book-cover-large {
        width: 140px;
        height: 200px;
        background: #f0f0f0;
        margin: 0 auto 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .form-card {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .input-group {
        margin-bottom: 25px;
    }

    .input-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #444;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .custom-input, .custom-select, .custom-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #edf2f7;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .custom-input:focus {
        outline: none;
        border-color: var(--accent);
        background: white;
        box-shadow: 0 0 0 4px var(--accent-soft);
    }

    .info-alert {
        background: #e3f2fd;
        color: #0d47a1;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        font-size: 14px;
        line-height: 1.5;
    }

    .btn-submit {
        background: var(--accent);
        color: white;
        padding: 15px 30px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(216, 129, 66, 0.3);
    }

    @media (max-width: 992px) {
        .form-container { grid-template-columns: 1fr; }
        .book-preview-card { position: static; }
    }
</style>

<div class="page-header">
    <a href="/member/katalog" style="text-decoration: none; color: var(--muted); font-size: 14px; display: inline-block; margin-bottom: 10px;">← Kembali ke Katalog</a>
    <h1 class="page-title">Permohonan Pinjam</h1>
</div>

<div class="form-container">
    <div class="book-preview-card">
        <div class="book-cover-large">📖</div>
        <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 10px;"><?= esc($buku['judul']) ?></h2>
        <p style="color: var(--muted); margin-bottom: 15px;">Karya <?= esc($buku['penulis']) ?></p>
        
        <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;">
            <span class="badge badge-green">✓ Tersedia: <?= $buku['stok_tersedia'] ?></span>
            <span class="badge badge-orange"><?= esc($buku['nama_kategori']) ?></span>
        </div>
        
        <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 13px; color: #666; font-style: italic;">
            "Harap kembalikan buku tepat waktu untuk menghindari denda Rp 1.000/hari."
        </p>
    </div>

    <div class="form-card">
        <div class="info-alert">
            <span>ℹ️</span>
            <div>
                <strong>Informasi Penting:</strong><br>
                Permintaan kamu akan dikirim ke Admin untuk diverifikasi. Pastikan data jaminan sudah sesuai.
            </div>
        </div>

        <form action="/member/pinjam/simpan" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="buku_id" value="<?= $buku['id'] ?>">

            <div class="input-group">
                <label>🔐 Jaminan Pinjaman</label>
                <select name="jenis_jaminan" class="custom-select" required>
                    <option value="">-- Pilih Jenis Jaminan --</option>
                    <option value="KTM">KTM (Kartu Tanda Mahasiswa)</option>
                    <option value="KTP">KTP / Identitas Lain</option>
                    <option value="Deposit">Deposit Tunai</option>
                </select>
            </div>

            <div class="input-group">
                <label>📝 Keterangan Jaminan</label>
                <input type="text" name="ket_jaminan" class="custom-input" placeholder="Contoh: KTP atas nama Luthfi..." required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="input-group">
                    <label>📅 Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="custom-input" value="<?= date('Y-m-d') ?>" readonly>
                </div>
                <div class="input-group">
                    <label>⌛ Rencana Kembali</label>
                    <input type="date" name="tgl_kembali" class="custom-input" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                </div>
            </div>

            <div class="input-group">
                <label>💬 Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" class="custom-textarea" rows="3" placeholder="Tambahkan pesan untuk admin jika ada..."></textarea>
            </div>

            <button type="submit" class="btn-submit">
                🚀 KIRIM REQUEST PINJAM
            </button>
        </form>
    </div>
</div>

</main></body></html>