-- ============================================================
-- Migrasi database SILSP: lspunsoed.id -> silsp.jurnalsinta.id
-- Jalankan SEKALI di database server tujuan setelah import.
-- Aman dijalankan ulang (idempotent).
--
-- Cara pakai (phpMyAdmin: tab SQL, atau CLI):
--   mysql -u <user> -p <nama_database> < migrasi-db.sql
-- ============================================================

-- Domain baru. Ubah di sini bila domain berbeda.
SET @domain_lama = 'lspunsoed.id';
SET @domain_baru = 'silsp.jurnalsinta.id';

-- 1. Domain utama aplikasi.
--    Dipakai membangun URL absolut: link tanda tangan QR form IA,
--    notifikasi email, dan callback BRIVA.
UPDATE identitas SET url_domain = @domain_baru
WHERE url_domain = @domain_lama OR url_domain LIKE 'localhost%';

-- 2. Website di profil LSP (tampil di frontend/kop).
UPDATE lsp
SET website = REPLACE(website, @domain_lama, @domain_baru)
WHERE website LIKE CONCAT('%', @domain_lama, '%');

-- 3. Link dokumen persetujuan (form MAPA dsb) yang masih harus bisa dibuka.
UPDATE persetujuan_dokumen
SET url_dokumen = REPLACE(url_dokumen, @domain_lama, @domain_baru)
WHERE url_dokumen LIKE CONCAT('%', @domain_lama, '%');

-- 4. Link menu frontend dibuat relatif (jalan di basepath mana pun:
--    lokal /silsp/ maupun root domain). Idempotent: hanya menyentuh
--    baris yang masih berawalan '/'.
UPDATE menu SET link = CONCAT(SUBSTRING(link, 2), '/')
WHERE link IN ('/admin', '/asesor', '/pengusul', '/asesi', '/komite');
UPDATE menu SET link = SUBSTRING(link, 2)
WHERE link LIKE '/%';

-- Catatan:
-- * Tabel `outbox` (arsip email terkirim) juga memuat domain lama di
--   isi pesannya — data historis, sengaja TIDAK diubah.
-- * Pengaturan SMTP ada di menu admin (Manajemen >> Pengaturan SMTP),
--   sesuaikan manual bila ganti server email.

-- Verifikasi hasil:
SELECT 'identitas' AS tabel, url_domain AS nilai FROM identitas
UNION ALL
SELECT 'lsp', website FROM lsp
UNION ALL
SELECT 'menu', GROUP_CONCAT(link SEPARATOR ' | ') FROM menu;
