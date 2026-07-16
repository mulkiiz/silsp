<?php
/**
 * Tema frontend bersama — header, navigasi, footer.
 * Dipakai oleh index.php dan seluruh halaman publik di root.
 *
 * Cara pakai (dari file di root aplikasi):
 *   require_once "config/tema.php";
 *   tema_header("Judul Tab");
 *   tema_pagehero("Judul Halaman", "Sub judul singkat.", "Nama Crumb");
 *   ... isi halaman ...
 *   tema_footer();
 */

require_once __DIR__ . "/koneksi.php";
include_once __DIR__ . "/fungsi_indotgl.php";

if (!function_exists('e')) {
	// Escaping output — data DB bisa mengandung karakter HTML.
	function e($str){
		return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
	}
}

// Identitas LSP untuk header/footer.
$GLOBALS['tema_lsp'] = $conn->query("SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1")->fetch_assoc();

// Rantai wilayah LSP: kecamatan -> kota -> provinsi.
function tema_wilayah($id_wilayah){
	global $conn;
	$hasil = array();
	$id = $conn->real_escape_string((string)$id_wilayah);
	for ($i = 0; $i < 3 && $id !== ''; $i++) {
		$w = $conn->query("SELECT * FROM `data_wilayah` WHERE `id_wil`='$id'")->fetch_assoc();
		if (!$w) break;
		$hasil[] = trim($w['nm_wil']);
		$id = $conn->real_escape_string((string)$w['id_induk_wilayah']);
	}
	return $hasil;
}

function tema_header($judul_tab, $deskripsi = ''){
	global $conn;
	$lsp = $GLOBALS['tema_lsp'];
	$logo_ada = file_exists(__DIR__ . '/../images/logolsp.png');
	if ($deskripsi === '') {
		$deskripsi = 'Lembaga Sertifikasi Profesi ' . $lsp['nama'] . '. Pendaftaran uji kompetensi, skema sertifikasi, jadwal asesmen, dan Tempat Uji Kompetensi.';
	}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($judul_tab); ?> — <?php echo e($lsp['nama']); ?></title>
<meta name="description" content="<?php echo e($deskripsi); ?>">
<link rel="shortcut icon" href="favicon.ico">
<link rel="stylesheet" href="css/tema.css">
</head>
<body>

<header class="site">
	<div class="wrap nav">
		<a class="brand" href="index.php">
			<?php if ($logo_ada) { ?>
				<img src="images/logolsp.png" alt="Logo <?php echo e($lsp['nama']); ?>">
			<?php } else { ?>
				<span class="mark">LSP</span>
			<?php } ?>
			<span><?php echo e($lsp['nama']); ?></span>
		</a>
		<label class="burger" for="nav-toggle" aria-label="Menu">
			<span></span><span></span><span></span>
		</label>
		<input type="checkbox" id="nav-toggle">
		<ul>
			<?php
			// Navigasi dikelola dari dashboard admin (tabel `menu`).
			// Item dengan submenu (Login) ditahan dulu agar tampil paling kanan.
			$menu_dropdown = array();
			$getmenu = $conn->query("SELECT * FROM `menu` WHERE `menu_induk`='NULL'");
			while ($mu = $getmenu->fetch_assoc()) {
				$sub = $conn->query("SELECT * FROM `menu` WHERE `menu_induk`='$mu[id]'");
				if ($sub->num_rows > 0) {
					$menu_dropdown[] = array('induk' => $mu, 'sub' => $sub->fetch_all(MYSQLI_ASSOC));
				} else {
					echo "<li><a href='" . e($mu['link']) . "'>" . e($mu['nama_menu']) . "</a></li>";
				}
			}
			foreach ($menu_dropdown as $md) {
				echo "<li class='nav-login'><a href='#'>" . e($md['induk']['nama_menu']) . " &#9662;</a><ul>";
				foreach ($md['sub'] as $smu) {
					echo "<li><a href='" . e($smu['link']) . "'>" . e($smu['nama_menu']) . "</a></li>";
				}
				echo "</ul></li>";
			}
			?>
		</ul>
	</div>
</header>
<?php
}

function tema_pagehero($judul, $sub = '', $crumb = ''){
	if ($crumb === '') $crumb = $judul;
?>
<div class="page-hero">
	<div class="wrap">
		<div class="crumb"><a href="index.php">Home</a> &nbsp;/&nbsp; <?php echo e($crumb); ?></div>
		<h1><?php echo e($judul); ?></h1>
		<?php if ($sub !== '') { ?><p><?php echo e($sub); ?></p><?php } ?>
	</div>
</div>
<?php
}

function tema_footer(){
	$lsp = $GLOBALS['tema_lsp'];
	$lokasi = tema_wilayah($lsp['id_wilayah']);
?>
<footer class="site">
	<div class="wrap">
		<div class="foot">
			<div>
				<h4><?php echo e($lsp['nama']); ?></h4>
				<p>
					<?php echo e($lsp['alamat']); ?><br>
					<?php
					if ($lokasi) echo e(implode(', ', $lokasi)) . '<br>';
					if (!empty($lsp['kodepos'])) echo 'Kode Pos: ' . e($lsp['kodepos']);
					?>
				</p>
			</div>
			<div class="lic">
				<h4>Lisensi BNSP</h4>
				<p>
					No. Lisensi: <b><?php echo e($lsp['no_lisensi']); ?></b><br>
					<?php if (!empty($lsp['nomor_sk'])) { ?>No. SK: <b><?php echo e($lsp['nomor_sk']); ?></b><br><?php } ?>
					Berlaku s.d. <b><?php echo e(tgl_indo($lsp['masa_berlaku'])); ?></b>
				</p>
			</div>
			<div>
				<h4>Kontak &amp; Portal</h4>
				<ul>
					<?php if (!empty($lsp['email'])) { ?><li>Email: <a href="mailto:<?php echo e($lsp['email']); ?>"><?php echo e($lsp['email']); ?></a></li><?php } ?>
					<?php if (!empty($lsp['telepon']) && $lsp['telepon'] != '-') { ?><li>Telepon: <?php echo e($lsp['telepon']); ?></li><?php } ?>
					<?php if (!empty($lsp['wa']) && $lsp['wa'] != '-') { ?><li>WhatsApp: <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $lsp['wa'])); ?>"><?php echo e($lsp['wa']); ?></a></li><?php } ?>
					<li style="margin-top:10px">
						<a href="asesi/">Portal Asesi</a> &middot;
						<a href="asesor/">Asesor</a> &middot;
						<a href="admin/">Admin</a>
					</li>
				</ul>
			</div>
		</div>
		<div class="copy">
			<span>&copy; <?php echo date('Y'); ?> <?php echo e($lsp['nama']); ?>. Seluruh hak cipta dilindungi.</span>
			<span><a href="faq.php">FAQ</a> &middot; <a href="pengaduan.php">Pengaduan</a> &middot; <a href="telusursertifikat.php">Telusur Sertifikat</a></span>
		</div>
	</div>
</footer>

</body>
</html>
<?php
}
