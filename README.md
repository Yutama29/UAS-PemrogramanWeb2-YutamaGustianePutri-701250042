# Sistem Pengelolaan Parkir Mobil

UAS Pemrograman Web 2 — Yutama Gustiane Putri (701250042)

## Fitur

- Mencatat mobil masuk (nomor plat, merk, warna)
- Menampilkan mobil yang sedang parkir beserta lama parkir dan perkiraan biaya
- Mencatat mobil keluar dan menghitung biaya otomatis
- Riwayat parkir dan pendapatan hari ini
- Denah slot parkir dan peringatan jika penuh

## Tarif

- Jam pertama: Rp 5.000
- Tiap jam berikutnya: Rp 3.000 (dibulatkan ke atas per jam)

Tarif dan kapasitas bisa diubah di file `app.php`.

## Struktur file

| File | Fungsi |
|------|--------|
| `index.php` | Halaman utama (form dan tabel) |
| `parkir.php` | Proses form (masuk, keluar, hapus) dengan switch-case |
| `app.php` | Pengaturan, fungsi bantu, dan pembuatan object |
| `class/Kendaraan.php` | Class untuk satu mobil |
| `class/Parkiran.php` | Class untuk mengelola semua mobil |
| `parkir.json` | Tempat penyimpanan data (dibuat otomatis) |
| `style.css` | Tampilan |

## Penerapan ketentuan UAS

- **OOP**: class `Kendaraan` dan `Parkiran`, object `$parkiran`, property `private` dengan getter (encapsulation), banyak method.
- **Logika**: `if` untuk validasi (plat kosong, format plat, parkiran penuh, plat ganda), `switch-case` di `parkir.php`.
- **Perulangan**: `foreach` untuk data dan tabel, `for` untuk denah slot.
- **Input, proses, output**: form → `parkir.php` → tabel di `index.php`.

## Cara menjalankan

1. Install XAMPP dan jalankan **Apache**.
2. Letakkan folder ini di `C:\xampp\htdocs\Sistem_Pengelolaan_Parkir_Mobil`.
3. Buka `http://localhost/Sistem_Pengelolaan_Parkir_Mobil/` di browser.