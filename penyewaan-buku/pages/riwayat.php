<?php
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Buku.php';
require_once __DIR__ . '/../classes/Peminjaman.php';

Auth::requireLogin();

$peminjaman = new Peminjaman();
$riwayat = $peminjaman->getPeminjamanByUser(Auth::getCurrentUserId());
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Sewa Buku Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-logo">
            <span>📚</span>
            <h1>Sewa Buku Online</h1>
        </div>
        <div class="menu-toggle" id="menuToggle">
            ☰
        </div>
        <div class="navbar-menu" id="navbarMenu">
            <a href="dashboard.php">🏠 Beranda</a>
            <a href="riwayat.php" class="active">📜 Riwayat</a>
            <div class="user-name">
                👤 <?php echo Auth::getCurrentUsername(); ?>
            </div>
            <a href="logout.php" class="btn-logout-nav">🚪 Logout</a>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="dashboard-container">
    <section class="history-section">
        <h2>📜 Riwayat Peminjaman Saya</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Total</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $riwayat->fetch_assoc()): ?>
                    <?php 
                    $buku_data = new Buku();
                    $buku_data->id = $row['buku_id'];
                    $info_buku = $buku_data->readOne();
                    ?>
                    <tr>
                        <td><?php echo $row['tanggal_pinjam']; ?></td>
                        <td><?php echo $row['tanggal_kembali']; ?></td>
                        <td class="table-cover">
                            <?php if($info_buku && $info_buku['gambar'] && file_exists("../uploads/" . $info_buku['gambar'])): ?>
                                <img src="../uploads/<?php echo $info_buku['gambar']; ?>" alt="Cover" width="40" height="50">
                            <?php else: ?>
                                <div class="small-cover">📖</div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['judul']; ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                            if($row['status'] == 'pending') echo '<span class="status-pending">⏳ Menunggu</span>';
                            elseif($row['status'] == 'disetujui') echo '<span class="status-approved">✅ Disetujui</span>';
                            else echo '<span class="status-returned">📦 Dikembalikan</span>';
                            ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'disetujui'): ?>
                            <a href="kembalikan.php?id=<?php echo $row['id']; ?>" class="btn-kembali" onclick="return confirm('Kembalikan buku?')">↩️ Kembalikan</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    if(menuToggle) {
        menuToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });
    }
</script>

</body>
</html>