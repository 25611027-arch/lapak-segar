</main>

<footer class="footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <a class="logo logo-terang" href="index.php"><?= e(NAMA_USAHA) ?><span>.</span></a>
                <p class="mt-3 mb-0"><?= e(TAGLINE) ?>.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h4>Jelajah</h4>
                <ul class="list-unstyled">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="produk.php">Produk</a></li>
                    <li><a href="index.php#paket">Paket Masak</a></li>
                    <li><a href="pesan.php">Pesan</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h4>Kategori</h4>
                <ul class="list-unstyled">
                    <?php foreach (kategori_semua() as $kode => $k): ?>
                        <li><a href="produk.php?kategori=<?= e($kode) ?>"><?= e($k['nama']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3">
                <h4>Kontak</h4>
                <ul class="list-unstyled kontak-footer">
                    <li><i class="bi bi-geo-alt-fill"></i> <?= e(ALAMAT) ?></li>
                    <li><i class="bi bi-clock-fill"></i> <?= e(JAM_BUKA) ?></li>
                    <li><i class="bi bi-envelope-fill"></i> <?= e(EMAIL) ?></li>
                </ul>
                <div class="sosial">
                    <a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/<?= e(WA_NOMOR) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
        <p class="hak-cipta">&copy; <?= date('Y') ?> <?= e(NAMA_USAHA) ?>. Dibuat untuk Responsi 2 Praktikum SIM.</p>
    </div>
</footer>

<a href="#" id="scrollTop" class="scroll-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up-short"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
<?php if (!empty($skrip_tambahan)): ?>
    <script src="<?= e($skrip_tambahan) ?>"></script>
<?php endif; ?>
</body>
</html>
