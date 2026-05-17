<?php
class ActivityLog {
    private $conn; private $table='user_activity_log';
    public function __construct($conn){ $this->conn=$conn; }
    public function recent($limit=50){
        $sql="SELECT l.*, u.username, u.nama_lengkap FROM {$this->table} l
              LEFT JOIN users u ON u.id=l.user_id
              ORDER BY l.created_at DESC LIMIT ".(int)$limit;
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function byUser($uid,$limit=20){
        $s=$this->conn->prepare("SELECT * FROM {$this->table} WHERE user_id=? ORDER BY created_at DESC LIMIT ".(int)$limit);
        $s->bind_param('i',$uid); $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
