<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PUSTA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0a0908;
            color: #f5f0e8;
        }

        /* Sisi kiri - dekorasi */
        .left-panel {
            flex: 1;
            background: #0f0e0d;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px; left: -100px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(200,98,42,0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -80px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(200,98,42,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            letter-spacing: -1px;
        }

        .brand span { color: #c8622a; }

        .left-content {
            z-index: 1;
        }

        .left-quote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 36px;
            line-height: 1.3;
            color: #f5f0e8;
            margin-bottom: 20px;
        }

        .left-quote span { color: #c8622a; }

        .left-desc {
            font-size: 15px;
            color: #8a8070;
            line-height: 1.6;
            max-width: 360px;
        }

        .left-stats {
            display: flex;
            gap: 40px;
            z-index: 1;
        }

        .stat { display: flex; flex-direction: column; gap: 4px; }
        .stat-num { font-family: 'Playfair Display', serif; font-size: 28px; color: #c8622a; }
        .stat-lbl { font-size: 12px; color: #8a8070; letter-spacing: 1px; }

        /* Sisi kanan - form */
        .right-panel {
            width: 480px;
            background: #f5f0e8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .form-container {
            width: 100%;
            max-width: 360px;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #0f0e0d;
            margin-bottom: 6px;
            letter-spacing: -1px;
        }

        .form-subtitle {
            font-size: 14px;
            color: #8a8070;
            margin-bottom: 36px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-error { background: rgba(192,57,43,0.1); color: #c0392b; border: 1px solid rgba(192,57,43,0.2); }
        .alert-success { background: rgba(46,125,82,0.1); color: #2e7d52; border: 1px solid rgba(46,125,82,0.2); }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }

        label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #8a8070;
        }

        input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid #d4cfc4;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #0f0e0d;
            background: #fff;
            outline: none;
            transition: all 0.2s;
        }

        input:focus {
            border-color: #c8622a;
            box-shadow: 0 0 0 3px rgba(200,98,42,0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #0f0e0d;
            color: #f5f0e8;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #c8622a;
            transform: translateY(-1px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: #8a8070;
            font-size: 12px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #d4cfc4;
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #8a8070;
        }

        .register-link a {
            color: #c8622a;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }

        /* Role selector */
        .role-tabs {
            display: flex;
            background: #ede8dc;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 28px;
        }

        .role-tab {
            flex: 1;
            padding: 9px;
            text-align: center;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #8a8070;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .role-tab.active {
            background: #fff;
            color: #0f0e0d;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .form-container { animation: fadeIn 0.5s ease; }
        .left-content { animation: fadeIn 0.6s ease 0.1s both; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

<!-- Kiri -->
<div class="left-panel">
    <div class="brand">PUS<span>TA</span></div>

    <div class="left-content">
        <div class="left-quote">
            "Buku adalah <span>jendela dunia</span> yang selalu terbuka."
        </div>
        <p class="left-desc">
            Perpustakaan digital PUSTA hadir untuk memudahkan kamu mengakses ribuan koleksi buku kapan saja dan di mana saja.
        </p>
    </div>

    <div class="left-stats">
        <div class="stat">
            <span class="stat-num">500+</span>
            <span class="stat-lbl">Koleksi Buku</span>
        </div>
        <div class="stat">
            <span class="stat-num">1.2K</span>
            <span class="stat-lbl">Anggota Aktif</span>
        </div>
        <div class="stat">
            <span class="stat-num">24/7</span>
            <span class="stat-lbl">Akses Katalog</span>
        </div>
    </div>
</div>

<!-- Kanan -->
<div class="right-panel">
    <div class="form-container">

        <h1 class="form-title">Selamat Datang</h1>
        <p class="form-subtitle">Masuk ke akun PUSTA kamu</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">❌ <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">✅ <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="/login/proses" method="post">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@kamu.com" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Masuk →</button>
        </form>

        <div class="divider">atau</div>

        <div class="register-link">
            Belum punya akun? <a href="/register">Daftar sebagai anggota</a>
        </div>

        <div style="margin-top:28px;padding:14px;background:#ede8dc;border-radius:10px;font-size:12px;color:#8a8070;text-align:center">
            👤 Admin: admin@pusta.com / admin123
        </div>

    </div>
</div>

</body>
</html>