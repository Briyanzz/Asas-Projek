<?php
require_once __DIR__ . '/../config/Database.php';

class Buku {
    private $conn;
    private $table = "buku";

    public $id;
    public $judul;
    public $pengarang;
    public $penerbit;
    public $tahun;
    public $stok;
    public $harga_sewa_per_hari;
    public $gambar;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (judul, pengarang, penerbit, tahun, stok, harga_sewa_per_hari, gambar) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        $this->sanitizeData();
        
        $stmt->bind_param("sssiiis", 
            $this->judul, 
            $this->pengarang, 
            $this->penerbit, 
            $this->tahun, 
            $this->stok, 
            $this->harga_sewa_per_hari,
            $this->gambar
        );
        
        return $stmt->execute();
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update() {
        if($this->gambar != null) {
            $query = "UPDATE " . $this->table . " 
                      SET judul = ?, pengarang = ?, penerbit = ?, 
                          tahun = ?, stok = ?, harga_sewa_per_hari = ?, gambar = ? 
                      WHERE id = ?";
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET judul = ?, pengarang = ?, penerbit = ?, 
                          tahun = ?, stok = ?, harga_sewa_per_hari = ? 
                      WHERE id = ?";
        }
        
        $stmt = $this->conn->prepare($query);
        
        $this->sanitizeData();
        
        if($this->gambar != null) {
            $stmt->bind_param("sssiiisi", 
                $this->judul, 
                $this->pengarang, 
                $this->penerbit, 
                $this->tahun, 
                $this->stok, 
                $this->harga_sewa_per_hari,
                $this->gambar,
                $this->id
            );
        } else {
            $stmt->bind_param("sssiii", 
                $this->judul, 
                $this->pengarang, 
                $this->penerbit, 
                $this->tahun, 
                $this->stok, 
                $this->harga_sewa_per_hari,
                $this->id
            );
        }
        
        return $stmt->execute();
    }

    public function delete() {
        $data = $this->readOne();
        if($data && $data['gambar'] && file_exists("../uploads/" . $data['gambar'])) {
            unlink("../uploads/" . $data['gambar']);
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        return $stmt->execute();
    }

    public function updateStok($id, $jumlah) {
        $query = "UPDATE " . $this->table . " SET stok = stok - ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $jumlah, $id);
        return $stmt->execute();
    }

    public function restoreStok($id, $jumlah) {
        $query = "UPDATE " . $this->table . " SET stok = stok + ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $jumlah, $id);
        return $stmt->execute();
    }

    public function uploadGambar($file) {
        $target_dir = __DIR__ . "/../uploads/";
        
        if(!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $nama_file = time() . '_' . basename($file["name"]);
        $target_file = $target_dir . $nama_file;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $check = getimagesize($file["tmp_name"]);
        if($check === false) {
            return ["error" => "File bukan gambar"];
        }
        
        if($file["size"] > 2000000) {
            return ["error" => "Ukuran gambar terlalu besar (max 2MB)"];
        }
        
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            return ["error" => "Format gambar tidak didukung (JPG, PNG, JPEG, GIF)"];
        }
        
        if(move_uploaded_file($file["tmp_name"], $target_file)) {
            return ["success" => true, "nama_file" => $nama_file];
        } else {
            return ["error" => "Gagal upload gambar"];
        }
    }

    private function sanitizeData() {
        $this->judul = htmlspecialchars(strip_tags($this->judul));
        $this->pengarang = htmlspecialchars(strip_tags($this->pengarang));
        $this->penerbit = htmlspecialchars(strip_tags($this->penerbit));
        $this->tahun = htmlspecialchars(strip_tags($this->tahun));
        $this->stok = htmlspecialchars(strip_tags($this->stok));
        $this->harga_sewa_per_hari = htmlspecialchars(strip_tags($this->harga_sewa_per_hari));
    }

    public function cariBuku($keyword) {
        $keyword = "%{$keyword}%";
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE judul LIKE ? OR pengarang LIKE ? 
                  ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>