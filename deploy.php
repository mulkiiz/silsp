<?php
/**
 * deploy.php — menyalin isi folder repo git ke document root production.
 * Pengganti tombol "Deploy HEAD Commit" cPanel yang macet di hosting ini.
 *
 * Alur pemakaian:
 *   1. Push perubahan dari laptop ke GitHub.
 *   2. cPanel >> Git Version Control >> Manage >> "Update from Remote".
 *   3. Buka di browser:
 *      https://silsp.jurnalsinta.id/deploy.php?key=<TOKEN>
 *      Bila output berakhir "TIMEOUT AMAN", buka ulang URL yang sama
 *      sampai muncul "SELESAI" (lanjut dari yang belum tersalin).
 *
 * Hanya menyalin file yang baru/berubah (perbandingan ukuran + mtime).
 * TIDAK PERNAH menghapus apa pun di production; config/koneksi.php dan
 * seluruh isi folder unggahan tidak akan tertimpa/terhapus.
 */

// Token dibaca dari file terpisah yang TIDAK ikut git/deploy:
// config/deploy_token.php, isinya:
//   <?php return 'token-acak-anda';
$tokenFile = __DIR__ . '/config/deploy_token.php';
if (!is_file($tokenFile)) {
    http_response_code(500);
    exit("config/deploy_token.php belum ada. Buat lewat File Manager.\n");
}
$TOKEN = (string) require $tokenFile;

// Lokasi clone git. Default: <home>/repo/silsp (docroot dianggap
// <home>/public_html/silsp.jurnalsinta.id). Ubah bila berbeda.
$REPO_DIR = dirname(__DIR__, 2) . '/repo/silsp';

// Berhenti rapi sebelum kena batas eksekusi server, sisanya dilanjutkan
// pada pemanggilan berikutnya.
$BATAS_DETIK = 90;

// Tidak ikut disalin ke production.
$EXCLUDE = array(
    '.git',
    '.cpanel',
    '.cpanel.yml',
    '.gitignore',
    'CLAUDE.md',
    'CATATAN-DEPLOY.md',
    'README.md',
    'migrasi-db.sql',
    'error_log',
    'config/koneksi.php',      // kredensial production, jangan pernah ditimpa
    'config/deploy_token.php',  // token webhook, tidak ada di repo
);

header('Content-Type: text/plain; charset=utf-8');

if (!isset($_GET['key']) || !hash_equals($TOKEN, (string) $_GET['key'])) {
    http_response_code(403);
    exit("Akses ditolak.\n");
}

if (!is_dir($REPO_DIR)) {
    http_response_code(500);
    exit("Folder repo tidak ditemukan: $REPO_DIR\nSesuaikan \$REPO_DIR di deploy.php.\n");
}

@set_time_limit(0);
$mulai   = time();
$tujuan  = __DIR__;
$tersalin = 0;
$dilewati = 0;
$gagal    = 0;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($REPO_DIR, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $item) {
    $rel = str_replace('\\', '/', substr($item->getPathname(), strlen($REPO_DIR) + 1));

    foreach ($EXCLUDE as $ex) {
        if ($rel === $ex || strpos($rel, $ex . '/') === 0) {
            continue 2;
        }
    }

    $dst = $tujuan . '/' . $rel;

    if ($item->isDir()) {
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        continue;
    }

    // Lewati file yang sudah identik agar pemanggilan ulang cepat.
    if (is_file($dst) && filesize($dst) === $item->getSize() && filemtime($dst) >= $item->getMTime()) {
        $dilewati++;
        continue;
    }

    if (!is_dir(dirname($dst))) {
        mkdir(dirname($dst), 0755, true);
    }

    if (copy($item->getPathname(), $dst)) {
        touch($dst, $item->getMTime());
        $tersalin++;
    } else {
        $gagal++;
        echo "GAGAL menyalin: $rel\n";
    }

    if (time() - $mulai > $BATAS_DETIK) {
        echo "TIMEOUT AMAN: $tersalin tersalin, $dilewati dilewati, $gagal gagal.\n";
        echo "Buka ulang URL ini untuk melanjutkan sisanya.\n";
        exit;
    }
}

// Deploy pertama: buat koneksi.php dari templat bila belum ada.
$koneksi = $tujuan . '/config/koneksi.php';
$templat = $tujuan . '/config/koneksi.example.php';
if (!is_file($koneksi) && is_file($templat)) {
    copy($templat, $koneksi);
    echo "config/koneksi.php dibuat dari templat — SEGERA isi kredensial DB production!\n";
}

echo "SELESAI: $tersalin file tersalin, $dilewati dilewati (sudah sama), $gagal gagal.\n";
