<?php
require_once '../../config/database.php';
$db = new Database();

// Cek apakah user adalah admin
if (!$db->isAdmin()) {
    header("Location: list.php");
    exit();
}

// Mulai session untuk message
session_start();

// Ambil ID dari parameter GET
$id = $_GET['id'] ?? 0;

// Validasi ID
if ($id > 0) {
    try {
        // 1. Hapus data dari database
        $stmt = $db->conn->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Produk berhasil dihapus!";
        } else {
            $_SESSION['error_message'] = "Gagal menghapus produk!";
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Terjadi kesalahan: " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "ID produk tidak valid!";
}

// Redirect ke halaman list.php
header("Location: list.php");
exit();
?>