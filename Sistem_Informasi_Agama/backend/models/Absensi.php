<?php
class Absensi {
    private $conn; private $table='absensi_pengajian';
    public function __construct($conn){ $this->conn=$conn; }

    public function byPengajian($pengajianId){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE pengajian_id=? ORDER BY waktu_hadir DESC");
        $s->bind_param('i',$pengajianId); $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function recent($limit=20){
        $sql="SELECT a.*, p.tema_pengajian, p.tanggal AS tgl_pengajian FROM {$this->table} a
              LEFT JOIN pengajian p ON p.id=a.pengajian_id
              ORDER BY a.waktu_hadir DESC LIMIT ".(int)$limit;
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function countByPengajian($pengajianId){
        $s=$this->conn->prepare("SELECT COUNT(*) c FROM {$this->table} WHERE pengajian_id=? AND status='hadir'");
        $s->bind_param('i',$pengajianId); $s->execute();
        return (int)$s->get_result()->fetch_assoc()['c'];
    }
    public function totalAll(){
        return (int)$this->conn->query("SELECT COUNT(*) c FROM {$this->table}")->fetch_assoc()['c'];
    }
    public function create($d){
        $s=$this->conn->prepare("INSERT IGNORE INTO {$this->table} (pengajian_id,nama,no_hp,status,ip_address) VALUES (?,?,?,?,?)");
        $s->bind_param('issss',$d['pengajian_id'],$d['nama'],$d['no_hp'],$d['status'],$d['ip_address']);
        $ok=$s->execute();
        return $ok && $s->affected_rows>0;
    }
    public function delete($id){
        $s=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); return $s->execute();
    }
    /** Tren kehadiran per pengajian (12 terakhir) */
    public function trendByEvent($limit=12){
        $sql="SELECT p.id, p.tema_pengajian, p.tanggal, COUNT(a.id) jml
              FROM pengajian p LEFT JOIN {$this->table} a ON a.pengajian_id=p.id AND a.status='hadir'
              GROUP BY p.id ORDER BY p.tanggal DESC LIMIT ".(int)$limit;
        $rs=$this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
        return array_reverse($rs); // chronological asc
    }
}
