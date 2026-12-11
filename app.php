<?php
// ==========================================
// app.php
// Pengaturan aplikasi, fungsi bantu,
// dan pembuatan object Parkiran.
// Dipakai oleh index.php dan parkir.php.
// ==========================================

session_start();
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/class/Parkiran.php';

// Tarif dan kapasitas bisa diubah di sini
define('FILE_DATA', __DIR__ . '/parkir.json');
define('KAPASITAS', 30);              // jumlah slot parkir
define('TARIF_JAM_PERTAMA', 5000);    // Rp untuk 1 jam pertama
define('TARIF_JAM_BERIKUTNYA', 3000); // Rp untuk setiap jam berikutnya

// ---------- Fungsi bantu ----------

// Mengamankan teks sebelum ditampilkan di HTML
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// 15000 -> "Rp 15.000"
function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Timestamp -> "14:05"
function jam(int $waktu): string
{
    return date('H:i', $waktu);
}

// ---------- Object ----------
$parkiran = new Parkiran(FILE_DATA, KAPASITAS, TARIF_JAM_PERTAMA, TARIF_JAM_BERIKUTNYA);