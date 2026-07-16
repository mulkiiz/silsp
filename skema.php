<?php
require_once "config/tema.php";

$mode_detail = isset($_GET['idskx']) && is_numeric($_GET['idskx']) && $_GET['idskx'] > 0;

if ($mode_detail) {
	$idsk = (int)$_GET['idskx'];
	$sk = $conn->query("SELECT * FROM `skema_kkni` WHERE `id`='$idsk'")->fetch_assoc();
}

if ($mode_detail && $sk) {
	// ---------- DETAIL SKEMA ----------
	tema_header($sk['judul'] . ' — Skema Sertifikasi');
	tema_pagehero($sk['judul'], 'Kode Skema: ' . $sk['kode_skema'], 'Skema');
?>
<section class="section-tight">
	<div class="wrap">
		<div class="detail-grid">
			<div class="card">
				<span class="badge"><?php echo e($sk['jenis_skema'] ?: 'Skema'); ?></span>
				<h2 style="margin:14px 0 4px"><?php echo e($sk['judul']); ?></h2>
				<?php if (!empty($sk['judul_eng'])) { ?>
				<p style="color:var(--ink-soft);font-style:italic;margin-bottom:18px"><?php echo e($sk['judul_eng']); ?></p>
				<?php } ?>
				<h3 style="font-size:18px;margin:22px 0 6px">Unit Kompetensi</h3>
				<ol class="unit-list">
					<?php
					$getunit = $conn->query("SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$idsk'");
					if ($getunit->num_rows > 0) {
						while ($uk = $getunit->fetch_assoc()) {
							echo "<li><span class='kode-unit'>" . e($uk['kode_unit']) . "</span>"
								. e($uk['judul'])
								. (!empty($uk['judul_eng']) ? "<br><em>" . e($uk['judul_eng']) . "</em>" : "")
								. "</li>";
						}
					} else {
						echo "<li>Data unit kompetensi belum diisi.</li>";
					}
					?>
				</ol>
				<div style="margin-top:26px">
					<a class="btn btn-gold" href="daftarasesi.php">Daftar Uji Kompetensi Skema Ini</a>
				</div>
			</div>

			<div>
				<div class="card">
					<h3 style="font-size:17px;margin-bottom:8px">Ringkasan</h3>
					<ul class="info-list">
						<li><span>Kode Skema</span><span><?php echo e($sk['kode_skema']); ?></span></li>
						<li><span>Jenis</span><span><?php echo e($sk['jenis_skema'] ?: '-'); ?></span></li>
						<?php if (!empty($sk['jenjang'])) { ?>
						<li><span>Jenjang (Level)</span><span><?php echo e($sk['jenjang']); ?></span></li>
						<?php } ?>
						<?php
						$getbiaya = $conn->query("SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$idsk' AND `nominal`>0 ORDER BY `jenis_biaya` ASC");
						while ($by = $getbiaya->fetch_assoc()) {
							$lbl = trim($by['jenis_biaya']) !== '' ? $by['jenis_biaya'] : 'Biaya Uji';
							echo "<li><span>" . e($lbl) . " (" . e($by['metode_uji']) . ")</span><span>Rp " . number_format($by['nominal'], 0, ',', '.') . "</span></li>";
						}
						?>
					</ul>
				</div>
				<div class="card" style="margin-top:18px">
					<h3 style="font-size:17px;margin-bottom:8px">Statistik Skema</h3>
					<?php
					$st_sert  = $conn->query("SELECT COUNT(*) AS n FROM `sertifikat` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
					$st_ass   = $conn->query("SELECT COUNT(*) AS n FROM `asesor_tugasskema` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
					$st_asesi = $conn->query("SELECT COUNT(*) AS n FROM `asesi_asesmen` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
					$st_jdw   = $conn->query("SELECT COUNT(*) AS n FROM `jadwal_asesmen` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
					?>
					<ul class="info-list">
						<li><span>Sertifikat diterbitkan</span><span><?php echo (int)$st_sert['n']; ?></span></li>
						<li><span>Asesor penguji</span><span><?php echo (int)$st_ass['n']; ?></span></li>
						<li><span>Peserta asesmen</span><span><?php echo (int)$st_asesi['n']; ?></span></li>
						<li><span>Jadwal asesmen</span><span><?php echo (int)$st_jdw['n']; ?></span></li>
					</ul>
				</div>
			</div>
		</div>

		<?php if (!empty($sk['file']) && file_exists(__DIR__ . '/foto_skema/' . $sk['file'])) { ?>
		<div style="margin-top:34px">
			<div class="sec-head" style="margin-bottom:18px">
				<span class="tag">Dokumen</span>
				<h2 style="font-size:22px">Dokumen Skema</h2>
			</div>
			<embed class="doc-embed" src="foto_skema/<?php echo e($sk['file']); ?>" type="application/pdf">
			<p style="margin-top:10px;font-size:14px;color:var(--ink-soft)">Tidak tampil? <a href="foto_skema/<?php echo e($sk['file']); ?>" style="color:var(--gold);font-weight:600" target="_blank" rel="noopener">Unduh dokumen skema</a>.</p>
		</div>
		<?php } ?>

		<p style="margin-top:28px"><a href="skema.php" style="color:var(--gold);font-weight:600">&larr; Kembali ke daftar skema</a></p>
	</div>
</section>
<?php
} else {
	// ---------- DAFTAR SKEMA ----------
	tema_header('Skema Sertifikasi');
	tema_pagehero('Skema Sertifikasi', 'Skema kompetensi yang tersedia, mengacu pada SKKNI dan diuji oleh asesor berlisensi BNSP.', 'Skema');
?>
<section class="section-tight">
	<div class="wrap">
		<?php if ($mode_detail && !$sk) { ?>
		<div class="empty" style="margin-bottom:28px">
			<b>Data skema tidak ditemukan.</b>
			Silakan pilih skema dari daftar di bawah ini.
		</div>
		<?php } ?>
		<div class="skema-grid">
			<?php
			$getskema = $conn->query("SELECT * FROM `skema_kkni` WHERE `aktif`='Y' ORDER BY `judul` ASC");
			while ($skx = $getskema->fetch_assoc()) {
				$idsk = (int)$skx['id'];
				$unit  = $conn->query("SELECT COUNT(*) AS n FROM `unit_kompetensi` WHERE `id_skemakkni`='$idsk'")->fetch_assoc();
				$biaya = $conn->query("SELECT MIN(`nominal`) AS n FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$idsk' AND `nominal`>0")->fetch_assoc();
			?>
			<div class="skema-card">
				<span class="badge"><?php echo e($skx['jenis_skema'] ?: 'Skema'); ?></span>
				<h3><?php echo e($skx['judul']); ?></h3>
				<div class="kode">
					Kode: <?php echo e($skx['kode_skema']); ?>
					<?php if (!empty($skx['jenjang'])) echo ' &middot; Jenjang ' . e($skx['jenjang']); ?>
				</div>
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
<?php
}
tema_footer();
