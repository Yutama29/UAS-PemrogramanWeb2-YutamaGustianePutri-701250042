<?php
// ==========================================
// parkir.php
// Menerima kiriman form dari index.php,
// memprosesnya, lalu kembali ke index.php.
// ==========================================

require_once __DIR__ . '/app.php';

// Halaman ini hanya untuk kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

try {
    switch ($aksi) {
        case 'masuk':
            $pesan = $parkiran->masuk(
                $_POST['plat'] ?? '',
                $_POST['merk'] ?? '',
                $_POST['warna'] ?? ''
            );
            break;

        case 'keluar':
            $pesan = $parkiran->keluar($_POST['id'] ?? '');
            break;

        case 'hapus':
            $pesan = $parkiran->hapus($_POST['id'] ?? '');
            break;

        default:
            throw new RuntimeException('Aksi tidak dikenal.');
    }
    $_SESSION['pesan'] = ['teks' => $pesan, 'jenis' => 'sukses'];
} catch (RuntimeException $ex) {
    $_SESSION['pesan'] = ['teks' => $ex->getMessage(), 'jenis' => 'gagal'];
}

header('Location: index.php');
exit;