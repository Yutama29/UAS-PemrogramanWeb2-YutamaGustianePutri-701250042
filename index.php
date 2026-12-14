<?php
ini_set('display_errors', 1);
error_reporting(E_LL);
// ==========================================
// index.php
// Halaman utama: form input dan tabel output.
// ==========================================

require_once __DIR__ . '/app.php';

// Ambil pesan dari parkir.php (jika ada), lalu hapus
$pesan      = $_SESSION['pesan']['teks'] ?? '';
$jenisPesan = $_SESSION['pesan']['jenis'] ?? 'sukses';
unset($_SESSION['pesan']);

$sedangParkir = $parkiran->sedangParkir();
$riwayat      = $parkiran->riwayatHariIni();
$sisaSlot     = $parkiran->sisaSlot();
$pendapatan   = $parkiran->pendapatanHariIni();
$terisi       = KAPASITAS - $sisaSlot;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pengelolaan Parkir Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="atas">
        <h1>Parkir Mobil</h1>
        <p class="ringkas">
            <span><b><?= $sisaSlot ?></b> dari <?= KAPASITAS ?> slot kosong</span>
            <span>Pendapatan hari ini <b><?= rupiah($pendapatan) ?></b></span>
        </p>
    </header>

    <main>
        <?php if ($pesan !== ''): ?>
            <p class="pesan <?= e($jenisPesan) ?>"><?= e($pesan) ?></p>
        <?php endif; ?>

        <?php if ($sisaSlot <= 0): ?>
            <p class="pesan gagal">Parkiran penuh. Mobil baru belum bisa masuk.</p>
        <?php endif; ?>

        <section class="panel">
            <h2>Catat mobil masuk</h2>
            <form action="parkir.php" method="post" class="form-masuk">
                <input type="hidden" name="aksi" value="masuk">
                <label>Nomor plat
                    <input type="text" name="plat" placeholder="BH 1234 AB" required maxlength="12">
                </label>
                <label>Merk mobil
                    <input type="text" name="merk" placeholder="Toyota Avanza">
                </label>
                <label>Warna
                    <input type="text" name="warna" placeholder="Hitam">
                </label>
                <button type="submit" <?= $sisaSlot <= 0 ? 'disabled' : '' ?>>Catat masuk</button>
            </form>
            <p class="tarif">
                Tarif: <?= rupiah(TARIF_JAM_PERTAMA) ?> jam pertama,
                <?= rupiah(TARIF_JAM_BERIKUTNYA) ?> tiap jam berikutnya.
            </p>
        </section>

        <section class="panel">
            <h2>Denah slot</h2>
            <div class="denah">
                <?php for ($i = 1; $i <= KAPASITAS; $i++): ?>
                    <span class="slot <?= $i <= $terisi ? 'terisi' : '' ?>"><?= $i ?></span>
                <?php endfor; ?>
            </div>
        </section>

        <section class="panel">
            <h2>Sedang parkir (<?= count($sedangParkir) ?>)</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th><th>Plat</th><th>Merk</th><th>Warna</th>
                            <th>Masuk</th><th>Lama</th><th>Perkiraan biaya</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($sedangParkir) === 0): ?>
                            <tr><td colspan="8" class="kosong">Belum ada mobil yang parkir.</td></tr>
                        <?php endif; ?>

                        <?php foreach ($sedangParkir as $no => $mobil): ?>
                            <?php $lama = $mobil->lamaJam(); ?>
                            <tr>
                                <td><?= $no + 1 ?></td>
                                <td><b><?= e($mobil->getPlat()) ?></b></td>
                                <td><?= e($mobil->getMerk()) ?></td>
                                <td><?= e($mobil->getWarna()) ?></td>
                                <td><?= jam($mobil->getWaktuMasuk()) ?></td>
                                <td><?= $lama ?> jam</td>
                                <td><?= rupiah($parkiran->hitungBiaya($lama)) ?></td>
                                <td class="aksi">
                                    <form action="parkir.php" method="post">
                                        <input type="hidden" name="aksi" value="keluar">
                                        <input type="hidden" name="id" value="<?= e($mobil->getId()) ?>">
                                        <button type="submit">Keluar</button>
                                    </form>
                                    <form action="parkir.php" method="post"
                                          onsubmit="return confirm('Hapus data mobil ini?');">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= e($mobil->getId()) ?>">
                                        <button type="submit" class="hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>Riwayat hari ini (<?= count($riwayat) ?>)</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th><th>Plat</th><th>Merk</th>
                            <th>Masuk</th><th>Keluar</th><th>Lama</th><th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($riwayat) === 0): ?>
                            <tr><td colspan="7" class="kosong">Belum ada mobil yang keluar hari ini.</td></tr>
                        <?php endif; ?>

                        <?php foreach ($riwayat as $no => $mobil): ?>
                            <tr>
                                <td><?= $no + 1 ?></td>
                                <td><b><?= e($mobil->getPlat()) ?></b></td>
                                <td><?= e($mobil->getMerk()) ?></td>
                                <td><?= jam($mobil->getWaktuMasuk()) ?></td>
                                <td><?= jam($mobil->getWaktuKeluar()) ?></td>
                                <td><?= $mobil->lamaJam() ?> jam</td>
                                <td><?= rupiah($mobil->getBiaya()) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>