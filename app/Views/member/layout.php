<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Member PUSTA' ?></title>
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
            --white: #fff;
            --green: #2e7d52;
            --green-light: rgba(46,125,82,0.12);
            --red: #c0392b;
            --red-light: rgba(192,57,43,0.12);
            --sidebar: #1a1614;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--paper); color:var(--ink); min-height:100vh; }

        /* Sidebar Style */
        .sidebar {
            position:fixed; top:0; left:0; width:240px; height:100vh;
            background:var(--sidebar);
            display:flex; flex-direction:column;
            z-index:100; overflow-y:auto;
        }
        .sidebar-top { padding:28px 20px 20px; border-bottom:1px solid rgba(255,255,255,0.06); }
        .sidebar-logo { font-family:'Playfair Display',serif; font-size:24px; color:var(--paper); letter-spacing:-0.5px; margin-bottom:16px; }
        .sidebar-logo span { color:var(--accent); }
        
        .user-card {
            background:rgba(255,255,255,0.06); border-radius:10px;
            padding:11px 13px; border:1px solid rgba(255,255,255,0.07);
            display:flex; align-items:center; gap:10px;
        }
        .user-avatar {
            width:34px; height:34px; min-width:34px;
            background:var(--accent); border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:14px; font-weight:700; color:#fff;
            text-transform: uppercase;
        }
        .user-name { font-size:13px; font-weight:600; color:var(--paper); line-height:1.2; }
        .user-badge { display:inline-block; margin-top:2px; font-size:9px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:var(--accent); }

        .sidebar-nav { padding:14px 12px; flex:1; }
        .nav-label { font-size:9px; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.25); margin:14px 0 5px 8px; display:block; }
        .nav-item {
            display:flex; align-items:center; gap:9px;
            padding:9px 11px; border-radius:8px;
            color:rgba(255,255,255,0.45); text-decoration:none;
            font-size:13px; font-weight:500; transition:all 0.2s;
        }
        .nav-item:hover { background:rgba(255,255,255,0.07); color:var(--paper); }
        .nav-item.active { background:rgba(200,98,42,0.18); color:#e8845a; }
        .nav-icon { width:17px; text-align:center; font-size:13px; }

        .sidebar-bottom { padding:12px; border-top:1px solid rgba(255,255,255,0.06); }
        .logout-btn {
            display:flex; align-items:center; gap:9px; padding:9px 11px; border-radius:8px;
            color:rgba(255,100,100,0.6); text-decoration:none; font-size:13px; font-weight:500; transition:all 0.2s;
        }
        .logout-btn:hover { background:rgba(255,100,100,0.08); color:#ff7070; }

        /* Main Content Area */
        .main { margin-left:240px; padding:36px 42px; min-height:100vh; }
        
        @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        .main > * { animation:fadeUp 0.35s ease both; }
    </style>
</head>
<body>

<?php
// Inisialisasi variabel sederhana untuk UI
$namaUser    = session()->get('user_nama') ?? 'User';
$namaInisial = strtoupper(substr($namaUser, 0, 1));
$uri         = service('uri')->getPath();
?>

<nav class="sidebar">
    <div class="sidebar-top">
        <div class="sidebar-logo">PUS<span>TA</span></div>
        <div class="user-card">
            <div class="user-avatar"><?= $namaInisial ?></div>
            <div>
                <div class="user-name"><?= esc($namaUser) ?></div>
                <span class="user-badge">Anggota</span>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <span class="nav-label">Menu Utama</span>
        <a href="<?= base_url('member') ?>" class="nav-item <?= $uri == 'member' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="<?= base_url('member/katalog') ?>" class="nav-item <?= str_contains($uri, 'katalog') ? 'active' : '' ?>">
            <span class="nav-icon">📚</span> Katalog Buku
        </a>
        <a href="<?= base_url('member/peminjaman') ?>" class="nav-item <?= str_contains($uri, 'peminjaman') ? 'active' : '' ?>">
            <span class="nav-icon">🔄</span> Peminjaman Saya
        </a>

        <span class="nav-label">Akun Saya</span>
        <a href="<?= base_url('member/profil') ?>" class="nav-item <?= str_contains($uri, 'profil') ? 'active' : '' ?>">
            <span class="nav-icon">👤</span> Profil & Data Diri
        </a>
    </div>

    <div class="sidebar-bottom">
        <a href="<?= base_url('logout') ?>" class="logout-btn" onclick="return confirm('Yakin ingin keluar?')">
            <span class="nav-icon">🚪</span> Keluar
        </a>
    </div>
</nav>

<main class="main">