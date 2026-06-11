<?php
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Buku.php';

Auth::requireAdmin();

if(isset($_GET['id'])) {
    $buku = new Buku();
    $buku->id = $_GET['id'];
    
    if($buku->delete()) {
        header("Location: buku.php?success=Buku berhasil dihapus");
    } else {
        header("Location: buku.php?error=Gagal menghapus buku");
    }
} else {
    header("Location: buku.php");
}
?>