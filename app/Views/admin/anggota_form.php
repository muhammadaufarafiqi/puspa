<?php include APPPATH . 'Views/admin/_layout_top.php'; ?>
<?php $isEdit = isset($anggota) && !empty($anggota); ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Manajemen Anggota</div>
            <h1 class="page-title"><?= $isEdit ? 'Edit Anggota' : 'Tambah Anggota' ?></h1>
        </div>
        <a href="/admin/anggota" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card" style="max-width:680px">
        <div class="card-header">
            <div>
                <div class="card-title"><?= $isEdit ? 'Ubah Data Anggota' : 'Data Anggota Baru' ?></div>
                <div class="card-subtitle">Identitas akan digunakan sebagai jaminan peminjaman</div>
            </div>
        </div>
        <form action="<?= $isEdit ? '/admin/anggota/update/'.$anggota['id'] : '/admin/anggota/simpan' ?>" method="post">
            <div class="form-body">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= esc($anggota['nama'] ?? '') ?>" placeholder="Nama lengkap anggota..." required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Identitas</label>
                        <select name="jenis_identitas" required>
                            <?php foreach (['KTP','SIM','KTM','Paspor'] as $jenis): ?>
                                <option value="<?= $jenis ?>" <?= (isset($anggota['jenis_identitas']) && $anggota['jenis_identitas'] == $jenis) ? 'selected' : '' ?>>
                                    <?= $jenis ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Identitas</label>
                        <input type="text" name="no_identitas" value="<?= esc($anggota['no_identitas'] ?? '') ?>" placeholder="Nomor KTP/SIM/KTM..." required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp" value="<?= esc($anggota['no_hp'] ?? '') ?>" placeholder="08xx-xxxx-xxxx">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" placeholder="Alamat lengkap..."><?= esc($anggota['alamat'] ?? '') ?></textarea>
                </div>

            </div>
            <div class="form-footer">
                <a href="/admin/anggota" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">💾 <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Anggota' ?></button>
            </div>
        </form>
    </div>

</main>
</body>
</html>