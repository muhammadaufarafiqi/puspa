<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — PUSTA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background: #f5f0e8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 520px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #0f0e0d;
            margin-bottom: 32px;
            text-align: center;
        }
        .brand span { color: #c8622a; }

        .card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #d4cfc4;
            overflow: hidden;
        }

        .card-header {
            background: #0f0e0d;
            padding: 28px 32px;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #f5f0e8;
            margin-bottom: 4px;
        }

        .card-subtitle { font-size: 13px; color: #8a8070; }

        .form-body {
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .form-group { display: flex; flex-direction: column; gap: 6px; }

        label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #8a8070;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #d4cfc4;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #0f0e0d;
            background: #f5f0e8;
            outline: none;
            transition: all 0.2s;
            appearance: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #c8622a;
            box-shadow: 0 0 0 3px rgba(200,98,42,0.1);
            background: #fff;
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a8070' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px;
        }

        .section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c8622a;
            padding-bottom: 10px;
            border-bottom: 1px dashed #d4cfc4;
        }

        .alert-error {
            padding: 12px 16px;
            border-radius: 9px;
            background: rgba(192,57,43,0.1);
            color: #c0392b;
            border: 1px solid rgba(192,57,43,0.2);
            font-size: 13px;
            margin: 0 32px;
        }

        .card-footer {
            padding: 20px 32px;
            background: #f5f0e8;
            border-top: 1px solid #d4cfc4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn-submit {
            padding: 12px 28px;
            background: #c8622a;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(200,98,42,0.3);
        }

        .btn-submit:hover { background: #b55520; transform: translateY(-1px); }

        .login-link { font-size: 13px; color: #8a8070; }
        .login-link a { color: #c8622a; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="brand">PUS<span>TA</span></div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Daftar Anggota Baru</div>
            <div class="card-subtitle">Isi data diri kamu untuk bergabung</div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error" style="margin-top:20px">❌ <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="/register/proses" method="post">
            <div class="form-body">

                <div class="section-label">Data Diri</div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama lengkap kamu..." required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Identitas</label>
                        <select name="jenis_identitas" required>
                            <option value="KTP">KTP</option>
                            <option value="SIM">SIM</option>
                            <option value="KTM">KTM</option>
                            <option value="Paspor">Paspor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Identitas</label>
                        <input type="text" name="no_identitas" placeholder="Nomor ID..." required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp" placeholder="08xx-xxxx-xxxx">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" placeholder="Alamat lengkap..." style="resize:vertical;min-height:70px"></textarea>
                </div>

                <div class="section-label">Akun Login</div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@kamu.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirm" placeholder="Ulangi password" required>
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <div class="login-link">Sudah punya akun? <a href="/login">Masuk</a></div>
                <button type="submit" class="btn-submit">Daftar Sekarang →</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>