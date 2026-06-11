<?php
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Buku.php';

Auth::requireAdmin();

$error = '';
$buku = new Buku();

if(isset($_GET['id'])) {
    $buku->id = $_GET['id'];
    $data_buku = $buku->readOne();
    
    if(!$data_buku) {
        header("Location: buku.php?error=Buku tidak ditemukan");
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buku->id = $_POST['id'];
    $buku->judul = $_POST['judul'];
    $buku->pengarang = $_POST['pengarang'];
    $buku->penerbit = $_POST['penerbit'];
    $buku->tahun = $_POST['tahun'];
    $buku->stok = $_POST['stok'];
    $buku->harga_sewa_per_hari = $_POST['harga'];
    $buku->gambar = null;
    
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload = $buku->uploadGambar($_FILES['gambar']);
        if(isset($upload['error'])) {
            $error = $upload['error'];
        } else {
            $buku->gambar = $upload['nama_file'];
            if($data_buku['gambar'] && file_exists("../../uploads/" . $data_buku['gambar'])) {
                unlink("../../uploads/" . $data_buku['gambar']);
            }
        }
    }
    
    if(empty($error) && $buku->update()) {
        header("Location: buku.php?success=Buku berhasil diupdate");
        exit();
    } else if(empty($error)) {
        $error = "Gagal mengupdate buku";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <div class="form-card">
            <h2>✏️ Edit Buku</h2>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $data_buku['id']; ?>">
                
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?php echo $data_buku['judul']; ?>" required>
                
                <label>Pengarang</label>
                <input type="text" name="pengarang" value="<?php echo $data_buku['pengarang']; ?>" required>
                
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="<?php echo $data_buku['penerbit']; ?>">
                
                <label>Tahun Terbit</label>
                <input type="number" name="tahun" min="1900" max="2026" value="<?php echo $data_buku['tahun']; ?>">
                
                <label>Stok</label>
                <input type="number" name="stok" min="0" value="<?php echo $data_buku['stok']; ?>" required>
                
                <label>Harga Sewa per Hari (Rp)</label>
                <input type="number" name="harga" min="1000" value="<?php echo $data_buku['harga_sewa_per_hari']; ?>" required>
                
                <label>Cover Buku Saat Ini</label>
                <?php if($data_buku['gambar'] && file_exists("../../uploads/" . $data_buku['gambar'])): ?>
                    <div class="current-image">
                        <img src="../../uploads/<?php echo $data_buku['gambar']; ?>" alt="Cover" width="100">
                        <p><?php echo $data_buku['gambar']; ?></p>
                    </div>
                <?php else: ?>
                    <p>Tidak ada cover</p>
                <?php endif; ?>
                
                <label>Ganti Cover (Opsional)</label>
                <input type="file" name="gambar" accept="image/*">
                <small>Format: JPG, PNG, JPEG, GIF. Max 2MB</small>
                
                <div class="form-buttons">
                    <button type="submit" class="btn-save">💾 Update</button>
                    <a href="buku.php" class="btn-cancel">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>