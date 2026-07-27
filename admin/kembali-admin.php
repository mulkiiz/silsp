<?php
/**
 * Kembali ke sesi Admin LSP setelah "ganti topi" ke portal TUK/Komite.
 * Memulihkan sesi admin yang di-backup oleh masuk-tuk.php / masuk-komite.php.
 */
session_start();

if (empty($_SESSION['_hat_backup'])) {
    header('Location: index.php');
    exit;
}
$backup = unserialize(base64_decode($_SESSION['_hat_backup']));
session_unset();
if (is_array($backup)) {
    foreach ($backup as $k => $v) {
        if ($k === '_hat_backup' || $k === '_hat_from') continue;
        $_SESSION[$k] = $v;
    }
}
$_SESSION['LAST_ACTIVITY'] = time();
header('Location: media.php?module=home');
exit;
