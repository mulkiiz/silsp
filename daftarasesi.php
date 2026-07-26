<!DOCTYPE html>
<html>
	<?php
		require_once "config/koneksi.php";
		include "config/fungsi_indotgl.php";
	?>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<title>
		<?php 
			// data LSP
			$sqlgetdtlsp="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
			$getdtlsp=$conn->query($sqlgetdtlsp);
			$dtlsp=$getdtlsp->fetch_assoc();
			$sqlgetindentitasnya="SELECT * FROM `identitas` ORDER BY `id` ASC LIMIT 1";
			$getidentitasx=$conn->query($sqlgetindentitasnya);
			$iden=$getidentitasx->fetch_assoc();

			echo"$dtlsp[nama]";
		?>
		</title>
		<meta name="description" content="<?php echo "$dtlsp[nama]"; ?>">
		<meta name="author" content="IT-RAYS">
		
		<!-- Mobile Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
		
		<!-- Put favicon.ico and apple-touch-icon(s).png in the images folder -->
	    <link rel="shortcut icon" href="images/favicon.ico">
		    	
		<!-- CSS StyleSheets -->
		<link href='https://fonts.googleapis.com/css?family=Raleway:400,100,200,300,500,600,700,800,900' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" href="assets/css/assets.css">
		
		<link rel="stylesheet" href="assets/css/style.css">
		<link id="theme_css" rel="stylesheet" href="assets/css/light.css">
		
		<!-- REVOLUTION SLIDER STYLES -->
		<link rel="stylesheet" href="assets/revolution/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" type="text/css">
		<link rel="stylesheet" href="assets/revolution/css/settings.css" type="text/css">
		<link rel="stylesheet" href="assets/revolution/css/layers.css" type="text/css">
		<link rel="stylesheet" href="assets/revolution/css/navigation.css" type="text/css">
		<!--[if lt IE 9]>
	    	<script type="text/javascript" src="assets/js/html5.js"></script>
	    <![endif]-->
		
		<!-- Skin CSS file -->
		<link id="skin_css" rel="stylesheet" href="assets/css/skins/<?php echo $iden['skin_template']; ?>.css">
		<!-- CSS -->
		<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
		<!-- JS -->
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

		<style>
		/* Perapian form pendaftaran asesi */
		.contact-form .form-input{margin-bottom:0;padding:0}
		.contact-form .form-input label{display:block;margin:0 0 4px;font-weight:600;line-height:1.3}
		.contact-form .form-control.shape,
		.contact-form select.shape,
		.contact-form textarea.shape{margin-bottom:8px;height:auto;padding:9px 12px}
		.contact-form textarea.shape{min-height:78px;resize:vertical}
		.contact-form select.shape{width:100%}
		.contact-form .select2-container{width:100% !important;margin-bottom:12px}
		.contact-form .captcha-group{display:flex;align-items:stretch;gap:12px;flex-wrap:wrap;margin:4px 0 8px}
		.contact-form .captcha-group img{width:200px;height:50px;border:1px solid #e0e0e0;border-radius:8px;background:#fff;cursor:pointer;flex:0 0 auto}
		.contact-form .captcha-group .captcha-input{flex:1 1 200px;margin:0 !important}
		.contact-form .captcha-hint{display:block;font-size:12px;color:#8a8a8a;margin-bottom:14px}
		.contact-form .btn.main-bg.shape{padding:12px 34px;font-weight:600;letter-spacing:.5px}
		/* Footer menyesuaikan beranda */
		footer.ftr-site{background:#0f1c2e;color:#aab4c4;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif}
		footer.ftr-site .container{max-width:1080px;margin:0 auto;padding:0 22px}
		footer.ftr-site .ftr-grid{display:grid;grid-template-columns:2fr 1.2fr 1.2fr;gap:44px;padding:52px 0 40px}
		footer.ftr-site h4{font-family:Georgia,'Times New Roman',serif;color:#fff;font-size:16px;margin:0 0 14px}
		footer.ftr-site p,footer.ftr-site li{font-size:14px;line-height:1.8;color:#aab4c4}
		footer.ftr-site ul{list-style:none;margin:0;padding:0}
		footer.ftr-site a{color:#aab4c4;text-decoration:none}
		footer.ftr-site a:hover{color:#fff}
		footer.ftr-site .ftr-lic b{color:#f3ead2}
		footer.ftr-site .ftr-copy{border-top:1px solid rgba(255,255,255,.12);padding:18px 0;font-size:13px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
		footer.ftr-site .ftr-copy a{color:#8a95a8}
		@media(max-width:860px){footer.ftr-site .ftr-grid{grid-template-columns:1fr;gap:28px}}
		/* Header menyesuaikan beranda */
		header.nh-site{position:sticky;top:0;z-index:60;background:rgba(255,255,255,.97);border-bottom:1px solid #e5e1d8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif}
		header.nh-site .nh-nav{display:flex;align-items:center;gap:26px;height:66px;max-width:1080px;margin:0 auto;padding:0 22px}
		header.nh-site .nh-brand{display:flex;align-items:center;gap:11px;font-family:Georgia,serif;font-size:17px;font-weight:700;color:#1c2431;text-decoration:none}
		header.nh-site .nh-brand img{height:40px;width:auto}
		header.nh-site .nh-brand .nh-mark{width:38px;height:38px;border-radius:9px;background:#16283f;color:#f3ead2;display:flex;align-items:center;justify-content:center;font-size:15px;letter-spacing:1px}
		header.nh-site ul{display:flex;align-items:center;gap:4px;list-style:none;margin:0 0 0 auto;padding:0}
		header.nh-site ul li{position:relative}
		header.nh-site ul a{display:block;padding:8px 12px;font-size:14.5px;color:#5b6472;border-radius:8px;text-decoration:none}
		header.nh-site ul a:hover{color:#1c2431;background:#f7f6f2}
		header.nh-site li ul{display:none;position:absolute;top:calc(100% + 4px);right:0;left:auto;min-width:210px;background:#fff;border:1px solid #e5e1d8;border-radius:12px;box-shadow:0 14px 34px rgba(15,28,46,.14);padding:8px;flex-direction:column;align-items:stretch}
		header.nh-site li:hover>ul{display:flex}
		header.nh-site li ul::before{content:'Masuk sebagai';display:block;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#b9922e;padding:6px 12px 8px;border-bottom:1px solid #e5e1d8;margin-bottom:6px}
		header.nh-site li ul a{padding:9px 12px;font-size:14px;white-space:nowrap}
		header.nh-site .nh-login{margin-left:10px}
		header.nh-site .nh-login>a{border:1px solid #e5e1d8;border-radius:10px;padding:8px 16px;color:#1c2431;font-weight:600}
		header.nh-site .nh-login>a:hover{border-color:#b9922e}
		header.nh-site .nh-burger{display:none;margin-left:auto;cursor:pointer;padding:8px}
		header.nh-site .nh-burger span{display:block;width:22px;height:2px;background:#1c2431;margin:5px 0;border-radius:2px}
		header.nh-site #nh-toggle{display:none}
		@media(max-width:860px){
			header.nh-site .nh-burger{display:block}
			header.nh-site ul{display:none;position:absolute;top:66px;left:0;right:0;background:#fff;border-bottom:1px solid #e5e1d8;flex-direction:column;align-items:stretch;padding:10px 16px 16px;margin:0}
			header.nh-site #nh-toggle:checked~ul{display:flex}
			header.nh-site li ul{display:flex;position:static;border:0;box-shadow:none;padding-left:16px}
			header.nh-site .nh-login{margin:8px 0 0}
		}
		</style>

	</head>
	<body>

		<script>
		$(document).ready(function() {
		$('#wilujikom').select2({
			placeholder: "--Pilih Wilayah Tempat Uji Kompetensi--",
			allowClear: true,
			width: '100%'
		});
		});
		</script>

		<div class="pageWrapper animsition">
			
			<?php if (!function_exists('ftr_e')) { function ftr_e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
$nh_logo = file_exists(__DIR__ . '/images/logolsp.png'); ?>
			<header class="nh-site">
				<div class="nh-nav">
					<a class="nh-brand" href="index.php">
						<?php if ($nh_logo) { ?><img src="images/logolsp.png" alt="Logo <?php echo ftr_e($dtlsp['nama']); ?>"><?php } else { ?><span class="nh-mark">LSP</span><?php } ?>
						<span><?php echo ftr_e($dtlsp['nama']); ?></span>
					</a>
					<label class="nh-burger" for="nh-toggle" aria-label="Menu"><span></span><span></span><span></span></label>
					<input type="checkbox" id="nh-toggle">
					<ul>
						<?php
						// navigasi dari tabel menu; item bersubmenu (Login) dirender paling kanan
						$nh_dd = array();
						$nhm = $conn->query("SELECT * FROM `menu` WHERE `menu_induk`='NULL'");
						while ($mu = $nhm->fetch_assoc()) {
							$sub = $conn->query("SELECT * FROM `menu` WHERE `menu_induk`='$mu[id]'");
							if ($sub->num_rows > 0) {
								$nh_dd[] = array('induk' => $mu, 'sub' => $sub->fetch_all(MYSQLI_ASSOC));
							} else {
								echo "<li><a href='" . ftr_e($mu['link']) . "'>" . ftr_e($mu['nama_menu']) . "</a></li>";
							}
						}
						foreach ($nh_dd as $md) {
							echo "<li class='nh-login'><a href='#'>" . ftr_e($md['induk']['nama_menu']) . " &#9662;</a><ul>";
							foreach ($md['sub'] as $smu) {
								echo "<li><a href='" . ftr_e($smu['link']) . "'>" . ftr_e($smu['nama_menu']) . "</a></li>";
							}
							echo "</ul></li>";
						}
						?>
					</ul>
				</div>
			</header>
		    		    
		    <div id="contentWrapper">
		    
		    	<div class="pageContent">
		    		
		    		<div class="page-title title-1">
						<div class="container">
							<div class="row">
								<h1>Pendaftaran Peserta (Asesi)</h1>
								<h3>Formulir pendaftaran akun peserta (asesi) uji kompetensi sertifikasi profesi</h3>
								
								<div class="breadcrumbs">
									<a href="index.php">Beranda</a><i class="fa fa-long-arrow-right main-color"></i><span>Pendaftaran Pengusul</span>
								</div>
								
							</div>
						</div>
					</div>
					
					<div class="section">
						<div class="container">
							<div class="row">
								<div class="col-md-7 contact-form">
				    				<div class="heading">
										<h3 class="uppercase head-6"><span class="main-color">Pendaftaran</span> Akun Asesi</h3>
									</div>
									<?php
		                		$sql="SELECT * FROM `data_wilayah`";
						echo "<form action='pendaftaran.php' method='post'>
							<div class='form-input'>
				    						<label>Nama Lengkap<span class='red'>*</span></label><input type='text' name='nama' placeholder='Nama Lengkap' class='form-control shape' required>
							</div>";
							if($dtlsp['jenis_lsp']=='P1-LDP'){
								echo "<div class='form-input'>
												<label>No. Induk<span class='red'></span></label><input type='text' name='no_induk' placeholder='Nomor Induk/ NIS/ NIM/ NPM' class='form-control shape' >
								</div>";
							}
							echo "<div class='form-input'>
				    						<label>Alamat Email<span class='red'></span></label><input type='email' name='email' placeholder='Alamat Email' class='form-control shape' >
							</div>
							<div class='form-input'>
				    						<label>Nomor HP<span class='red'>*</span></label><input type='text' name='no_hp' placeholder='Nomor HP' maxlength='14' class='form-control shape' required>
							</div>
							<div class='form-input'>
				    						<label>Nomor KTP/NIK<span class='red'>*</span></label><input type='text' name='no_ktp' placeholder='Nomor KTP/NIK' class='form-control shape' maxlength='16' required>
							</div>
							<div class='form-input'>
				    						<label>Alamat<span class='red'>*</span></label><textarea name='alamat' placeholder='Alamat lengkap (jalan, nomor, RT/RW, dusun/kelurahan)' class='form-control shape' rows='3' required></textarea>
							
							<select name='propinsi' class='form-control shape'  id='propinsi'>
								<option>Pilih Provinsi</option>";
							$sql="SELECT * FROM  `data_wilayah` WHERE  id_level_wil='1' AND id_induk_wilayah!='NULL' ORDER BY id_wil ASC";
							$tampil=$conn->query($sql);
							while($rr=$tampil->fetch_assoc()){
								echo "<option value='$rr[id_wil]'>$rr[nm_wil]</option>";
							}
							echo"</select>
							<select name='kota' class='form-control shape' id='kota'>";
							echo"<option>Pilih Kota/Kabupaten</option>";
							echo"</select>
							<select name='kecamatan' class='form-control shape' id='kecamatan'>";
							echo"<option>Pilih Kecamatan</option>";
							echo"</select>
							<select name='kelurahan' class='form-control shape' id='kelurahan'>";
							echo"<option>Pilih Kelurahan</option>";
							echo"</select>
							<div class='form-input'>
				    				<label>Di wilayah mana Anda menginginkan Uji Kompetensi?<span class='red'>*</span></label>
								<select name='wil_ujikom' class='form-control shape select2'  id='wilujikom'>";
								$sqlwilukom="SELECT DISTINCT `data_wilayah`.`id_induk_wilayah` FROM `tuk` JOIN `data_wilayah` ON `tuk`.`id_wilayah`=`data_wilayah`.`id_wil` ORDER BY `data_wilayah`.`id_induk_wilayah` ASC";
								$tampilukom=$conn->query($sqlwilukom);
								while($rwu=$tampilukom->fetch_assoc()){
									$sqlgetkotwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$rwu[id_induk_wilayah]'";
									$getkotwil2=$conn->query($sqlgetkotwil2);
									$kotwil2=$getkotwil2->fetch_assoc();
									echo "<option value='$kotwil2[id_wil]'>$kotwil2[nm_wil]</option>";
								}
								echo"</select>
							</div>";
							if ($dtlsp['jenis_lsp']=='P1-LDP' OR $dtlsp['jenis_lsp']=='P2'){
								echo "<div class='form-input'>
								<label>Batch / Grup/ Program Studi/ Kompetensi Keahlian<span class='red'>*</span></label>
									<select name='grup' class='form-control shape'  id='grup'>
									<option>Pilih Grup/ Propgram Studi/ Kompetensi Keahliah</option>";
									$sqlgrup="SELECT `id`, `grup` FROM  `asesi_grup` ORDER BY `id` ASC";
									$grup=$conn->query($sqlgrup);
									while($grp=$grup->fetch_assoc()){
										echo "<option value='$grp[id]'>$grp[grup]</option>";
									}
									echo"</select>
								</div>";
							}
							echo "<label>Kode Keamanan<span class='red'>*</span></label>
							<div class='captcha-group'>
								<img src='captcha.php' alt='CAPTCHA' title='Klik untuk memuat kode baru' onclick=\"this.src='captcha.php?'+Date.now()\">
								<input required type='text' name='kode' class='form-control shape captcha-input' placeholder='Ketik kode pada gambar' autocomplete='off'>
							</div>
							<span class='captcha-hint'>Klik gambar untuk memuat kode baru.</span>
							</div>

							<input type='submit' value='DAFTAR' class='btn btn-md main-bg shape'>
						</form>";
									?>

				    			</div>
				    			
					    		<div class="col-md-5">
									
									<div class="msg-box warning-box shape">
										<h4>Anda Perlu Tahu:</h4>
										<p>Peserta uji kompetensi dapat secara mandiri melakukan pendaftaran melalui laman ini. Setelah melakukan pendaftaran, periksa inbox (kotak masuk) email anda, bila tidak terdapat pada inbox email anda silahkan periksa di SPAM email anda</p>
									</div>
									
									<p>Akun peserta hanya satu untuk satu Nomor KTP/NIK. Akun dapat digunakan untuk mendaftar pada satu atau lebih skema uji kompetensi</p>
					    			
					    			<div class="panel-group accordion style-3 shape" id="accordion-5" role="tablist">

									<?php
									$nofq=1;
									$sqlgetkategoriid="SELECT * FROM `frontpage_kategori` WHERE `kategori`='faq'";
									$getkategoriid=$conn->query($sqlgetkategoriid);
									$katid=$getkategoriid->fetch_assoc();

									$sqlgetfaq="SELECT * FROM `frontpage` WHERE `kategori`='$katid[id]'";
									$getfaq=$conn->query($sqlgetfaq);
									while($fq=$getfaq->fetch_assoc()){
										echo "<div class='panel'>
											<div class='panel-heading' role='tab' id='heading-$nofq'>
												<h4 class='panel-title'>
													<a role='button' class='shape' data-toggle='collapse' data-parent='#accordion-5' href='#acc-$nofq' aria-expanded='true' aria-controls='acc-$nofq'><i class='fa fa-desktop main-color'></i>$fq[judul]</a>
												</h4>
											</div>
											<div id='acc-1' class='panel-collapse collapse in' role='tabpanel' aria-labelledby='heading-$nofq'>
												<div class='panel-body'>
													<p>$fq[konten]</p>
												</div>
											</div>
										</div>";
									$nofq++;
									}
									?>

									</div>
									
				    			</div>
			    			
							</div>
						</div>
					</div>
					
					
					
			    </div>			    
		    	
		    	<!-- Footer start -->
<?php
// footer baru menyesuaikan beranda (self-contained)
$ftr_lok = array();
$ftr_idw = $conn->real_escape_string((string)$dtlsp['id_wilayah']);
for ($i = 0; $i < 3 && $ftr_idw !== ''; $i++) {
    $w = $conn->query("SELECT * FROM `data_wilayah` WHERE `id_wil`='$ftr_idw'")->fetch_assoc();
    if (!$w) break;
    $ftr_lok[] = trim($w['nm_wil']);
    $ftr_idw = $conn->real_escape_string((string)$w['id_induk_wilayah']);
}
if (!function_exists('ftr_e')) { function ftr_e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
?>
<footer class="ftr-site">
  <div class="container">
    <div class="ftr-grid">
      <div>
        <h4><?php echo ftr_e($dtlsp['nama']); ?></h4>
        <p><?php
          echo ftr_e($dtlsp['alamat']);
          if ($ftr_lok) echo '<br>' . ftr_e(implode(', ', $ftr_lok));
          if (!empty($dtlsp['kodepos'])) echo '<br>Kode Pos: ' . ftr_e($dtlsp['kodepos']);
        ?></p>
      </div>
      <div class="ftr-lic">
        <h4>Lisensi BNSP</h4>
        <p>No. Lisensi: <b><?php echo ftr_e($dtlsp['no_lisensi']); ?></b><br>
        <?php if (!empty($dtlsp['nomor_sk'])) echo 'No. SK: <b>' . ftr_e($dtlsp['nomor_sk']) . '</b><br>'; ?>
        Berlaku s.d. <b><?php echo ftr_e(tgl_indo($dtlsp['masa_berlaku'])); ?></b></p>
      </div>
      <div>
        <h4>Kontak &amp; Portal</h4>
        <ul>
          <?php if (!empty($dtlsp['email'])) echo '<li>Email: <a href="mailto:' . ftr_e($dtlsp['email']) . '">' . ftr_e($dtlsp['email']) . '</a></li>'; ?>
          <?php if (!empty($dtlsp['telepon']) && $dtlsp['telepon'] != '-') echo '<li>Telepon: ' . ftr_e($dtlsp['telepon']) . '</li>'; ?>
          <?php if (!empty($dtlsp['wa']) && $dtlsp['wa'] != '-') echo '<li>WhatsApp: <a href="https://wa.me/' . ftr_e(preg_replace('/\D/', '', $dtlsp['wa'])) . '">' . ftr_e($dtlsp['wa']) . '</a></li>'; ?>
          <li style="margin-top:10px"><a href="index.php">Beranda</a> &middot; <a href="skema.php">Skema</a> &middot; <a href="jadwal.php">Jadwal</a></li>
        </ul>
      </div>
    </div>
    <div class="ftr-copy">
      <span>&copy; <?php echo date('Y'); ?> <?php echo ftr_e($dtlsp['nama']); ?>. Seluruh hak cipta dilindungi.</span>
      <span><a href="faq.php">FAQ</a> &middot; <a href="pengaduan.php">Pengaduan</a> &middot; <a href="telusursertifikat.php">Telusur Sertifikat</a></span>
    </div>
  </div>
</footer>
<!-- Footer end -->
		    </div>
		</div>
		
		    	
		<!-- Back to top Link -->
	    <a id="to-top"><span class="fa fa-chevron-up shape main-bg"></span></a>


	    <!-- Load JS plugins file -->
 		<script type="text/javascript" src="assets/js/assets.min.js"></script>
 		
 		<!-- SLIDER REVOLUTION  -->
		<script type="text/javascript" src="assets/revolution/js/jquery.themepunch.tools.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
		
		<!-- SLIDER REVOLUTION 5.0 EXTENSIONS  
			(Load Extensions only on Local File Systems !  +
			The following part can be removed on Server for On Demand Loading) -->
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.actions.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.migration.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
		<script type="text/javascript" src="assets/revolution/js/extensions/revolution.extension.video.min.js"></script>
		<!-- END SLIDER REVOLUTION 5.0 EXTENSIONS -->
		<script type="text/javascript">
			var tpj=jQuery;			
			var revapi4;
			tpj(window).load(function() {
				if(tpj("#slider").revolution == undefined){
					revslider_showDoubleJqueryError("#rev_slider_4_1");
				}else{
					revapi4 = tpj("#slider").show().revolution({
						sliderType:"standard",
						jsFileLocation:"assets/revolution/js/",
						sliderLayout:"fullscreen",
						dottedOverlay:"none",
						delay:9000,
						navigation: {
							keyboardNavigation:"off",
							keyboard_direction: "horizontal",
							mouseScrollNavigation:"off",
							onHoverStop:"off",
							touch:{
								touchenabled:"on",
								swipe_threshold: 75,
								swipe_min_touches: 1,
								swipe_direction: "horizontal",
								drag_block_vertical: false
							}
							,
							arrows: {
								style:"zeus",
								enable:true,
								hide_onmobile:true,
								hide_under:600,
								hide_onleave:true,
								hide_delay:200,
								hide_delay_mobile:1200,
								tmp:'<div class="tp-title-wrap">  	<div class="tp-arr-imgholder"></div> </div>',
								left: {
									h_align:"left",
									v_align:"center",
									h_offset:30,
									v_offset:0
								},
								right: {
									h_align:"right",
									v_align:"center",
									h_offset:30,
									v_offset:0
								}
							}
						},
						viewPort: {
							enable:true,
							outof:"pause",
							visible_area:"80%"
						},
						responsiveLevels:[1240,1024,778,480],
						gridwidth:[1240,1024,778,480],
						gridheight:[600,600,500,400],
						lazyType:"none",
						parallax: {
							type:"mouse",
							origo:"slidercenter",
							speed:2000,
							levels:[2,3,4,5,6,7,12,16,10,50],
						},
						shadow:0,
						spinner:"off",
						stopLoop:"off",
						stopAfterLoops:-1,
						stopAtSlide:-1,
						shuffle:"off",
						autoHeight:"off",
						hideThumbsOnMobile:"off",
						hideSliderAtLimit:0,
						hideCaptionAtLimit:0,
						hideAllCaptionAtLilmit:0,
						debugMode:false,
						fallbacks: {
							simplifyAll:"off",
							nextSlideOnWindowFocus:"off",
							disableFocusListener:false,
						}
					});
					
					revapi4.bind("revolution.slide.onchange",function (e,data) {
					if($('.top-head').hasClass('transparent') || $('.top-head').hasClass('boxed-transparent')){
						if($('#slider ul > li').eq(data.slideIndex-1).hasClass('dark') ){
							$('.top-head').removeClass('not-dark');
							$('.top-head').addClass('dark');
							var logo = $('.logo').find('img').attr('src').replace("logo.png", "logo-light.png");
							$('.logo').find('img').attr('src',logo);
						} else {
							$('.top-head').removeClass('dark');
							$('.top-head').addClass('not-dark');
							var logo = $('.logo').find('img').attr('src').replace("logo-light.png", "logo.png");
							$('.logo').find('img').attr('src',logo);
						}
						if($('.top-head').hasClass('sticky-nav')){
							var logo = $('.logo').find('img').attr('src').replace("logo-light.png", "logo.png");
							$('.logo').find('img').attr('src',logo);
						}
					}
	            });
				}
			});	/*ready*/
		</script>

<!-- Script untuk Mengontrol Dropdown List Kode Perguruan Tinggi-->
<script type="text/javascript">
var htmlobjek;
$(document).ready(function(){
//apabila terjadi event onchange terhadap object <select id=kodept>
$("#kodept").change(function(){
var kodept = $("#kodept").val();
$.ajax({
url: "config/getkodept.php",
data: "kodept="+kodept,
cache: false,
success: function(msg){
//jika data sukses diambil dari server kita tampilkan
//di <select id=prodipt>
$("#prodipt").html(msg);
}
});
});


$("#prodipt").change(function(){
var prodipt = $("#prodipt").val();
$.ajax({
url: "config/getsubprodipt.php",
data: "prodipt="+prodipt,
cache: false,
success: function(msg){
//jika data sukses diambil dari server kita tampilkan
//di <select id=subprodipt>
$("#subprodipt").html(msg);
}
});
});
});


var htmlobjek;
$(document).ready(function(){
//apabila terjadi event onchange terhadap object <select id=propinsi>
	$("#propinsi").change(function(){
	  var propinsi = $("#propinsi").val();
	  $.ajax({
		url: "config/getkota.php",
		data: "propinsi="+propinsi,
		cache: false,
		success: function(msg){
			//jika data sukses diambil dari server kita tampilkan
			//di <select id=kota>
			$("#kota").html(msg);
		}
	  });
	});

	$("#kota").change(function(){
	  var kota = $("#kota").val();
	  $.ajax({
		url: "config/getkecamatan.php",
		data: "kota="+kota,
		cache: false,
		success: function(msg){
			//jika data sukses diambil dari server kita tampilkan
			//di <select id=kecamatan>
			$("#kecamatan").html(msg);
		}
	  });
	});

	$("#kecamatan").change(function(){
	  var kecamatan = $("#kecamatan").val();
	  $.ajax({
		url: "config/getkelurahan.php",
		data: "kecamatan="+kecamatan,
		cache: false,
		success: function(msg){
			//jika data sukses diambil dari server kita tampilkan
			//di <select id=kelurahan>
			$("#kelurahan").html(msg);
		}
	  });
	});
});


var htmlobjek;
$(document).ready(function(){
//apabila terjadi event onchange terhadap object <select id=skkni>
$("#skkni").change(function(){
var skkni = $("#skkni").val();
$.ajax({
url: "config/getunitkompetensi.php",
data: "skkni="+skkni,
cache: false,
success: function(msg){
//jika data sukses diambil dari server kita tampilkan
//di <select id=unitkompetensi>
$("#unitkompetensi").html(msg);
}
});
});


$("#unitkompetensi").change(function(){
var unitkompetensi = $("#unitkompetensi").val();
$.ajax({
url: "config/getelemenkompetensi.php",
data: "unitkompetensi="+unitkompetensi,
cache: false,
success: function(msg){
//jika data sukses diambil dari server kita tampilkan
//di <select id=elemenkompetensi>
$("#elemenkompetensi").html(msg);
}
});
});
});

</script>
<!-- //js-scripts -->
				
		<!-- general script file -->
		<script type="text/javascript" src="assets/js/script.js"></script>
		
	</body>
</html>