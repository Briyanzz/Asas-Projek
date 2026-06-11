<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Buku.php';

class Peminjaman {
    private $conn;
    private $table = "peminjaman";

    public $id;
    public $user_id;
    public $buku_id;
    public $tanggal_pinjam;
    public $tanggal_kembali;
    public $tanggal_pengembalian_aktual;
    public $total_harga;
    public $denda;
    public $status;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, buku_id, tanggal_pinjam, tanggal_kembali, total_harga, status) 
                  VALUES (?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param("iissi", 
            $this->user_id, 
            $this->buku_id, 
            $this->tanggal_pinjam, 
            $this->tanggal_kembali, 
            $this->total_harga
        );
        
        return $stmt->execute();
    }

    public function approve($id) {
        $query = "UPDATE " . $this->table . " SET status = 'disetujui' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if($stmt->execute()) {
            $peminjaman = $this->getPeminjamanById($id);
            $buku = new Buku();
            $buku->updateStok($peminjaman['buku_id'], 1);
            return true;
        }
        return false;
    }

    public function returnBook($id) {
        $peminjaman = $this->getPeminjamanById($id);
        $tanggal_kembali_seharusnya = new DateTime($peminjaman['tanggal_kembali']);
        $tanggal_sekarang = new DateTime(date('Y-m-d'));
        $denda = 0;

        if($tanggal_sekarang > $tanggal_kembali_seharusnya) {
            $selisih = $tanggal_sekarang->diff($tanggal_kembali_seharusnya);
            $hari_terlambat = $selisih->days;
            $denda = $hari_terlambat * 5000;
        }

        $query = "UPDATE " . $this->table . " 
                  SET tanggal_pengembalian_aktual = ?, denda = ?, status = 'dikembalikan' 
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $tanggal_pengembalian = date('Y-m-d');
        $stmt->bind_param("sii", $tanggal_pengembalian, $denda, $id);
        
        if($stmt->execute()) {
            $buku = new Buku();
            $buku->restoreStok($peminjaman['buku_id'], 1);
            return $denda;
        }
        return false;
    }

    public function getPeminjamanByUser($user_id) {
        $query = "SELECT p.*, b.judul, b.pengarang, u.username 
                  FROM " . $this->table . " p
                  JOIN buku b ON p.buku_id = b.id
                  JOIN users u ON p.user_id = u.id
                  WHERE p.user_id = ?
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getAllPeminjaman() {
        $query = "SELECT p.*, b.judul, b.pengarang, u.username 
                  FROM " . $this->table . " p
                  JOIN buku b ON p.buku_id = b.id
                  JOIN users u ON p.user_id = u.id
                  ORDER BY p.created_at DESC";
        
        return $this->conn->query($query);
    }

    public function getPeminjamanById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getPendingPeminjaman() {
        $query = "SELECT p.*, b.judul, u.username 
                  FROM " . $this->table . " p
                  JOIN buku b ON p.buku_id = b.id
                  JOIN users u ON p.user_id = u.id
                  WHERE p.status = 'pending'
                  ORDER BY p.created_at ASC";
        
        return $this->conn->query($query);
    }

    public function hitungTotalHarga($buku_id, $lama_pinjam) {
        $buku = new Buku();
        $buku->id = $buku_id;
        $data_buku = $buku->readOne();
        
        if($data_buku) {
            return $data_buku['harga_sewa_per_hari'] * $lama_pinjam;
        }
        return 0;
    }
}
?>