<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    redirect_with_message('index.php', 'danger', 'Data tidak ditemukan.');
}

$sql = 'DELETE FROM pengeluaran WHERE id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    redirect_with_message('index.php', 'success', 'Data berhasil dihapus.');
}

mysqli_stmt_close($stmt);
redirect_with_message('index.php', 'danger', 'Data gagal dihapus atau tidak ditemukan.');
