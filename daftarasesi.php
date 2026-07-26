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
		.contact-form .form-input{margin-bottom:16px}
		.contact-form .form-input label{display:block;margin-bottom:6px;font-weight:600}
		.contact-form .form-control.shape,
		.contact-form select.shape{margin-bottom:12px;height:auto;padding:10px 12px}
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
			
			<header class="top-head" data-sticky="true">
		    	<div class="container fluid-header">
			    	<!-- Logo start -->
			    	<div class="logo">
				    	<a href="index.php"><img alt="" src="images/logolsp.png" /></a>
				    </div>
				    <!-- Logo end -->
				    
					<div class="f-right responsive-nav">
						<!-- top navigation menu start -->
						<nav class="top-nav nav-animate to-bottom">
							<ul>
							<?php
							$sqlgetmenu="SELECT * FROM `menu` WHERE `menu_induk`='NULL'";
							$getmenu=$conn->query($sqlgetmenu);
							$nomu=1;
							while ($mu=$getmenu->fetch_assoc()){
								$sqlsubmenu0="SELECT * FROM `menu` WHERE `menu_induk`='$mu[id]'";
								$submenu0=$conn->query($sqlsubmenu0);
								$jumsub=$submenu0->num_rows;
								// tampil menu level 1
								if ($jumsub > 0){
									echo "<li><a href='#'>$mu[nama_menu]</a><ul>";
									while($smu=$submenu0->fetch_assoc()){
										$sqlsubmenu="SELECT * FROM `menu` WHERE `menu_induk`='$smu[id]'";
										$submenu=$conn->query($sqlsubmenu);
										$jumsubmenu=$submenu->num_rows;
										// tampil menu level 2
										if($jumsubmenu > 0){
											echo "<li><a href='#'>$smu[nama_menu]</a><ul>";
											while($smu2=$submenu->fetch_assoc()){
												$sqlsubmenu2="SELECT * FROM `menu` WHERE `menu_induk`='$smu2[id]'";
												$submenu2=$conn->query($sqlsubmenu2);
												$jumsubmenu2=$submenu2->num_rows;	
												// tampil menu level 3
												echo "<li><a href='$smu2[link]'>$smu2[nama_menu]</a></li>";
											}
											echo "</ul></li>";
										}else{
											echo "<li><a href='$smu[link]'>$smu[nama_menu]</a></li>";
										}
									}
									echo "</ul></li>";
								}else{
									echo "<li><a href='$mu[link]'>$mu[nama_menu]</a></li>";
								}
								$nomu++;
							}
							?>

							</ul>
						</nav>
						<!-- top navigation menu end -->
						    
					    <div class="f-right">
					    	<!-- top search start -->
						    <div class="top-search">
					    		<a href="#" class="main-color"><span class="fa fa-search"></span></a>
						    	<div class="search-box">
					    			<input type="text" name="t" placeHolder="Ketik dan tekan Enter..." />
						    	</div>
						    </div>
						    <!-- top search end -->

						    
					    </div>
					    
					</div>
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
				    						<label>Alamat<span class='red'>*</span></label><input type='text' name='alamat' placeholder='Alamat' class='form-control shape' required>
							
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