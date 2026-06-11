<?php
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Buku.php';
require_once __DIR__ . '/../classes/Peminjaman.php';

Auth::requireLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buku_id = $_POST['buku_id'];
    $lama_hari = $_POST['lama_hari'];
    $user_id = Auth::getCurrentUserId();
    
    $peminjaman = new Peminjaman();
    $total_harga = $peminjaman->hitungTotalHarga($buku_id, $lama_hari);
    
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime("+$lama_hari days"));
    
    $peminjaman->user_id = $user_id;
    $peminjaman->buku_id = $buku_id;
    $peminjaman->tanggal_pinjam = $tanggal_pinjam;
    $peminjaman->tanggal_kembali = $tanggal_kembali;
    $peminjaman->total_harga = $total_harga;
    
    if($peminjaman->create()) {
        header("Location: dashboard.php?success=Permintaan sewa berhasil dikirim");
    } else {
        header("Location: dashboard.php?error=Gagal melakukan peminjaman");
    }
} else {
    header("Location: dashboard.php");
}
?>