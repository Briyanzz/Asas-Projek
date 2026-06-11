<?php
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Peminjaman.php';

Auth::requireAdmin();

$peminjaman = new Peminjaman();
$daftar_pending = $peminjaman->getPendingPeminjaman();

if(isset($_GET['approve'])) {
    $id = $_GET['approve'];
    if($peminjaman->approve($id)) {
        header("Location: konfirmasi.php?success=Peminjaman disetujui");
    } else {
        header("Location: konfirmasi.php?error=Gagal menyetujui");
    }
    exit();
}

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Sewa - Admin</title>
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
            <a href="buku.php">
                <span>📚</span> Kelola Buku
            </a>
        </li>
        <li>
            <a href="konfirmasi.php" class="active">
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
        <h2>⏳ Permintaan Peminjaman Menunggu Konfirmasi</h2>

        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($daftar_pending->num_rows == 0): ?>
            <div class="info">Tidak ada permintaan peminjaman yang menunggu konfirmasi.</div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tgl Request</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $daftar_pending->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['judul']; ?></td>
                            <td><?php echo $row['tanggal_pinjam']; ?></td>
                            <td><?php echo $row['tanggal_kembali']; ?></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="konfirmasi.php?approve=<?php echo $row['id']; ?>" class="btn-approve" onclick="return confirm('Setujui peminjaman ini?')">✅ Setujui</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="book-section">
        <h2>📋 Semua Peminjaman</h2>
        <?php
        $semua_peminjaman = $peminjaman->getAllPeminjaman();
        ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Total</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $semua_peminjaman->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo $row['tanggal_pinjam']; ?></td>
                        <td><?php echo $row['tanggal_kembali']; ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                            if($row['status'] == 'pending') echo '<span class="status-pending">⏳ Menunggu</span>';
                            elseif($row['status'] == 'disetujui') echo '<span class="status-approved">✅ Disetujui</span>';
                            else echo '<span class="status-returned">📦 Dikembalikan</span>';
                            ?>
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