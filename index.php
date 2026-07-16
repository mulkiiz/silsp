<?php
require_once "config/tema.php";

$lsp = $GLOBALS['tema_lsp'];

// Statistik ringkas.
$jum_skema  = $conn->query("SELECT COUNT(*) AS n FROM `skema_kkni` WHERE `aktif`='Y'")->fetch_assoc();
$jum_asesor = $conn->query("SELECT COUNT(*) AS n FROM `asesor`")->fetch_assoc();
$jum_asesi  = $conn->query("SELECT COUNT(*) AS n FROM `asesi`")->fetch_assoc();
$jum_tuk    = $conn->query("SELECT COUNT(*) AS n FROM `tuk` WHERE `aktif`='Y'")->fetch_assoc();

tema_header('Sertifikasi Profesi');
?>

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

<section id="skema" style="background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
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
			<div class="skema-card" style="background:var(--paper)">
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
		<table class="tbl">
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

<section id="tuk" style="background:#fff;border-top:1px solid var(--line)">
	<div class="wrap">
		<div class="sec-head">
			<span class="tag">Tempat Uji Kompetensi</span>
			<h2>Lokasi pelaksanaan asesmen</h2>
		</div>
		<div class="skema-grid">
			<?php
			$gettuk = $conn->query("SELECT * FROM `tuk` WHERE `aktif`='Y' ORDER BY `nama` ASC");
			while ($tk = $gettuk->fetch_assoc()) {
			?>
			<div class="card" style="background:var(--paper)">
				<h3 style="font-size:17.5px;margin-bottom:6px"><?php echo e($tk['nama']); ?></h3>
				<p style="font-size:14px;color:var(--ink-soft)"><?php echo e($tk['alamat']); ?><?php if (!empty($tk['kelurahan'])) echo ', ' . e($tk['kelurahan']); ?></p>
			</div>
			<?php } ?>
		</div>
		<p style="margin-top:16px;font-size:14px;color:var(--ink-soft)">Informasi selengkapnya di halaman <a href="tuk.php" style="color:var(--gold);font-weight:600">TUK</a>.</p>
	</div>
</section>

<?php tema_footer(); ?>
