# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

SILSP — Sistem Informasi Lembaga Sertifikasi Profesi. A legacy procedural PHP application (no framework, no Composer, no build step, no tests) for Indonesian professional certification bodies (LSP/BNSP). UI text, comments, and identifiers are in Indonesian. Runs on XAMPP (`C:\xampp\htdocs\silsp`) with MySQL via `mysqli`.

## Running

- Serve through Apache/XAMPP; access at `http://localhost/silsp/`. No dev server, linter, or test suite exists.
- Database connection is hardcoded in [config/koneksi.php](config/koneksi.php) (`$conn` = mysqli). Import `silsp_init.sql` (not in repo) to set up the DB. Default admin login: `adminlsp`/`adminlsp` at `/admin`.
- PHP `max_input_vars` must be > 7000 (normally set via `.htaccess`).
- The `file_*` and `foto_*` directories at the root are upload targets (named after BNSP form codes: APL, AK, IA, MAPA, etc.) and must be writable.

## Architecture

Multi-portal app: one public frontend plus five role-based portals, each a self-contained directory with the same internal pattern:

- Root `*.php` files — public site (registration `daftar*.php`, schemas, certificate lookup, BRIVA payment endpoints `briva*.php`).
- `admin/` — administrator dashboard.
- `asesi/` — certification candidates.
- `asesor/` — assessors (largest portal; also generates PDFs: certificates, attendance sheets, assessment forms).
- `tuk/` — test venues (Tempat Uji Kompetensi).
- `komite/` — certification committee.
- `pengusul/` — proposers/sponsoring institutions (bulk import via Excel).

### Per-portal pattern

Each portal follows: `index.php` (login page) → `cek_login.php` (auth, sets `$_SESSION['username']`/`$_SESSION['passuser']`) → `media.php` (session-timeout guard [4h], login check, page layout, includes `content.php`) → `content.php` — a single giant `if/elseif ($_GET['module']=='...')` dispatcher containing nearly all page logic inline (admin's has ~245 branches; asesi's is ~15k lines). Navigation is `media.php?module=<name>&act=<action>`.

Admin additionally checks per-user module permissions via `user_akses()` in `admin/media.php`, backed by the `modul` / `users_modul` tables.

`*_recaptcha.php` variants of login/registration pages exist alongside non-recaptcha ones — which one is used is a deployment choice; keep both in sync when editing auth flows.

### Shared code

- `config/` — `koneksi.php` (DB), `library.php` (timezone Asia/Jakarta, date globals), `fungsi_indotgl.php` (Indonesian dates), `fungsi_rupiah.php`, `fungsi_combobox.php`, `class_paging.php`, plus many `get*.php` AJAX endpoints (cascading dropdowns: kota/kecamatan/kelurahan, schema units, etc.).
- `classes/` — PHPMailer (`class.phpmailer.php`, `class.smtp.php`). SMTP settings live in the DB (admin menu), not config files.
- Bundled libraries, not managed by any package manager: `fpdf/` (per portal), `PHPExcel/`, `phpqrcode/`, `plugins/` (CKEditor, DataTables), `ckeditor5/`, `bootstrap/`.

### Conventions and cautions

- SQL is raw string interpolation into `$conn->query()` throughout — no prepared statements. Match existing style but do not introduce new injection surfaces carelessly; escape user input.
- Old-style: `$_GET`/`$_POST` used directly, output via `echo` with inline HTML, sessions for auth state. No routing, autoloading, or namespaces.
- Dead/backup files are common (`content copy.php`, `content_20250924.php`, `error_log` files) — ignore them; edit the live `content.php`.
- BRIVA (Bank BRI virtual account) payment API integration lives in root `briva*.php` files.
- Certificate/report PDF generation is in `asesor/` (`e-sertifikat*.php`, `daftarhadir*.php`, FRIA/FRAK form files) using FPDF; Excel exports in `admin/export*.php` using PHPExcel.
