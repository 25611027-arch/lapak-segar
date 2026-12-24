<?php
$judul   = 'Beranda';
$halaman = 'beranda';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/kartu.php';

$semua     = produk_semua();
$kategori  = kategori_semua();
$paket     = array_values(array_filter($semua, fn($p) => $p['kategori'] === 'paket'));
$kategoriMenu = array_filter($kategori, fn($kode) => $kode !== 'paket', ARRAY_FILTER_USE_KEY);

// Angka untuk blok statistik, dihitung dari data (bukan diketik manual)
$jumlahProduk   = count($semua);
$jumlahKategori = count($kategori);
$jumlahPaket    = count($paket);
$jumlahBahan    = array_sum(array_map(fn($p) => count($p['isi']), $paket));

$adaFotoHero    = is_file(__DIR__ . '/assets/img/hero.png');
$adaFotoTentang = is_file(__DIR__ . '/assets/img/tentang.jpg');
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 text-center text-lg-start">
                <h1>Belanja <em>Pasar Segar</em> dari Rumah</h1>
                <p class="hero-teks"><?= e(TAGLINE) ?>. Pilih bahan, isi formulir, lalu ambil di lapak atau minta diantar.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start align-items-center">
                    <a class="btn btn-aksen btn-lg" href="pesan.php">Pesan Sekarang</a>
                    <a class="tautan-ikon" href="#paket"><i class="bi bi-arrow-down-circle"></i> Lihat Paket Masak</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual">
                    <div class="cincin" aria-hidden="true"></div>
                    <div class="piring">
                        <?php if ($adaFotoHero): ?>
                            <img src="assets/img/hero.png" alt="Aneka bahan masakan segar">
                        <?php else: ?>
                            <span class="piring-ikon" aria-hidden="true">🧺</span>
                        <?php endif; ?>
                    </div>
                    <span class="melayang m1" aria-hidden="true">🥬</span>
                    <span class="melayang m2" aria-hidden="true">🐟</span>
                    <span class="melayang m3" aria-hidden="true">🍊</span>
                    <span class="melayang m4" aria-hidden="true">🧄</span>
                    <span class="melayang m5" aria-hidden="true">🦐</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG -->
<section class="seksi" id="tentang">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-5">
                <div class="kotak-visual">
                    <?php if ($adaFotoTentang): ?>
                        <img src="assets/img/tentang.jpg" alt="Suasana lapak">
                    <?php else: ?>
                        <?php foreach ($kategori as $k): ?>
                            <span><?= $k['ikon'] ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="judul-seksi text-start">
                    <span class="label">Tentang Kami</span>
                    <h2>Pasar di Genggaman, <em>Segarnya Tetap</em></h2>
                </div>
                <p><?= e(NAMA_USAHA) ?> membawa suasana pasar pagi ke layar ponselmu. Semua bahan dipilih langsung setiap subuh, lalu disiapkan sesuai pesanan.</p>
                <ul class="daftar-centang">
                    <li><i class="bi bi-check-circle-fill"></i> Stok sayur, ikan, dan buah datang setiap pagi.</li>
                    <li><i class="bi bi-check-circle-fill"></i> Satu paket masak berisi bahan lengkap untuk satu menu.</li>
                    <li><i class="bi bi-check-circle-fill"></i> Total belanja dihitung otomatis, tanpa kejutan di kasir.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- KENAPA KAMI -->
<section class="seksi seksi-krem">
    <div class="container">
        <div class="judul-seksi">
            <span class="label">Kenapa Kami</span>
            <h2>Alasan Belanja di <em><?= e(NAMA_USAHA) ?></em></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="kotak-alasan">
                    <span class="nomor">01</span>
                    <h3>Segar Setiap Subuh</h3>
                    <p>Bahan dikirim pagi hari dari petani dan nelayan langganan, bukan stok kemarin.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kotak-alasan">
                    <span class="nomor">02</span>
                    <h3>Paket Masak Praktis</h3>
                    <p>Sayur asem, sayur sop, capcay, dan lainnya. Tinggal bawa pulang dan masak.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kotak-alasan">
                    <span class="nomor">03</span>
                    <h3>Pesan Tanpa Antre</h3>
                    <p>Pesan lewat website, pesananmu tercatat rapi dan kami hubungi lewat WhatsApp.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="statistik">
    <div class="container">
        <div class="row gy-4 text-center">
            <div class="col-6 col-lg-3"><div class="angka" data-target="<?= $jumlahProduk ?>">0</div><p>Produk Tersedia</p></div>
            <div class="col-6 col-lg-3"><div class="angka" data-target="<?= $jumlahKategori ?>">0</div><p>Kategori Belanja</p></div>
            <div class="col-6 col-lg-3"><div class="angka" data-target="<?= $jumlahPaket ?>">0</div><p>Paket Masak</p></div>
            <div class="col-6 col-lg-3"><div class="angka" data-target="<?= $jumlahBahan ?>">0</div><p>Bahan dalam Paket</p></div>
        </div>
    </div>
</section>

<!-- MENU BELANJA (tab kategori) -->
<section class="seksi" id="menu-belanja">
    <div class="container">
        <div class="judul-seksi">
            <span class="label">Menu Belanja</span>
            <h2>Pilih <em>Bahan Segar</em> Favoritmu</h2>
        </div>

        <ul class="nav nav-pills tab-menu justify-content-center" role="tablist">
            <?php $pertama = true; foreach ($kategoriMenu as $kode => $k): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $pertama ? 'active' : '' ?>" data-bs-toggle="pill"
                            data-bs-target="#tab-<?= e($kode) ?>" type="button" role="tab">
                        <?= $k['ikon'] ?> <?= e($k['nama']) ?>
                    </button>
                </li>
            <?php $pertama = false; endforeach; ?>
        </ul>

        <div class="tab-content">
            <?php $pertama = true; foreach ($kategoriMenu as $kode => $k): ?>
                <div class="tab-pane fade <?= $pertama ? 'show active' : '' ?>" id="tab-<?= e($kode) ?>" role="tabpanel">
                    <div class="row g-4 justify-content-center">
                        <?php foreach ($semua as $p) { if ($p['kategori'] === $kode) kartu_produk($p); } ?>
                    </div>
                </div>
            <?php $pertama = false; endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a class="btn btn-garis" href="produk.php">Lihat Semua Produk <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- PAKET MASAK (tab vertikal) -->
<section class="seksi seksi-krem" id="paket">
    <div class="container">
        <div class="judul-seksi">
            <span class="label">Paket Masak</span>
            <h2>Bahan Lengkap, <em>Tinggal Olah</em></h2>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-3">
                <div class="nav flex-column nav-pills tab-paket" role="tablist">
                    <?php foreach ($paket as $i => $p): ?>
                        <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" data-bs-toggle="pill"
                                data-bs-target="#paket-<?= e($p['id']) ?>" type="button" role="tab">
                            <?= e($p['nama']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="tab-content">
                    <?php foreach ($paket as $i => $p): ?>
                        <div class="tab-pane fade <?= $i === 0 ? 'show active' : '' ?>" id="paket-<?= e($p['id']) ?>" role="tabpanel">
                            <div class="kartu-paket">
                                <div class="row align-items-center gy-4">
                                    <div class="col-md-7">
                                        <h3><?= e($p['nama']) ?></h3>
                                        <p class="fst-italic"><?= e($p['deskripsi']) ?></p>
                                        <p class="mb-2 fw-semibold">Isi paket:</p>
                                        <ul class="daftar-centang">
                                            <?php foreach ($p['isi'] as $bahan): ?>
                                                <li><i class="bi bi-check-circle-fill"></i> <?= e($bahan) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <div class="d-flex align-items-center gap-3 flex-wrap mt-3">
                                            <span class="harga-besar"><?= rupiah($p['harga']) ?></span>
                                            <a class="btn btn-aksen" href="pesan.php?produk=<?= e($p['id']) ?>">Pesan Paket Ini</a>
                                        </div>
                                    </div>
                                    <div class="col-md-5 text-center">
                                        <div class="foto-bulat foto-besar"><?= gambar_produk($p) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CARA PESAN -->
<section class="seksi">
    <div class="container">
        <div class="judul-seksi">
            <span class="label">Cara Pesan</span>
            <h2>Tiga Langkah <em>Mudah</em></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="langkah"><i class="bi bi-grid-3x3-gap"></i><h3>Pilih Produk</h3><p>Lihat daftar dan harga per kg, ikat, atau paket.</p></div></div>
            <div class="col-md-4"><div class="langkah"><i class="bi bi-pencil-square"></i><h3>Isi Formulir</h3><p>Total harga dihitung otomatis dari jumlah pesanan.</p></div></div>
            <div class="col-md-4"><div class="langkah"><i class="bi bi-bag-check"></i><h3>Ambil atau Diantar</h3><p>Pesananmu tercatat, kami hubungi lewat WhatsApp.</p></div></div>
        </div>
    </div>
</section>

<!-- LOKASI -->
<section class="seksi seksi-krem" id="lokasi">
    <div class="container">
        <div class="judul-seksi">
            <span class="label">Lokasi</span>
            <h2>Mampir ke <em>Lapak Kami</em></h2>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-4"><div class="kotak-info"><i class="bi bi-geo-alt"></i><h3>Alamat</h3><p><?= e(ALAMAT) ?></p></div></div>
            <div class="col-md-4"><div class="kotak-info"><i class="bi bi-clock"></i><h3>Jam Buka</h3><p><?= e(JAM_BUKA) ?></p></div></div>
            <div class="col-md-4"><div class="kotak-info"><i class="bi bi-whatsapp"></i><h3>WhatsApp</h3><p>+<?= e(WA_NOMOR) ?></p></div></div>
        </div>
        <!-- Ganti q= dengan alamat lapak kamu -->
        <iframe class="peta w-100"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3026.5023954382805!2d110.36122987357972!3d-7.7916536922282695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a582684240511%3A0x1171c2aa3be216ac!2sSosrowijayan%20St%2C%20Sosromenduran%2C%20Gedong%20Tengen%2C%20Yogyakarta%20City%2C%20Special%20Region%20of%20Yogyakarta!5e1!3m2!1sen!2sid!4v1798099510684!5m2!1sen!2sid"
        height="360"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="strict-origin-when-cross-origin"
        title="Lokasi lapak"></iframe>
<!-- AJAKAN -->
<section class="ajakan">
    <div class="container text-center">
        <h2>Siap Belanja Hari Ini?</h2>
        <p>Pesan sekarang, bahan segar siap diambil atau diantar ke rumahmu.</p>
        <a class="btn btn-terang btn-lg" href="pesan.php">Mulai Pesan</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
