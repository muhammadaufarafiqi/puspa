<?php include APPPATH . 'Views/member/layout.php'; ?>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Perpustakaan Digital</div>
            <h1 class="page-title">Katalog Buku</h1>
        </div>
        <div style="font-size:13px;color:var(--muted)"><?= count($buku) ?> judul tersedia</div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px">
        <?php if (!empty($buku)): ?>
            <?php foreach ($buku as $b): ?>
            <div style="background:var(--white);border-radius:14px;border:1px solid var(--border);overflow:hidden;transition:all 0.25s"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 24px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="height:120px;background:linear-gradient(135deg,#1a1614 0%,#3d2b1f 100%);display:flex;align-items:center;justify-content:center;font-size:40px;position:relative">
                    📖
                    <?php if ($b['stok_tersedia'] <= 0): ?>
                        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.55);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;letter-spacing:1px">
                            STOK HABIS
                        </div>
                    <?php endif; ?>
                </div>
                <div style="padding:14px 16px">
                    <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--accent);margin-bottom:4px">
                        <?= esc($b['nama_kategori']) ?>
                    </div>
                    <div style="font-family:'Playfair Display',serif;font-size:14px;font-weight:700;margin-bottom:3px;line-height:1.3;color:var(--ink)">
                        <?= esc($b['judul']) ?>
                    </div>
                    <div style="font-size:12px;color:var(--muted);margin-bottom:12px">
                        <?= esc($b['penulis']) ?> · <?= esc($b['tahun']) ?>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between">
                        <?php if ($b['stok_tersedia'] <= 0): ?>
                            <span class="badge badge-red">Habis</span>
                        <?php elseif ($b['stok_tersedia'] < $b['stok_total']): ?>
                            <span class="badge badge-yellow">Sisa <?= $b['stok_tersedia'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-green">Tersedia</span>
                        <?php endif; ?>

                        <?php if ($b['stok_tersedia'] > 0): ?>
                            <a href="/member/pinjam/<?= $b['id'] ?>"
                               style="padding:6px 13px;background:var(--accent);color:#fff;border-radius:7px;font-size:12px;font-weight:600;text-decoration:none;transition:all 0.2s"
                               onmouseover="this.style.background='#b55520'"
                               onmouseout="this.style.background='var(--accent)'">
                                📋 Pinjam
                            </a>
                        <?php else: ?>
                            <span style="font-size:12px;color:var(--muted)">Tidak tersedia</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column:1/-1">
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p>Belum ada buku tersedia.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</main></body></html>