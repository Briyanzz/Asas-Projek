<?php
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Peminjaman.php';

Auth::requireLogin();

if(isset($_GET['id'])) {
    $peminjaman_id = $_GET['id'];
    
    $peminjaman = new Peminjaman();
    $denda = $peminjaman->returnBook($peminjaman_id);
    
    if($denda !== false) {
        if($denda > 0) {
            header("Location: dashboard.php?warning=Buku dikembalikan, denda Rp " . number_format($denda, 0, ',', '.'));
        } else {
            header("Location: dashboard.php?success=Buku berhasil dikembalikan");
        }
    } else {
        header("Location: dashboard.php?error=Gagal mengembalikan buku");
    }
} else {
    header("Location: dashboard.php");
}
?>