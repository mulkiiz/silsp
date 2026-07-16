<?php
require_once "config/tema.php";

tema_header('Tempat Uji Kompetensi');
tema_pagehero('Tempat Uji Kompetensi', 'Lokasi resmi pelaksanaan asesmen uji kompetensi yang telah diverifikasi.', 'TUK');
?>
<section class="section-tight">
	<div class="wrap">
		<?php
		$gettuk = $conn->query("SELECT * FROM `tuk` WHERE `aktif`='Y' ORDER BY `id` ASC");
		if ($gettuk->num_rows > 0) {
			while ($tk = $gettuk->fetch_assoc()) {
				$jt  = $conn->query("SELECT * FROM `tuk_jenis` WHERE `id`='" . $conn->real_escape_string($tk['jenis_tuk']) . "'")->fetch_assoc();
				$li  = $conn->query("SELECT * FROM `lsp` WHERE `id`='" . $conn->real_escape_string($tk['lsp_induk']) . "'")->fetch_assoc();
				$nsk = $conn->query("SELECT * FROM `skkni` WHERE `id`='" . $conn->real_escape_string($tk['id_skkni']) . "'")->fetch_assoc();
				$jml = $conn->query("SELECT COUNT(*) AS n FROM `jadwal_asesmen` WHERE `tempat_asesmen`='" . (int)$tk['id'] . "'")->fetch_assoc();
				$lokasi = tema_wilayah($tk['id_wilayah']);
		?>
		<div class="card">
			<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
				<div>
					<?php if ($jt && !empty($jt['jenis_tuk'])) { ?><span class="badge"><?php echo e($jt['jenis_tuk']); ?></span><?php } ?>
					<h3 style="font-size:20px;margin-top:10px"><?php echo e($tk['nama']); ?></h3>
				</div>
				<span class="pill pill-navy">Terjadwal <?php echo (int)$jml['n']; ?> asesmen</span>
			</div>
			<ul class="info-list" style="margin-top:14px">
				<li>
					<span>Alamat</span>
					<span><?php
						echo e($tk['alamat']);
						if (!empty($tk['kelurahan'])) echo ', ' . e($tk['kelurahan']);
						if ($lokasi) echo ', ' . e(implode(', ', $lokasi));
					?></span>
				</li>
				<?php if ($li) { ?>
				<li><span>LSP Induk</span><span><?php echo e($li['nama']); ?><?php if (!empty($li['jenis_lsp'])) echo ' (' . e($li['jenis_lsp']) . ')'; ?></span></li>
				<?php } ?>
				<?php if ($nsk && !empty($nsk['nama'])) { ?>
				<li><span>SKKNI</span><span><?php echo e($nsk['nama']); ?></span></li>
				<?php } ?>
				<?php if (!empty($tk['penanggungjawab'])) { ?>
				<li><span>Penanggung Jawab</span><span><?php echo e($tk['penanggungjawab']); ?></span></li>
				<?php } ?>
			</ul>
		</div>
		<?php
			}
		} else {
		?>
		<div class="empty">
			<b>Belum ada data Tempat Uji Kompetensi.</b>
		</div>
		<?php } ?>
	</div>
</section>
<?php tema_footer(); ?>
