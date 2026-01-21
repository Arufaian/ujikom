<?php
require_once 'Database.php';
require_once 'Siswa.php';

$database = new Database();
$db = $database->getConnection();
$sekolah = new Sekolah($db);

if ($_POST) {
    $nisn = $_POST['nisn'];
    $id_spp = $_POST['id_spp'];
    $tgl = date('Y-m-d');
    $jumlah = $_POST['jumlah_bayar'];
    $petugas = 1; // Contoh ID Admin yang login

    if ($sekolah->bayarSPP($nisn, $id_spp, $tgl, $jumlah, $petugas)) {
        echo "<script>alert('Pembayaran Berhasil!'); window.location='dashboard.php';</script>";
    }
}
?>

<div class="container mt-4">
    <div class="card col-md-6 mx-auto">
        <div class="card-header bg-success text-white">Form Pembayaran SPP</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>NISN Siswa</label>
                    <input type="text" name="nisn" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>ID SPP (Tahun)</label>
                    <input type="number" name="id_spp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Bayar (Rp)</label>
                    <input type="text" name="jumlah_bayar" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Proses Pembayaran</button>
            </form>
        </div>
    </div>
</div>