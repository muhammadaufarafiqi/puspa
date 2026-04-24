<?php include APPPATH . 'views/member/layout.php'; ?>

<div style="padding: 20px;">
    <h1 style="font-family: 'Times New Roman', Times, serif; font-size: 32px; font-weight: bold; margin-bottom: 30px; color: #1a1a1a;">Peminjaman Saya</h1>

    <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #F5F1E9; color: #888; font-size: 11px; letter-spacing: 1px;">
                    <th style="padding: 15px 10px;">JUDUL BUKU</th>
                    <th style="padding: 15px 10px;">TANGGAL PINJAM</th>
                    <th style="padding: 15px 10px;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($riwayat)): ?>
                    <?php foreach($riwayat as $row): ?>
                    <tr style="border-bottom: 1px solid #f9f9f9;">
                        <td style="padding: 20px 10px;">
                            <span style="display: block; font-size: 10px; color: #C26E38; font-weight: bold; text-transform: uppercase; margin-bottom: 4px;">
                                <?= $row['nama_kategori'] ?? 'UMUM' ?>
                            </span>
                            <span style="font-weight: bold; font-size: 16px; color: #333;">
                                <?= $row['judul'] ?>
                            </span>
                        </td>
                        <td style="padding: 20px 10px; color: #666; font-size: 14px;">
                            <?= date('d M Y', strtotime($row['tgl_pinjam'])) ?>
                        </td>
                        <td style="padding: 20px 10px;">
                            <?php 
                                // Logika Warna Status yang lebih lengkap
                                $status = strtolower($row['status']);
                                $bgColor = '#fffaeb'; $textColor = '#b54708'; // Default: Menunggu (Kuning)

                                if($status == 'dipinjam') { 
                                    $bgColor = '#ecfdf3'; $textColor = '#027a48'; // Hijau
                                } elseif($status == 'kembali') { 
                                    $bgColor = '#f2f4f7'; $textColor = '#344054'; // Abu-abu
                                } elseif($status == 'ditolak' || $status == 'batal') {
                                    $bgColor = '#fef3f2'; $textColor = '#b42318'; // Merah
                                }
                            ?>
                            <span style="background: <?= $bgColor ?>; color: <?= $textColor ?>; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: capitalize; display: inline-block;">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 60px; color: #aaa; font-style: italic;">
                            <div style="font-size: 40px; margin-bottom: 10px;">📚</div>
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>