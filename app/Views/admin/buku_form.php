<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>
<?php $isEdit = isset($buku) && !empty($buku); ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Koleksi Buku</div>
            <h1 class="page-title"><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></h1>
        </div>
        <a href="/admin" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card" style="max-width:700px">
        <div class="card-header">
            <div>
                <div class="card-title"><?= $isEdit ? 'Ubah Informasi Buku' : 'Informasi Buku Baru' ?></div>
                <div class="card-subtitle">Isi semua kolom di bawah ini dengan benar</div>
            </div>
        </div>
        <form action="<?= $isEdit ? '/admin/buku/update/'.$buku['id'] : '/admin/buku/simpan' ?>" method="post">
            <div class="form-body">

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" value="<?= esc($buku['judul'] ?? '') ?>" placeholder="Masukkan judul buku..." required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" value="<?= esc($buku['penulis'] ?? '') ?>" placeholder="Nama penulis..." required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" value="<?= esc($buku['penerbit'] ?? '') ?>" placeholder="Nama penerbit..." required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun" value="<?= esc($buku['tahun'] ?? '') ?>" placeholder="2023" min="1900" max="2099" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Total</label>
                        <input type="number" name="stok" value="<?= esc($buku['stok_total'] ?? '') ?>" placeholder="Jumlah stok..." min="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <option value="" disabled selected>Pilih kategori...</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= (isset($buku['kategori_id']) && $buku['kategori_id'] == $k['id']) ? 'selected' : '' ?>>
                                <?= esc($k['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
            <div class="form-footer">
                <a href="/admin" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">💾 <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' ?></button>
            </div>
        </form>
    </div>

</main>
</body>
</html>