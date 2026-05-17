<?php
// backend/models/Pengurus.php
class Pengurus {
    private $conn;
    private $table = 'pengurus';

    public function __construct($conn) { $this->conn = $conn; }

    public function all() {
        $sql = "SELECT p.*, j.nama_jabatan FROM {$this->table} p
                LEFT JOIN jabatan j ON p.jabatan_id = j.id ORDER BY p.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($d) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama_pengurus, alamat, no_hp, jabatan_id, periode_jabatan) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssis', $d['nama_pengurus'], $d['alamat'], $d['no_hp'], $d['jabatan_id'], $d['periode_jabatan']);
        return $stmt->execute();
    }

    public function update($id, $d) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nama_pengurus=?, alamat=?, no_hp=?, jabatan_id=?, periode_jabatan=? WHERE id=?");
        $stmt->bind_param('sssisi', $d['nama_pengurus'], $d['alamat'], $d['no_hp'], $d['jabatan_id'], $d['periode_jabatan'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function count() {
        return (int)$this->conn->query("SELECT COUNT(*) c FROM {$this->table}")->fetch_assoc()['c'];
    }
}
