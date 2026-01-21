<?php
require_once __DIR__ . '/../models/database.php';
require_once __DIR__ . '/../models/Siswa.php';

$database = new Database();
$db = $database->getConnection();
$siswa = new Siswa($db);

// Ambil data untuk box dashboard berdasarkan tabel cek_pembayaran
$totalLunas = $siswa->countByStatus('Sudah Lunas');
$totalBelum = $siswa->countByStatus('Belum Lunas');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #4e5d6c; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 260px; }
        .nav-link { color: #dee2e6; border-bottom: 1px solid #5d6d7e; padding: 12px; }
        .nav-link:hover { background-color: #5d6d7e; color: white; }
        .card-custom { border-radius: 10px; border: none; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="sidebar p-3">
                <h5 class="mb-4 text-center border-bottom pb-2">Menu Admin</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="./siswa/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="./siswa/kelas.php"><i class="bi bi-grid"></i> Data Kelas</a></li>
                    <li class="nav-item"><a class="nav-link" href="siswa.php"><i class="bi bi-people"></i> Data Siswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="cek_pembayaran.php"><i class="bi bi-search"></i> Cek Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="pembayaran.php"><i class="bi bi-wallet2"></i> Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="petugas.php"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
                </ul>
            </nav>

            <main class="main-content col p-4">
                <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
                    <h4>Selamat Datang, Administrator</h4>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-custom shadow-sm mb-3">
                            <div class="card-body text-center py-4">
                                <h6 class="text-muted">Siswa Yang Sudah Lunas</h6>
                                <h2 class="display-5 fw-bold text-primary"><?php echo $totalLunas; ?> Siswa</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom shadow-sm mb-3">
                            <div class="card-body text-center py-4">
                                <h6 class="text-muted">Siswa Yang Belum Lunas</h6>
                                <h2 class="display-5 fw-bold text-secondary"><?php echo $totalBelum; ?> Siswa</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-5 text-center opacity-50">
                    <h5 class="fw-light">APLIKASI PEMBAYARAN<br>SPP SEKOLAH</h5>
                </div>
            </main>
        </div>
    </div>
</body>
</html>