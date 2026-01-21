<?php
require_once 'Database.php'; // File class koneksi yang kamu buat
require_once 'Siswa.php';

$database = new Database();
$db = $database->getConnection();
$siswa = new Siswa($db);
$stmt = $siswa->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Data Siswa</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <button class="btn btn-outline-primary btn-sm">TAMBAH</button>
                    <button class="btn btn-outline-warning btn-sm">UBAH</button>
                    <button class="btn btn-outline-danger btn-sm">HAPUS</button>
                </div>

                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['nisn']; ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['nama_kelas']; ?></td>
                            <td><?php echo $row['alamat']; ?></td>
                            <td><?php echo $row['no_telp']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>