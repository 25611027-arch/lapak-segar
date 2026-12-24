<?php
$judul   = 'Produk';
$halaman = 'produk';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/kartu.php';

$kategori = kategori_semua();
$aktif    = $_GET['kategori'] ?? 'semua';
if ($aktif !== 'semua' && !isset($kategori[$aktif])) {
    $aktif = 'semua';
}

$daftar = array_filter(
    produk_semua(),
    fn($p) => $aktif === 'semua' || $p['kategori'] === $aktif
);

banner_halaman('Produk', 'Harga per kg, ikat, atau paket. Diperbarui setiap pagi.');
?>

<section class="seksi">
    <div class="container">
        <div class="filter-pil mb-3">
            <a class="pil <?= $aktif === 'semua' ? 'aktif' : '' ?>" href="produk.php">Semua</a>
            <?php foreach ($kategori as $kode => $k): ?>
                <a class="pil <?= $aktif === $kode ? 'aktif' : '' ?>" href="produk.php?kategori=<?= e($kode) ?>">
                    <?= $k['ikon'] ?> <?= e($k['nama']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <p class="text-center text-muted mb-4"><?= count($daftar) ?> produk ditampilkan</p>

        <div class="row g-4 justify-content-center">
            <?php foreach ($daftar as $p) { kartu_produk($p); } ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
