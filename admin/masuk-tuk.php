<?php
/**
 * Bridge "ganti topi": Admin LSP masuk ke portal TUK tanpa login ulang.
 * LSP P1 in-house — TUK = institusi sendiri. Sesi admin di-backup agar bisa
 * kembali lewat kembali-admin.php. Dokumen & tanda tangan TUK tidak berubah.
 */
session_start();
require_once "../config/koneksi.php";

// hanya admin yang sudah login
if (empty($_SESSION['namauser']) || $_SESSION['leveluser'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// pilih akun TUK: ?idj=<jadwal> -> TUK penyelenggara jadwal itu; ?id=<tuk>; atau default
$idtuk = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$idj   = isset($_GET['idj']) ? (int) $_GET['idj'] : 0;
$tujuan = 'module=home';
if ($idj > 0) {
    // TUK tempat asesmen jadwal ini -> setelah masuk langsung ke form ceklis
    $jr = $conn->query("SELECT `tempat_asesmen` FROM `jadwal_asesmen` WHERE `id`='$idj'")->fetch_assoc();
    if ($jr && (int)$jr['tempat_asesmen'] > 0) {
        $idtuk = (int) $jr['tempat_asesmen'];
        $tujuan = 'module=inputceklist&idj=' . $idj;
    }
}
if ($idtuk > 0) {
    $q = "SELECT * FROM `tuk` WHERE `id`='$idtuk' AND `aktif`='Y'";
} else {
    $q = "SELECT * FROM `tuk` WHERE `username` IS NOT NULL AND `username`<>'' AND `aktif`='Y' ORDER BY `id` ASC LIMIT 1";
}
$r = $conn->query($q)->fetch_assoc();
if (!$r) {
    die("Akun TUK aktif tidak ditemukan (pastikan jadwal punya Tempat Asesmen/TUK, dan TUK aktif). <a href='media.php?module=setupjadwal'>Kembali ke Dashboard</a>");
}

// backup sesi admin, lalu set sesi TUK (samakan dengan tuk/cek_login.php)
$backup = base64_encode(serialize($_SESSION));
session_unset();
$_SESSION['_hat_backup'] = $backup;
$_SESSION['_hat_from']   = 'admin';
$_SESSION['id']          = $r['id'];
$_SESSION['tuk']         = $r['nama'];
$_SESSION['namauser']    = $r['username'];
$_SESSION['namalengkap'] = $r['penanggungjawab'];
$_SESSION['passuser']    = $r['password'];
$_SESSION['sessid']      = $r['password'];
$_SESSION['leveluser']   = $r['level'];
$_SESSION['telepon']     = $r['telepon'];
$_SESSION['LAST_ACTIVITY'] = time();

header('Location: ../tuk/media.php?' . $tujuan);
exit;
