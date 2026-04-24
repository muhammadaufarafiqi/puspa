<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin PUSTA' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0e0d;
            --paper: #f5f0e8;
            --cream: #ede8dc;
            --accent: #c8622a;
            --accent-light: rgba(200,98,42,0.12);
            --muted: #8a8070;
            --border: #d4cfc4;
            --white: #ffffff;
            --green: #2e7d52;
            --green-light: rgba(46,125,82,0.12);
            --red: #c0392b;
            --red-light: rgba(192,57,43,0.12);
            --yellow: #b7791f;
            --yellow-light: rgba(183,121,31,0.12);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--paper); color:var(--ink); min-height:100vh; }

        .sidebar {
            position:fixed; top:0; left:0; width:240px; height:100vh;
            background:var(--ink); padding:40px 28px;
            display:flex; flex-direction:column; gap:4px; z-index:100; overflow-y:auto;
        }
        .sidebar-logo { font-family:'Playfair Display',serif; font-size:26px; color:var(--paper); margin-bottom:36px; letter-spacing:-0.5px; }
        .sidebar-logo span { color:var(--accent); }
        .nav-label { font-size:10px; letter-spacing:2px; text-transform:uppercase; color:var(--muted); margin:18px 0 6px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:8px; color:#a09888; text-decoration:none; font-size:14px; font-weight:500; transition:all 0.2s; }
        .nav-item:hover { background:rgba(255,255,255,0.07); color:var(--paper); }
        .nav-item.active { background:rgba(200,98,42,0.2); color:#e8845a; }
        .nav-icon { width:18px; text-align:center; font-size:15px; }
        .nav-badge { margin-left:auto; background:#b7791f; color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:20px; }
        .nav-badge-red { background:var(--red); }

        .main { margin-left:240px; padding:44px 48px; min-height:100vh; }

        .page-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:36px; padding-bottom:26px; border-bottom:1px solid var(--border); }
        .page-eyebrow { font-size:11px; letter-spacing:2.5px; text-transform:uppercase; color:var(--muted); }
        .page-title { font-family:'Playfair Display',serif; font-size:36px; line-height:1; letter-spacing:-1px; }

        .btn { display:inline-flex; align-items:center; gap:7px; padding:11px 20px; border-radius:10px; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600; text-decoration:none; cursor:pointer; border:none; transition:all 0.2s; }
        .btn-primary { background:var(--accent); color:#fff; box-shadow:0 4px 14px rgba(200,98,42,0.3); }
        .btn-primary:hover { background:#b55520; transform:translateY(-1px); }
        .btn-secondary { background:var(--cream); color:var(--ink); border:1px solid var(--border); }
        .btn-secondary:hover { background:var(--border); }
        .btn-danger { background:var(--red-light); color:var(--red); border:1px solid rgba(192,57,43,0.2); }
        .btn-danger:hover { background:var(--red); color:#fff; }
        .btn-success { background:var(--green-light); color:var(--green); border:1px solid rgba(46,125,82,0.2); }
        .btn-success:hover { background:var(--green); color:#fff; }
        .btn-sm { padding:7px 14px; font-size:12px; border-radius:8px; }

        .alert { padding:14px 18px; border-radius:10px; margin-bottom:24px; font-size:14px; font-weight:500; }
        .alert-success { background:var(--green-light); color:var(--green); border:1px solid rgba(46,125,82,0.25); }
        .alert-error { background:var(--red-light); color:var(--red); border:1px solid rgba(192,57,43,0.25); }

        .card { background:var(--white); border-radius:16px; border:1px solid var(--border); overflow:hidden; }
        .card-header { padding:18px 28px; border-bottom:1px solid var(--border); background:var(--cream); display:flex; align-items:center; justify-content:space-between; }
        .card-title { font-size:15px; font-weight:600; }
        .card-subtitle { font-size:12px; color:var(--muted); margin-top:2px; }

        table { width:100%; border-collapse:collapse; }
        thead tr { background:var(--cream); }
        thead th { text-align:left; padding:13px 24px; font-size:11px; letter-spacing:1.8px; text-transform:uppercase; color:var(--muted); font-weight:600; }
        tbody tr { border-top:1px solid var(--cream); transition:background 0.15s; }
        tbody tr:hover { background:var(--paper); }
        tbody td { padding:14px 24px; font-size:14px; }

        .badge { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-orange { background:var(--accent-light); color:var(--accent); }
        .badge-green { background:var(--green-light); color:var(--green); }
        .badge-red { background:var(--red-light); color:var(--red); }
        .badge-yellow { background:var(--yellow-light); color:var(--yellow); }
        .badge-gray { background:var(--cream); color:var(--muted); }

        .form-body { padding:28px 32px; display:flex; flex-direction:column; gap:20px; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-group { display:flex; flex-direction:column; gap:6px; }
        label { font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:var(--muted); }
        input[type=text], input[type=number], input[type=date], select, textarea {
            width:100%; padding:11px 14px; border:1.5px solid var(--border); border-radius:9px;
            font-family:'DM Sans',sans-serif; font-size:14px; color:var(--ink);
            background:var(--paper); transition:all 0.2s; outline:none; appearance:none; -webkit-appearance:none;
        }
        input:focus, select:focus, textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(200,98,42,0.1); background:#fff; }
        textarea { resize:vertical; min-height:80px; }
        select {
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a8070' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat:no-repeat; background-position:right 14px center; padding-right:38px;
        }
        .form-footer { padding:20px 32px; border-top:1px solid var(--border); display:flex; align-items:center; justify-content:flex-end; gap:10px; background:var(--cream); }

        .stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px; }
        .stat-card { background:var(--white); border-radius:14px; padding:20px 24px; border:1px solid var(--border); position:relative; overflow:hidden; }
        .stat-card::before { content:''; position:absolute; top:0; left:0; width:4px; height:100%; background:var(--accent); border-radius:4px 0 0 4px; }
        .stat-label { font-size:10px; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); margin-bottom:6px; }
        .stat-value { font-family:'Playfair Display',serif; font-size:30px; color:var(--ink); line-height:1; }

        .stok-bar { display:flex; align-items:center; gap:8px; }
        .stok-track { flex:1; height:5px; background:var(--cream); border-radius:3px; overflow:hidden; }
        .stok-fill { height:100%; border-radius:3px; background:var(--green); }
        .stok-fill.low { background:var(--accent); }
        .stok-fill.empty { background:var(--red); }

        .empty-state { text-align:center; padding:56px 28px; color:var(--muted); }
        .empty-state-icon { font-size:38px; margin-bottom:10px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
        .main>* { animation:fadeUp 0.4s ease both; }
        .page-header{animation-delay:.04s} .stats-row{animation-delay:.1s} .card{animation-delay:.16s}
    </style>
</head>
<body>

<?php
$peminjamanModel = new \App\Models\PeminjamanModel();
$jumlahRequest   = count($peminjamanModel->getRequestMenunggu());
?>

<nav class="sidebar">
    <div class="sidebar-logo">PUS<span>TA</span></div>

    <span class="nav-label">Koleksi</span>
    <a href="/admin" class="nav-item <?= (uri_string() == 'admin') ? 'active' : '' ?>">
        <span class="nav-icon">📚</span> Dashboard
        <?php if ($jumlahRequest > 0): ?>
            <span class="nav-badge"><?= $jumlahRequest ?></span>
        <?php endif; ?>
    </a>
    <a href="/admin/buku/tambah" class="nav-item <?= str_contains(uri_string(), 'buku/tambah') ? 'active' : '' ?>">
        <span class="nav-icon">➕</span> Tambah Buku
    </a>

    <span class="nav-label">Anggota</span>
    <a href="/admin/anggota" class="nav-item <?= str_contains(uri_string(), 'anggota') ? 'active' : '' ?>">
        <span class="nav-icon">👥</span> Data Anggota
    </a>

    <span class="nav-label">Sirkulasi</span>
    <a href="/admin/peminjaman" class="nav-item <?= str_contains(uri_string(), 'peminjaman') ? 'active' : '' ?>">
        <span class="nav-icon">🔄</span> Peminjaman
        <?php if ($jumlahRequest > 0): ?>
            <span class="nav-badge"><?= $jumlahRequest ?></span>
        <?php endif; ?>
    </a>

    <div style="margin-top:auto">
        <a href="/logout" class="nav-item" style="color:#e57373" onclick="return confirm('Yakin keluar?')">
            <span class="nav-icon">🚪</span> Logout
        </a>
    </div>
</nav>

<main class="main">