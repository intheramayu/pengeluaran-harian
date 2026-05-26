<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

$tanggalAwal = isset($_GET['tanggal_awal']) ? trim($_GET['tanggal_awal']) : '';
$tanggalAkhir = isset($_GET['tanggal_akhir']) ? trim($_GET['tanggal_akhir']) : '';
$filterError = '';

$whereParts = [];
$params = [];
$types = '';

if ($tanggalAwal !== '') {
    if (is_valid_date($tanggalAwal)) {
        $whereParts[] = 'tanggal >= ?';
        $params[] = $tanggalAwal;
        $types .= 's';
    } else {
        $filterError = 'Tanggal awal tidak valid.';
    }
}

if ($tanggalAkhir !== '') {
    if (is_valid_date($tanggalAkhir)) {
        $whereParts[] = 'tanggal <= ?';
        $params[] = $tanggalAkhir;
        $types .= 's';
    } else {
        $filterError = 'Tanggal akhir tidak valid.';
    }
}

if ($tanggalAwal !== '' && $tanggalAkhir !== '' && is_valid_date($tanggalAwal) && is_valid_date($tanggalAkhir) && $tanggalAwal > $tanggalAkhir) {
    $filterError = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.';
}

$whereSql = '';
if ($filterError === '' && count($whereParts) > 0) {
    $whereSql = ' WHERE ' . implode(' AND ', $whereParts);
}

$dataPengeluaran = [];
$totalPengeluaran = 0;

// Query daftar dan total dibuat terpisah agar total tetap efisien pada data besar.
$listSql = "SELECT id, tanggal, keterangan, kategori, nominal FROM pengeluaran{$whereSql} ORDER BY tanggal DESC, id DESC";
$stmt = mysqli_prepare($conn, $listSql);
if ($stmt) {
    if ($types !== '' && $filterError === '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $dataPengeluaran[] = $row;
    }
    mysqli_stmt_close($stmt);
}

$totalSql = "SELECT COALESCE(SUM(nominal), 0) AS total FROM pengeluaran{$whereSql}";
$stmtTotal = mysqli_prepare($conn, $totalSql);
if ($stmtTotal) {
    if ($types !== '' && $filterError === '') {
        mysqli_stmt_bind_param($stmtTotal, $types, ...$params);
    }
    mysqli_stmt_execute($stmtTotal);
    $resultTotal = mysqli_stmt_get_result($stmtTotal);
    $totalRow = mysqli_fetch_assoc($resultTotal);
    $totalPengeluaran = $totalRow ? $totalRow['total'] : 0;
    mysqli_stmt_close($stmtTotal);
}

$flash = get_flash_message();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Pengeluaran Harian</title>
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
        <div class="row align-items-center mb-4 g-3">
            <div class="col-lg-8">
                <h1 class="h3 mb-1">Dashboard Pengeluaran</h1>
                <p class="text-muted mb-0">Catat, kelola, dan pantau pengeluaran harian Anda.</p>
            </div>
            <div class="col-lg-4">
                <div class="card total-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Pengeluaran</div>
                        <div class="fs-3 fw-bold text-primary"><?= rupiah($totalPengeluaran); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']); ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if ($filterError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($filterError); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold">Tambah Pengeluaran</div>
                    <div class="card-body">
                        <form action="tambah.php" method="post" novalidate>
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" class="form-control" maxlength="255" required>
                            </div>
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <input type="text" name="kategori" id="kategori" class="form-control" maxlength="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="nominal" class="form-label">Nominal</label>
                                <input type="number" name="nominal" id="nominal" class="form-control" min="1" step="0.01" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-semibold">Filter Rentang Tanggal</div>
                    <div class="card-body">
                        <form method="get" action="index.php" class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="<?= e($tanggalAwal); ?>">
                            </div>
                            <div class="col-md-5">
                                <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= e($tanggalAkhir); ?>">
                            </div>
                            <div class="col-md-2 d-grid gap-2">
                                <button type="submit" class="btn btn-outline-primary">Filter</button>
                                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <span class="fw-semibold">Daftar Pengeluaran</span>
                        <span class="badge text-bg-primary"><?= count($dataPengeluaran); ?> data</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="text-center">No</th>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Keterangan</th>
                                        <th scope="col">Kategori</th>
                                        <th scope="col" class="text-end">Nominal</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($dataPengeluaran) === 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pengeluaran.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($dataPengeluaran as $index => $item): ?>
                                            <tr>
                                                <td class="text-center"><?= $index + 1; ?></td>
                                                <td><?= e(date('d/m/Y', strtotime($item['tanggal']))); ?></td>
                                                <td><?= e($item['keterangan']); ?></td>
                                                <td><?= e($item['kategori']); ?></td>
                                                <td class="text-end fw-semibold"><?= rupiah($item['nominal']); ?></td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Aksi data">
                                                        <a href="edit.php?id=<?= (int) $item['id']; ?>" class="btn btn-warning">Edit</a>
                                                        <a href="hapus.php?id=<?= (int) $item['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
