<?php
// ============================================================
// login.php - menerima kiriman form login dari script.js
// Urutan: isian kosong? -> CAPTCHA ada? -> CAPTCHA valid di Cloudflare?
//         -> baru cek username & password -> arahkan ke beranda
// ============================================================
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');          // supaya error PHP tidak merusak JSON
function balas(bool $ok, string $pesan, array $tambahan = []): void
{
    echo json_encode(array_merge(['success' => $ok, 'message' => $pesan], $tambahan));
    exit;
}

// config.php tidak ikut di-upload ke GitHub, jadi beri pesan yang jelas bila belum dibuat
if (!file_exists(__DIR__ . '/config.php')) {
    balas(false, 'File config.php belum dibuat. Salin config.example.php menjadi config.php.');
}
require __DIR__ . '/config.php';

// Catat setiap percobaan ke CSV (bahan data penelitian)
function catat(string $status, $waktu, string $username): void
{
    $dir  = __DIR__ . '/data';
    $file = $dir . '/log_login.csv';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $baru = !file_exists($file);
    $f = fopen($file, 'a');
    if ($baru) {
        fputcsv($f, ['waktu_kirim', 'status', 'detik_isi', 'username'], ',', '"', '\\');
    }
    fputcsv($f, [date('Y-m-d H:i:s'), $status, $waktu, $username], ',', '"', '\\');
    fclose($f);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    balas(false, 'Metode salah.');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$token    = $_POST['cf-turnstile-response'] ?? '';
$waktu    = $_POST['waktu_isi'] ?? 0;

// 1. Isian kosong?
if ($username === '' || $password === '') {
    balas(false, 'Username dan password wajib diisi.');
}

// 2. CAPTCHA sudah dicentang?
if ($token === '') {
    catat('ditolak_tanpa_captcha', $waktu, $username);
    balas(false, 'Selesaikan verifikasi CAPTCHA terlebih dahulu.');
}

// 3. Tanya Cloudflare: token ini valid?
$url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
$konteks = stream_context_create([
    'http' => [
        'method'        => 'POST',
        'header'        => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content'       => http_build_query([
            'secret'   => TURNSTILE_SECRET_KEY,
            'response' => $token,
        ]),
        'timeout'       => 10,
        'ignore_errors' => true,
    ],
    'ssl' => [
        'verify_peer'      => true,
        'verify_peer_name' => true,
    ],
]);
$jawaban = @file_get_contents($url, false, $konteks);

if ($jawaban === false) {
    $galat = error_get_last();
    error_log('Turnstile verification request failed: ' . ($galat['message'] ?? 'Unknown network error'));
    catat('error_koneksi_cloudflare', $waktu, $username);
    balas(false, 'Server tidak dapat menghubungi Cloudflare. Periksa koneksi internet dan konfigurasi HTTPS PHP.');
}

$statusHttp = 0;
foreach ($http_response_header ?? [] as $header) {
    if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $cocok)) {
        $statusHttp = (int) $cocok[1];
    }
}
if ($statusHttp !== 200) {
    error_log('Turnstile verification returned HTTP status ' . $statusHttp);
    catat('error_koneksi_cloudflare', $waktu, $username);
    balas(false, 'Cloudflare tidak dapat memverifikasi CAPTCHA saat ini. Coba lagi nanti.');
}

$hasil = json_decode($jawaban, true);
if (!is_array($hasil)) {
    error_log('Turnstile verification returned an invalid response.');
    catat('error_koneksi_cloudflare', $waktu, $username);
    balas(false, 'Server menerima respons CAPTCHA yang tidak valid. Coba lagi nanti.');
}
if (empty($hasil['success'])) {
    catat('ditolak_captcha_gagal', $waktu, $username);
    balas(false, 'Verifikasi CAPTCHA gagal atau kedaluwarsa. Coba lagi.');
}

// 4. CAPTCHA lolos, baru periksa akun
if ($username === USER_NAME && password_verify($password, USER_HASH)) {
    catat('login_berhasil', $waktu, $username);
    session_start();
    session_regenerate_id(true);
    $_SESSION['username'] = USER_NAME;
    balas(true, 'Login berhasil.', ['redirect' => 'index.html']);
}

catat('login_gagal_password', $waktu, $username);
balas(false, 'Username atau password salah.');
