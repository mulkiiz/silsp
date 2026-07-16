<?php
require_once "config/tema.php";

tema_header('FAQ');
tema_pagehero('Pertanyaan yang Sering Diajukan', 'Jawaban atas pertanyaan umum seputar sertifikasi kompetensi.', 'FAQ');
?>
<section class="section-tight">
	<div class="wrap" style="max-width:820px">
		<?php
		// Konten FAQ dikelola dari dashboard admin (tabel frontpage,
		// kategori 'faq'). Kolom `konten` berisi HTML dari editor.
		$kat = $conn->query("SELECT * FROM `frontpage_kategori` WHERE `kategori`='faq'")->fetch_assoc();
		$ada = false;
		if ($kat) {
			$getfaq = $conn->query("SELECT * FROM `frontpage` WHERE `kategori`='" . (int)$kat['id'] . "'");
			$no = 1;
			while ($fq = $getfaq->fetch_assoc()) {
				$ada = true;
		?>
		<details class="acc"<?php echo $no == 1 ? ' open' : ''; ?>>
			<summary><?php echo e($fq['judul']); ?></summary>
			<div class="acc-body"><?php echo $fq['konten']; ?></div>
		</details>
		<?php
				$no++;
			}
		}
		if (!$ada) {
		?>
		<div class="empty">
			<b>Belum ada konten FAQ.</b>
			Silakan lengkapi melalui dashboard administrator.
		</div>
		<?php } ?>

		<p style="margin-top:26px;font-size:14.5px;color:var(--ink-soft)">
			Tidak menemukan jawaban? Sampaikan lewat <a href="pengaduan.php" style="color:var(--gold);font-weight:600">layanan pengaduan</a>.
		</p>
	</div>
</section>
<?php tema_footer(); ?>
