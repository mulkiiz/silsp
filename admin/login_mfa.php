<?php
// login_mfa.php (versi MySQL)
// Demo login dengan Multi-Factor Authentication (MFA) menggunakan TOTP
// Menggunakan koneksi database dari ../config/koneksi.php

session_start();
require_once "../config/koneksi.php"; // pastikan file ini membuat variabel $conn (mysqli)
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];
$sqlgetlsp="SELECT * FROM `lsp` ORDER BY `id` LIMIT 1";
$getlsp=$conn->query($sqlgetlsp);
$lsp=$getlsp->fetch_assoc();
$namalsp=$lsp['nama'];

// ----- Helper: BASE32 decode -----
function base32_decode($b32) {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $b32 = strtoupper($b32);
    $l = strlen($b32);
    $n = 0;
    $j = 0;
    $binary = "";
    for ($i = 0; $i < $l; $i++) {
        $n = $n << 5;
        $n = $n + strpos($alphabet, $b32[$i]);
        $j += 5;
        if ($j >= 8) {
            $j -= 8;
            $binary .= chr(($n & (0xFF << $j)) >> $j);
        }
    }
    return $binary;
}

// ----- Helper: TOTP -----
function hotp($secret, $counter) {
    $key = base32_decode($secret);
    $bin_counter = pack('J', $counter);
    if (PHP_INT_SIZE === 4) {
        $bin_counter = pack('NN', $counter >> 32, $counter & 0xFFFFFFFF);
    }
    $hash = hash_hmac('sha1', $bin_counter, $key, true);
    $offset = ord($hash[19]) & 0xf;
    $truncatedHash = substr($hash, $offset, 4);
    $value = unpack('N', $truncatedHash)[1] & 0x7fffffff;
    return $value % 1000000;
}

function totp($secret, $timeSlice = null) {
    if ($timeSlice === null) $timeSlice = floor(time() / 30);
    return str_pad(hotp($secret, $timeSlice), 6, '0', STR_PAD_LEFT);
}

function verify_totp($secret, $code, $window = 1) {
    $code = str_pad((string)$code, 6, '0', STR_PAD_LEFT);
    for ($i = -$window; $i <= $window; $i++) {
        if (hash_equals(totp($secret, floor(time() / 30) + $i), $code)) return true;
    }
    return false;
}

function gen_secret($length = 16) {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $s = '';
    for ($i = 0; $i < $length; $i++) $s .= $chars[random_int(0, strlen($chars)-1)];
    return $s;
}

function gen_backup_codes($n = 5) {
    $codes = [];
    for ($i = 0; $i < $n; $i++) $codes[] = bin2hex(random_bytes(4));
    return $codes;
}

function current_user() {
    return $_SESSION['user_id'] ?? null;
}

// Pastikan tabel ada
/* $conn->query("CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) UNIQUE,
    `password_hash` VARCHAR(255),
    `totp_secret` VARCHAR(32),
    `backup_codes` TEXT
)"); */

$action = $_GET['action'] ?? '';

if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Username dan password diperlukan.';
    } else {
        $secret = gen_secret();
        $backup = json_encode(gen_backup_codes());
        $stmt = $conn->prepare("UPDATE `users` SET `password_hash`=?, `totp_secret`=?, `backup_codes`=? WHERE `username`='$username' AND `password`='$password'");
        $stmt->bind_param('sss',password_hash($password, PASSWORD_DEFAULT), $secret, $backup);
        if ($stmt->execute()) {
            $_SESSION['reg_user'] = $username;
            header('Location: ?action=register_success');
            exit;
        } else {
            $error = 'Gagal mendaftar: ' . $stmt->error;
        }
    }
}

if ($action === 'register_success') {
    $username = $_SESSION['reg_user'] ?? null;
    if (!$username) { header('Location: ?'); exit; }
    $res = $conn->prepare('SELECT * FROM `users` WHERE `username`=?');
    $res->bind_param('s', $username);
    $res->execute();
    $user = $res->get_result()->fetch_assoc();
}

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? '');
    $res = $conn->prepare('SELECT * FROM `users` WHERE `username`=?');
    $res->bind_param('s', $username);
    $res->execute();
    $user = $res->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['mfa_user_id'] = $user['id'];
        header('Location: ?action=mfa');
        exit;
    } else {
        $error = 'Username / password salah.';
    }
}

if ($action === 'mfa' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $user_id = $_SESSION['mfa_user_id'] ?? null;
    if (!$user_id) { header('Location: ?'); exit; }
    $res = $conn->prepare('SELECT * FROM `users` WHERE `id`=?');
    $res->bind_param('i', $user_id);
    $res->execute();
    $user = $res->get_result()->fetch_assoc();
    if (!$user) { $error = 'Pengguna tidak ditemukan.'; }
    else {
        if (verify_totp($user['totp_secret'], $code)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            unset($_SESSION['mfa_user_id']);
            header('Location: ?action=protected');
            exit;
        }
        $backup = json_decode($user['backup_codes'], true) ?: [];
        $idx = array_search($code, $backup, true);
        if ($idx !== false) {
            array_splice($backup, $idx, 1);
            $newCodes = json_encode($backup);
            $upd = $conn->prepare('UPDATE `users` SET `backup_codes`=? WHERE `id`=?');
            $upd->bind_param('si', $newCodes, $user['id']);
            $upd->execute();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            unset($_SESSION['mfa_user_id']);
            header('Location: ?action=protected');
            exit;
        }
        $error = 'Kode MFA salah.';
    }
}

if ($action === 'logout') {
    session_destroy();
    header('Location: ?');
    exit;
}

if ($action === 'protected') {
    if (!current_user()) { header('Location: ?'); exit; }
    $res = $conn->prepare('SELECT * FROM `users` WHERE `id`=?');
    $res->bind_param('i', $_SESSION['user_id']);
    $res->execute();
    $user = $res->get_result()->fetch_assoc();
    $sqlidentitas="SELECT * FROM `identitas`";
    $identitas=$conn->query($sqlidentitas);
    $iden=$identitas->fetch_assoc();
    $urldomain=$iden['url_domain'];


        $_SESSION['namauser']     = $user['username'];
        $_SESSION['namalengkap']  = $user['nama_lengkap'];
        $_SESSION['passuser']     = $user['password'];
        $_SESSION['sessid']       = $user['id_session'];
        $_SESSION['leveluser']    = $user['level'];
        $_SESSION['foto']    	  = $user['foto'];

        // Simpan log login mahasiswa
        $tgljam=date("Y-m-d h:i:s");
        $ip = $_SERVER['REMOTE_ADDR']?:($_SERVER['HTTP_X_FORWARDED_FOR']?:$_SERVER['HTTP_CLIENT_IP']);
        //mysql_query("INSERT INTO `loguser`(`username`, `waktu`, `IP`, `from`,`inorout`) VALUES ('$r[username]','$tgljam','$ip','http://admin.ivet.ac.id','1')");
        header('location:https://'.$urldomain.'/admin/media.php?module=home');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php
    echo "<meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Administrator Lembaga Sertifikasi Profesi | Log in</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.6 -->
    <link rel='stylesheet' href='../bootstrap/css/bootstrap.min.css'>
    <!-- Font Awesome -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>
    <!-- Ionicons -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>
    <!-- Theme style -->
    <link rel='stylesheet' href='../dist/css/AdminLTE.min.css'>
    <!-- iCheck -->
    <link rel='stylesheet' href='../plugins/iCheck/square/blue.css'>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>
    <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
    <![endif]-->";
?>

<title>Login Aplikasi dengan MFA (Multi-Factor Authentication)</title>
<style>
body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial;display:flex;align-items:center;justify-content:center;height:100vh;background:#f4f6f8}
.card{background:white;padding:20px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.06);width:360px}
input,button{width:100%;padding:10px;margin:6px 0;border-radius:8px;border:1px solid #d9e2ec}
.small{font-size:13px;color:#555}
.error{color:#b00020;margin-bottom:8px}
a{color:#2563eb;text-decoration:none}
.qr{display:flex;gap:12px;align-items:center}
.qr img{width:120px;height:120px}
</style>
</head>
<body>
<div class="card">
<?php if (isset($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>

<?php if (($action === '' ) && !current_user()): ?>
<h3>Masuk</h3>
<img src="../images/logolsp.jpg" style="width:100%;max-width:200px;margin-bottom:12px">
<form method="post" action="?action=login">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button type="submit">Login</button>
</form>
<div class="small">Belum punya akun MFA? <a href="?action=show_register">Daftar</a></div>

<?php elseif ($action === 'show_register'): ?>
<h3>Daftar MFA</h3>
<form method="post" action="?action=register">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button type="submit">Daftar &amp; Buat MFA</button>
</form>
<div class="small"><a href="?">Kembali ke login</a></div>

<?php elseif ($action === 'register_success' && isset($user)): ?>
<h3>Berhasil: Atur MFA</h3>
<p class="small">Pindai QR ini di aplikasi Authenticator atau masukkan secret manual di bawah.</p>
<div class="qr">
<?php
$otpauth = 'otpauth://totp/' . rawurlencode('SILSP:' . $user['username']) . '?secret=' . $user['totp_secret'] . '&issuer=' . rawurlencode('Administrator Aplikasi '.$namalsp);
// $qrUrl = 'https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=' . rawurlencode($otpauth);
$qrUrl = 'https://quickchart.io/qr?text=' . rawurlencode($otpauth);
?>
<img src="<?=$qrUrl?>" alt="QR Code">
<div>
<div><strong>Secret:</strong></div>
<div class="small" style="word-break:break-all"><?=htmlspecialchars($user['totp_secret'])?></div>
<div style="margin-top:8px"><strong>Backup codes:</strong></div>
<div class="small"><?php $b=json_decode($user['backup_codes'],true)?:[];foreach($b as $c)echo '<div>'.htmlspecialchars($c).'</div>';?></div>
</div>
</div>
<div style="margin-top:12px"><a href="?">Selesai, ke halaman login</a></div>

<?php elseif ($action === 'mfa' && isset($_SESSION['mfa_user_id'])): ?>
<h3>Masukkan kode MFA</h3>
<form method="post" action="?action=mfa">
<input name="code" placeholder="6-digit code atau backup code">
<button type="submit">Verifikasi</button>
</form>
<div class="small">Gunakan backup code jika kehilangan akses app.</div>

<?php elseif ($action === 'protected' && isset($user)): ?>
<h3>Selamat datang, <?=htmlspecialchars($user['username'])?></h3>
<p class="small">Anda sudah terautentikasi dengan MFA.</p>
<div class="small"><a href="?action=logout">Logout</a></div>

<?php else: ?>
<h3>Masuk</h3>
<form method="post" action="?action=login">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button type="submit">Login</button>
</form>
<div class="small">Belum punya akun? <a href="?action=show_register">Daftar</a></div>
<?php endif; ?>
</div>
</body>
</html>