<?php
/**
 * Bridge "ganti topi": Admin LSP masuk ke portal Komite tanpa login ulang.
 * CATATAN IMPARSIALITAS (BNSP/ISO 17024): keputusan sertifikasi tetap harus
 * diambil anggota komite yang TIDAK mengases kandidat. Guard imparsialitas
 * ada di komite/keputusankomite.php (menolak bila pemutus = asesor kandidat).
 */
session_start();
require_once "../config/koneksi.php";

if (empty($_SESSION['namauser']) || $_SESSION['leveluser'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$idkom = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($idkom > 0) {
    $q = "SELECT * FROM `komite` WHERE `id`='$idkom' AND `aktif`='Y'";
} else {
    $q = "SELECT * FROM `komite` WHERE `aktif`='Y' ORDER BY `id` ASC LIMIT 1";
}
$r = $conn->query($q)->fetch_assoc();
if (!$r) {
    die("Akun Komite aktif tidak ditemukan. <a href='media.php?module=home'>Kembali</a>");
}

// backup sesi admin, set sesi komite (samakan dengan komite/cek_login.php)
$backup = base64_encode(serialize($_SESSION));
session_unset();
$_SESSION['_hat_backup'] = $backup;
$_SESSION['_hat_from']   = 'admin';
$_SESSION['namauser']    = $r['no_ktp'];
$_SESSION['namalengkap'] = $r['nama'];
$_SESSION['passuser']    = $r['password'];
$_SESSION['foto']        = $r['foto'];
$_SESSION['id']          = $r['id'];
$_SESSION['LAST_ACTIVITY'] = time();

header('Location: ../komite/media.php?module=home');
exit;
