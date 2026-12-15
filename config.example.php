<?php
// ============================================================
// config.example.php  -  CONTOH konfigurasi (aman di-upload)
//
// CARA PAKAI:
//   1. Salin file ini menjadi  config.php
//   2. Isi nilainya di config.php (file config.php TIDAK di-upload ke GitHub)
//
// Nilai di bawah adalah KUNCI UJI resmi dari Cloudflare yang bersifat publik.
// Dengan kunci uji, CAPTCHA selalu dianggap lolos, jadi proyek bisa langsung
// dicoba. Untuk data penelitian, ganti dengan secret key asli milikmu.
// ============================================================

// SECRET KEY Turnstile (rahasia, hanya di server)
const TURNSTILE_SECRET_KEY = '1x0000000000000000000000000000000AA';

// Akun demo untuk login.
// Username : admin
// Password : rahasia123   (disimpan dalam bentuk hash, lihat README untuk cara menggantinya)
const USER_NAME = 'admin';
const USER_HASH = '$2y$10$sL0HtF3.IL2aZqFmN7EAYOs0RXPvlFqIGLsGWN1oahQejJgrkRwgi';
