<?php
require_once 'Database.php';
require_once 'Siswa.php';

$database = new Database();
$db = $database->getConnection();
$sekolah = new Sekolah($db);
$dataKelas = $sekolah->readKelas();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Kelas - SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3><i class="bi bi-grid"></i> Data Kelas</h3>
        <hr>
        <button class="btn btn-primary mb-3">Tambah Kelas</button>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $dataKelas->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['id_kelas']; ?></td>
                    <td><?= $row['nama_kelas']; ?></td>
                    <td><?= $row['komp_keahlian']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>