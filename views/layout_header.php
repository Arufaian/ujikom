<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pembayaran SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { 
            width: 250px; 
            min-height: 100vh; 
            background-color: #4e5d6c; 
            color: white; 
            position: fixed; 
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .nav-link { color: #dee2e6; border-bottom: 1px solid #5d6d7e; padding: 12px; }
        .nav-link:hover { background-color: #5d6d7e; color: white; }
        .nav-link.active { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar p-3">
        <h5 class="mb-4 text-center border-bottom pb-3"><i class="bi bi-person-workspace"></i> Menu Admin</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="kelas.php" class="nav-link"><i class="bi bi-grid"></i> Data Kelas</a></li>
            <li class="nav-item"><a href="siswa.php" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
            <li class="nav-item"><a href="cek_pembayaran.php" class="nav-link"><i class="bi bi-search"></i> Cek Pembayaran</a></li>
            <li class="nav-item"><a href="pembayaran.php" class="nav-link"><i class="bi bi-wallet2"></i> Pembayaran</a></li>
            <li class="nav-item"><a href="petugas.php" class="nav-link"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
        </ul>
        <div class="mt-5 p-2 text-center small opacity-50">
            APLIKASI PEMBAYARAN<br>SPP SEKOLAH
        </div>
    </div>

    <div class="main-content w-100">