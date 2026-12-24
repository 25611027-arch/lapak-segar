# Lapak Segar (website pasar: seafood, ikan, sayur, buah, bumbu, paket masak)

Website 3 halaman: Beranda, Produk, Pesan. Dibuat dengan PHP, HTML, CSS kustom, dan Bootstrap 5 (CDN).
Pesanan dikirim ke Google Sheets lewat Google Apps Script.

## Struktur

```
lapak-segar/
├── index.php          Beranda
├── produk.php         Daftar produk + filter kategori (filter dikerjakan PHP)
├── pesan.php          Formulir pesan + total harga otomatis
├── proses.php         Validasi di server, hitung total, kirim ke Google Sheets
├── config.php         Nama usaha, alamat, WhatsApp, URL Apps Script
├── includes/          header, footer, data produk, kartu produk
├── css/style.css      Styling kustom
├── js/                main.js (navbar), pesan.js (hitung total & kirim form)
├── assets/img/        Foto (opsional, lihat bawah)
└── apps-script/Code.gs  Kode yang ditempel di Google Sheets
```

## Menjalankan di laptop

1. Install XAMPP atau Laragon, taruh folder `lapak-segar` di `htdocs` / `www`.
2. Buka `http://localhost/lapak-segar/`.
   Atau tanpa XAMPP, di folder ini jalankan: `php -S localhost:8000`.

## Langkah 3: Sambungkan ke Google Sheets

1. Buat Google Sheets baru (nama bebas).
2. Extensions > Apps Script, hapus isinya, tempel isi `apps-script/Code.gs`.
3. Deploy > New deployment > Web app. Execute as: **Me**, Who has access: **Anyone**. Deploy, izinkan akses.
4. Salin Web app URL (berakhiran `/exec`), tempel ke `SCRIPT_URL` di `config.php`.
5. Isi formulir di website, cek sheet bernama **Pesanan**. Judul kolom dibuat otomatis (12 kolom, termasuk Satuan dan Total).

Kalau kode Apps Script diubah, buat **New deployment** lagi (atau Manage deployments > edit > New version).

## Hosting (wajib untuk PHP)

GitHub Pages tidak bisa menjalankan PHP. Upload folder ke hosting PHP gratis (misalnya InfinityFree), lalu simpan kodenya di GitHub sebagai repositori terpisah:

```
git init
git add .
git commit -m "Website Lapak Segar"
git branch -M main
git remote add origin https://github.com/USERNAME/lapak-segar.git
git push -u origin main
```

## Foto (opsional)

- Gambar hero (lingkaran besar di beranda, PNG): `assets/img/hero.png`
- Foto bagian Tentang Kami: `assets/img/tentang.jpg`
- Foto produk: `assets/img/produk/<id>.jpg`, misalnya `kakap-merah.jpg`, `bayam.jpg`, `paket-sayur-asem.jpg`. Nama file = kolom `id` di `includes/data.php`

Tanpa foto, website tetap rapi karena memakai ikon emoji. Pakai foto sendiri atau yang berlisensi bebas (Unsplash, Pexels).

## Yang perlu diganti

- `config.php`: nama usaha, alamat, jam buka, nomor WhatsApp, `SCRIPT_URL`
- `includes/data.php`: daftar produk dan harga
- `index.php`: parameter `q=` pada peta Google Maps

## Menambah produk atau paket masak

Buka `includes/data.php`, tambahkan satu baris di `produk_semua()`.
- `satuan`: `kg` (kelipatan 0,5), `ikat`, atau `paket` (bilangan bulat)
- Paket masak: kategori `paket` plus daftar `isi`, otomatis tampil di kartu produk
