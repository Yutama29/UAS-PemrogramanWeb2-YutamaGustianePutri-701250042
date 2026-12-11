<?php
// ==========================================
// class/Kendaraan.php
// Mewakili SATU mobil yang parkir.
// Semua property dibuat private (encapsulation),
// jadi hanya bisa dibaca lewat method getter.
// ==========================================

class Kendaraan
{
    // ---------- Property (private = encapsulation) ----------
    private string $id;
    private string $plat;
    private string $merk;
    private string $warna;
    private int $waktuMasuk;
    private ?int $waktuKeluar;   // null artinya mobil masih parkir
    private int $biaya;

    // ---------- Constructor ----------
    public function __construct(
        string $plat,
        string $merk,
        string $warna,
        ?string $id = null,
        ?int $waktuMasuk = null,
        ?int $waktuKeluar = null,
        int $biaya = 0
    ) {
        $this->id          = $id ?? uniqid('P');
        $this->plat        = strtoupper(trim($plat));
        $this->merk        = trim($merk) !== '' ? trim($merk) : '-';
        $this->warna       = trim($warna) !== '' ? trim($warna) : '-';
        $this->waktuMasuk  = $waktuMasuk ?? time();
        $this->waktuKeluar = $waktuKeluar;
        $this->biaya       = $biaya;
    }

    // ---------- Getter ----------
    public function getId(): string        { return $this->id; }
    public function getPlat(): string      { return $this->plat; }
    public function getMerk(): string      { return $this->merk; }
    public function getWarna(): string     { return $this->warna; }
    public function getWaktuMasuk(): int   { return $this->waktuMasuk; }
    public function getWaktuKeluar(): ?int { return $this->waktuKeluar; }
    public function getBiaya(): int        { return $this->biaya; }

    // ---------- Method ----------

    // true jika mobil belum keluar
    public function sedangParkir(): bool
    {
        return $this->waktuKeluar === null;
    }

    // Lama parkir dalam jam, dibulatkan ke atas, minimal 1 jam
    public function lamaJam(?int $sampai = null): int
    {
        $akhir = $sampai ?? $this->waktuKeluar ?? time();
        $detik = $akhir - $this->waktuMasuk;
        return max(1, (int) ceil($detik / 3600));
    }

    // Menandai mobil keluar dan menyimpan biayanya
    public function keluar(int $waktu, int $biaya): void
    {
        $this->waktuKeluar = $waktu;
        $this->biaya       = $biaya;
    }

    // Ubah object menjadi array supaya bisa disimpan ke JSON
    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'plat'         => $this->plat,
            'merk'         => $this->merk,
            'warna'        => $this->warna,
            'waktu_masuk'  => $this->waktuMasuk,
            'waktu_keluar' => $this->waktuKeluar,
            'biaya'        => $this->biaya,
        ];
    }

    // Buat object dari array hasil membaca JSON
    public static function fromArray(array $d): self
    {
        return new self(
            $d['plat'] ?? '',
            $d['merk'] ?? '',
            $d['warna'] ?? '',
            $d['id'] ?? null,
            isset($d['waktu_masuk']) ? (int) $d['waktu_masuk'] : null,
            isset($d['waktu_keluar']) ? (int) $d['waktu_keluar'] : null,
            (int) ($d['biaya'] ?? 0)
        );
    }
}