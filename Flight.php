<?php
class Flight {
    private $conn;
    private $table = "flights";
    
    public $id;
    public $kode_penerbangan;
    public $kota_asal;
    public $kota_tujuan;
    public $tanggal_berangkat;
    public $waktu_berangkat;
    public $waktu_tiba;
    public $harga;
    public $kelas;
    public $kursi_tersedia;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function searchFlights($asal, $tujuan, $tanggal) {
        $query = "SELECT * FROM " . $this->table . " 
                 WHERE kota_asal = :asal 
                 AND kota_tujuan = :tujuan 
                 AND tanggal_berangkat = :tanggal 
                 AND kursi_tersedia > 0";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":asal", $asal);
        $stmt->bindParam(":tujuan", $tujuan);
        $stmt->bindParam(":tanggal", $tanggal);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function getFlightById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>