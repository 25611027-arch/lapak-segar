<?php
/**
 * Data produk + fungsi bantu.
 *
 * satuan  : 'kg', 'ikat', atau 'paket'
 * isi     : khusus kategori paket, daftar bahan di dalam paket
 * Foto produk (opsional): simpan di assets/img/produk/<id>.jpg
 * Kalau foto belum ada, otomatis tampil ikon emoji kategori.
 */

function kategori_semua(): array
{
    return [
        'seafood' => ['nama' => 'Seafood', 'ikon' => '🦐', 'ket' => 'Udang, cumi, kerang, rajungan'],
        'ikan'    => ['nama' => 'Ikan',    'ikon' => '🐟', 'ket' => 'Kakap, tongkol, bandeng, nila'],
        'sayur'   => ['nama' => 'Sayur',   'ikon' => '🥬', 'ket' => 'Hijau, segar, dipetik pagi'],
        'buah'    => ['nama' => 'Buah',    'ikon' => '🍊', 'ket' => 'Manis dan matang pohon'],
        'bumbu'   => ['nama' => 'Bumbu',   'ikon' => '🧄', 'ket' => 'Bawang, cabai, jahe'],
        'paket'   => ['nama' => 'Paket Masak', 'ikon' => '🍲', 'ket' => 'Bahan lengkap satu menu'],
    ];
}

function produk_semua(): array
{
    return [
        // --- Seafood ---
        ['id' => 'udang-vaname', 'nama' => 'Udang Vannamei', 'kategori' => 'seafood', 'harga' => 75000, 'satuan' => 'kg', 'deskripsi' => 'Ukuran sedang, kulit tipis, mudah dikupas.', 'unggulan' => true],
        ['id' => 'cumi-segar',   'nama' => 'Cumi-cumi Segar', 'kategori' => 'seafood', 'harga' => 70000, 'satuan' => 'kg', 'deskripsi' => 'Kenyal dan bersih, siap untuk saus padang.', 'unggulan' => false],
        ['id' => 'kerang-hijau', 'nama' => 'Kerang Hijau',    'kategori' => 'seafood', 'harga' => 25000, 'satuan' => 'kg', 'deskripsi' => 'Sudah dicuci, tinggal rebus atau tumis.', 'unggulan' => false],
        ['id' => 'rajungan',     'nama' => 'Rajungan',        'kategori' => 'seafood', 'harga' => 90000, 'satuan' => 'kg', 'deskripsi' => 'Daging manis, cocok untuk sup dan saus.', 'unggulan' => false],

        // --- Ikan ---
        ['id' => 'kakap-merah',  'nama' => 'Ikan Kakap Merah', 'kategori' => 'ikan', 'harga' => 65000, 'satuan' => 'kg', 'deskripsi' => 'Daging tebal dan manis, enak digoreng atau dibakar.', 'unggulan' => true],
        ['id' => 'tongkol',      'nama' => 'Ikan Tongkol',     'kategori' => 'ikan', 'harga' => 32000, 'satuan' => 'kg', 'deskripsi' => 'Favorit untuk pindang, balado, dan abon.', 'unggulan' => false],
        ['id' => 'bandeng',      'nama' => 'Ikan Bandeng',     'kategori' => 'ikan', 'harga' => 38000, 'satuan' => 'kg', 'deskripsi' => 'Gemuk dan segar, bisa dipesan tanpa duri.', 'unggulan' => false],
        ['id' => 'nila',         'nama' => 'Ikan Nila',        'kategori' => 'ikan', 'harga' => 30000, 'satuan' => 'kg', 'deskripsi' => 'Dagingnya lembut dan gurih.', 'unggulan' => false],

        // --- Sayur ---
        ['id' => 'bayam',    'nama' => 'Bayam Hijau',  'kategori' => 'sayur', 'harga' => 4000,  'satuan' => 'ikat', 'deskripsi' => 'Daun muda, cocok untuk sayur bening.', 'unggulan' => false],
        ['id' => 'kangkung', 'nama' => 'Kangkung',     'kategori' => 'sayur', 'harga' => 4000,  'satuan' => 'ikat', 'deskripsi' => 'Batang renyah, enak ditumis.', 'unggulan' => false],
        ['id' => 'wortel',   'nama' => 'Wortel',       'kategori' => 'sayur', 'harga' => 18000, 'satuan' => 'kg',   'deskripsi' => 'Manis dan renyah, tahan disimpan.', 'unggulan' => false],
        ['id' => 'tomat',    'nama' => 'Tomat Merah',  'kategori' => 'sayur', 'harga' => 15000, 'satuan' => 'kg',   'deskripsi' => 'Matang merata, segar untuk sambal.', 'unggulan' => false],
        ['id' => 'buncis',   'nama' => 'Buncis',       'kategori' => 'sayur', 'harga' => 16000, 'satuan' => 'kg',   'deskripsi' => 'Muda dan renyah, minim serat keras.', 'unggulan' => false],

        // --- Buah ---
        ['id' => 'pisang',    'nama' => 'Pisang Cavendish', 'kategori' => 'buah', 'harga' => 22000, 'satuan' => 'kg', 'deskripsi' => 'Manis legit, siap makan.', 'unggulan' => false],
        ['id' => 'jeruk',     'nama' => 'Jeruk Medan',      'kategori' => 'buah', 'harga' => 25000, 'satuan' => 'kg', 'deskripsi' => 'Banyak air, rasa manis segar.', 'unggulan' => false],
        ['id' => 'pepaya',    'nama' => 'Pepaya California', 'kategori' => 'buah', 'harga' => 12000, 'satuan' => 'kg', 'deskripsi' => 'Daging tebal berwarna jingga.', 'unggulan' => false],
        ['id' => 'semangka',  'nama' => 'Semangka Merah',   'kategori' => 'buah', 'harga' => 8000,  'satuan' => 'kg', 'deskripsi' => 'Renyah dan menyegarkan.', 'unggulan' => false],

        // --- Bumbu ---
        ['id' => 'bawang-merah',  'nama' => 'Bawang Merah',        'kategori' => 'bumbu', 'harga' => 38000, 'satuan' => 'kg', 'deskripsi' => 'Umbi padat, aroma kuat.', 'unggulan' => false],
        ['id' => 'bawang-putih',  'nama' => 'Bawang Putih',        'kategori' => 'bumbu', 'harga' => 35000, 'satuan' => 'kg', 'deskripsi' => 'Siung besar dan kering.', 'unggulan' => false],
        ['id' => 'cabai-rawit',   'nama' => 'Cabai Rawit',         'kategori' => 'bumbu', 'harga' => 55000, 'satuan' => 'kg', 'deskripsi' => 'Pedas nendang, dipilih yang segar.', 'unggulan' => false],
        ['id' => 'cabai-keriting','nama' => 'Cabai Merah Keriting', 'kategori' => 'bumbu', 'harga' => 45000, 'satuan' => 'kg', 'deskripsi' => 'Merah cerah, cocok untuk sambal.', 'unggulan' => false],
        ['id' => 'jahe',          'nama' => 'Jahe Gajah',          'kategori' => 'bumbu', 'harga' => 30000, 'satuan' => 'kg', 'deskripsi' => 'Rimpang besar, wangi dan hangat.', 'unggulan' => false],

        // --- Paket masak ---
        ['id' => 'paket-sayur-asem', 'nama' => 'Paket Sayur Asem', 'kategori' => 'paket', 'harga' => 25000, 'satuan' => 'paket',
         'deskripsi' => 'Cukup untuk 4 porsi.', 'unggulan' => true,
         'isi' => ['Jagung manis', 'Kacang panjang', 'Labu siam', 'Melinjo', 'Asam jawa', 'Bumbu halus']],
        ['id' => 'paket-sayur-sop', 'nama' => 'Paket Sayur Sop', 'kategori' => 'paket', 'harga' => 20000, 'satuan' => 'paket',
         'deskripsi' => 'Cukup untuk 4 porsi.', 'unggulan' => true,
         'isi' => ['Wortel', 'Kentang', 'Kol', 'Buncis', 'Seledri', 'Bawang putih']],
        ['id' => 'paket-capcay', 'nama' => 'Paket Capcay', 'kategori' => 'paket', 'harga' => 22000, 'satuan' => 'paket',
         'deskripsi' => 'Cukup untuk 3 porsi.', 'unggulan' => false,
         'isi' => ['Brokoli', 'Wortel', 'Sawi putih', 'Jamur', 'Bakso ikan', 'Bawang putih']],
        ['id' => 'paket-lodeh', 'nama' => 'Paket Sayur Lodeh', 'kategori' => 'paket', 'harga' => 24000, 'satuan' => 'paket',
         'deskripsi' => 'Cukup untuk 4 porsi.', 'unggulan' => false,
         'isi' => ['Labu siam', 'Terong', 'Kacang panjang', 'Santan', 'Tempe', 'Bumbu halus']],
        ['id' => 'paket-pepes-ikan', 'nama' => 'Paket Pepes Ikan', 'kategori' => 'paket', 'harga' => 45000, 'satuan' => 'paket',
         'deskripsi' => 'Ikan sudah dibersihkan, tinggal dibungkus.', 'unggulan' => true,
         'isi' => ['Ikan nila 1/2 kg', 'Daun pisang', 'Kemangi', 'Cabai', 'Bumbu pepes']],
    ];
}

function cari_produk(string $id): ?array
{
    foreach (produk_semua() as $p) {
        if ($p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

function rupiah(int|float $angka): string
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

/** Singkat untuk escape output HTML. */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

/** Tag gambar produk, atau placeholder emoji kalau file foto belum ada. */
function gambar_produk(array $p): string
{
    $ikon  = kategori_semua()[$p['kategori']]['ikon'];
    $path  = 'assets/img/produk/' . $p['id'] . '.jpg';
    $fisik = __DIR__ . '/../' . $path;

    if (is_file($fisik)) {
        return '<img src="' . e($path) . '" alt="' . e($p['nama']) . '" loading="lazy">';
    }
    return '<div class="produk-placeholder" role="img" aria-label="' . e($p['nama']) . '">' . $ikon . '</div>';
}
