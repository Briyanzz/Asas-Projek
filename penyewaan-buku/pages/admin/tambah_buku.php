<?php
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Buku.php';

Auth::requireAdmin();

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buku = new Buku();
    $buku->judul = $_POST['judul'];
    $buku->pengarang = $_POST['pengarang'];
    $buku->penerbit = $_POST['penerbit'];
    $buku->tahun = $_POST['tahun'];
    $buku->stok = $_POST['stok'];
    $buku->harga_sewa_per_hari = $_POST['harga'];
    
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload = $buku->uploadGambar($_FILES['gambar']);
        if(isset($upload['error'])) {
            $error = $upload['error'];
        } else {
            $buku->gambar = $upload['nama_file'];
        }
    }
    
    if(empty($error) && $buku->create()) {
        header("Location: buku.php?success=Buku berhasil ditambahkan");
        exit();
    } else if(empty($error)) {
        $error = "Gagal menambahkan buku";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <div class="form-card">
            <h2>➕ Tambah Buku Baru</h2>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <label>Judul Buku</label>
                <input type="text" name="judul" required>
                
                <label>Pengarang</label>
                <input type="text" name="pengarang" required>
                
                <label>Penerbit</label>
                <input type="text" name="penerbit">
                
                <label>Tahun Terbit</label>
                <input type="number" name="tahun" min="1900" max="2026">
                
                <label>Stok</label>
                <input type="number" name="stok" min="1" value="1" required>
                
                <label>Harga Sewa per Hari (Rp)</label>
                <input type="number" name="harga" min="1000" value="5000" required>
                
                <label>Cover Buku</label>
                <input type="file" name="gambar" accept="image/*">
                <small>Format: JPG, PNG, JPEG, GIF. Max 2MB</small>
                
                <div class="form-buttons">
                    <button type="submit" class="btn-save">💾 Simpan</button>
                    <a href="buku.php" class="btn-cancel">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>