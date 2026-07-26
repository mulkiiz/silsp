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

1b. **Tabel `menu` — perampingan menu atas (Juli 2026).** Menu atas disisakan
   Home, Login, Profil, Jadwal; FAQ/Pendaftaran/TUK disembunyikan dengan
   `menu_induk='0'` (tidak dihapus, bisa dikembalikan ke `'NULL'`).
   Revisi berikutnya: baris id 10 (bekas "Pendaftaran Baru") di-repurpose jadi
   menu Skema, TUK ditampilkan lagi. Menu final: Home, Skema, Profil, TUK,
   Jadwal + Login (dropdown, dirender paling kanan oleh index.php).
   Jalankan juga di DB production:
   ```sql
   UPDATE menu SET nama_menu='Home' WHERE id=1;
   UPDATE menu SET nama_menu='Profil' WHERE id=12;
   UPDATE menu SET menu_induk='0' WHERE id=9;
   UPDATE menu SET nama_menu='Skema', link='skema.php', menu_induk='NULL' WHERE id=10;
   UPDATE menu SET menu_induk='NULL' WHERE id=15;
   ```

1c. **Set dokumen MUK 13 skema (Juli 2026).** 11 skema baru + konten uji
   dimasukkan ke DB lokal (skema 3-13); skema 1 (Ilmuan Data) & 2 (Staf SDM)
   sudah ada, hanya ditambah konten IA. Tabel terisi: `skema_kkni`,
   `unit_kompetensi`, `skema_kelompokpekerjaan`, `kelompok_pekerjaan`,
   `skema_persyaratan`, `skema_persyaratantuk`, dan konten uji
   `skema_dit` (FR.IA.04A), `skema_ditpertanyaan` (FR.IA.04B),
   `skema_pertanyaanlisan` (FR.IA.07). Untuk production: jalankan
   **`muk-13-skema.sql`** (idempotent, hapus+insert) di phpMyAdmin —
   file ada di folder Desktop `muk-production` (tidak di repo karena
   data konten, bukan kode).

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

Repo GitHub ini **private**, jadi clone HTTPS biasa dari cPanel gagal dengan
error `could not read Username for 'https://github.com'`. cPanel hosting ini
**tidak punya Terminal**, jadi semua langkah di bawah murni lewat UI.

### Opsi A — Personal Access Token (paling mudah, disarankan)

1. Di GitHub (akun mulkiiz): foto profil >> **Settings** >> **Developer
   settings** >> **Personal access tokens** >> **Fine-grained tokens** >>
   Generate new token.
   - Repository access: **Only select repositories** → pilih `mulkiiz/silsp`
   - Permissions >> Repository permissions >> **Contents: Read-only**
   - Expiration: pilih yang panjang (mis. 1 tahun) — catat tanggalnya
2. Salin token (`github_pat_...`), lalu di cPanel >> **Git™ Version Control**
   >> Create, isi Clone URL — token langsung di posisi username, **tanpa**
   `mulkiiz:` di depannya (cPanel menolak URL berformat `user:password@`
   dengan error "The clone URL cannot include a password"):
   ```
   https://github_pat_XXXXXXXX@github.com/mulkiiz/silsp.git
   ```
3. Kalau token kedaluwarsa: buat token baru, lalu perbarui URL remote dengan
   mengedit file `<folder-repo>/.git/config` lewat **File Manager**
   (baris `url = ...`), atau hapus repo di Git Version Control dan clone ulang.

   Catatan risiko: token tersimpan plaintext di `.git/config` server — karena
   scope-nya read-only dan hanya repo silsp, dampaknya terbatas.

### Opsi B — Deploy key SSH (tanpa token, bila menu SSH Access tersedia)

1. cPanel >> **SSH Access** >> **Manage SSH Keys** >> Generate a New Key —
   biarkan nama default `id_rsa` (git otomatis memakainya), password kosong.
2. Masih di Manage SSH Keys: **View/Download** public key (`id_rsa.pub`),
   salin isinya → GitHub repo silsp >> Settings >> **Deploy keys** >>
   Add deploy key (read-only, tanpa write access).
3. Buat file `known_hosts` lewat **File Manager** (aktifkan "Show Hidden
   Files") di folder `.ssh` — isi dengan host key resmi GitHub
   (dari https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/githubs-ssh-key-fingerprints):
   ```
   github.com ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIOMqqnkVzrm0SdG6UOoqKLsabgH5C9okWi0dh2l9GKJl
   ```
4. cPanel >> Git™ Version Control >> Create — Clone URL:
   `ssh://git@github.com/mulkiiz/silsp.git`

### Setelah ter-clone (kedua opsi sama)

Clone ke folder repo terpisah, contoh `/home/<user>/repositories/silsp` —
**bukan** langsung ke document root.
2. `DEPLOYPATH` di `.cpanel.yml` = `$HOME/public_html/silsp.jurnalsinta.id`.
   Ubah bila document root berbeda (cek cPanel >> Domains).
3. Cara narik update: buka repo di Git Version Control >> **Manage** >>
   **Pull or Deploy** >> "Update from Remote" lalu klik **"Deploy HEAD Commit"**
   — deploy TIDAK jalan otomatis setelah clone/pull, harus diklik.
4. rsync di `.cpanel.yml` sengaja tanpa `--delete`, jadi `config/koneksi.php`
   dan isi folder unggahan di server tidak akan tersentuh. Deploy pertama
   otomatis membuat `koneksi.php` dari templat — langsung isi kredensial DB server.

Catatan `.htaccess`: file ini sempat hilang saat copy dari hosting lama (file
tersembunyi). Sudah dibuat ulang berisi `max_input_vars 10000` (dibungkus
`<IfModule>` untuk mod_php/lsapi). Bila server memakai PHP-FPM, direktif itu
diabaikan — set lewat MultiPHP INI Editor: `max_input_vars = 10000`.

## Deploy alternatif: deploy.php (dipakai karena tombol Deploy cPanel macet)

Tombol "Deploy HEAD Commit" di hosting ini tidak pernah mengeksekusi task
(tidak pernah muncul `.cpanel/logs`, tombol sering terkunci "in progress").
Sebagai gantinya ada `deploy.php` di root repo — menyalin `repo/silsp` ke
docroot, sama seperti pola `webhook_deploy.php` di project simonju.

Alur update production:
1. Push dari laptop ke GitHub.
2. cPanel >> Git Version Control >> Manage >> **Update from Remote**.
3. Buka `https://silsp.jurnalsinta.id/deploy.php?key=<TOKEN>` di browser.
   Token dibaca dari `config/deploy_token.php` (TIDAK ada di repo — dibuat
   manual, lihat bootstrap di bawah). Bila output "TIMEOUT AMAN",
   buka ulang URL sampai "SELESAI" (melanjutkan, tidak mengulang).

Sifat: hanya menyalin file baru/berubah; tidak pernah menghapus;
`config/koneksi.php` dan isi folder unggahan tidak tersentuh; deploy
pertama membuat `koneksi.php` dari templat.

Bootstrap sekali di awal (karena docroot masih kosong), semua via File Manager:
1. Salin `repo/silsp/deploy.php` ke `public_html/silsp.jurnalsinta.id/`
   (klik kanan >> Copy).
2. Di `public_html/silsp.jurnalsinta.id/` buat folder `config`, lalu di
   dalamnya buat file `deploy_token.php` (+ File >> beri nama) berisi:
   ```php
   <?php return 'token-acak-panjang-anda';
   ```
   Pakai token acak yang panjang (bukan kata biasa).
3. Buka `https://silsp.jurnalsinta.id/deploy.php?key=<token yang sama>`.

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
