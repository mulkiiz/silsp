<?php
require_once "config/koneksi.php";
include "config/fungsi_indotgl.php";

// Escaping output — data DB bisa mengandung karakter HTML.
function e($str){
	return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Identitas LSP.
$getlsp = $conn->query("SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1");
$lsp = $getlsp->fetch_assoc();

// Rantai wilayah: kecamatan -> kota -> provinsi.
$wil_kec = $wil_kota = $wil_prop = '';
if (!empty($lsp['id_wilayah'])) {
	$idwil = $conn->real_escape_string($lsp['id_wilayah']);
	$w1 = $conn->query("SELECT * FROM `data_wilayah` WHERE `id_wil`='$idwil'")->fetch_assoc();
	if ($w1) {
		$wil_kec = $w1['nm_wil'];
		$w2 = $conn->query("SELECT * FROM `data_wilayah` WHERE `id_wil`='$w1[id_induk_wilayah]'")->fetch_assoc();
		if ($w2) {
			$wil_kota = $w2['nm_wil'];
			$w3 = $conn->query("SELECT * FROM `data_wilayah` WHERE `id_wil`='$w2[id_induk_wilayah]'")->fetch_assoc();
			if ($w3) $wil_prop = $w3['nm_wil'];
		}
	}
}

// Statistik ringkas.
$jum_skema  = $conn->query("SELECT COUNT(*) AS n FROM `skema_kkni` WHERE `aktif`='Y'")->fetch_assoc();
$jum_asesor = $conn->query("SELECT COUNT(*) AS n FROM `asesor`")->fetch_assoc();
$jum_asesi  = $conn->query("SELECT COUNT(*) AS n FROM `asesi`")->fetch_assoc();
$jum_tuk    = $conn->query("SELECT COUNT(*) AS n FROM `tuk` WHERE `aktif`='Y'")->fetch_assoc();

$logo_ada = file_exists(__DIR__ . '/images/logolsp.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($lsp['nama']); ?> — Sertifikasi Profesi</title>
<meta name="description" content="Lembaga Sertifikasi Profesi <?php echo e($lsp['nama']); ?>. Pendaftaran uji kompetensi, skema sertifikasi, jadwal asesmen, dan Tempat Uji Kompetensi.">
<meta name="keywords" content="<?php echo e($lsp['meta_keywords']); ?>">
<link rel="shortcut icon" href="favicon.ico">
<style>
:root{
	--ink:#1c2431;
	--ink-soft:#5b6472;
	--navy:#16283f;
	--navy-deep:#0f1c2e;
	--gold:#b9922e;
	--gold-soft:#f3ead2;
	--paper:#f7f6f2;
	--card:#ffffff;
	--line:#e5e1d8;
	--radius:14px;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;color:var(--ink);background:var(--paper);line-height:1.65}
h1,h2,h3,.serif{font-family:Georgia,"Times New Roman",serif;font-weight:600;line-height:1.25}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.wrap{max-width:1080px;margin:0 auto;padding:0 22px}

/* ---------- header ---------- */
header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.96);backdrop-filter:blur(6px);border-bottom:1px solid var(--line)}
.nav{display:flex;align-items:center;gap:26px;height:66px}
.brand{display:flex;align-items:center;gap:11px;font-family:Georgia,serif;font-size:17px;font-weight:700;letter-spacing:.2px}
.brand img{height:40px;width:auto}
.brand .mark{width:38px;height:38px;border-radius:9px;background:var(--navy);color:var(--gold-soft);display:flex;align-items:center;justify-content:center;font-size:15px;letter-spacing:1px}
.nav ul{display:flex;align-items:center;gap:4px;list-style:none;margin-left:auto}
.nav ul li{position:relative}
.nav ul a{display:block;padding:8px 12px;font-size:14.5px;color:var(--ink-soft);border-radius:8px}
.nav ul a:hover{color:var(--ink);background:var(--paper)}
.nav li ul{display:none;position:absolute;top:calc(100% + 4px);right:0;left:auto;min-width:210px;background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 14px 34px rgba(15,28,46,.14);padding:8px;margin:0;flex-direction:column;align-items:stretch}
.nav li:hover > ul{display:flex}
.nav li ul::before{content:"Masuk sebagai";display:block;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:var(--gold);padding:6px 12px 8px;border-bottom:1px solid var(--line);margin-bottom:6px}
.nav li ul a{padding:9px 12px;font-size:14px;white-space:nowrap;border-radius:8px}
.btn{display:inline-block;padding:10px 20px;border-radius:10px;font-size:14.5px;font-weight:600;border:1px solid transparent;cursor:pointer;transition:transform .12s ease,box-shadow .12s ease}
.btn:hover{transform:translateY(-1px)}
.btn-gold{background:var(--gold);color:#fff}
.btn-gold:hover{box-shadow:0 8px 20px rgba(185,146,46,.35)}
.btn-line{border-color:rgba(255,255,255,.45);color:#fff}
.btn-line:hover{background:rgba(255,255,255,.08)}
.btn-navy{background:var(--navy);color:#fff}
.nav .nav-login{margin-left:10px}
.nav .nav-login > a{border:1px solid var(--line);border-radius:10px;padding:8px 16px;color:var(--ink);font-weight:600;background:#fff}
.nav .nav-login > a:hover{border-color:var(--gold);background:#fff}
#nav-toggle{display:none}
.burger{display:none;margin-left:auto;cursor:pointer;padding:8px;border-radius:8px}
.burger span{display:block;width:22px;height:2px;background:var(--ink);margin:5px 0;border-radius:2px}

/* ---------- hero ---------- */
.hero{background:linear-gradient(160deg,var(--navy) 0%,var(--navy-deep) 70%);color:#fff;position:relative;overflow:hidden}
.hero::after{content:"";position:absolute;right:-140px;top:-140px;width:460px;height:460px;border-radius:50%;background:radial-gradient(circle,rgba(185,146,46,.28),transparent 65%)}
.hero-in{position:relative;z-index:1;padding:86px 0 72px;max-width:720px}
.kicker{display:inline-block;font-size:12.5px;letter-spacing:2.2px;text-transform:uppercase;color:var(--gold-soft);border:1px solid rgba(243,234,210,.35);padding:6px 14px;border-radius:999px;margin-bottom:22px}
.hero h1{font-size:clamp(30px,4.6vw,46px);color:#fff;margin-bottom:18px}
.hero p{font-size:17px;color:#c6cedb;max-width:560px;margin-bottom:32px}
.hero .cta{display:flex;gap:14px;flex-wrap:wrap}
.stats{position:relative;z-index:1;display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:rgba(255,255,255,.14);border-top:1px solid rgba(255,255,255,.14)}
.stat{background:rgba(15,28,46,.55);padding:20px 10px;text-align:center}
.stat b{display:block;font-family:Georgia,serif;font-size:26px;color:var(--gold-soft)}
.stat span{font-size:13px;color:#9fabbd;letter-spacing:.4px}

/* ---------- sections ---------- */
section{padding:72px 0}
.sec-head{max-width:640px;margin-bottom:38px}
.sec-head .tag{font-size:12px;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-weight:700}
.sec-head h2{font-size:clamp(24px,3vw,32px);margin:8px 0 10px}
.sec-head p{color:var(--ink-soft)}

/* langkah */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.step{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:26px 22px}
.step .no{font-family:Georgia,serif;font-size:15px;font-weight:700;color:var(--gold);letter-spacing:1px;margin-bottom:10px}
.step h3{font-size:16.5px;margin-bottom:8px}
.step p{font-size:14px;color:var(--ink-soft)}

/* skema */
#skema{background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.skema-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px}
.skema-card{border:1px solid var(--line);border-radius:var(--radius);padding:26px;background:var(--paper);display:flex;flex-direction:column;gap:12px;transition:box-shadow .15s ease,transform .15s ease}
.skema-card:hover{box-shadow:0 14px 34px rgba(15,28,46,.10);transform:translateY(-2px)}
.badge{align-self:flex-start;font-size:11.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;background:var(--gold-soft);color:#8a6a1c;padding:4px 11px;border-radius:999px}
.skema-card h3{font-size:19px}
.skema-card .kode{font-size:13px;color:var(--ink-soft)}
.skema-meta{display:flex;gap:18px;font-size:13.5px;color:var(--ink-soft);border-top:1px dashed var(--line);padding-top:12px}
.skema-meta b{color:var(--ink)}
.skema-act{display:flex;gap:10px;margin-top:auto;padding-top:6px}
.skema-act .btn{padding:9px 16px;font-size:13.5px}
.btn-ghost{border-color:var(--line);color:var(--ink);background:#fff}
.btn-ghost:hover{border-color:var(--gold)}

/* jadwal */
.jadwal-tbl{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:var(--radius);overflow:hidden}
.jadwal-tbl th{background:var(--navy);color:#e8ecf3;font-size:13px;letter-spacing:.8px;text-transform:uppercase;text-align:left;padding:13px 18px;font-weight:600}
.jadwal-tbl td{padding:15px 18px;border-top:1px solid var(--line);font-size:14.5px;vertical-align:top}
.jadwal-tbl tr:hover td{background:#fbfaf7}
.pill{display:inline-block;font-size:12px;font-weight:700;padding:3px 11px;border-radius:999px}
.pill-open{background:#e5f2e8;color:#256c3a}
.pill-run{background:#fdf1d8;color:#8a6a1c}
.tbl-scroll{overflow-x:auto;border-radius:var(--radius)}
.empty{background:var(--card);border:1px dashed var(--line);border-radius:var(--radius);padding:44px 30px;text-align:center;color:var(--ink-soft)}
.empty b{display:block;font-family:Georgia,serif;font-size:18px;color:var(--ink);margin-bottom:6px}

/* tuk */
#tuk{background:#fff;border-top:1px solid var(--line)}
.tuk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px}
.tuk-card{border:1px solid var(--line);border-radius:var(--radius);background:var(--paper);padding:26px}
.tuk-card h3{font-size:17.5px;margin-bottom:6px}
.tuk-card p{font-size:14px;color:var(--ink-soft)}

/* footer */
footer{background:var(--navy-deep);color:#aab4c4}
.foot{display:grid;grid-template-columns:2fr 1.2fr 1.2fr;gap:44px;padding:58px 0 44px}
.foot h4{font-family:Georgia,serif;color:#fff;font-size:16px;margin-bottom:14px}
.foot p,.foot li{font-size:14px;line-height:1.8}
.foot ul{list-style:none}
.foot a:hover{color:#fff}
.foot .lic b{color:var(--gold-soft)}
.copy{border-top:1px solid rgba(255,255,255,.12);padding:18px 0;font-size:13px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.copy a{color:#8a95a8}

/* responsive */
@media (max-width:860px){
	.steps{grid-template-columns:repeat(2,1fr)}
	.stats{grid-template-columns:repeat(2,1fr)}
	.foot{grid-template-columns:1fr;gap:30px}
	.burger{display:block}
	.nav ul{display:none;position:absolute;top:66px;left:0;right:0;background:#fff;border-bottom:1px solid var(--line);flex-direction:column;align-items:stretch;padding:10px 16px 16px;gap:2px}
	#nav-toggle:checked ~ ul{display:flex}
	.nav li ul{display:flex;position:static;border:0;box-shadow:none;padding-left:16px}
	.nav .btn{margin:8px 0 0}
}
@media (max-width:540px){
	.steps{grid-template-columns:1fr}
	.hero-in{padding:64px 0 56px}
}
</style>
</head>
<body>

<header>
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

<div class="hero">
	<div class="wrap hero-in">
		<span class="kicker">Lembaga Sertifikasi Profesi &middot; Lisensi BNSP</span>
		<h1>Sertifikasi kompetensi yang diakui, prosesnya sederhana.</h1>
		<p>Daftar uji kompetensi di <?php echo e($lsp['nama']); ?>, pilih skema yang sesuai bidang Anda, ikuti asesmen di TUK, dan dapatkan sertifikat kompetensi ber-lisensi BNSP.</p>
		<div class="cta">
			<a class="btn btn-gold" href="daftarasesi.php">Daftar Uji Kompetensi</a>
			<a class="btn btn-line" href="#skema">Lihat Skema</a>
			<a class="btn btn-line" href="telusursertifikat.php">Cek Sertifikat</a>
		</div>
	</div>
	<div class="stats">
		<div class="stat"><b><?php echo (int)$jum_skema['n']; ?></b><span>Skema Sertifikasi</span></div>
		<div class="stat"><b><?php echo (int)$jum_asesor['n']; ?></b><span>Asesor Kompeten</span></div>
		<div class="stat"><b><?php echo (int)$jum_asesi['n']; ?></b><span>Peserta Terdaftar</span></div>
		<div class="stat"><b><?php echo (int)$jum_tuk['n']; ?></b><span>Tempat Uji Kompetensi</span></div>
	</div>
</div>

<section id="alur">
	<div class="wrap">
		<div class="sec-head">
			<span class="tag">Alur Sertifikasi</span>
			<h2>Empat langkah menuju sertifikat kompetensi</h2>
		</div>
		<div class="steps">
			<div class="step">
				<div class="no">01</div>
				<h3>Buat Akun &amp; Daftar</h3>
				<p>Isi <a href="daftarasesi.php" style="color:var(--gold);font-weight:600">formulir pendaftaran</a> secara online, unggah persyaratan administrasi.</p>
			</div>
			<div class="step">
				<div class="no">02</div>
				<h3>Pilih Skema</h3>
				<p>Tentukan skema sertifikasi sesuai bidang, lengkapi asesmen mandiri (APL-02).</p>
			</div>
			<div class="step">
				<div class="no">03</div>
				<h3>Ikuti Asesmen</h3>
				<p>Hadir sesuai jadwal di Tempat Uji Kompetensi, diases oleh asesor kompeten.</p>
			</div>
			<div class="step">
				<div class="no">04</div>
				<h3>Terima Sertifikat</h3>
				<p>Peserta yang direkomendasikan kompeten menerima sertifikat BNSP.</p>
			</div>
		</div>
	</div>
</section>

<section id="skema">
	<div class="wrap">
		<div class="sec-head">
			<span class="tag">Skema Sertifikasi</span>
			<h2>Pilih skema sesuai bidang Anda</h2>
			<p>Setiap skema mengacu pada SKKNI dan diuji oleh asesor berlisensi BNSP.</p>
		</div>
		<div class="skema-grid">
			<?php
			$getskema = $conn->query("SELECT * FROM `skema_kkni` WHERE `aktif`='Y' ORDER BY `judul` ASC");
			while ($sk = $getskema->fetch_assoc()) {
				$idsk = (int)$sk['id'];
				$unit  = $conn->query("SELECT COUNT(*) AS n FROM `unit_kompetensi` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
				$biaya = $conn->query("SELECT MIN(`nominal`) AS n FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$idsk' AND `nominal`>0")->fetch_assoc();
			?>
			<div class="skema-card">
				<span class="badge"><?php echo e($sk['jenis_skema'] ?: 'Skema'); ?></span>
				<h3><?php echo e($sk['judul']); ?></h3>
				<div class="kode">Kode: <?php echo e($sk['kode_skema']); ?></div>
				<div class="skema-meta">
					<span><b><?php echo (int)$unit['n']; ?></b> unit kompetensi</span>
					<?php if (!empty($biaya['n'])) { ?>
					<span>mulai <b>Rp <?php echo number_format($biaya['n'], 0, ',', '.'); ?></b></span>
					<?php } ?>
				</div>
				<div class="skema-act">
					<a class="btn btn-navy" href="daftarasesi.php">Daftar</a>
					<a class="btn btn-ghost" href="skema.php?idskx=<?php echo $idsk; ?>">Detail Skema</a>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</section>

<section id="jadwal">
	<div class="wrap">
		<div class="sec-head">
			<span class="tag">Jadwal Asesmen</span>
			<h2>Jadwal uji kompetensi terdekat</h2>
		</div>
		<?php
		$getjadwal = $conn->query(
			"SELECT * FROM `jadwal_asesmen`
			 WHERE `status` IN ('Terkonfirmasi','Berlangsung') AND `tgl_asesmen` >= CURDATE()
			 ORDER BY `tgl_asesmen` ASC LIMIT 8"
		);
		if ($getjadwal && $getjadwal->num_rows > 0) {
		?>
		<div class="tbl-scroll">
		<table class="jadwal-tbl">
			<tr><th>Kegiatan</th><th>Skema</th><th>Tanggal Asesmen</th><th>Tempat</th><th>Metode</th><th>Status</th></tr>
			<?php
			while ($jd = $getjadwal->fetch_assoc()) {
				$idskj = $conn->real_escape_string($jd['id_skemakkni']);
				$skj = $conn->query("SELECT `judul` FROM `skema_kkni` WHERE `id`='$idskj'")->fetch_assoc();
				$pill = ($jd['status'] == 'Berlangsung') ? 'pill-run' : 'pill-open';
			?>
			<tr>
				<td><?php echo e($jd['nama_kegiatan']); ?></td>
				<td><?php echo e($skj ? $skj['judul'] : '-'); ?></td>
				<td><?php echo e(tgl_indo($jd['tgl_asesmen'])); ?></td>
				<td><?php echo e($jd['tempat_asesmen']); ?></td>
				<td><?php echo e($jd['pelaksanaan']); ?></td>
				<td><span class="pill <?php echo $pill; ?>"><?php echo e($jd['status']); ?></span></td>
			</tr>
			<?php } ?>
		</table>
		</div>
		<?php } else { ?>
		<div class="empty">
			<b>Belum ada jadwal asesmen yang dibuka.</b>
			Daftarkan diri Anda terlebih dahulu — kami akan menghubungi Anda begitu jadwal tersedia.
			<div style="margin-top:18px"><a class="btn btn-gold" href="daftarasesi.php">Daftar Uji Kompetensi</a></div>
		</div>
		<?php } ?>
		<p style="margin-top:16px;font-size:14px;color:var(--ink-soft)">Jadwal lengkap dapat dilihat di halaman <a href="jadwal.php" style="color:var(--gold);font-weight:600">Jadwal Asesmen</a>.</p>
	</div>
</section>

<section id="tuk">
	<div class="wrap">
		<div class="sec-head">
			<span class="tag">Tempat Uji Kompetensi</span>
			<h2>Lokasi pelaksanaan asesmen</h2>
		</div>
		<div class="tuk-grid">
			<?php
			$gettuk = $conn->query("SELECT * FROM `tuk` WHERE `aktif`='Y' ORDER BY `nama` ASC");
			while ($tk = $gettuk->fetch_assoc()) {
			?>
			<div class="tuk-card">
				<h3><?php echo e($tk['nama']); ?></h3>
				<p><?php echo e($tk['alamat']); ?><?php if (!empty($tk['kelurahan'])) echo ', ' . e($tk['kelurahan']); ?></p>
			</div>
			<?php } ?>
		</div>
		<p style="margin-top:16px;font-size:14px;color:var(--ink-soft)">Informasi selengkapnya di halaman <a href="tuk.php" style="color:var(--gold);font-weight:600">TUK</a>.</p>
	</div>
</section>

<footer>
	<div class="wrap">
		<div class="foot">
			<div>
				<h4><?php echo e($lsp['nama']); ?></h4>
				<p>
					<?php echo e($lsp['alamat']); ?><br>
					<?php
					$lokasi = array_filter(array($wil_kec, $wil_kota, $wil_prop));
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
