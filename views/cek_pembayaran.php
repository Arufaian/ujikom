<?php
require_once 'Database.php';
require_once 'Siswa.php';

$database = new Database();
$db = $database->getConnection();
$siswa = new Siswa($db);

$result = null;
if (isset($_GET['nisn'])) {
    $result = $siswa->searchByNISN($_GET['nisn']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cek Pembayaran SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5>Cek Pembayaran</h5>
            </div>
            <div class="card-body">
                <form action="" method="GET" class="mb-4">
                    <label class="form-label">Cari NISN dengan memasukkan Nomor:</label>
                    <div class="input-group">
                        <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN Siswa..." required>
                        <button class="btn btn-primary" type="submit">Cari Data</button>
                    </div>
                </form>

                <?php if ($result): ?>
                    <div class="alert alert-info">
                        <h5>Hasil Pencarian:</h5>
                        <table class="table table-sm">
                            <tr><th>Nama Siswa</th><td>: <?= $result['nama'] ?></td></tr>
                            <tr><th>Kelas</th><td>: <?= $result['nama_kelas'] ?></td></tr>
                            <tr><th>Status</th><td>: 
                                <span class="badge <?= $result['status_pembayaran'] == 'Sudah Lunas' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $result['status_pembayaran'] ?>
                                </span>
                            </td></tr>
                            <tr><th>Terakhir Bayar</th><td>: <?= $result['tgl_terakhir_bayar'] ?></td></tr>
                        </table>
                    </div>
                <?php elseif (isset($_GET['nisn'])): ?>
                    <div class="alert alert-warning">Data dengan NISN tersebut tidak ditemukan.</div>
                <?php endif; ?>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>
</body>
</html>