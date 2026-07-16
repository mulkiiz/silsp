<?php
require_once "config/tema.php";

tema_header('Jadwal Asesmen');
tema_pagehero('Jadwal Asesmen', 'Agenda penyelenggaraan uji kompetensi yang dapat Anda ikuti.', 'Jadwal');

// Peta metode pelaksanaan uji (kolom pelaksanaan_uji).
$peta_metode = array(
	'1' => 'Luring (Offline)',
	'2' => 'Daring (Online) / SJJ',
	'3' => 'Luring & Paperless (Hybrid)',
	'4' => 'Luring di Tempat Kerja (Onsite)',
);
?>
<section class="section-tight">
	<div class="wrap">
		<?php
		$getevent = $conn->query("SELECT DISTINCT `id_event`,`tgl_asesmen` FROM `jadwal_asesmen` ORDER BY `tgl_asesmen` DESC LIMIT 100");
		if ($getevent && $getevent->num_rows > 0) {
		?>
		<div class="tbl-scroll">
		<table class="tbl">
			<tr><th>Kegiatan</th><th>Skema</th><th>Tanggal</th><th>Tempat Uji Kompetensi</th><th>Metode</th></tr>
			<?php
			while ($ev = $getevent->fetch_assoc()) {
				$idev = $conn->real_escape_string($ev['id_event']);
				$jd = $conn->query("SELECT * FROM `jadwal_asesmen` WHERE `id_event`='$idev'")->fetch_assoc();
				if (!$jd) continue;

				$skj = $conn->query("SELECT `judul` FROM `skema_kkni` WHERE `id`='" . $conn->real_escape_string($jd['id_skemakkni']) . "'")->fetch_assoc();
				$tkj = $conn->query("SELECT `nama`,`alamat` FROM `tuk` WHERE `id`='" . $conn->real_escape_string($jd['tempat_asesmen']) . "'")->fetch_assoc();

				if (empty($jd['nama_kegiatan'])) {
					$nama_kegiatan = $jd['periode'] . ' ' . $jd['tahun'] . ' Gelombang ' . $jd['gelombang'];
				} else {
					$nama_kegiatan = $jd['nama_kegiatan'] . ' (' . $jd['periode'] . '-' . $jd['gelombang'] . ')';
				}
				$metode = isset($peta_metode[$jd['pelaksanaan_uji']]) ? $peta_metode[$jd['pelaksanaan_uji']] : $peta_metode['1'];

				$tanggal = tgl_indo($jd['tgl_asesmen']);
				if (!empty($jd['tgl_asesmen_akhir']) && $jd['tgl_asesmen_akhir'] != $jd['tgl_asesmen'] && $jd['tgl_asesmen_akhir'] != '0000-00-00') {
					$tanggal .= ' s.d. ' . tgl_indo($jd['tgl_asesmen_akhir']);
				}
				if (!empty($jd['jam_asesmen'])) $tanggal .= ', pukul ' . $jd['jam_asesmen'];
			?>
			<tr>
				<td><?php echo e($nama_kegiatan); ?></td>
				<td><?php echo e($skj ? $skj['judul'] : '-'); ?></td>
				<td><?php echo e($tanggal); ?></td>
				<td><?php
					if ($tkj) {
						echo '<b>' . e($tkj['nama']) . '</b><br><span style="color:var(--ink-soft)">' . e($tkj['alamat']) . '</span>';
					} else {
						echo e($jd['tempat_asesmen']);
					}
				?></td>
				<td><?php echo e($metode); ?></td>
			</tr>
			<?php } ?>
		</table>
		</div>
		<?php } else { ?>
		<div class="empty">
			<b>Belum ada jadwal asesmen.</b>
			Daftarkan diri Anda terlebih dahulu — kami akan menghubungi Anda begitu jadwal tersedia.
			<div style="margin-top:18px"><a class="btn btn-gold" href="daftarasesi.php">Daftar Uji Kompetensi</a></div>
		</div>
		<?php } ?>
	</div>
</section>
<?php tema_footer(); ?>
