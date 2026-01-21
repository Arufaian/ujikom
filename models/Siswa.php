<?php
class Siswa {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function countByStatus($status) {
        $query = "SELECT COUNT(*) FROM tabel_pembayaran WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
