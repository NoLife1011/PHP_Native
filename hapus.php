<?php
require_once 'config/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM tb_absensi WHERE id = ?');
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    header('Location: index.php?message=Data berhasil dihapus');
} else {
    header('Location: index.php?error=Gagal menghapus data: ' . urlencode($conn->error));
}

$stmt->close();
$conn->close();
?>