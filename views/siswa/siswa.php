<?php
class Sekolah {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- FITUR DATA KELAS ---
    public function readKelas() {
        $query = "SELECT * FROM tb_kelas";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // --- FITUR TRANSAKSI PEMBAYARAN ---
    public function bayarSPP($nisn, $id_spp, $tgl_bayar, $jumlah_bayar, $id_petugas) {
        try {
            $query = "INSERT INTO tb_pembayaran (nisn, id_spp, tgl_bayar, jumlah_bayar, id_petugas, status) 
                      VALUES (:nisn, :id_spp, :tgl_bayar, :jumlah_bayar, :id_petugas, 'Sudah Lunas')";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':nisn', $nisn);
            $stmt->bindParam(':id_spp', $id_spp);
            $stmt->bindParam(':tgl_bayar', $tgl_bayar);
            $stmt->bindParam(':jumlah_bayar', $jumlah_bayar);
            $stmt->bindParam(':id_petugas', $id_petugas);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>