<?php
/**
 * Pengaturan utama website.
 * Ubah nilai di bawah ini sesuai usaha kamu.
 */
date_default_timezone_set('Asia/Jakarta');

const NAMA_USAHA  = 'Lapak Segar';
const TAGLINE     = 'Sayur, ikan, buah, dan bumbu segar, plus paket masak siap olah';
const ALAMAT      = 'Jl. Sosrowijayan, Yogyakarta';
const JAM_BUKA    = 'Setiap hari, 05.00 - 12.00 WIB';
const EMAIL       = 'halo@lapaksegar.id';
const WA_NOMOR    = '6281234567890';   // format internasional, tanpa + atau 0 di depan
const INSTAGRAM   = 'https://instagram.com/';

// URL Web App Google Apps Script (berakhiran /exec). Lihat README.md langkah 3.
const SCRIPT_URL  = 'https://script.google.com/macros/s/AKfycbwktwS2ZBBa1UhJIS4BpVriM0oS5JjbxgfpukUhea-G0T8O9XrEqoTx6w05oXtrQ_Fp/exec';

// Batas jumlah pesanan per transaksi
const MIN_KG   = 0.5;   // produk per kg: kelipatan 0,5
const MAX_KG   = 50;
const MAX_UNIT = 20;    // produk per ikat / per paket: bilangan bulat
