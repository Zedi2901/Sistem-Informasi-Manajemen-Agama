<?php
// backend/models/JadwalImam.php
class JadwalImam {
    private $conn;
    private $table = 'jadwal_imam';
    public function __construct($conn) { $this->conn = $conn; }

    public function all() {
        $sql = "SELECT j.*, p.nama_pengurus AS imam FROM {$this->table} j
                LEFT JOIN pengurus p ON j.imam_id=p.id
                ORDER BY j.tanggal DESC, FIELD(j.waktu_sholat,'Subuh','Dzuhur','Ashar','Maghrib','Isya')";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function today() {
        $sql = "SELECT j.*, p.nama_pengurus AS imam FROM {$this->table} j
                LEFT JOIN pengurus p ON j.imam_id=p.id
                WHERE j.tanggal=CURDATE()
                ORDER BY FIELD(j.waktu_sholat,'Subuh','Dzuhur','Ashar','Maghrib','Isya')";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($d) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (tanggal, waktu_sholat, imam_id) VALUES (?,?,?)");
        $stmt->bind_param('ssi', $d['tanggal'], $d['waktu_sholat'], $d['imam_id']);
        return $stmt->execute();
    }
    public function update($id,$d) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET tanggal=?, waktu_sholat=?, imam_id=? WHERE id=?");
        $stmt->bind_param('ssii', $d['tanggal'], $d['waktu_sholat'], $d['imam_id'], $id);
        return $stmt->execute();
    }
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
}
