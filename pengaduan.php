<?php
require_once "config/tema.php";

tema_header('Pengaduan');
tema_pagehero('Layanan Pengaduan Masyarakat', 'Sampaikan keluhan atau ketidaksesuaian pelayanan sertifikasi.', 'Pengaduan');
?>
<section class="section-tight">
	<div class="wrap">
		<div class="form-grid">
			<div class="card form-card">
				<h3 style="font-size:19px">Formulir Pengaduan</h3>
				<form action="pengaduansend.php" method="post">
					<label>Nama Lengkap <span class="req">*</span></label>
					<input type="text" name="nama" placeholder="Nama lengkap Anda" required>

					<label>Alamat Email</label>
					<input type="email" name="email" placeholder="nama@email.com">

					<label>Nomor HP <span class="req">*</span></label>
					<input type="text" name="no_hp" maxlength="14" placeholder="08xxxxxxxxxx" required>

					<label>Sebagai siapa Anda mengirimkan pengaduan? <span class="req">*</span></label>
					<select name="jenis_responden" required>
						<option value="">--pilih--</option>
						<option value="Peserta">Peserta</option>
						<option value="Asesor">Asesor</option>
						<option value="Masyarakat">Masyarakat Umum</option>
					</select>

					<label>Pesan Aduan <span class="req">*</span></label>
					<textarea name="aduan" placeholder="Tulis pesan aduan Anda" required></textarea>

					<label>Kode Keamanan <span class="req">*</span></label>
					<img src="captcha.php" alt="CAPTCHA" class="captcha-img">
					<input type="text" name="kode" placeholder="Ketik kode pada gambar" required>

					<button type="submit" class="btn btn-gold">Kirim Aduan</button>
				</form>
			</div>
			<div class="note-box">
				<h4>Anda perlu tahu</h4>
				<p>Layanan ini menampung pengaduan dari asesi, asesor, dan masyarakat
				atas ketidaksesuaian atau keluhan pelayanan lembaga sertifikasi.</p>
				<p style="margin-top:10px">Setelah mengirim aduan, periksa kotak masuk email Anda untuk menerima
				bukti pengaduan. Bila tidak ada, periksa folder SPAM.</p>
			</div>
		</div>
	</div>
</section>
<?php tema_footer(); ?>
