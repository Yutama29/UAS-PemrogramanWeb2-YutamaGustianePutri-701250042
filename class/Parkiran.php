<?php
// ==========================================
// class/Parkiran.php
// Mengelola SEMUA mobil: masuk, keluar, hapus,
// hitung biaya, sisa slot, dan pendapatan.
// ==========================================

require_once __DIR__ . '/Kendaraan.php';

class Parkiran
{
    // ---------- Property (private = encapsulation) ----------
    private string $fileData;
    private int $kapasitas;
    private int $tarifJamPertama;
    private int $tarifJamBerikutnya;

    /** @var Kendaraan[] */
    private array $daftar = [];

    // ---------- Constructor ----------
    public function __construct(
        string $fileData,
        int $kapasitas,
        int $tarifJamPertama,
        int $tarifJamBerikutnya
    ) {
        $this->fileData           = $fileData;
        $this->kapasitas          = $kapasitas;
        $this->tarifJamPertama    = $tarifJamPertama;
        $this->tarifJamBerikutnya = $tarifJamBerikutnya;
        $this->muatData();
    }

    // ---------- Getter ----------
    public function getKapasitas(): int          { return $this->kapasitas; }
    public function getTarifJamPertama(): int    { return $this->tarifJamPertama; }
    public function getTarifJamBerikutnya(): int { return $this->tarifJamBerikutnya; }

    // ---------- Method private (hanya dipakai di dalam class) ----------

    // Membaca parkir.json lalu mengubah tiap baris menjadi object Kendaraan
    private function muatData(): void
    {
        if (!file_exists($this->fileData)) {
            return;
        }
        $data = json_decode(file_get_contents($this->fileData), true);
        if (!is_array($data)) {
            return;
        }
        foreach ($data as $baris) {
            $this->daftar[] = Kendaraan::fromArray($baris);
        }
    }

    // Menyimpan semua object Kendaraan ke parkir.json
    private function simpanData(): void
    {
        $data = [];
        foreach ($this->daftar as $kendaraan) {
            $data[] = $kendaraan->toArray();
        }
        file_put_contents(
            $this->fileData,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    private function cariById(string $id): ?Kendaraan
    {
        foreach ($this->daftar as $kendaraan) {
            if ($kendaraan->getId() === $id) {
                return $kendaraan;
            }
        }
        return null;
    }

    private function platSedangParkir(string $plat): bool
    {
        foreach ($this->sedangParkir() as $kendaraan) {
            if ($kendaraan->getPlat() === $plat) {
                return true;
            }
        }
        return false;
    }

    // ---------- Method public ----------

    // Daftar mobil yang masih parkir
    public function sedangParkir(): array
    {
        $hasil = [];
        foreach ($this->daftar as $kendaraan) {
            if ($kendaraan->sedangParkir()) {
                $hasil[] = $kendaraan;
            }
        }
        return $hasil;
    }

    // Daftar mobil yang sudah keluar HARI INI
    public function riwayatHariIni(): array
    {
        $hariIni = date('Y-m-d');
        $hasil   = [];
        foreach ($this->daftar as $kendaraan) {
            $keluar = $kendaraan->getWaktuKeluar();
            if ($keluar !== null && date('Y-m-d', $keluar) === $hariIni) {
                $hasil[] = $kendaraan;
            }
        }
        return $hasil;
    }

    public function sisaSlot(): int
    {
        return $this->kapasitas - count($this->sedangParkir());
    }

    public function pendapatanHariIni(): int
    {
        $total = 0;
        foreach ($this->riwayatHariIni() as $kendaraan) {
            $total += $kendaraan->getBiaya();
        }
        return $total;
    }

    // Jam pertama Rp 5.000, setiap jam berikutnya Rp 3.000
    public function hitungBiaya(int $jam): int
    {
        if ($jam <= 1) {
            return $this->tarifJamPertama;
        }
        return $this->tarifJamPertama + ($jam - 1) * $this->tarifJamBerikutnya;
    }

    // Mencatat mobil masuk, dengan validasi
    public function masuk(string $plat, string $merk, string $warna): string
    {
        // Rapikan plat: huruf besar, spasi ganda jadi satu
        $plat = strtoupper(preg_replace('/\s+/', ' ', trim($plat)));

        // Validasi 1: plat wajib diisi
        if ($plat === '') {
            throw new RuntimeException('Nomor plat wajib diisi.');
        }
        // Validasi 2: format plat Indonesia, contoh BH 1234 AB
        if (!preg_match('/^[A-Z]{1,2} ?[0-9]{1,4} ?[A-Z]{0,3}$/', $plat)) {
            throw new RuntimeException('Format plat tidak valid. Contoh: BH 1234 AB.');
        }
        // Validasi 3: parkiran tidak boleh penuh
        if ($this->sisaSlot() <= 0) {
            throw new RuntimeException('Parkiran penuh. Tunggu ada mobil yang keluar.');
        }
        // Validasi 4: plat yang sama tidak boleh masuk dua kali
        if ($this->platSedangParkir($plat)) {
            throw new RuntimeException("Mobil $plat masih tercatat sedang parkir.");
        }

        $this->daftar[] = new Kendaraan($plat, $merk, $warna);
        $this->simpanData();
        return "Mobil $plat dicatat masuk.";
    }

    // Mencatat mobil keluar dan menghitung biayanya
    public function keluar(string $id): string
    {
        $kendaraan = $this->cariById($id);

        if ($kendaraan === null || !$kendaraan->sedangParkir()) {
            throw new RuntimeException('Data mobil tidak ditemukan atau sudah keluar.');
        }

        $sekarang = time();
        $jam      = $kendaraan->lamaJam($sekarang);
        $biaya    = $this->hitungBiaya($jam);

        $kendaraan->keluar($sekarang, $biaya);
        $this->simpanData();

        return 'Mobil ' . $kendaraan->getPlat() . " keluar setelah $jam jam. Biaya: "
            . 'Rp ' . number_format($biaya, 0, ',', '.') . '.';
    }

    // Menghapus data (misalnya salah input)
    public function hapus(string $id): string
    {
        foreach ($this->daftar as $index => $kendaraan) {
            if ($kendaraan->getId() === $id) {
                $plat = $kendaraan->getPlat();
                unset($this->daftar[$index]);
                $this->daftar = array_values($this->daftar);
                $this->simpanData();
                return "Data mobil $plat dihapus.";
            }
        }
        throw new RuntimeException('Data yang mau dihapus tidak ditemukan.');
    }
}