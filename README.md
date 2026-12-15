# Implementasi CAPTCHA pada Formulir Website Berbasis HTML, CSS, JavaScript, dan PHP serta Evaluasi Usability-nya

> **Travel Go** adalah purwarupa website wisata yang digunakan sebagai media penerapan Cloudflare Turnstile pada formulir login dan evaluasi usability-nya. Proyek ini dibuat untuk mendukung tugas dan penulisan jurnal akademik.

**Ruang lingkup:** implementasi CAPTCHA · validasi sisi server · pencatatan hasil uji · evaluasi usability  
**Stack:** HTML · CSS · JavaScript · PHP · Cloudflare Turnstile

## Navigasi

- [Tentang proyek](#tentang-proyek)
- [Tujuan dan ruang lingkup](#tujuan-dan-ruang-lingkup)
- [Alur aplikasi](#alur-aplikasi)
- [Menjalankan proyek](#menjalankan-proyek)
- [Rancangan evaluasi usability](#rancangan-evaluasi-usability)
- [Data yang dicatat](#data-yang-dicatat)
- [Pengujian fungsional](#pengujian-fungsional)
- [Batasan penelitian](#batasan-penelitian)
- [Kredit](#kredit)

## Tentang proyek

Travel Go memiliki beranda publik bertema wisata Tokyo dan halaman login yang dilengkapi widget Cloudflare Turnstile. Setelah CAPTCHA diverifikasi oleh server dan akun demo cocok, pengguna diarahkan kembali ke beranda. Beranda menampilkan sapaan untuk pengguna yang masuk dan menyediakan tombol keluar; status tersebut disimpan dengan sesi PHP.

Proyek ini berfokus pada penerapan dan pengamatan pengalaman pengguna. Login merupakan bagian dari demonstrasi alur, bukan sistem autentikasi untuk melindungi layanan produksi. Aplikasi tidak menggunakan database; hasil percobaan disimpan dalam CSV.

## Tujuan dan ruang lingkup

1. Mengintegrasikan widget CAPTCHA pada formulir login berbasis HTML.
2. Memvalidasi token CAPTCHA di sisi server menggunakan PHP sebelum memeriksa akun.
3. Mengamati hasil dan durasi percobaan login.
4. Menilai persepsi usability menggunakan kuesioner System Usability Scale (SUS).

**Yang termasuk dalam proyek**

- Beranda publik dan halaman login responsif.
- Verifikasi token Turnstile melalui endpoint server Cloudflare.
- Akun demo tunggal dengan password yang diverifikasi sebagai hash.
- Pencatatan hasil uji lokal untuk mendukung analisis.

## Alur aplikasi

<details>
<summary><strong>Lihat diagram alur login</strong></summary>

```mermaid
flowchart TD
    A["Pengguna membuka halaman login"] --> B["Mengisi username dan password"]
    B --> C["Menyelesaikan widget Turnstile"]
    C --> D["Browser mengirim formulir ke PHP"]
    D --> E{"Isian dan token tersedia?"}
    E -- "Tidak" --> F["Login ditolak dan pesan ditampilkan"]
    E -- "Ya" --> G["Server meminta verifikasi token ke Cloudflare"]
    G --> H{"Token dinyatakan valid?"}
    H -- "Tidak" --> I["Login ditolak; widget dapat dicoba ulang"]
    H -- "Ya" --> J{"Akun demo cocok?"}
    J -- "Tidak" --> K["Login ditolak"]
    J -- "Ya" --> L["Buat sesi login"]
    F --> M["Hasil percobaan dicatat ke CSV"]
    I --> M
    K --> M
    L --> M
    L --> N["Browser diarahkan ke beranda"]
    N --> O["Beranda menampilkan sapaan dan tombol keluar"]
    O --> P["Pengguna keluar; sesi dihapus"]
```

</details>

Browser mengirimkan token hasil widget; PHP meminta layanan Cloudflare memvalidasi token itu sebelum memeriksa username dan password. Setelah berhasil, PHP membuat sesi untuk menampilkan status login di beranda. Beranda tetap dapat dibuka tanpa login; sesi ini hanya mengubah tampilan dan tidak membatasi akses ke halaman.

### Komponen utama

| Komponen | Peran |
|---|---|
| [`index.html`](./index.html) | Beranda publik Travel Go |
| [`login.html`](./login.html) | Form login dan widget Turnstile |
| [`script/script.js`](./script/script.js) | Interaksi formulir, pengukuran durasi, dan pengiriman data |
| [`login.php`](./login.php) | Verifikasi CAPTCHA, pengecekan akun, respons JSON, dan pencatatan |
| [`session-status.php`](./session-status.php) | Memberi status sesi untuk beranda |
| [`logout.php`](./logout.php) | Menghapus sesi ketika pengguna keluar |
| [`script/home.js`](./script/home.js) | Menampilkan sapaan dan mengelola tombol keluar |
| `config.example.php` | Contoh konfigurasi lokal |
| [`style/style.css`](./style/style.css) | Gaya halaman login dan beranda |
| `data/log_login.csv` | Hasil percobaan lokal yang dibuat saat aplikasi digunakan |

### Teknologi

| Lapisan | Teknologi |
|---|---|
| Antarmuka | HTML5 dan CSS3 |
| Interaksi browser | JavaScript, Fetch API, dan FormData |
| Server | PHP 8 |
| CAPTCHA | Cloudflare Turnstile |
| Penyimpanan hasil uji | CSV |
| Pengembangan lokal | XAMPP (Apache dan PHP) |

## Menjalankan proyek

### Kebutuhan

- XAMPP dengan Apache dan PHP 8 atau lebih baru.
- Browser modern dan koneksi internet untuk memuat widget Turnstile.
- PHP dengan dukungan HTTPS/OpenSSL dan `allow_url_fopen` aktif.
- MySQL tidak diperlukan.

### Langkah menjalankan

1. Letakkan folder proyek langsung di dalam direktori `htdocs` XAMPP, misalnya:
   `C:\xampp\htdocs\Project-BP2-turnstile\`
2. Buat konfigurasi lokal dengan menyalin `config.example.php` menjadi `config.php`.
3. Jalankan Apache dari XAMPP Control Panel.
4. Buka `http://localhost/Project-BP2-turnstile/` di browser.
5. Pilih **Login** untuk mencoba formulir. Akun demo dan pengaturannya mengikuti konfigurasi lokal.

Gunakan alamat `http://localhost/...` agar PHP diproses oleh Apache. Membuka berkas HTML langsung (`file://`) atau melalui server statis tidak menjalankan endpoint PHP.

## Rancangan evaluasi usability

Evaluasi usability dapat dilakukan setelah peserta menyelesaikan tugas login pada lingkungan yang sama. Kumpulkan persetujuan peserta, gunakan instruksi dan perangkat yang konsisten, lalu minta peserta mengisi SUS setelah mencoba aplikasi. Jangan mencampurkan percobaan pengembang dengan data peserta.

### Data yang dapat diamati

- Keberhasilan login dan jumlah percobaan.
- Durasi pengisian formulir yang dicatat aplikasi.
- Hambatan saat widget CAPTCHA dimuat atau diselesaikan.
- Persepsi kemudahan penggunaan dari kuesioner SUS.

<details>
<summary><strong>Lihat cara menghitung skor SUS</strong></summary>

SUS terdiri dari 10 pernyataan dengan skala jawaban 1–5. Hitung kontribusi setiap jawaban seperti berikut:

- Nomor ganjil: jawaban dikurangi 1.
- Nomor genap: 5 dikurangi jawaban.
- Jumlahkan seluruh kontribusi, lalu kalikan 2,5 untuk memperoleh skor 0–100.

Skor sekitar 68 sering dipakai sebagai titik pembanding umum, bukan sebagai hasil penelitian proyek ini atau batas mutlak keberhasilan. Laporkan jumlah responden, prosedur, dan hasil aktual secara terpisah dalam jurnal.

</details>

## Data yang dicatat

Saat percobaan login mencapai kondisi yang dicatat oleh server, aplikasi menambahkan baris ke `data/log_login.csv`. Berkas ini dibuat otomatis dan tidak memerlukan database.

| Kolom | Keterangan |
|---|---|
| `waktu_kirim` | Waktu permintaan diterima server |
| `status` | Hasil pemeriksaan login atau CAPTCHA |
| `detik_isi` | Durasi sejak formulir pertama kali mendapat fokus hingga dikirim |
| `username` | Nilai username yang dikirim pada percobaan |

Status yang dapat muncul meliputi `login_berhasil`, `login_gagal_password`, `ditolak_tanpa_captcha`, `ditolak_captcha_gagal`, dan `error_koneksi_cloudflare`. Isian kosong dapat dihentikan oleh validasi browser sebelum permintaan dikirim.

> **Catatan pengumpulan data:** kolom username ikut dicatat. Untuk pengujian dengan peserta, gunakan identitas penelitian/pseudonim dan ikuti prosedur persetujuan serta penyimpanan data yang ditetapkan kelompok atau kampus.

## Pengujian fungsional

| Skenario | Hasil yang diharapkan |
|---|---|
| Username dan password benar serta CAPTCHA valid | Berhasil dan diarahkan ke beranda |
| CAPTCHA belum diselesaikan | Permintaan ditolak dengan pesan yang sesuai |
| Username atau password salah setelah CAPTCHA valid | Login ditolak |
| Login berhasil lalu beranda dibuka | Sapaan username dan tombol keluar terlihat |
| Tombol keluar ditekan | Sesi dihapus dan tautan Login kembali terlihat |
| Token CAPTCHA tidak valid atau kedaluwarsa | Login ditolak dan widget dapat diulang |
| Server tidak dapat menghubungi layanan verifikasi | Pesan gangguan verifikasi ditampilkan |
| Klik tombol tampilkan password | Visibilitas password berubah |
| Muat halaman pada ukuran layar berbeda | Konten tetap dapat digunakan |

Gunakan mode uji Turnstile untuk memeriksa integrasi dasar. Mode tersebut tidak mewakili tantangan CAPTCHA dan kondisi keamanan untuk pengambilan data penelitian; catat mode yang digunakan dalam laporan pengujian.

## Batasan penelitian

- Aplikasi hanya menyediakan satu akun demo; tidak ada registrasi atau pengelolaan banyak akun.
- Tidak ada database; sesi hanya digunakan untuk menampilkan status login dan tidak melindungi beranda.
- Pencatatan CSV ditujukan untuk pengujian lokal berskala kecil.
- Proyek tidak menerapkan pembatasan percobaan login (rate limiting).
- CAPTCHA membantu mengurangi penyalahgunaan otomatis, tetapi bukan perlindungan mutlak.
- Hasil usability bergantung pada karakteristik peserta, perangkat, jaringan, dan prosedur pengujian. Jangan menyimpulkan hasil empiris sebelum data benar-benar dikumpulkan dan dianalisis.

## Pemecahan masalah

<details>
<summary><strong>Login menampilkan pesan koneksi atau respons server tidak valid</strong></summary>

- Pastikan halaman dibuka melalui `http://localhost/Project-BP2-turnstile/`.
- Pastikan Apache aktif di XAMPP.
- Periksa log error Apache/PHP jika server mengembalikan HTTP 500.
- Pastikan konfigurasi lokal tersedia dan PHP dapat membuat file di direktori `data`.

</details>

<details>
<summary><strong>Widget tidak muncul atau verifikasi gagal</strong></summary>

- Periksa koneksi internet dan Console/Network pada Developer Tools browser.
- Pastikan konfigurasi widget sesuai dengan hostname yang digunakan.
- Periksa respons `login.php` dan log error PHP bila verifikasi tetap gagal.

</details>

Jika beranda dapat dibuka tetapi pengiriman login gagal, buka Developer Tools (**F12 → Network**), kirim formulir, lalu periksa respons permintaan `login.php`.

## Kredit

- **Mata kuliah:** Bahasa Pemrograman Web
- **Kelompok:** `[isi nomor kelompok]`
- **Anggota:** `[isi nama dan NIM anggota]`
- **Dosen pengampu:** `[isi nama dosen]`

Pastikan aset gambar yang digunakan memiliki hak penggunaan yang sesuai sebelum proyek dipublikasikan. Tambahkan informasi lisensi kode apabila kelompok telah menentukan lisensi untuk proyek ini.
