<?php
include 'lib/koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM tanaman WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: jadwal_perawatan.php?delete=success");
    exit;
} else {
    echo "Gagal menghapus: " . $stmt->error;
}
