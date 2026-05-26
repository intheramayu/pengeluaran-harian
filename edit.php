<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    redirect_with_message('index.php', 'danger', 'Data tidak ditemukan.');
}

$sql = 'SELECT id, tanggal, keterangan, kategori, nominal FROM pengeluaran WHERE id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pengeluaran = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$pengeluaran) {
    redirect_with_message('index.php', 'danger', 'Data tidak ditemukan.');
}

$flash = get_flash_message();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pengeluaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">Pengeluaran Harian</a>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h3 mb-1">Edit Pengeluaran</h1>
                        <p class="text-muted mb-0">Ubah data pengeluaran yang sudah tersimpan.</p>
                    </div>
                    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                </div>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']); ?>" role="alert"><?= e($flash['message']); ?></div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="update.php" method="post" novalidate>
                            <input type="hidden" name="id" value="<?= (int) $pengeluaran['id']; ?>">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= e($pengeluaran['tanggal']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" class="form-control" maxlength="255" value="<?= e($pengeluaran['keterangan']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <input type="text" name="kategori" id="kategori" class="form-control" maxlength="100" value="<?= e($pengeluaran['kategori']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="nominal" class="form-label">Nominal</label>
                                <input type="number" name="nominal" id="nominal" class="form-control" min="1" step="0.01" value="<?= e($pengeluaran['nominal']); ?>" required>
                            </div>
                            <div class="d-grid d-sm-flex gap-2 justify-content-sm-end">
                                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
