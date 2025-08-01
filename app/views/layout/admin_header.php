<?php
// Mulai sesi jika belum ada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Perlindungan rute, jika ingin diperkuat di setiap file
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ' . BASE_URL . 'auth/login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
/* GANTI SELURUH ISI <style> DENGAN INI */

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #0f0f23;
    color: #e2e8f0;
    min-height: 100vh;
    overflow-x: hidden;
}

/* Latar Belakang Animasi (Tetap Sama) */
.bg-animation {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(45deg, #6366f1, #8b5cf6, #ec4899, #06b6d4);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    z-index: -2;
}
@keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

.particle {
    position: fixed; width: 3px; height: 3px; background: rgba(255,255,255,0.3);
    border-radius: 50%; animation: float 10s ease-in-out infinite; z-index: -1;
}
@keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-25px); } }

/* === Layout Dashboard === */
.sidebar {
    position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
    background: rgba(15, 15, 35, 0.5);
    backdrop-filter: blur(15px);
    border-right: 1px solid rgba(255,255,255,0.1);
    z-index: 100;
    padding: 20px 0;
}
.sidebar-header {
    text-align: center; padding: 0 20px; margin-bottom: 2rem;
    color: #fff; font-size: 1.5rem; font-weight: 700;
}
.sidebar-nav a {
    display: flex; align-items: center; gap: 15px;
    padding: 15px 25px; color: #cbd5e1; text-decoration: none;
    transition: all 0.3s ease;
}
.sidebar-nav a:hover, .sidebar-nav a.active {
    background: rgba(99, 102, 241, 0.3); color: #fff;
    border-left: 3px solid #6366f1;
}
.sidebar-nav a i { width: 20px; }

.main-content {
    margin-left: 260px; padding: 2.5rem;
}

/* === KARTU KONTEN DENGAN LATAR SOLID (PERUBAHAN UTAMA) === */
.content-card {
    background: #1f2937; /* Latar belakang solid gelap */
    border: 1px solid #374151; /* Border yang lebih soft */
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Gaya untuk Tabel di dalam kartu solid */
.table {
    background-color: transparent;
    color: #e2e8f0;
    border-collapse: separate; /* Untuk border-radius pada table */
    border-spacing: 0;
}
.table thead th {
    background-color: #374151; /* Warna header tabel lebih gelap */
    border-bottom: 1px solid #4b5563;
    color: #fff;
}
.table tbody tr {
    transition: background-color 0.2s ease;
}
.table tbody tr:hover {
    background-color: #374151; /* Warna hover lebih jelas */
}
.table td, .table th {
    border: none; /* Hapus border default */
    border-bottom: 1px solid #374151; /* Gunakan border bawah untuk pemisah */
    padding: 1rem;
    vertical-align: middle;
}
.table tbody tr:last-child td {
    border-bottom: none; /* Hapus border untuk baris terakhir */
}
.table img {
    border-radius: 8px;
}

/* Tombol (tetap sama) */
.btn { padding: 0.5rem 1rem; border-radius: 8px; border: none; font-weight: 600; transition: all 0.2s ease; }
.btn-primary { background: #6366f1; color: #fff; } .btn-primary:hover { background: #4f46e5; }
.btn-warning { background: #f59e0b; color: #fff; } .btn-warning:hover { background: #d97706; }
.btn-danger { background: #ef4444; color: #fff; } .btn-danger:hover { background: #dc2626; }
    </style>
</head>
<body>

<div class="bg-animation"></div>
<div class="particle" style="top: 20%; left: 20%; animation-delay: 0s;"></div>
<div class="particle" style="top: 80%; left: 80%; animation-delay: 2s; width:2px; height:2px;"></div>
<div class="particle" style="top: 50%; left: 50%; animation-delay: 5s;"></div>
<div class="particle" style="top: 10%; left: 85%; animation-delay: 8s; width:2px; height:2px;"></div>

<div class="sidebar">
    <div class="sidebar-header">
        🚀 RentCam Admin
    </div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/admin/"><i class="fas fa-camera"></i> Kamera</a>
        <a href="<?= BASE_URL ?>/auth/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</div>

<div class="main-content">