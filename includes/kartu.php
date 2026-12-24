<?php
/**
 * Kartu produk bergaya "item menu": foto bulat di atas, nama, harga, tombol pesan.
 * Dipakai di tab menu Beranda dan halaman Produk.
 */
function kartu_produk(array $p): void
{
    $kat = kategori_semua()[$p['kategori']];
    ?>
    <div class="col-6 col-md-4 col-lg-3">
        <article class="item-menu h-100">
            <div class="foto-bulat"><?= gambar_produk($p) ?></div>
            <span class="label-kategori"><?= $kat['ikon'] ?> <?= e($kat['nama']) ?></span>
            <h3><?= e($p['nama']) ?></h3>
            <p class="deskripsi"><?= e($p['deskripsi']) ?></p>
            <?php if (!empty($p['isi'])): ?>
                <ul class="isi-paket">
                    <?php foreach ($p['isi'] as $bahan): ?>
                        <li><?= e($bahan) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="harga"><?= rupiah($p['harga']) ?><small>/<?= e($p['satuan']) ?></small></div>
            <a class="btn btn-garis btn-sm" href="pesan.php?produk=<?= e($p['id']) ?>">Pesan</a>
        </article>
    </div>
    <?php
}
