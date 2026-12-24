<?php
/**
 * Menerima data formulir pesan.php, memvalidasi, menghitung total di sisi server,
 * lalu meneruskannya ke Google Sheets lewat Google Apps Script.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/data.php';

header('Content-Type: application/json; charset=utf-8');

function balas(bool $ok, string $pesan, array $tambahan = [], int $kode = 200): never
{
    http_response_code($kode);
    echo json_encode(['ok' => $ok, 'pesan' => $pesan] + $tambahan, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    balas(false, 'Metode tidak diizinkan.', [], 405);
}

// 1. Ambil dan bersihkan input
$nama     = trim($_POST['nama'] ?? '');
$wa       = preg_replace('/[^0-9+]/', '', $_POST['whatsapp'] ?? '');
$idProduk = $_POST['produk'] ?? '';
$jumlah   = (float) str_replace(',', '.', $_POST['jumlah'] ?? '0');
$metode   = $_POST['metode'] ?? '';
$catatan  = mb_substr(trim($_POST['catatan'] ?? ''), 0, 100);

// 2. Validasi
if (mb_strlen($nama) < 2 || mb_strlen($nama) > 60) {
    balas(false, 'Nama lengkap wajib diisi (2-60 karakter).', [], 422);
}
if (!preg_match('/^\+?[0-9]{9,15}$/', $wa)) {
    balas(false, 'Nomor WhatsApp tidak valid.', [], 422);
}
$produk = cari_produk($idProduk);
if ($produk === null) {
    balas(false, 'Produk tidak ditemukan.', [], 422);
}

if ($produk['satuan'] === 'kg') {
    // Produk per kilogram: kelipatan 0,5
    if ($jumlah < MIN_KG || $jumlah > MAX_KG || fmod($jumlah * 2, 1) !== 0.0) {
        balas(false, 'Jumlah harus kelipatan 0,5 kg, antara ' . MIN_KG . ' dan ' . MAX_KG . ' kg.', [], 422);
    }
} else {
    // Produk per ikat / per paket: bilangan bulat
    if ($jumlah < 1 || $jumlah > MAX_UNIT || floor($jumlah) !== $jumlah) {
        balas(false, 'Jumlah harus bilangan bulat, antara 1 dan ' . MAX_UNIT . ' ' . $produk['satuan'] . '.', [], 422);
    }
}

if (!in_array($metode, ['Ambil di Lapak', 'Diantar'], true)) {
    balas(false, 'Metode pengambilan tidak valid.', [], 422);
}

// 3. Hitung total di server (tidak percaya angka dari browser)
$total = (int) round($produk['harga'] * $jumlah);
$kode  = 'LS-' . date('ymd') . '-' . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);

if (SCRIPT_URL === 'GANTI_DENGAN_URL_WEB_APP_ANDA') {
    balas(false, 'URL Google Apps Script belum diisi di config.php.', [], 500);
}

// 4. Kirim ke Google Sheets
$payload = [
    'kode'     => $kode,
    'nama'     => $nama,
    'whatsapp' => $wa,
    'produk'   => $produk['nama'],
    'kategori' => kategori_semua()[$produk['kategori']]['nama'],
    'jumlah'   => $jumlah,
    'satuan'   => $produk['satuan'],
    'harga'    => $produk['harga'],
    'total'    => $total,
    'metode'   => $metode,
    'catatan'  => $catatan,
];

$ch = curl_init(SCRIPT_URL);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,   // Apps Script membalas lewat redirect
    CURLOPT_TIMEOUT        => 20,
]);
$respon = curl_exec($ch);
$galat  = curl_error($ch);
curl_close($ch);

$hasil = is_string($respon) ? json_decode($respon, true) : null;

if ($respon === false || ($hasil['result'] ?? '') !== 'success') {
    balas(false, 'Pesanan gagal disimpan ke spreadsheet. ' . ($galat ?: 'Coba lagi sebentar.'), [], 502);
}

balas(true, 'Pesanan berhasil dikirim. Terima kasih!', [
    'kode'  => $kode,
    'total' => rupiah($total),
]);
