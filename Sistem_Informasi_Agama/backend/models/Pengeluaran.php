<?php
class Pengeluaran {
    private $conn; private $table='pengeluaran';
    public function __construct($conn){ $this->conn=$conn; }

    public function all(){
        return $this->conn->query("SELECT p.*, u.nama_lengkap petugas FROM {$this->table} p LEFT JOIN users u ON u.id=p.petugas_input ORDER BY p.tanggal DESC, p.id DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function create($d){
        $s=$this->conn->prepare("INSERT INTO {$this->table} (tanggal,jumlah,kategori,keterangan,petugas_input) VALUES (?,?,?,?,?)");
        $s->bind_param('sdssi',$d['tanggal'],$d['jumlah'],$d['kategori'],$d['keterangan'],$d['petugas_input']);
        return $s->execute();
    }
    public function update($id,$d){
        $s=$this->conn->prepare("UPDATE {$this->table} SET tanggal=?, jumlah=?, kategori=?, keterangan=? WHERE id=?");
        $s->bind_param('sdssi',$d['tanggal'],$d['jumlah'],$d['kategori'],$d['keterangan'],$id);
        return $s->execute();
    }
    public function delete($id){
        $s=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); return $s->execute();
    }
    public function totalBulanIni(){
        return (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table} WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())")->fetch_assoc()['t'];
    }
    public function totalAll(){
        return (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table}")->fetch_assoc()['t'];
    }
}
