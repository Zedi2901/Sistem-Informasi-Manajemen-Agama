<?php
// backend/models/JadwalAdzan.php
class JadwalAdzan {
    private $conn;
    private $table = 'jadwal_adzan';
    public function __construct($conn) { $this->conn = $conn; }

    public function all() {
        $sql = "SELECT j.*, p.nama_pengurus AS muadzin FROM {$this->table} j
                LEFT JOIN pengurus p ON j.muadzin_id=p.id
                ORDER BY j.tanggal DESC, FIELD(j.waktu_sholat,'Subuh','Dzuhur','Ashar','Maghrib','Isya')";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($d) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (tanggal, waktu_sholat, muadzin_id, jam_adzan) VALUES (?,?,?,?)");
        $stmt->bind_param('ssis', $d['tanggal'], $d['waktu_sholat'], $d['muadzin_id'], $d['jam_adzan']);
        return $stmt->execute();
    }
    public function update($id,$d) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET tanggal=?, waktu_sholat=?, muadzin_id=?, jam_adzan=? WHERE id=?");
        $stmt->bind_param('ssisi', $d['tanggal'], $d['waktu_sholat'], $d['muadzin_id'], $d['jam_adzan'], $id);
        return $stmt->execute();
    }
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
}
