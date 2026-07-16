<?php
require_once "config/tema.php";

$lsp = $GLOBALS['tema_lsp'];

tema_header('Profil Kami');
tema_pagehero('Profil ' . $lsp['nama'], 'Mengenal lembaga, visi misi, dan legalitas kami.', 'Profil');
?>
<section class="section-tight">
	<div class="wrap">
		<?php
		// Konten profil dikelola dari dashboard admin (tabel frontpage,
		// kategori 'profil-lsp'). Kolom `konten` berisi HTML dari editor.
		$kat = $conn->query("SELECT * FROM `frontpage_kategori` WHERE `kategori`='profil-lsp'")->fetch_assoc();
		$ada_konten = false;
		if ($kat) {
			$getkonten = $conn->query("SELECT * FROM `frontpage` WHERE `kategori`='" . (int)$kat['id'] . "' ORDER BY `sub_judul` ASC");
			while ($fq = $getkonten->fetch_assoc()) {
				$ada_konten = true;
				$ada_foto = !empty($fq['konten_foto']) && file_exists(__DIR__ . '/foto_konten/' . $fq['konten_foto']);
		?>
		<div class="about-row<?php echo $ada_foto ? '' : ' no-img'; ?>">
			<?php if ($ada_foto) { ?>
			<img src="foto_konten/<?php echo e($fq['konten_foto']); ?>" alt="<?php echo e($fq['judul']); ?>">
			<?php } ?>
			<div>
				<div class="sec-head" style="margin-bottom:14px">
					<span class="tag">Profil</span>
					<h2 style="font-size:24px"><?php echo e($fq['judul']); ?></h2>
				</div>
				<div class="prose"><?php echo $fq['konten']; ?></div>
			</div>
		</div>
		<?php
			}
		}
		if (!$ada_konten) {
		?>
		<div class="empty" style="margin-bottom:34px">
			<b>Konten profil belum diisi.</b>
			Silakan lengkapi melalui dashboard administrator.
		</div>
		<?php } ?>

		<div class="band">
			<div>
				<h3>Lisensi BNSP</h3>
				<p>Kami telah mendapatkan lisensi dari <b>Badan Nasional Sertifikasi Profesi (BNSP)</b>.</p>
			</div>
			<div>
				<p>
					No. Lisensi: <b><?php echo e($lsp['no_lisensi']); ?></b><br>
					<?php if (!empty($lsp['nomor_sk'])) { ?>No. SK Lisensi: <b><?php echo e($lsp['nomor_sk']); ?></b><br><?php } ?>
					Masa Berlaku: <b><?php echo e(tgl_indo($lsp['masa_berlaku'])); ?></b>
				</p>
			</div>
		</div>
	</div>
</section>
<?php tema_footer(); ?>
