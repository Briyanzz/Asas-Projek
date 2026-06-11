<?php
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Buku.php';

Auth::requireAdmin();

$buku = new Buku();
$daftar_buku = $buku->read();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">📚</div>
        <h2>Admin Panel</h2>
        <p>Sewa Buku Online</p>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="buku.php" class="active">
                <span>📚</span> Kelola Buku
            </a>
        </li>
        <li>
            <a href="konfirmasi.php">
                <span>✅</span> Konfirmasi Sewa
            </a>
        </li>
        <li>
            <a href="../dashboard.php">
                <span>👤</span> Dashboard User
            </a>
        </li>
        <li class="logout-sidebar">
            <a href="../logout.php">
                <span>🚪</span> Logout
            </a>
        </li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="book-section">
        <div class="section-header">
            <h2>📚 Daftar Buku</h2>
            <a href="tambah_buku.php" class="btn-tambah">+ Tambah Buku</a>
        </div>

        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Harga/Hari</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $daftar_buku->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td class="table-cover">
                            <?php if($row['gambar'] && file_exists("../../uploads/" . $row['gambar'])): ?>
                                <img src="../../uploads/<?php echo $row['gambar']; ?>" alt="Cover" width="40" height="50">
                            <?php else: ?>
                                <div class="small-cover">📖</div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo $row['pengarang']; ?></td>
                        <td><?php echo $row['penerbit']; ?></td>
                        <td><?php echo $row['tahun']; ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_sewa_per_hari'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="edit_buku.php?id=<?php echo $row['id']; ?>" class="btn-edit">✏️ Edit</a>
                            <a href="hapus_buku.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus buku ini?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>