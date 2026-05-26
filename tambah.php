<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$tanggal = trim($_POST['tanggal'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$nominal = trim($_POST['nominal'] ?? '');

$error = validate_pengeluaran_input($tanggal, $keterangan, $kategori, $nominal);
if ($error !== null) {
    redirect_with_message('index.php', 'danger', $error);
}

$sql = 'INSERT INTO pengeluaran (tanggal, keterangan, kategori, nominal) VALUES (?, ?, ?, ?)';
$stmt = mysqli_prepare($conn, $sql);
$nominalFloat = (float) $nominal;
mysqli_stmt_bind_param($stmt, 'sssd', $tanggal, $keterangan, $kategori, $nominalFloat);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    redirect_with_message('index.php', 'success', 'Data berhasil ditambahkan.');
}

mysqli_stmt_close($stmt);
redirect_with_message('index.php', 'danger', 'Data gagal ditambahkan.');
