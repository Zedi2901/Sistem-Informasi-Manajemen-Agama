<?php
// backend/models/Jabatan.php
class Jabatan {
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }
    public function all() {
        return $this->conn->query("SELECT * FROM jabatan ORDER BY nama_jabatan")->fetch_all(MYSQLI_ASSOC);
    }
}
