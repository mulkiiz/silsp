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

## Deploy via cPanel Git Version Control

File `.cpanel.yml` di root repo mengatur deployment otomatis:

Repo GitHub ini **private**, jadi clone HTTPS dari cPanel gagal dengan error
`could not read Username for 'https://github.com'`. Wajib pakai **SSH + deploy key**:

1. **Buat SSH key di cPanel** (menu Terminal, atau SSH):
   ```bash
   ssh-keygen -t ed25519 -f ~/.ssh/silsp_deploy -N ""
   printf 'Host github.com\n  IdentityFile ~/.ssh/silsp_deploy\n  IdentitiesOnly yes\n' >> ~/.ssh/config
   ssh-keyscan github.com >> ~/.ssh/known_hosts
   chmod 600 ~/.ssh/config ~/.ssh/silsp_deploy
   cat ~/.ssh/silsp_deploy.pub
   ```
2. **Daftarkan public key** (output `cat` terakhir) di GitHub:
   repo silsp >> Settings >> **Deploy keys** >> Add deploy key — centang
   read-only saja (jangan beri write access).
   Tes dari terminal cPanel: `ssh -T git@github.com` (harus muncul
   "Hi mulkiiz/silsp! You've successfully authenticated").
3. cPanel >> **Git™ Version Control** >> Create — Clone URL:
   `ssh://git@github.com/mulkiiz/silsp.git`
   Clone ke folder repo terpisah, contoh `/home/<user>/repositories/silsp` —
   **bukan** langsung ke document root.

   (Alternatif tanpa SSH: pakai GitHub fine-grained personal access token
   di URL `https://<token>@github.com/mulkiiz/silsp.git` — kurang disarankan
   karena token tersimpan plaintext di server.)
2. **Sesuaikan `DEPLOYPATH`** di `.cpanel.yml` dengan document root
   `silsp.jurnalsinta.id` (cek di cPanel >> Domains). Sekarang terisi
   `/home/jurz2196/silsp.jurnalsinta.id` — ubah bila beda.
3. Cara narik update: buka repo di Git Version Control >> **Manage** >>
   **Pull or Deploy** >> "Update from Remote" lalu "Deploy HEAD Commit".
4. rsync di `.cpanel.yml` sengaja tanpa `--delete`, jadi `config/koneksi.php`
   dan isi folder unggahan di server tidak akan tersentuh. Deploy pertama
   otomatis membuat `koneksi.php` dari templat — langsung isi kredensial DB server.

Catatan `.htaccess`: file ini sempat hilang saat copy dari hosting lama (file
tersembunyi). Sudah dibuat ulang berisi `max_input_vars 10000` (dibungkus
`<IfModule>` untuk mod_php/lsapi). Bila server memakai PHP-FPM, direktif itu
diabaikan — set lewat MultiPHP INI Editor: `max_input_vars = 10000`.

## Checklist deploy ke silsp.jurnalsinta.id

- [ ] Export DB lokal, import ke server baru
- [ ] Jalankan **`migrasi-db.sql`** (root repo) di DB server — mengganti semua
      referensi domain lama (identitas, lsp, persetujuan_dokumen) dan membuat
      link menu relatif; idempotent, aman dijalankan ulang
- [ ] Buat `config/koneksi.php` dari `koneksi.example.php` dengan kredensial server
- [ ] Pastikan folder `file_*`, `foto_*`, `images` writable (lihat Panduan Instalasi)
- [ ] `max_input_vars > 7000` (cek `.htaccess` / php.ini)
- [ ] Atur ulang SMTP di menu Manajemen >> Pengaturan SMTP bila ganti server email
- [ ] Salin isi folder unggahan (`file_*`, `foto_*`) dari server lama — TIDAK ada di git
