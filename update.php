<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$tanggal = trim($_POST['tanggal'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$nominal = trim($_POST['nominal'] ?? '');

if ($id <= 0) {
    redirect_with_message('index.php', 'danger', 'Data tidak ditemukan.');
}

$error = validate_pengeluaran_input($tanggal, $keterangan, $kategori, $nominal);
if ($error !== null) {
    redirect_with_message("edit.php?id={$id}", 'danger', $error);
}

$sql = 'UPDATE pengeluaran SET tanggal = ?, keterangan = ?, kategori = ?, nominal = ? WHERE id = ?';
$stmt = mysqli_prepare($conn, $sql);
$nominalFloat = (float) $nominal;
mysqli_stmt_bind_param($stmt, 'sssdi', $tanggal, $keterangan, $kategori, $nominalFloat, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    redirect_with_message('index.php', 'success', 'Data berhasil diperbarui.');
}

mysqli_stmt_close($stmt);
redirect_with_message("edit.php?id={$id}", 'danger', 'Data gagal diperbarui.');
