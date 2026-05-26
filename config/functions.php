<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function rupiah($nominal)
{
    return "Rp " . number_format((float) $nominal, 0, ',', '.');
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect_with_message($location, $type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];

    header("Location: {$location}");
    exit;
}

function get_flash_message()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function is_valid_date($date)
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

function validate_pengeluaran_input($tanggal, $keterangan, $kategori, $nominal)
{
    if ($tanggal === '' || $keterangan === '' || $kategori === '' || $nominal === '') {
        return 'Semua field wajib diisi.';
    }

    if (!is_valid_date($tanggal)) {
        return 'Format tanggal tidak valid.';
    }

    if (!is_numeric($nominal) || (float) $nominal <= 0) {
        return 'Nominal harus berupa angka positif.';
    }

    return null;
}
