<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku — Admin PUSTA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0e0d;
            --paper: #f5f0e8;
            --cream: #ede8dc;
            --accent: #c8622a;
            --accent-light: #e8845040;
            --muted: #8a8070;
            --border: #d4cfc4;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--paper);
            color: var(--ink);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 240px;
            height: 100vh;
            background: var(--ink);
            padding: 40px 28px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 100;
        }

        .sidebar-logo {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--paper);
            margin-bottom: 40px;
            letter-spacing: -0.5px;
        }

        .sidebar-logo span { color: var(--accent); }

        .nav-label {
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin: 20px 0 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            color: #a09888;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover { background: rgba(255,255,255,0.07); color: var(--paper); }
        .nav-item.active { background: rgba(200, 98, 42, 0.2); color: #e8845a; }
        .nav-icon { width: 18px; text-align: center; font-size: 16px; }

        /* Main */
        .main {
            margin-left: 240px;
            padding: 48px;
            min-height: 100vh;
        }

        /* Page Header */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 40px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border);
        }

        .page-title-group { display: flex; flex-direction: column; gap: 4px; }

        .page-eyebrow {
            font-size: 11px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            line-height: 1;
            letter-spacing: -1px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--cream);
            color: var(--ink);
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }

        .btn-back:hover { background: var(--border); }

        /* Form Card */
        .form-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            max-width: 680px;
        }

        .form-card-header {
            padding: 20px 32px;
            border-bottom: 1px solid var(--border);
            background: var(--cream);
        }

        .form-card-title { font-size: 15px; font-weight: 600; }
        .form-card-subtitle { font-size: 13px; color: var(--muted); margin-top: 2px; }

        .form-body {
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--ink);
            background: var(--paper);
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }

        input:focus, select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 98, 42, 0.12);
            background: var(--white);
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a8070' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px;
            cursor: pointer;
        }

        .form-footer {
            padding: 24px 32px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            background: var(--cream);
        }

        .btn-cancel {
            padding: 11px 22px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-cancel:hover { background: var(--border); color: var(--ink); }

        .btn-submit {
            padding: 11px 28px;
            border-radius: 9px;
            border: none;
            background: var(--accent);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--white);
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(200, 98, 42, 0.35);
            transition: all 0.2s;
        }

        .btn-submit:hover {
            background: #b55520;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(200, 98, 42, 0.45);
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .page-header { animation: fadeUp 0.35s ease both; }
        .form-card   { animation: fadeUp 0.45s ease 0.08s both; }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-logo">PUS<span>TA</span></div>

    <span class="nav-label">Menu</span>
    <a href="/admin" class="nav-item">
        <span class="nav-icon">📚</span> Daftar Buku
    </a>
    <a href="/admin/tambah" class="nav-item active">
        <span class="nav-icon">➕</span> Tambah Buku
    </a>

    <span class="nav-label">Lainnya</span>
    <a href="#" class="nav-item">
        <span class="nav-icon">🏷️</span> Kategori
    </a>
    <a href="#" class="nav-item">
        <span class="nav-icon">⚙️</span> Pengaturan
    </a>
</nav>

<!-- Main -->
<main class="main">

    <div class="page-header">
        <div class="page-title-group">
            <span class="page-eyebrow">Koleksi Perpustakaan</span>
            <h1 class="page-title">Tambah Buku</h1>
        </div>
        <a href="/admin" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-card-title">Informasi Buku Baru</div>
            <div class="form-card-subtitle">Isi semua kolom di bawah ini dengan benar</div>
        </div>

        <form action="/admin/simpan" method="post">
            <div class="form-body">

                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku..." required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" placeholder="Nama penulis..." required>
                    </div>
                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit..." required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tahun">Tahun Terbit</label>
                        <input type="number" id="tahun" name="tahun" placeholder="cth. 2023" min="1900" max="2099" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" placeholder="Jumlah stok..." min="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="" disabled selected>Pilih kategori...</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="form-footer">
                <a href="/admin" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">💾 Simpan Buku</button>
            </div>
        </form>
    </div>

</main>

</body>
</html>