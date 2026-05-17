<?php
class User {
    private $conn; private $table='users';
    public function __construct($conn){ $this->conn=$conn; }

    public function all() {
        return $this->conn->query("SELECT id,username,nama_lengkap,email,no_hp,role,status,last_login,created_at FROM {$this->table} ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function findByUsername($u){
        $s=$this->conn->prepare("SELECT id FROM {$this->table} WHERE username=?");
        $s->bind_param('s',$u); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function create($d){
        $hash = password_hash($d['password'], PASSWORD_DEFAULT);
        $s=$this->conn->prepare("INSERT INTO {$this->table} (username,password,nama_lengkap,email,no_hp,role,status) VALUES (?,?,?,?,?,?,?)");
        $s->bind_param('sssssss', $d['username'],$hash,$d['nama_lengkap'],$d['email'],$d['no_hp'],$d['role'],$d['status']);
        return $s->execute();
    }
    public function update($id,$d){
        $s=$this->conn->prepare("UPDATE {$this->table} SET nama_lengkap=?, email=?, no_hp=?, role=?, status=? WHERE id=?");
        $s->bind_param('sssssi', $d['nama_lengkap'],$d['email'],$d['no_hp'],$d['role'],$d['status'],$id);
        return $s->execute();
    }
    public function updateProfile($id,$d){
        $s=$this->conn->prepare("UPDATE {$this->table} SET nama_lengkap=?, email=?, no_hp=? WHERE id=?");
        $s->bind_param('sssi', $d['nama_lengkap'],$d['email'],$d['no_hp'],$id);
        return $s->execute();
    }
    public function updatePassword($id,$plain){
        $hash = password_hash($plain, PASSWORD_DEFAULT);
        $s=$this->conn->prepare("UPDATE {$this->table} SET password=? WHERE id=?");
        $s->bind_param('si',$hash,$id);
        return $s->execute();
    }
    public function delete($id){
        $s=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $s->bind_param('i',$id); return $s->execute();
    }
    public function countAktif(){
        return (int)$this->conn->query("SELECT COUNT(*) c FROM {$this->table} WHERE status='aktif'")->fetch_assoc()['c'];
    }
    public function recentLogins($limit=5){
        $sql="SELECT id,username,nama_lengkap,role,last_login FROM {$this->table} WHERE last_login IS NOT NULL ORDER BY last_login DESC LIMIT ".(int)$limit;
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
