<?php include APPPATH . 'views/member/layout.php'; ?>

<div style="padding: 20px;">
    <h1 style="font-family: 'Times New Roman', Times, serif; font-size: 32px; font-weight: bold; margin-bottom: 30px;">Profil & Data Diri</h1>

    <?php if (session()->getFlashdata('success')) : ?>
        <div style="max-width: 600px; background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div style="max-width: 600px; background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div style="max-width: 600px; background: white; border-radius: 15px; padding: 35px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        
        <div style="display: flex; align-items: center; margin-bottom: 35px;">
            <div style="width: 80px; height: 80px; background: #C26E38; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold; text-transform: uppercase;">
                <?= substr($user['nama'] ?? 'U', 0, 1) ?>
            </div>
            <div style="margin-left: 20px;">
                <h2 style="margin: 0; font-size: 24px; font-weight: bold; color: #1a1a1a;"><?= $user['nama'] ?? 'User' ?></h2>
                <p style="margin: 0; color: #C26E38; font-size: 12px; font-weight: bold; letter-spacing: 1px;">ANGGOTA</p>
            </div>
        </div>

        <form action="<?= base_url('member/profil/update') ?>" method="post">
            <?= csrf_field() ?> <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11px; font-weight: bold; color: #999; margin-bottom: 8px; letter-spacing: 1px;">NAMA LENGKAP</label>
                <input type="text" name="nama" value="<?= $user['nama'] ?? '' ?>" required
                    style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background-color: #f9f9f9; outline: none; transition: 0.3s;"
                    onfocus="this.style.borderColor='#C26E38'; this.style.backgroundColor='#fff';" 
                    onblur="this.style.borderColor='#eee'; this.style.backgroundColor='#f9f9f9';">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 11px; font-weight: bold; color: #999; margin-bottom: 8px; letter-spacing: 1px;">EMAIL</label>
                <input type="email" name="email" value="<?= $user['email'] ?? '' ?>" required
                    style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background-color: #f9f9f9; outline: none; transition: 0.3s;"
                    onfocus="this.style.borderColor='#C26E38'; this.style.backgroundColor='#fff';" 
                    onblur="this.style.borderColor='#eee'; this.style.backgroundColor='#f9f9f9';">
            </div>

            <button type="submit" 
                style="background: #C26E38; color: white; border: none; padding: 12px 28px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; width: 100%;"
                onmouseover="this.style.backgroundColor='#a55a2d'" 
                onmouseout="this.style.backgroundColor='#C26E38'">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>