<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

$judul   = $judul   ?? NAMA_USAHA;
$halaman = $halaman ?? 'beranda';

/** Banner judul untuk halaman dalam (Produk, Pesan). */
function banner_halaman(string $judul, string $sub): void
{
    ?>
    <section class="banner-halaman">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-2">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($judul) ?></li>
                </ol>
            </nav>
            <h1><?= e($judul) ?></h1>
            <p><?= e($sub) ?></p>
        </div>
    </section>
    <?php
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(TAGLINE) ?>">
    <title><?= e($judul) ?> | <?= e(NAMA_USAHA) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="halaman-<?= e($halaman) ?>">

<header class="header" id="header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="logo" href="index.php"><?= e(NAMA_USAHA) ?><span>.</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman === 'beranda' ? 'active' : '' ?>" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#menu-belanja">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#paket">Paket Masak</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $halaman === 'produk' ? 'active' : '' ?>" href="produk.php"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">Produk</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="produk.php">Semua Produk</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach (kategori_semua() as $kode => $k): ?>
                                <li><a class="dropdown-item" href="produk.php?kategori=<?= e($kode) ?>"><?= $k['ikon'] ?> <?= e($k['nama']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#lokasi">Lokasi</a>
                    </li>
                </ul>
                <a class="btn btn-aksen" href="pesan.php"><i class="bi bi-basket3"></i> Pesan Sekarang</a>
            </div>
        </div>
    </nav>
</header>

<main>
