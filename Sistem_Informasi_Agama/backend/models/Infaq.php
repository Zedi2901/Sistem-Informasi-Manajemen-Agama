<?php
class Infaq {
    private $conn; private $table='infaq';
    public function __construct($conn){ $this->conn=$conn; }

    public function all(){
        $sql="SELECT i.*, u.nama_lengkap petugas FROM {$this->table} i LEFT JOIN users u ON i.petugas_input=u.id ORDER BY i.tanggal DESC, i.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?"); $s->bind_param('i',$id); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function create($d){
        $s=$this->conn->prepare("INSERT INTO {$this->table} (tanggal,jumlah,keterangan,petugas_input) VALUES (?,?,?,?)");
        $s->bind_param('sdsi',$d['tanggal'],$d['jumlah'],$d['keterangan'],$d['petugas_input']);
        return $s->execute();
    }
    public function update($id,$d){
        $s=$this->conn->prepare("UPDATE {$this->table} SET tanggal=?, jumlah=?, keterangan=? WHERE id=?");
        $s->bind_param('sdsi',$d['tanggal'],$d['jumlah'],$d['keterangan'],$id); return $s->execute();
    }
    public function delete($id){
        $s=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?"); $s->bind_param('i',$id); return $s->execute();
    }
    public function totalMingguIni(){
        return (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table} WHERE YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)")->fetch_assoc()['t'];
    }
    public function totalBulanIni(){
        return (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table} WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())")->fetch_assoc()['t'];
    }
    public function totalAll(){
        return (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table}")->fetch_assoc()['t'];
    }
    public function rekapMingguan(){
        $sql="SELECT YEARWEEK(tanggal,1) minggu, MIN(tanggal) mulai, MAX(tanggal) selesai, SUM(jumlah) total
              FROM {$this->table} GROUP BY YEARWEEK(tanggal,1) ORDER BY minggu DESC LIMIT 12";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    /** 12 bulan terakhir, format YYYY-MM => total */
    public function monthlySeries($months=12){
        $sql="SELECT DATE_FORMAT(tanggal,'%Y-%m') ym, COALESCE(SUM(jumlah),0) total
              FROM {$this->table}
              WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL ".(int)$months." MONTH)
              GROUP BY ym ORDER BY ym ASC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
