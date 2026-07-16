<?php
require_once "config/tema.php";

tema_header('Telusur Sertifikat');
tema_pagehero('Penelusuran Sertifikat', 'Periksa keabsahan sertifikat kompetensi peserta (asesi).', 'Telusur Sertifikat');
?>
<section class="section-tight">
	<div class="wrap">
		<div class="form-grid">
			<div>
				<?php
				if (isset($_POST['no_ktp'])) {
					$no_ktp    = addslashes($_POST['no_ktp']);
					$tgl_lahir = addslashes($_POST['tgl_lahir']);

					if (is_numeric($no_ktp)) {
						$getcert = $conn->query(
							"SELECT * FROM `sertifikat`
							 RIGHT JOIN `asesi` ON `asesi`.`no_pendaftaran`=`sertifikat`.`id_asesi`
							 RIGHT JOIN `skema_kkni` ON `sertifikat`.`id_skemakkni`=`skema_kkni`.`id`
							 WHERE `asesi`.`no_ktp`='$no_ktp' AND `asesi`.`tgl_lahir`='$tgl_lahir'
							 ORDER BY `sertifikat`.`id_asesi` DESC"
						);
						if ($getcert && $getcert->num_rows > 0) {
							echo '<div class="sec-head" style="margin-bottom:18px"><span class="tag">Hasil Penelusuran</span><h2 style="font-size:22px">Sertifikat ditemukan</h2></div>';
							while ($ct = $getcert->fetch_assoc()) {
				?>
				<div class="cert-card">
					<h3><?php echo e($ct['nama']); ?></h3>
					<p>
						Skema: <b><?php echo e($ct['judul']); ?></b><br>
						<?php if (!empty($ct['no_blangko'])) { ?>No. Blangko: <b><?php echo e($ct['no_blangko']); ?></b><br><?php } ?>
						No. Sertifikat: <b><?php echo e($ct['no_sertifikat']); ?></b><br>
						No. Registrasi: <b><?php echo e($ct['no_registrasisertifikat']); ?></b><br>
						<?php if (!empty($ct['tgl_terbit'])) { ?>Tanggal Terbit: <b><?php echo e($ct['tgl_terbit']); ?></b><br><?php } ?>
						<?php if (!empty($ct['masa_berlaku'])) { ?>Masa Berlaku: <b><?php echo e($ct['masa_berlaku']); ?></b><?php } ?>
					</p>
				</div>
				<?php
							}
						} else {
				?>
				<div class="empty" style="margin-bottom:22px">
					<b>Data sertifikat tidak ditemukan.</b>
					Periksa kembali Nomor KTP/NIK dan tanggal lahir yang Anda masukkan.
				</div>
				<?php
						}
					} else {
				?>
				<div class="empty" style="margin-bottom:22px">
					<b>NIK tidak valid.</b>
					Nomor KTP/NIK hanya berisi angka.
				</div>
				<?php
					}
					echo '<a class="btn btn-ghost" href="telusursertifikat.php">&larr; Kembali ke Pencarian</a>';
				} else {
				?>
				<div class="card form-card">
					<h3 style="font-size:19px">Formulir Penelusuran</h3>
					<form action="telusursertifikat.php" method="post">
						<label>Nomor KTP / NIK <span class="req">*</span></label>
						<input type="text" name="no_ktp" maxlength="16" pattern="[0-9]{6,16}" placeholder="16 digit NIK" required>
						<label>Tanggal Lahir <span class="req">*</span></label>
						<input type="date" name="tgl_lahir" required>
						<button type="submit" class="btn btn-gold">Telusuri Sertifikat</button>
					</form>
				</div>
				<?php } ?>
			</div>
			<div class="note-box">
				<h4>Anda perlu tahu</h4>
				<p>Penelusuran menggunakan No. KTP/NIK — pastikan NIK Anda terdaftar
				di <?php echo e($GLOBALS['tema_lsp']['nama']); ?>.</p>
				<p style="margin-top:10px">Satu Nomor KTP/NIK dapat memiliki beberapa data sertifikat kompetensi
				apabila Anda mengikuti lebih dari satu skema sertifikasi profesi.</p>
			</div>
		</div>
	</div>
</section>
<?php tema_footer(); ?>
