# Catatan Deploy / Migrasi

Catatan perubahan saat pemindahan dari hosting lama (lspunsoed.id) ke lokal,
dan hal yang perlu disesuaikan saat deploy ke domain baru (silsp.jurnalsinta.id).

## Perubahan di kode (sudah di repo)

- **Redirect setelah login dibuat relatif** (14 titik di 12 file:
  `cek_login.php`, `cek_login_recaptcha.php`, `login_mfa*.php` di semua portal).
  Sebelumnya hardcoded `https://{url_domain}/admin/media.php?...` sehingga login
  di lokal malah dilempar ke domain hosting. Sekarang `media.php?module=...`
  (relatif) — jalan di basepath mana pun, tidak perlu diubah lagi saat pindah domain.
- `config/koneksi.php` **tidak di-track git**. Salin dari `config/koneksi.example.php`
  lalu isi kredensial DB server tujuan.

## Perubahan di database lokal (TIDAK ada di repo — catat manual)

1. **Tabel `menu`, kolom `link`** — diubah dari root-absolut ke relatif:
   - `/admin` → `admin/`, `/asesor` → `asesor/`, `/asesi` → `asesi/`,
     `/komite` → `komite/`, `/pengusul` → `pengusul/`
   - `/faq.php` → `faq.php`, `/daftarasesi.php` → `daftarasesi.php`,
     `/about.php` → `about.php`, `/tuk.php` → `tuk.php`, `/jadwal.php` → `jadwal.php`
   - Link relatif jalan baik di `http://localhost/silsp/` maupun di root domain,
     jadi saat migrasi **tidak perlu dikembalikan**.
   - Query yang dipakai:
     ```sql
     UPDATE menu SET link = CONCAT(SUBSTRING(link, 2), '/')
       WHERE link IN ('/admin','/asesor','/pengusul','/asesi','/komite');
     UPDATE menu SET link = SUBSTRING(link, 2) WHERE link LIKE '/%';
     ```

2. **Tabel `identitas`, kolom `url_domain`** — masih `lspunsoed.id` (belum diubah).
   Dipakai untuk membangun URL absolut di: link tanda tangan QR form IA (asesi),
   notifikasi email, dan callback BRIVA. Saat deploy ke domain baru **wajib** diubah:
   ```sql
   UPDATE identitas SET url_domain = 'silsp.jurnalsinta.id';
   ```
   (bisa juga lewat dashboard admin, menu identitas LSP). Untuk tes fitur QR/email
   di lokal, sementara isi `localhost/silsp` — kode mem-prefix `https://`, jadi
   fitur ini tetap tidak bisa diuji penuh di lokal tanpa HTTPS.

## Checklist deploy ke silsp.jurnalsinta.id

- [ ] Export DB lokal, import ke server baru
- [ ] `UPDATE identitas SET url_domain = 'silsp.jurnalsinta.id';`
- [ ] Buat `config/koneksi.php` dari `koneksi.example.php` dengan kredensial server
- [ ] Pastikan folder `file_*`, `foto_*`, `images` writable (lihat Panduan Instalasi)
- [ ] `max_input_vars > 7000` (cek `.htaccess` / php.ini)
- [ ] Atur ulang SMTP di menu Manajemen >> Pengaturan SMTP bila ganti server email
- [ ] Salin isi folder unggahan (`file_*`, `foto_*`) dari server lama — TIDAK ada di git
