// ============================================================
// script.js - dipakai oleh login.html
// 1) tombol lihat/sembunyikan password
// 2) mengukur waktu pengisian
// 3) mengirim username, password, dan token CAPTCHA ke login.php
// ============================================================

const form       = document.getElementById('formulir');
const status     = document.getElementById('status');
const tombol     = document.getElementById('tombol');
const inputPass  = document.getElementById('password');
const togglePass = document.getElementById('togglePass');

// ---------- 1. lihat / sembunyikan password ----------
togglePass.addEventListener('click', () => {
  const sedangTersembunyi = inputPass.type === 'password';
  inputPass.type = sedangTersembunyi ? 'text' : 'password';
  togglePass.setAttribute(
    'aria-label',
    sedangTersembunyi ? 'Sembunyikan password' : 'Tampilkan password'
  );
});

// ---------- 2. hitung waktu sejak form pertama disentuh ----------
let mulai = null;
form.addEventListener('focusin', () => {
  if (mulai === null) mulai = performance.now();
});

// ---------- 3. kirim ke server ----------
form.addEventListener('submit', async (e) => {
  e.preventDefault();                 // cegah halaman refresh
  status.textContent = '';
  status.className = '';

  // FormData otomatis mengambil username, password, dan
  // "cf-turnstile-response" (token yang ditambahkan widget Cloudflare)
  const data  = new FormData(form);
  const detik = mulai === null ? 0 : (performance.now() - mulai) / 1000;
  data.append('waktu_isi', detik.toFixed(1));

  tombol.disabled = true;

  try {
    const res   = await fetch('login.php', { method: 'POST', body: data });
    let hasil;
    try {
      hasil = await res.json();
    } catch (err) {
      throw new Error(`Respons server tidak valid (HTTP ${res.status}). Periksa error PHP di log Apache.`);
    }

    if (!res.ok) {
      throw new Error(hasil.message || `Server login bermasalah (HTTP ${res.status}).`);
    }

    if (hasil.success) {
      status.textContent = hasil.message;
      status.className = 'sukses';
      window.location.href = hasil.redirect;   // kembali ke beranda (index.html)
      return;
    }

    status.textContent = hasil.message;
    status.className = 'error';
  } catch (err) {
    status.textContent = err instanceof TypeError
      ? 'Tidak dapat terhubung ke server. Buka lewat http://localhost dan pastikan Apache berjalan.'
      : err.message;
    status.className = 'error';
  }

  // Sampai sini berarti login gagal: siapkan percobaan ulang
  tombol.disabled = false;
  inputPass.value = '';
  if (window.turnstile) turnstile.reset();     // token hanya berlaku sekali
});
