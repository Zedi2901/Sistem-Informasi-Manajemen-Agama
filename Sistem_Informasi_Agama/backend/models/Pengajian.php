<?php
class Pengajian {
    private $conn; private $table='pengajian';
    public function __construct($conn){ $this->conn=$conn; }

    public function all(){
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY tanggal DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function upcoming($limit=5){
        $limit=(int)$limit;
        return $this->conn->query("SELECT * FROM {$this->table} WHERE tanggal>=CURDATE() ORDER BY tanggal ASC LIMIT $limit")->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function findByToken($t){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE qr_token=? LIMIT 1");
        $s->bind_param('s',$t); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function create($d){
        $token = bin2hex(random_bytes(16));
        $status = $d['status'] ?? 'open';
        $s=$this->conn->prepare("INSERT INTO {$this->table} (tema_pengajian,pemateri,tanggal,waktu,lokasi,deskripsi,qr_token,status) VALUES (?,?,?,?,?,?,?,?)");
        $s->bind_param('ssssssss',$d['tema_pengajian'],$d['pemateri'],$d['tanggal'],$d['waktu'],$d['lokasi'],$d['deskripsi'],$token,$status);
        return $s->execute();
    }
    public function update($id,$d){
        $status = $d['status'] ?? 'open';
        $s=$this->conn->prepare("UPDATE {$this->table} SET tema_pengajian=?,pemateri=?,tanggal=?,waktu=?,lokasi=?,deskripsi=?,status=? WHERE id=?");
        $s->bind_param('sssssssi',$d['tema_pengajian'],$d['pemateri'],$d['tanggal'],$d['waktu'],$d['lokasi'],$d['deskripsi'],$status,$id);
        return $s->execute();
    }
    public function regenerateToken($id){
        $token = bin2hex(random_bytes(16));
        $s=$this->conn->prepare("UPDATE {$this->table} SET qr_token=? WHERE id=?");
        $s->bind_param('si',$token,$id);
        return $s->execute() ? $token : false;
    }
    public function setStatus($id,$status){
        $s=$this->conn->prepare("UPDATE {$this->table} SET status=? WHERE id=?");
        $s->bind_param('si',$status,$id); return $s->execute();
    }
    public function delete($id){
        $s=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); return $s->execute();
    }
    public function count(){
        return (int)$this->conn->query("SELECT COUNT(*) c FROM {$this->table}")->fetch_assoc()['c'];
    }
    public function countBulanIni(){
        return (int)$this->conn->query("SELECT COUNT(*) c FROM {$this->table} WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())")->fetch_assoc()['c'];
    }
}
