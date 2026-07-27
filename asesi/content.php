<?php
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
include "../config/fungsi_combobox.php";
include "../config/class_paging.php";
include "../config/fungsi_rupiah.php";
include "../classes/class.phpmailer.php";
//ini_set('display_errors',1); 
//error_reporting(E_ALL);
function getBrowser() { 
	$u_agent = $_SERVER['HTTP_USER_AGENT'];
	$bname = 'Unknown';
	$platform = 'Unknown';
	$version= "";
  
	//First get the platform?
	if (preg_match('/linux/i', $u_agent)) {
	  $platform = 'linux';
	}elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
	  $platform = 'mac';
	}elseif (preg_match('/windows|win32/i', $u_agent)) {
	  $platform = 'windows';
	}
  
	// Next get the name of the useragent yes seperately and for good reason
	if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){
	  $bname = 'Internet Explorer';
	  $ub = "MSIE";
	}elseif(preg_match('/Firefox/i',$u_agent)){
	  $bname = 'Mozilla Firefox';
	  $ub = "Firefox";
	}elseif(preg_match('/OPR/i',$u_agent)){
	  $bname = 'Opera';
	  $ub = "Opera";
	}elseif(preg_match('/Chrome/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
	  $bname = 'Google Chrome';
	  $ub = "Chrome";
	}elseif(preg_match('/Safari/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
	  $bname = 'Apple Safari';
	  $ub = "Safari";
	}elseif(preg_match('/Netscape/i',$u_agent)){
	  $bname = 'Netscape';
	  $ub = "Netscape";
	}elseif(preg_match('/Edge/i',$u_agent)){
	  $bname = 'Edge';
	  $ub = "Edge";
	}elseif(preg_match('/Trident/i',$u_agent)){
	  $bname = 'Internet Explorer';
	  $ub = "MSIE";
	}
  
	// finally get the correct version number
	$known = array('Version', $ub, 'other');
	$pattern = '#(?<browser>' . join('|', $known) .
  ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
	if (!preg_match_all($pattern, $u_agent, $matches)) {
	  // we have no matching number just continue
	}
	// see how many we have
	$i = count($matches['browser']);
	if ($i != 1) {
	  //we will have two since we are not using 'other' argument yet
	  //see if version is before or after the name
	  if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
		  $version= $matches['version'][0];
	  }else {
		  $version= $matches['version'][1];
	  }
	}else {
	  $version= $matches['version'][0];
	}
  
	// check if we have a number
	if ($version==null || $version=="") {$version="?";}
  
	return array(
	  'userAgent' => $u_agent,
	  'name'      => $bname,
	  'version'   => $version,
	  'platform'  => $platform,
	  'pattern'    => $pattern
	);
} 
  
// now try it
$ua=getBrowser();
//$yourbrowser= "Browser Anda: " . $ua['name'] . " " . $ua['version'] . " on " .$ua['platform'] . " reports: <br >" . $ua['userAgent'];
$yourbrowser= $ua['name'];
$yourbrowser2= $ua['platform'];
//==================================
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];
// data LSP
$sqlgetdtlsp="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
$getdtlsp=$conn->query($sqlgetdtlsp);
$dtlsp=$getdtlsp->fetch_assoc();
// cek apakah LSP Kontruksi
$sqlakunpupr="SELECT * FROM `user_pupr`";
$akunpupr=$conn->query($sqlakunpupr);
$pupr=$akunpupr->num_rows;
// Bagian Home
if ($_GET['module']=='home'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$getasesi=$conn->query($sqlasesi);
$as=$getasesi->fetch_assoc();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Dashboard
        <small>Sistem Informasi Lembaga Sertifikasi Profesi</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Dashboard</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
	<h3>Selamat Datang $as[nama]</h3>
	<p>Terimakasih telah bergabung menjadi Asesi dengan Lembaga Sertifikasi Profesi $iden[nama_lsp]. Untuk mengikuti ujian sertifikasi profesi keahlian, Prosedur yang harus dilalui adalah sebagai berikut.</p>
      <!-- Info boxes -->
      <div class='row'>
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-aqua'>
            <div class='inner'>
              <h3>1</h3>
              <p>Pilih Skema</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-th'></i>
            </div>
            <a href='?module=skema' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-teal'>
            <div class='inner'>
              <h3>2<sup style='font-size: 20px'></sup></h3>
              <p>Unggah Dokumen Persyaratan</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-open-file'></i>
            </div>
            <a href='?module=unggahsyarat' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-yellow'>
            <div class='inner'>
              <h3>3</h3>
              <p>Pembayaran Biaya</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-usd'></i>
            </div>
            <a href='?module=biaya' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-orange'>
            <div class='inner'>
              <h3>4</h3>
              <p>Konfirmasi Pembayaran</p>
            </div>
            <div class='icon'>
              <i class='ion ion-pie-graph'></i>
            </div>
            <a href='?module=konfpay' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
<div class='row'>
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-red'>
            <div class='inner'>
              <h3>5</h3>
              <p>Tunggu SMS Notifikasi</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-phone'></i>
            </div>
            <a href='?module=sms' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-purple'>
            <div class='inner'>
              <h3>6<sup style='font-size: 20px'></sup></h3>
              <p>Lihat Jadwal</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-calendar'></i>
            </div>
            <a href='?module=jadwal' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-gray'>
            <div class='inner'>
              <h3>7</h3>
              <p>Ujian Sertifikasi</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-edit'></i>
            </div>
            <a href='?module=asesmen' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class='col-lg-3 col-xs-12'>
          <!-- small box -->
          <div class='small-box bg-green'>
            <div class='inner'>
              <h3>8</h3>
              <p>Terbit Sertifikat Kompetensi</p>
            </div>
            <div class='icon'>
              <i class='glyphicon glyphicon-check'></i>
            </div>
            <a href='?module=sertifikat' class='small-box-footer'>Selengkapnya <i class='fa fa-arrow-circle-right'></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
            </div>
            <!-- ./box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Skema LSP ==========================================================================================================
elseif ($_GET['module']=='skema'){
    if( isset( $_REQUEST['daftarskema'] ))
	{
	$kode_skema=$_POST['kodeskema'];
	$judul=$_POST['namaskema'];
	$id_skkni=$_POST['skknilsp'];
	$cekdu="SELECT `id` FROM `skema_kkni` WHERE `kode_skema`='$kode_skema' AND `id_skkni`='$id_skkni'";
	$result = $conn->query($cekdu);
	if ($result->num_rows == 0){
		$conn->query("INSERT INTO `skema_kkni`(`kode_skema`, `judul`, `id_skkni`) VALUES ('$kode_skema', '$judul', '$id_skkni')");
        echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Input Data Sukses</h4>
			Anda Telah Berhasil Input Data <b>Skema $nama</b></div>";
	}else{
		echo "<script>alert('Maaf Skema dengan Kode tersebut Sudah Ada');</script>";
	}
}
if( isset( $_REQUEST['hapusskema'] ))
	{
	$cekdu="SELECT `id` FROM `skema_kkni` WHERE `id`='$_POST[iddellsp]'";
	$result = $conn->query($cekdu);
	if ($result->num_rows != 0){
		$conn->query("DELETE FROM `skema_kkni` WHERE `id`='$_POST[iddellsp]'");
        echo "<div class='alert alert-danger alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
			Anda Telah Berhasil Menghapus Data <b>Skema Sertifikasi</b></div>";
	}else{
		echo "<script>alert('Maaf Skema dengan Kode tersebut Tidak Ditemukan');</script>";
	}
}
    echo "
    <!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Skema Sertifikasi Profesi
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Data Skema Sertifikasi Profesi</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Data Skema Sertifikasi Profesi Tersedia</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
			<div style='overflow-x:auto;'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Kode Skema</th><th>Deskripsi Skema Sertifikasi</th></tr></thead>
					<tbody>";
					$no=1;
					$sqllsp="SELECT `id`,`kode_skema`,`judul` FROM `skema_kkni` WHERE `aktif`='Y' ORDER BY `id` ASC, `kode_skema` ASC";
					$lsp=$conn->query($sqllsp);
					while ($pm=$lsp->fetch_assoc()){
						echo "<tr class=gradeX><td>$no</td><td><div style='font-weight:600;color:#3c8dbc;font-size:15px'>$pm[judul]</div><small class='text-muted'>$pm[kode_skema]</small></td><td>$pm[judul]";
						//$sqlgetskkni=$conn->query("SELECT * FROM `skkni` WHERE `id`='$pm[id_skkni]'");
						//$ns=$sqlgetskkni->fetch_assoc();
						//echo "<td>$ns[nama]</td>";
						$sqlgetsyarat="SELECT `id` FROM `skema_persyaratan` WHERE `id_skemakkni`='$pm[id]'";
						$getsyarat=$conn->query($sqlgetsyarat);
						$numsyarat=$getsyarat->num_rows;
						if ($numsyarat>0){
							echo "<br><b>( $numsyarat ) Persyaratan</b>";
						}
						$sqlgetsyaratu="SELECT `id` FROM `unit_kompetensi` WHERE `id_skemakkni`='$pm[id]'";
						$getsyaratu=$conn->query($sqlgetsyaratu);
						$numsyaratu=$getsyaratu->num_rows;
						if ($numsyaratu>0){
							echo "<br><b>( $numsyaratu ) Unit Kompetensi</b>";
						}
						echo "<br/>Metode Pelaksanaan Uji :";
						echo "<ul>";
						$sqlgetmetodeujitersedia="SELECT DISTINCT `pelaksanaan_uji` FROM `jadwal_asesmen` WHERE `id_skemakkni`='$pm[id]'";
						$getmetodeujitersedia=$conn->query($sqlgetmetodeujitersedia);
						$jumjadwalmu=$getmetodeujitersedia->num_rows;
						if($jumjadwalmu > 0){
							while($mutr=$getmetodeujitersedia->fetch_assoc()){
								echo "<li>";
								switch($mutr['pelaksanaan_uji']){
									case "1":
										echo "<b>Uji Sertifikasi Luring (Offline)</b> ";
										echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]&mu=$mutr[pelaksanaan_uji]' class='btn btn-success btn-xs'>Daftar</a>";
									break;
									case "2":
										echo "<b><font color='blue'>Uji Sertifikasi Daring (Online) / Sertifikasi Jarak Jauh (SJJ)</font></b> ";
										echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]&mu=$mutr[pelaksanaan_uji]' class='btn btn-success btn-xs'>Daftar</a>";
									break;
									case "3":
										echo "<b><font color='green'>Uji Sertifikasi Luring & Paperless (Hybrid)</font></b> ";
										echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]&mu=$mutr[pelaksanaan_uji]' class='btn btn-success btn-xs'>Daftar</a>";
									break;
									case "4":
										echo "<b>Uji Sertifikasi Luring di Tempat Kerja (Onsite)</b> ";
										echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]&mu=$mutr[pelaksanaan_uji]' class='btn btn-success btn-xs'>Daftar</a>";
									break;
									default:
										echo "<b>Uji Sertifikasi Luring (Offline)</b> ";
										echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]&mu=1' class='btn btn-success btn-xs'>Daftar</a>";
									break;
									echo "</li>";
								}
							}

						}else{
							echo "<li>";
								echo "<b>Uji Sertifikasi Luring (Offline)</b> ";
								echo "<a href='?module=syarat&id=$pm[id]&ida=$_SESSION[namauser]' class='btn btn-success btn-xs'>Daftar</a>";
							echo "</li>";
						}
						echo "</ul>";
						echo "</td>";
						echo "</tr>";
						$no++;
					}
				echo "</tbody></table>
			</div>
	</div>
	</div>
    </section>";
}
// Bagian Input Syarat Skema LSP ==========================================================================================================
elseif ($_GET['module']=='syarat'){
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$getasesi=$conn->query($sqlasesi);
	$as=$getasesi->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();
	$max_upload = (int)(ini_get('upload_max_filesize'));
	$max_post = (int)(ini_get('post_max_size'));
	$memory_limit = (int)(ini_get('memory_limit'));
	$upload_mb = min($max_upload, $max_post, $memory_limit);
	function uploadDoc($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_asesi/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
	if( isset( $_REQUEST['tambahdocasesi'] )){
		$file = $_FILES['file'];
		if(!empty($_POST['kategori'])){
			// Apabila tidak ada file yang diupload
			if (empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				echo "<script>alert('Maaf Dokumen belum terunggah/dipilih'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
			}else{
				// bila ada file yang diupload
				$id_asesi=addslashes($_SESSION['namauser']);
				$id_skemakkni=addslashes($_GET['id']);
				$skema_persyaratan=addslashes($_POST['kategori']);
				$sqlselectkat0="SELECT * FROM `skema_persyaratan` WHERE `id`='$skema_persyaratan' ORDER BY `id` ASC";
				$tampilkat0=$conn->query($sqlselectkat0);
				$ndc=$tampilkat0->fetch_assoc();
				$sqlgetasesinya="SELECT `nama` FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
				$getasesinya=$conn->query($sqlgetasesinya);
				$asss=$getasesinya->fetch_assoc();
				$nama_doc=$ndc['persyaratan']." ".$asss['nama'];
				$tgl_doc=addslashes($_POST['tgl_dokumen']);
				$tahun_doc=substr($tgl_doc,0,4);
				$nomor_doc=addslashes($_POST['nomor_dokumen']);
				// jika ada file yang diunggah
				$alamatfile = uploadDoc($file);
				$query = "INSERT INTO `asesi_doc`(`id_asesi`, `id_skemakkni`, `skema_persyaratan`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[id]','$_POST[kategori]','$nama_doc','$tahun_doc','$nomor_doc','$tgl_doc','$alamatfile')";
			}
			$querycek = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$nama_doc' AND `tahun_doc`='$tahun_doc' AND `nomor_doc`='$nomor_doc' AND `tgl_doc`='$tgl_doc'";
			$resultc=$conn->query($querycek);
			$row_cnt = $resultc->num_rows;
			$querycekr = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$nama_doc' AND `tahun_doc`='$tahun_doc' AND `nomor_doc`='$nomor_doc' AND `tgl_doc`='$tgl_doc' AND `status`='R'";
			$resultcr=$conn->query($querycekr);
			$row_cntr = $resultcr->num_rows;
			if ($row_cnt>0){
				if ($row_cnt>0){
					$conn->query($query);
					//header('location:media.php?module=syarat&id=$_GET[id]');
					echo "<div class='alert alert-success alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-check'></i> Perbaikan Data Dokumen Sukses</h4>
					Anda Telah Berhasil Mengunggah Data Perbaikan/Revisi Dokumen <b>Persyaratan Sertifikasi</b></div>";
				}else{
					echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
				}
			}else{
				$conn->query($query);
				//header('location:media.php?module=syarat&id=$_GET[id]');
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
				Anda Telah Berhasil Mengunggah Data <b>Persyaratan Sertifikasi</b></div>";
			}
		}else{
			echo "<script>alert('Maaf Jenis Persyaratan Belum Dipilih!.'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	if( isset( $_REQUEST['addfromlib'] )){
		if(!empty($_POST['kategori'])){
			$alamatfile = $_POST['file_lib'];
			$query = "INSERT INTO `asesi_doc`(`id_asesi`, `id_skemakkni`, `skema_persyaratan`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[id]','$_POST[kategori]','$_POST[nama_dokumen]','$_POST[tahun_dokumen]','$_POST[nomor_dokumen]','$_POST[tgl_dokumen]','$alamatfile')";
			$querycek = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$_POST[nama_dokumen]' AND `tahun_doc`='$_POST[tahun_dokumen]' AND `nomor_doc`='$_POST[nomor_dokumen]' AND `tgl_doc`='$_POST[tgl_dokumen]'";
			$resultc=$conn->query($querycek);
			$row_cnt = $resultc->num_rows;
			if ($row_cnt>0){
				echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
			}else{
				$conn->query($query);
				//header('location:media.php?module=syarat&id=$_GET[id]');
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
				Anda Telah Berhasil Mengunggah Data <b>Persyaratan Sertifikasi</b></div>";
			}
		}else{
			echo "<script>alert('Maaf Jenis Persyaratan Belum Dipilih!.'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	$sqlasesidoc0="SELECT `id` FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `status` != 'R' ORDER BY `id` DESC";
	$asesidoc0=$conn->query($sqlasesidoc0);
	$jumpm0=$asesidoc0->num_rows;
	if ($jumpm0>0){
		while ($pm0=$asesidoc0->fetch_assoc()){
			$hapusdocasesi='hapusdocasesi'.$pm0['id'];
			$iddeldocasesi='iddeldocasesi'.$pm0['id'];
			if( isset( $_REQUEST[$hapusdocasesi] )){
				$cekdu="SELECT * FROM `asesi_doc` WHERE `id`='".$_POST[$iddeldocasesi]."'";
				$result = $conn->query($cekdu);
				if ($result->num_rows > 0){
					$conn->query("DELETE FROM `asesi_doc` WHERE `id`='".$_POST[$iddeldocasesi]."'");
					echo "<div class='alert alert-danger alert-dismissible'>
						<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
						<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
						Anda Telah Berhasil Menghapus Data <b>Persyaratan Sertifikasi</b></div>";
				}else{
					echo "<script>alert('Maaf Persyaratan Skema dengan ID dokumen tersebut Tidak Ditemukan');</script>";
				}
			}
		}
	}
	if( isset( $_REQUEST['daftarasesmen'] )){
		$tgl_daftar=date("Y-m-d");
		if(!empty($_POST['tujuan_sertifikasi'])){
			switch($_POST['tujuan_sertifikasi']){
				case "Sertifikasi":
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
				case "Sertifikasi Ulang":
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='2'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
				case "Pengakuan Kompetensi Terkini (PKT)":
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
				case "Rekognisi Pembelajaran Lampau":
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
				case "Lainnya":
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `tujuan_lainnya`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_POST[tujuan_lainnya]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
				default:
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
					$biayanya=$conn->query($sqlbiaya);
					$bys=$biayanya->fetch_assoc();
					$POSTbiaya_asesmen=$bys['nominal'];
					$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
				break;
			}
			// cek apakah sudah pernah asesmen
			$sqlcekpernahasesmen="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$gs[id]'";
			$cekpernahasesmen=$conn->query($sqlcekpernahasesmen);
			$pernahasesmen=$cekpernahasesmen->num_rows;
			if ($pernahasesmen>0){
				// cek apakah pernah tidak hadir asesmen tapi sudah mendaftar dan tidak K atau BK
				$tanggalini=date('Y-m-d');
				$tglasesmenbatal=date('Y-m-d', strtotime($tanggalini. ' - 90 days')); // kurang 3 bulan
				// pernah asesmen tapi BK tanpa lihat masa berlaku
				$sqlcekpernahasesmenpnj="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$gs[id]' AND `status_asesmen`='BK' OR `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$gs[id]' AND `status_asesmen`='P' AND `tgl_daftar`<'$tglasesmenbatal'";
				$cekpernahasesmenpnj=$conn->query($sqlcekpernahasesmenpnj);
				$penahasesmenpnj=$cekpernahasesmenpnj->num_rows;
				if($penahasesmenpnj>0){
					$conn->query($querydas);
					//Notifikasi Email dan SMS====================================================
					$email=$as['email'];
					$namanya=$as['nama'];
					$no_hp=$as['nohp'];
					$sqlidentitas="SELECT * FROM `identitas`";
					$identitas=$conn->query($sqlidentitas);
					$iden=$identitas->fetch_assoc();
					// Kirim email dalam format HTML ke Pendaftar
					// cek LSP Konstruksi
					$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
					$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
					$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
					if ($jumlspkonstruksi>0){
						$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
							ID Asesi: $_SESSION[namauser] <br />
							Nama: $namanya <br />
							Nomor Handphone: $as[nohp] <br />
							Skema: $gs[kode_skema] - $gs[judul]<br />
							<br /><br />Silahkan tunggu email berikutnya berisi informasi <b>PERSETUJUAN<b> dari Admin LSP beserta <b>INVOICE (TAGIHAN)</b> dan lakukan pembayaran setelah Anda menerima persetujuan dan Jadwal Asesmen. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
						$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
						$getbank=$conn->query($sqlgetbank);
						while ($rek=$getbank->fetch_assoc()){
							$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
						}
						$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
						$dari = "From: noreply@".$urldomain."\r\n";
						$dari .= "Content-type: text/html\r\n";
					}else{
						$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
							ID Asesi: $_SESSION[namauser] <br />
							Nama: $namanya <br />
							Nomor Handphone: $as[nohp] <br />
							Skema: $gs[kode_skema] - $gs[judul]<br />
							<br /><br />Silahkan tunggu email berikutnya berisi informasi <b>PERSETUJUAN<b> dari Admin LSP beserta <b>INVOICE (TAGIHAN)</b> dan lakukan pembayaran setelah Anda menerima persetujuan Pendaftaran Asesmen. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
						$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
						$getbank=$conn->query($sqlgetbank);
						while ($rek=$getbank->fetch_assoc()){
							$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
						}
						$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
						$dari = "From: noreply@".$urldomain."\r\n";
						$dari .= "Content-type: text/html\r\n";
					}
					// Kirim email ke member
					$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
					$getsmtp=$conn->query($sqlgetsmtp);
					$gsmtp=$getsmtp->fetch_assoc();
					date_default_timezone_set("Asia/Jakarta");
					$mail = new PHPMailer; 
					$mail->IsSMTP();
					$mail->SMTPSecure = $gsmtp['protokol']; 
					$mail->Host = $gsmtp['host']; //host masing2 provider email
					$mail->SMTPDebug = 0;
					$mail->Port = $gsmtp['port'];
					$mail->SMTPAuth = true;
					$mail->Username = $gsmtp['username']; //user email
					$mail->Password = $gsmtp['password']; //password email 
					//Set who the message is to be sent from
					$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
					//Set an alternative reply-to address
					$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
					$mail->Subject = $subjek; //subyek email
					$mail->AddAddress($email,$namanya);  //tujuan email
					$mail->MsgHTML($pesan);
					if ($mail->Send()){
						echo "";
					}else{
						echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
					}
					//mail($email,$subjek,$pesan,$dari);
					//SMS Pendaftar
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, dengan biaya asesmen $POSTbiaya_asesmentampil. Silahkan cek email Anda";
					if (strlen($no_hp)>8){
						$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
						$outbox=$conn->query($sqloutbox);
					}
					//============================================================================
					// clear data asesmen_unitkompetensi
					$conn->query("DELETE FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]'");
					$sqllsp00="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
					$lsp00=$conn->query($sqllsp00);
					while ($pm00=$lsp00->fetch_assoc()){
						$postukom='ukom'.$pm00['id'];
						$idunx=$_POST[$postukom];
						$conn->query("INSERT INTO `asesmen_unitkompetensi`(`id_asesi`, `id_skemakkni`, `id_unitkompetensi`) VALUES ('$_SESSION[namauser]', '$_GET[id]', '$idunx')");
					}
					//=====================update data usia=========================================================
					$sqlkalkulasiusia="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
					$kalkulasiusia=$conn->query($sqlkalkulasiusia);
					$kus=$kalkulasiusia->fetch_assoc();
					$tgl_lahir = $kus['tgl_lahir'];
					// ubah ke format Ke Date Time
					$lahir = new DateTime($tgl_lahir);
					$hari_ini = new DateTime();
					$diff = $hari_ini->diff($lahir);
					$usia=$diff->y;
					$sqlupdateusia="UPDATE `asesi` SET `usia`='$usia' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
					$updateusia=$conn->query($sqlupdateusia);
					//---------------------------------------------------		
					function saveBase64ImageSecure($base64String, $folderPath) {
						// Cek format base64 valid
						if (strpos($base64String, ';base64,') === false) {
							return ['status' => false, 'error' => 'Format base64 tidak valid'];
						}

						// Pisahkan metadata dan data
						list($meta, $data) = explode(';base64,', $base64String);
						$data = base64_decode($data);

						if ($data === false) {
							return ['status' => false, 'error' => 'Gagal decode base64'];
						}

						// Validasi MIME type dari konten
						$imageInfo = getimagesizefromstring($data);
						$mime = $imageInfo['mime'] ?? '';

						// Daftar tipe yang diperbolehkan
						$allowedTypes = [
							'image/jpeg' => 'jpg',
							'image/png'  => 'png',
							'image/webp' => 'webp'
						];

						if (!array_key_exists($mime, $allowedTypes)) {
							return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
						}

						// Buat nama file dan path penyimpanan
						$ext = $allowedTypes[$mime];
						$filename = uniqid('img_', true) . '.' . $ext;
						$filepath = rtrim($folderPath, '/') . '/' . $filename;

						// Buat folder jika belum ada
						if (!is_dir($folderPath)) {
							if (!mkdir($folderPath, 0755, true)) {
								return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
							}
						}

						// Simpan file
						if (file_put_contents($filepath, $data) === false) {
							return ['status' => false, 'error' => 'Gagal menyimpan file'];
						}

						return ['status' => true, 'filename' => $filename, 'path' => $filepath];
					}
					$folderPath = "../foto_tandatangan/";
					if(empty($_POST['signed'])){
						echo "<div class='alert alert-success alert-dismissible'>
						<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
						<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
						Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b></div>";
					}else{
						$image_parts = explode(";base64,", $_POST['signed']); 
						$image_type_aux = explode("image/", $image_parts[0]);
						$image_type = $image_type_aux[1];
						$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
						$file = $image_base64['path'] . $image_base64['filename'];
						file_put_contents($file, $image_base64);
						$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
						$iddokumen=md5($url);
						$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
						$alamatip=$_SERVER['REMOTE_ADDR'];
						$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
						$conn->query($sqlinputdigisign);
						echo "<div class='alert alert-success alert-dismissible'>
						<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
						<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
						Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
					}
				}else{
					// bukan BK tapi uji ulang atau perpanjangan
					// cek setelah 1 tahun setelah sertifikat terbit
					$tanggalini=date('Y-m-d');
					switch($dtlsp['jenis_lsp']){
						case "P2":
							$tglsudahwaktunyaperpanjangan=date('Y-m-d', strtotime($tanggalini. ' - 1005 days')); // kurang 3 bulan dari 3 tahun
						break;
						case "P3":
							$tglsudahwaktunyaperpanjangan=date('Y-m-d', strtotime($tanggalini. ' - 1005 days')); // kurang 3 bulan dari 3 tahun
						break;
						case "P1-Industri":
							$tglsudahwaktunyaperpanjangan=date('Y-m-d', strtotime($tanggalini. ' - 1005 days')); // kurang 3 bulan dari 3 tahun
						break;
						default:
							$tglsudahwaktunyaperpanjangan=date('Y-m-d', strtotime($tanggalini. ' - 275 days')); // kurang 3 bulan dari 1 tahun
						break;
					}
					$sqlgetujiulang="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$gs[id]' AND `tgl_asesmen`<'$tglsudahwaktunyaperpanjangan' AND `status_asesmen`='K' OR `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$gs[id]' AND `masa_berlaku`<'$tanggalini' AND `status_asesmen`='K'";
					$getujiulang=$conn->query($sqlgetujiulang);
					$jumbisauji=$getujiulang->num_rows;
					if ($jumbisauji>0){
						$conn->query($querydas);
						//Notifikasi Email dan SMS====================================================
						$email=$as['email'];
						$namanya=$as['nama'];
						$no_hp=$as['nohp'];
						$sqlidentitas="SELECT * FROM `identitas`";
						$identitas=$conn->query($sqlidentitas);
						$iden=$identitas->fetch_assoc();
						// Kirim email dalam format HTML ke Pendaftar
						// cek LSP Konstruksi
						$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
						$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
						$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
						if ($jumlspkonstruksi>0){
							$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
								ID Asesi: $_SESSION[namauser] <br />
								Nama: $namanya <br />
								Nomor Handphone: $as[nohp] <br />
								Skema: $gs[kode_skema] - $gs[judul]<br />
								<br /><br />Silahkan tunggu email berikutnya berisi informasi <b>PERSETUJUAN<b> dari Admin LSP beserta <b>INVOICE (TAGIHAN)</b> dan lakukan pembayaran setelah Anda menerima persetujuan dan Jadwal Asesmen. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
							$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
							$getbank=$conn->query($sqlgetbank);
							while ($rek=$getbank->fetch_assoc()){
								$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
							}
							$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
							$dari = "From: noreply@".$urldomain."\r\n";
							$dari .= "Content-type: text/html\r\n";
						}else{
							$POSTbiaya_asesmentampil="Rp. ".number_format($POSTbiaya_asesmen,0,",",".").",-";
							$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
								ID Asesi: $_SESSION[namauser] <br />
								Nama: $namanya <br />
								Nomor Handphone: $as[nohp] <br />
								Skema: $gs[kode_skema] - $gs[judul]<br />";
								if($dtlsp['jenis_lsp'] <> 'P2'){
									if($POSTbiaya_asesmen>0){
										echo "Biaya: $POSTbiaya_asesmentampil<br />
											<br /><br />Silahkan lakukan pembayaran sejumlah $POSTbiaya_asesmentampil. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
										$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
										$getbank=$conn->query($sqlgetbank);
										while ($rek=$getbank->fetch_assoc()){
											$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
										}
										$pesan.="Selanjutnya lakukan konfirmasi pembayaran di laman asesi<br>";
									}
								}
							$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
							$dari = "From: noreply@".$urldomain."\r\n";
							$dari .= "Content-type: text/html\r\n";
						}
						// Kirim email ke member
						$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
						$getsmtp=$conn->query($sqlgetsmtp);
						$gsmtp=$getsmtp->fetch_assoc();
						date_default_timezone_set("Asia/Jakarta");
						$mail = new PHPMailer; 
						$mail->IsSMTP();
						$mail->SMTPSecure = $gsmtp['protokol']; 
						$mail->Host = $gsmtp['host']; //host masing2 provider email
						$mail->SMTPDebug = 0;
						$mail->Port = $gsmtp['port'];
						$mail->SMTPAuth = true;
						$mail->Username = $gsmtp['username']; //user email
						$mail->Password = $gsmtp['password']; //password email 
						//Set who the message is to be sent from
						$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
						//Set an alternative reply-to address
						$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
						$mail->Subject = $subjek; //subyek email
						$mail->AddAddress($email,$namanya);  //tujuan email
						$mail->MsgHTML($pesan);
						if ($mail->Send()){
							echo "";
						}else{
							echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
						}
						//mail($email,$subjek,$pesan,$dari);
						//SMS Pendaftar
						$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, dengan biaya asesmen $POSTbiaya_asesmentampil. Silahkan cek email Anda";
						if (strlen($no_hp)>8){
							$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
							$outbox=$conn->query($sqloutbox);
						}
						//============================================================================
						// clear data asesmen_unitkompetensi
						$conn->query("DELETE FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]'");
						$sqllsp00="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
						$lsp00=$conn->query($sqllsp00);
						while ($pm00=$lsp00->fetch_assoc()){
							$postukom='ukom'.$pm00['id'];
							$idunx=$_POST[$postukom];
							$conn->query("INSERT INTO `asesmen_unitkompetensi`(`id_asesi`, `id_skemakkni`, `id_unitkompetensi`) VALUES ('$_SESSION[namauser]', '$_GET[id]', '$idunx')");
						}
						//=====================update data usia=========================================================
						$sqlkalkulasiusia="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
						$kalkulasiusia=$conn->query($sqlkalkulasiusia);
						$kus=$kalkulasiusia->fetch_assoc();
						$tgl_lahir = $kus['tgl_lahir'];
						// ubah ke format Ke Date Time
						$lahir = new DateTime($tgl_lahir);
						$hari_ini = new DateTime();
						$diff = $hari_ini->diff($lahir);
						$usia=$diff->y;
						$sqlupdateusia="UPDATE `asesi` SET `usia`='$usia' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
						$updateusia=$conn->query($sqlupdateusia);
						//---------------------------------------------------		
						function saveBase64ImageSecure($base64String, $folderPath) {
							// Cek format base64 valid
							if (strpos($base64String, ';base64,') === false) {
								return ['status' => false, 'error' => 'Format base64 tidak valid'];
							}

							// Pisahkan metadata dan data
							list($meta, $data) = explode(';base64,', $base64String);
							$data = base64_decode($data);

							if ($data === false) {
								return ['status' => false, 'error' => 'Gagal decode base64'];
							}

							// Validasi MIME type dari konten
							$imageInfo = getimagesizefromstring($data);
							$mime = $imageInfo['mime'] ?? '';

							// Daftar tipe yang diperbolehkan
							$allowedTypes = [
								'image/jpeg' => 'jpg',
								'image/png'  => 'png',
								'image/webp' => 'webp'
							];

							if (!array_key_exists($mime, $allowedTypes)) {
								return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
							}

							// Buat nama file dan path penyimpanan
							$ext = $allowedTypes[$mime];
							$filename = uniqid('img_', true) . '.' . $ext;
							$filepath = rtrim($folderPath, '/') . '/' . $filename;

							// Buat folder jika belum ada
							if (!is_dir($folderPath)) {
								if (!mkdir($folderPath, 0755, true)) {
									return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
								}
							}

							// Simpan file
							if (file_put_contents($filepath, $data) === false) {
								return ['status' => false, 'error' => 'Gagal menyimpan file'];
							}

							return ['status' => true, 'filename' => $filename, 'path' => $filepath];
						}
						$folderPath = "../foto_tandatangan/";
						if(empty($_POST['signed'])){
							echo "<div class='alert alert-success alert-dismissible'>
							<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
							<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
							Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b></div>";
						}else{
							$image_parts = explode(";base64,", $_POST['signed']); 
							$image_type_aux = explode("image/", $image_parts[0]);
							$image_type = $image_type_aux[1];
							$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
							$file = $image_base64['path'] . $image_base64['filename'];
							file_put_contents($file, $image_base64);
							$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
							$iddokumen=md5($url);
							$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
							$alamatip=$_SERVER['REMOTE_ADDR'];
							$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
							$conn->query($sqlinputdigisign);
							echo "<div class='alert alert-success alert-dismissible'>
							<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
							<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
							Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
						}
					}else{
						// tidak bisa daftar
						echo "<script>alert('Maaf Anda sudah terdaftar pada skema ini, sertifikat anda masih berlaku, atau periksa pilihan tujuan sertifikasi. Untuk tujuan perpanjangan sertifikat silahkam pilih Sertifikasi Ulang'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
					}
				}
			}else{
				$conn->query($querydas);
				//Notifikasi Email dan SMS====================================================
				$email=$as['email'];
				$namanya=$as['nama'];
				$no_hp=$as['nohp'];
				$sqlidentitas="SELECT * FROM `identitas`";
				$identitas=$conn->query($sqlidentitas);
				$iden=$identitas->fetch_assoc();
				// Kirim email dalam format HTML ke Pendaftar
				// cek LSP Konstruksi
				$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
				$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
				$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
				if ($jumlspkonstruksi>0){
					$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
						ID Asesi: $_SESSION[namauser] <br />
						Nama: $namanya <br />
						Nomor Handphone: $as[nohp] <br />
						Skema: $gs[kode_skema] - $gs[judul]<br />
						<br /><br />Silahkan tunggu email berikutnya berisi informasi <b>PERSETUJUAN<b> dari Admin LSP beserta <b>INVOICE (TAGIHAN)</b> dan lakukan pembayaran setelah Anda menerima persetujuan dan Jadwal Asesmen. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
					$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
					$getbank=$conn->query($sqlgetbank);
					while ($rek=$getbank->fetch_assoc()){
						$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
					}
					$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
					$dari = "From: noreply@".$urldomain."\r\n";
					$dari .= "Content-type: text/html\r\n";
				}else{
					$POSTbiaya_asesmentampil="Rp. ".number_format($POSTbiaya_asesmen,0,",",".").",-";
					$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
						ID Asesi: $_SESSION[namauser] <br />
						Nama: $namanya <br />
						Nomor Handphone: $as[nohp] <br />
						Skema: $gs[kode_skema] - $gs[judul]<br />";
						if($dtlsp['jenis_lsp'] <> 'P2'){
							if($POSTbiaya_asesmen>0){
								echo "Biaya: $POSTbiaya_asesmentampil<br />
									<br /><br />Silahkan lakukan pembayaran sejumlah $POSTbiaya_asesmentampil. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
								$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
								$getbank=$conn->query($sqlgetbank);
								while ($rek=$getbank->fetch_assoc()){
									$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
								}
								$pesan.="Selanjutnya lakukan konfirmasi pembayaran di laman asesi<br>";
							}
						}
					$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
					$dari = "From: noreply@".$urldomain."\r\n";
					$dari .= "Content-type: text/html\r\n";
				}
				// Kirim email ke member
				$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
				$getsmtp=$conn->query($sqlgetsmtp);
				$gsmtp=$getsmtp->fetch_assoc();
				date_default_timezone_set("Asia/Jakarta");
				$mail = new PHPMailer; 
				$mail->IsSMTP();
				$mail->SMTPSecure = $gsmtp['protokol']; 
				$mail->Host = $gsmtp['host']; //host masing2 provider email
				$mail->SMTPDebug = 0;
				$mail->Port = $gsmtp['port'];
				$mail->SMTPAuth = true;
				$mail->Username = $gsmtp['username']; //user email
				$mail->Password = $gsmtp['password']; //password email 
				//Set who the message is to be sent from
				$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
				//Set an alternative reply-to address
				$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
				$mail->Subject = $subjek; //subyek email
				$mail->AddAddress($email,$namanya);  //tujuan email
				$mail->MsgHTML($pesan);
				if ($mail->Send()){
					echo "";
				}else{
					echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
				}
				//mail($email,$subjek,$pesan,$dari);
				//SMS Pendaftar
				$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, dengan biaya asesmen $POSTbiaya_asesmentampil. Silahkan cek email Anda";
				if (strlen($no_hp)>8){
					$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
					$outbox=$conn->query($sqloutbox);
				}
				//============================================================================
				// clear data asesmen_unitkompetensi
				$conn->query("DELETE FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]'");
				$sqllsp00="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
				$lsp00=$conn->query($sqllsp00);
				while ($pm00=$lsp00->fetch_assoc()){
					$postukom='ukom'.$pm00['id'];
					$idunx=$_POST[$postukom];
					$conn->query("INSERT INTO `asesmen_unitkompetensi`(`id_asesi`, `id_skemakkni`, `id_unitkompetensi`) VALUES ('$_SESSION[namauser]', '$_GET[id]', '$idunx')");
				}
				//=====================update data usia=========================================================
				$sqlkalkulasiusia="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
				$kalkulasiusia=$conn->query($sqlkalkulasiusia);
				$kus=$kalkulasiusia->fetch_assoc();
				$tgl_lahir = $kus['tgl_lahir'];
				// ubah ke format Ke Date Time
				$lahir = new DateTime($tgl_lahir);
				$hari_ini = new DateTime();
				$diff = $hari_ini->diff($lahir);
				$usia=$diff->y;
				$sqlupdateusia="UPDATE `asesi` SET `usia`='$usia' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
				$updateusia=$conn->query($sqlupdateusia);
				//---------------------------------------------------		
				function saveBase64ImageSecure($base64String, $folderPath) {
					// Cek format base64 valid
					if (strpos($base64String, ';base64,') === false) {
						return ['status' => false, 'error' => 'Format base64 tidak valid'];
					}

					// Pisahkan metadata dan data
					list($meta, $data) = explode(';base64,', $base64String);
					$data = base64_decode($data);

					if ($data === false) {
						return ['status' => false, 'error' => 'Gagal decode base64'];
					}

					// Validasi MIME type dari konten
					$imageInfo = getimagesizefromstring($data);
					$mime = $imageInfo['mime'] ?? '';

					// Daftar tipe yang diperbolehkan
					$allowedTypes = [
						'image/jpeg' => 'jpg',
						'image/png'  => 'png',
						'image/webp' => 'webp'
					];

					if (!array_key_exists($mime, $allowedTypes)) {
						return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
					}

					// Buat nama file dan path penyimpanan
					$ext = $allowedTypes[$mime];
					$filename = uniqid('img_', true) . '.' . $ext;
					$filepath = rtrim($folderPath, '/') . '/' . $filename;

					// Buat folder jika belum ada
					if (!is_dir($folderPath)) {
						if (!mkdir($folderPath, 0755, true)) {
							return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
						}
					}

					// Simpan file
					if (file_put_contents($filepath, $data) === false) {
						return ['status' => false, 'error' => 'Gagal menyimpan file'];
					}

					return ['status' => true, 'filename' => $filename, 'path' => $filepath];
				}
				$folderPath = "../foto_tandatangan/";
				if(empty($_POST['signed'])){
					echo "<div class='alert alert-success alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
					Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b></div>";
				}else{
					$image_parts = explode(";base64,", $_POST['signed']); 
					$image_type_aux = explode("image/", $image_parts[0]);
					$image_type = $image_type_aux[1];
					$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
					$file = $image_base64['path'] . $image_base64['filename'];
					file_put_contents($file, $image_base64);
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
					$conn->query($sqlinputdigisign);
					echo "<div class='alert alert-success alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
					Anda Telah Berhasil mendaftarkan diri pada skema <b>$gs[judul]</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
				}
			}
		}else{
			echo "<script>alert('Maaf Anda belum memilih tujuan sertifikasi'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();
	echo "
    <!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Persyaratan Uji Kompetensi
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li><a href='media.php?module=skema'><i class='fa fa fa-edit'></i> Skema Sertifikasi</a></li>
        <li class='active'>Data Persyaratan</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box-group' id='accordion'>
	<!-- we are adding the .panel class so bootstrap.js collapse plugin detects it -->
	<div class='panel box box-primary'>
	  <div class='box-header with-border'>
		<h4 class='box-title'>
		  <a data-toggle='collapse' data-parent='#accordion' href='#collapseOne'>
			Persyaratan Umum Skema Sertifikasi Profesi
		  </a>
		</h4>
	  </div>
	  <div id='collapseOne' class='panel-collapse collapse in'>
		<div class='box-body'>
			<h2>$gs[judul] <b>($gs[kode_skema])</b></h2>
			<div style='overflow-x:auto;'>
			<table id='example' class='table table-bordered table-striped'>
				<thead><tr><th>No</th><th>Persyaratan</th></tr></thead>
				<tbody>";
				$no=1;
				$sqllsp="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$gs[id]' ORDER BY `id` ASC";
				$lsp=$conn->query($sqllsp);
				$jumpsdev=$lsp->num_rows;
				while ($pspm=$lsp->fetch_assoc()){
					echo "<tr class=gradeX><td>$no</td>";
					echo "</td><td>$pspm[persyaratan]</td></tr>";
					$no++;
				}
			echo "</tbody>
			</table></div>
		</div>
	  </div>
	</div>";
	if($dtlsp['jenis_lsp']<>'P2'){
		echo "<div class='panel box box-default'>
		<div class='box-header with-border'>
			<h4 class='box-title'>
			<a data-toggle='collapse' data-parent='#accordion' href='#collapseTwo'>
				Persyaratan Biaya
			</a>
			</h4>
		</div>
		<div id='collapseTwo' class='panel-collapse collapse in'>
			<div class='box-body'>
				<div style='overflow-x:auto;'>
				<table id='example' class='table table-bordered table-striped'>
				<thead><tr><th>Jenis Biaya</th><th>Nominal</th></tr></thead>
					<tbody>";
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]'";
					$biayanya=$conn->query($sqlbiaya);
					$jumbiaya=$biayanya->num_rows;
					$totbiaya===0;
					if($jumbiaya>0){
						while ($bys=$biayanya->fetch_assoc()){
							$tampilbiaya="Rp. ".number_format($bys['nominal'],0,",",".");
							$sqljenisbi="SELECT * FROM `biaya_jenis` WHERE `id`='$bys[jenis_biaya]'";
							$jenisbi=$conn->query($sqljenisbi);
							$jnb=$jenisbi->fetch_assoc();
							echo "<tr><td>$jnb[jenis_biaya]</td><td>$tampilbiaya</td></tr>";
							$totbiaya=$totbiaya+$bys['nominal'];
						}
						$totbiayatampil="Rp. 0,-";
					}else{
						$totbiayatampil="Rp. ".number_format($totbiaya,0,",",".");
					}
					echo"</tbody>
					<!--<tfoot><tr><th>Total Biaya</th><th>$totbiayatampil</th></tr></tfoot>-->
				</table></div>
			</div>
		</div>
		</div>";
	}
	if ($pupr>0){
		echo "<div class='panel box box-success'>
		  <div class='box-header with-border'>
			<h4 class='box-title'>
			  <a data-toggle='collapse' data-parent='#accordion' href='#collapseThree'>
				Daftar Unit Kompetensi sesuai kemasan Skema
			  </a>
			</h4>
		  </div>
		  <div id='collapseThree' class='panel-collapse collapse in'>
			<div class='box-body'>
				<div style='overflow-x:auto;'>
					<table id='example' class='table table-bordered table-striped'>
						<thead><tr><th>No</th><th>Kode Unit</th><th>Judul Unit</th><th>Jenis Standar<br />(Standar Khusus/ Standar Internasional/ SKKNI)</th></tr></thead>
						<tbody>";
						$no=1;
						$sqllsp="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$gs[id]' ORDER BY `id` ASC";
						$lsp=$conn->query($sqllsp);
						while ($pm=$lsp->fetch_assoc()){
							echo "<tr class=gradeX><td>$no</td>";
							echo "</td><td><b>$pm[kode_unit]</b></td><td>$pm[judul]</td><td>"; 
							$sqlgetskkni="SELECT * FROM `skkni` WHERE `id`='$pm[id_skkni]'";
							$getskkni=$conn->query($sqlgetskkni);
							$skkx=$getskkni->fetch_assoc();
							echo $skkx['no_skkni'];
							echo"</td></tr>";
							$no++;
						}
					echo "</tbody>
					</table>
				</div>
			</div>
		  </div>
		</div>";
		echo "<div class='panel box box-success'>
		  <div class='box-header with-border'>
			<h4 class='box-title'>
			  <a data-toggle='collapse' data-parent='#accordion' href='#collapseFour'>
				Pendaftaran Uji Kompetensi Skema $gs[judul]
			  </a>
			</h4>
		  </div>
		  <div id='collapseFour' class='panel-collapse collapse in'>";
	}else{
		echo "<div class='panel box box-success'>
		  <div class='box-header with-border'>
			<h4 class='box-title'>
			  <a data-toggle='collapse' data-parent='#accordion' href='#collapseThree'>
				Pendaftaran Uji Kompetensi Skema $gs[judul]
			  </a>
			</h4>
		  </div>
		  <div id='collapseThree' class='panel-collapse collapse in'>";
	}
		echo "<div class='box-body'>";
			function getAge($date) { // Y-m-d format
				$now = explode("-", date('Y-m-d'));
				$dob = explode("-", $date);
				$dif = $now[0] - $dob[0];
				if ($dob[1] > $now[1]) { // birthday month has not hit this year
					$dif -= 1;
				}
				elseif ($dob[1] == $now[1]) { // birthday month is this month, check day
					if ($dob[2] > $now[2]) {
						$dif -= 1;
					}
					elseif ($dob[2] == $now[2]) { // Happy Birthday!
						$dif = $dif;
					};
				};
				return $dif;
			}
			if ($as['tgl_lahir']!=NULL){
				$usia=getAge($as['tgl_lahir']);
			}else{
				$usia===0;
			}
			if ($usia<101){
				$syaratusia="<font color='green'><b>Anda telah memenuhi Persyaratan Usia</b></font>";
			}else{
				$syaratusia="<font color='red'><b>Maaf, Anda tidak memenuhi Persyaratan Usia</b></font>";
			}
			$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$as[pendidikan]'";
			$pendidikan=$conn->query($sqlpendidikan);
			$pdas=$pendidikan->fetch_assoc();
			if ($as['pendidikan']>1){
				$syaratpend="<font color='green'><b>Anda telah memenuhi Persyaratan Pendidikan</b></font>";
			}else{
				if(!empty($as['pendidikan'])){
					$syaratpend="<font color='blue'><b>Anda merupakan asesi Non-Pendidikan</b></font>";
				}else{
					$syaratpend="<font color='red'><b>Anda belum melengkapi informasi data Pendidikan/ Non-Pendidikan, silahkan lengkapi profil ada melalui menu Profil</b></font>";
				}
			}
			if(isset($_GET['mu'])){
				switch($_GET['mu']){
					case "1":
						echo "Pelaksanaan Uji : <b>Uji Sertifikasi Luring (Offline)</b>";
					break;
					case "2":
						echo "Pelaksanaan Uji : <b><font color='blue'>Uji Sertifikasi Daring (Online) / Sertifikasi Jarak Jauh (SJJ)</font></b>";
					break;
					case "3":
						echo "Pelaksanaan Uji : <b><font color='green'>Uji Sertifikasi Luring & Paperless (Hybrid)</font></b>";
					break;
					case "4":
						echo "Pelaksanaan Uji : <b>Uji Sertifikasi Luring di Tempat Kerja (Onsite)</b>";
					break;
					default:
						echo "Pelaksanaan Uji : <b>Uji Sertifikasi Luring (Offline)</b>";
					break;
				}
			}
			echo"<p>Untuk mengikuti uji kompetensi pada skema ini, silahkan lengkapi persyaratan dan dokumen berikut:<br>
			Usia Anda adalah <b>$usia tahun</b>, $syaratusia<br>
			Pendidikan terakhir Anda adalah <b>$pdas[jenjang_pendidikan]</b>, $syaratpend<br></p>";
			$sqlceksywajib="SELECT * FROM `asesi_persyaratanpokok` WHERE `wajib`='Y'";
			$ceksywajib=$conn->query($sqlceksywajib);
			$jumsyw=$ceksywajib->num_rows;
			$pointsy===0;
			$notesy="";
			while ($csyw=$ceksywajib->fetch_assoc()){
				$sywajib=$csyw['shortcode'];
				if (!empty($as[$sywajib])){
					$pointsy++;
				}else{
					$notesy=$csyw['persyaratan'].", ".$notesy;
				}
			}
			if($pointsy==$jumsyw){
				$sydokpokok="lengkap";
			}else{
				$sydokpokok="kosong";
				echo "<div class='alert alert-warning alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum mengunggah Dokumen Pokok !</h4>
				Silahkan unggah dokumen pokok Anda ($notesy) melalui menu <b><a href='media.php?module=unggahfile'>Profil Anda</a></b></div>";
			}
			if ($pupr>0){
				echo "<p>Pendaftaran Uji Kompetensi dapat Anda lakukan melalui portal Perizinan PUPR<br /><a href='https://perizinan.pu.go.id/portal' class='btn btn-success btn-xs' target='_blank'>Daftar SKK Skema $gs[judul]</a></p>";
			}else{
				if ($usia<101 && !empty($as['pendidikan']) && $sydokpokok!='kosong'){
					echo "<h4>Input Persyaratan Uji Kompetensi</h4>
					<span>Masukkan data persyaratan/pengalaman/portfolio Anda, beserta informasi yang dibutuhkan, kemudian klik <b><a class='btn btn-primary btn-xs'>Tambahkan</a></b></span> 
					<div class='row'>
						<div class='box-body'>
						  <div class='col-md-12'>
							<form role='form' method='POST' enctype='multipart/form-data'>
							<div class='form-group'>
								<label>Jenis Persyaratan</label>
								<select name='kategori' class='form-control' id='kategori'>
								<option value=''>--Pilih Kategori Persyaratan--</option>";
								$sqlselectkat="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
								$tampilkat=$conn->query($sqlselectkat);
								while($rr=$tampilkat->fetch_assoc()){
									$sqlcekpersyaratan="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$rr[id]' AND `status`!='R' ORDER BY `id` DESC";
									$asesidocps=$conn->query($sqlcekpersyaratan);
									$jumpsx=$asesidocps->num_rows;
									$sqlcekpersyaratanp="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$rr[id]' AND `status`='R' ORDER BY `id` DESC";
									$asesidocpsp=$conn->query($sqlcekpersyaratanp);
									$jumpsxp=$asesidocpsp->num_rows;
									if ($jumpsx===0){
										if($jumpsxp>0){
											echo "<option value='$rr[id]'>$rr[persyaratan] (perbaikan/revisi)</option>";
										}else{
											echo "<option value='$rr[id]'>$rr[persyaratan]</option>";
										}
									}else{
										echo "";
									}
								}
								echo"</select>";
							echo"</div>
						  </div>";
						  echo "<div class='col-md-6'>
							<div class='form-group'>
								<label>Nomor Dokumen/SK</label>
								<input type='text' name='nomor_dokumen' class='form-control' placeholder='Nomor Dokumen' required>
							</div>
						  </div>";
						  echo "<div class='col-md-3'>
							<div class='form-group'>
								<label>Tanggal Dokumen/SK</label>
								<input type='date' name='tgl_dokumen' class='form-control' required>
							</div>
						  </div>";
						  echo "<div class='col-md-3'>
							<div class='form-group'>
								<label>File Pendukung</label>
								<label for='fileID'>
								<input type='file' name='file' id='fileID' accept='.pdf, image/*' onchange='readURL(this);'>
								<span>File pdf/jpg/png, maks. $upload_mb Mb</span>
							</div>
						  </div>
						  <div class='col-md-3'>
							<div class='form-group'>
							<button type='submit' class='btn btn-primary' name='tambahdocasesi'>Tambahkan</button>
							</form>
							</div>
						  </div>
						  <div class='col-md-12'>
							<div class='form-group'>
							<a href='#myModalLib".$as['no_pendaftaran']."' class='btn btn-primary' data-toggle='modal' data-id='".$as['id']."'>Tambahkan dokumen dari <em>Library</em> (pustaka anda)</a>
							</div>
						  </div>
					<script>
						$(function(){
									$(document).on('click','.edit-record',function(e){
										e.preventDefault();
										$('#myModal".$as['no_pendaftaran']."').modal('show');
									});
							});
					</script>
					<!-- Modal -->
						<div class='modal fade' id='myModalLib".$as['no_pendaftaran']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
							<div class='modal-dialog'>
								<div class='modal-content'>
									<div class='modal-header'>
										<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
										<h4 class='modal-title' id='myModalLabel'><em>Library</em> (Pustaka) Dokumen ".$as['no_pendaftaran']."</h4>
									</div>
									<div class='modal-body'>
										<div style='overflow-x:auto; overflow-y:auto;'>
										<table id='example1' class='table table-bordered table-striped'>
											<thead><tr><th>Dokumen</th><th>Aksi</th></tr></thead>
											<tbody>";
												$sqlasesidocx="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' ORDER BY `id` DESC";
												$asesidocx=$conn->query($sqlasesidocx);
												while ($pmx=$asesidocx->fetch_assoc()){
													echo "<tr><td width='50%'>Nama Dokumen : $pmx[nama_doc]<br>No. Dokumen : <b><a href='#myModalM".$pmx['id']."' data-toggle='modal' data-id='".$pmx['id']."'>$pmx[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmx['tgl_doc'])."</b></td>
													<td width='50%'>
														<form role='form' method='POST' enctype='multipart/form-data'>
														<input type='hidden' name='nama_dokumen' value='$pmx[nama_doc]'>
														<input type='hidden' name='nomor_dokumen' value='$pmx[nomor_doc]'>
														<input type='hidden' name='tgl_dokumen' value='$pmx[tgl_doc]'>
														<input type='hidden' name='tahun_dokumen' value='$pmx[tahun_doc]'>
														<input type='hidden' name='file_lib' value='$pmx[file]'>
														<div class='col-md-12'>
														<label>Jenis Persyaratan</label>";
															$sqlselectkat="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
															$tampilkat=$conn->query($sqlselectkat);
															while($rr=$tampilkat->fetch_assoc()){
																echo "<br><input type='radio' name='kategori' id='options$rr[id]' value='$rr[id]' required>
																 $rr[persyaratan] &nbsp;&nbsp;&nbsp;";
															}
														echo"</div><div class='col-md-12'>
														<button type='submit' name='addfromlib' class='btn btn-primary btn-block'>Gunakan</button></div>
														</form>
													</td></tr>";
													echo "<script>
														$(function(){
																	$(document).on('click','.edit-record',function(e){
																		e.preventDefault();
																		$('#myModalM".$pmx['id']."').modal('show');
																	});
															});
													</script>
													<!-- ModalM -->
														<div class='modal fade' id='myModalM".$pmx['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalMLabel' aria-hidden='true'>
															<div class='modal-dialog'>
																<div style='overflow-y:auto;'>
																<div class='modal-content'>
																	<div class='modal-header'>
																		<h4 class='modal-title' id='myModalMLabel'>Library Dokumen Porfolio ".$pmx['nama_doc']."</h4>
																	</div>
																	<div class='modal-body'><embed src='../foto_asesi/$pmx[file]' width='100%' height='500px'/>
																	</div>
																	<div class='modal-footer'>
																		<em><font color='red'>klik di area gelap untuk menutup</font></em>
																	</div>
																</div>
																</div>
															   </div><!-- End Overflow-->
														</div>
													<!-- ModalM End-->";
												}
											echo "</tbody>
										</table>
										</div>
									</div>
									<div class='modal-footer'>
										<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
									</div>
								</div>
								</div>
						</div>
						<!-- Modal End -->
						</div>
					</div>
					<h1>FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI</h1>
					<h2>Bagian 1: Rincian Data Pemohon Sertifikasi</h2>
					<h3>a. Data Pribadi</h3>
					<table id='example1' class='table table-bordered table-striped'>
						<tr><td width='25%'>Nama Lengkap</td><td>";
						$namanya=strtoupper($as['nama']);
						echo "$namanya</td></tr>
						<tr><td>Tempat/ Tgl. Lahir</td><td>";
						$ttl=ucwords(strtolower($as['tmp_lahir'])).", ".tgl_indo($as['tgl_lahir']);
						echo "$ttl</td></tr>
						<tr><td>Jenis Kelamin</td><td>";
						switch ($as['jenis_kelamin']){
							case "L":
								$jeniskelamin="Laki-laki";
							break;
							case "P":
								$jeniskelamin="Perempuan";
							break;
							default:
								$jeniskelamin="Laki-laki / Perempuan*";
							break;
						}
						echo "$jeniskelamin</td></tr>
						<tr><td>Kebangsaan</td><td>";
						$kebangsaan=ucwords(strtolower($as['kebangsaan']));
						echo "$kebangsaan</td></tr>
						<tr><td>Alamat Rumah</td><td>";
						$alamat=$as['alamat']." RT ".$as['RT']." RW ".$as['RW']." Kel./Desa ".$as['kelurahan'];
						$sqlwil1c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[kecamatan]'";
						$wilayah1c=$conn->query($sqlwil1c);
						$wil1c=$wilayah1c->fetch_assoc();
						$sqlwil2c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[kota]'";
						$wilayah2c=$conn->query($sqlwil2c);
						$wil2c=$wilayah2c->fetch_assoc();
						$sqlwil3c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[propinsi]'";
						$wilayah3c=$conn->query($sqlwil3c);
						$wil3c=$wilayah3c->fetch_assoc();
						$alamat2=trim($wil1c['nm_wil']).", ".trim($wil2c['nm_wil']).", ".trim($wil3c['nm_wil'])." Kodepos ".$as['kodepos'];
						$alamattampil=strtoupper($alamat)." ".strtoupper($alamat2);
						echo "$alamattampil</td></tr>
						<tr><td>No. Telp/ Email</td><td>Rumah : $as[nohp]<br />Kantor : $as[telp_kantor]<br />HP : $as[nohp]<br />Email : $as[email]</td></tr>
						<tr><td>Pendidikan Terakhir</td><td>";
						$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$as[pendidikan]'";
						$pendidikan=$conn->query($sqlpendidikan);
						$pdd=$pendidikan->fetch_assoc();
						$pendidikannyaa=$pdd['jenjang_pendidikan'];
						echo "$pendidikannyaa</td></tr>
					</table>
					<h3>b. Data Pekerjaan Sekarang</h3>
					<table id='example1' class='table table-bordered table-striped'>
						<tr><td width='25%'>Nama lembaga/ perusahaan</td><td>";
						$namakantornya=strtoupper($as['nama_kantor']);
						echo "$namakantornya</td></tr>
						<tr><td>Jabatan</td><td>";
						$sqlgetpekerjaan="SELECT * FROM `pekerjaan` WHERE `id`='$as[pekerjaan]'";
						$getpekerjaan=$conn->query($sqlgetpekerjaan);
						$askrj=$getpekerjaan->fetch_assoc();
						$jabatannya=strtoupper($askrj['pekerjaan']);
						echo "$jabatannya</td></tr>
						<tr><td>Alamat</td><td>";
						echo "$as[alamat_kantor]</td></tr>
						<tr><td>No. Telp./ Fax./ Email</td><td>";
						echo "Telp.: $as[telp_kantor]<br />Fax. : $as[fax_kantor]<br />Email : $as[email_kantor]</td></tr>
					</table>
					<h2>Bagian 2: Data Sertifikasi</h2>
					<table id='example1' class='table table-bordered table-striped'>";
					$querycek2 = "SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `status_asesmen`!='K'";
					$resultc2=$conn->query($querycek2);
					$gstas=$resultc2->fetch_assoc();
					echo "<form role='form' method='POST' enctype='multipart/form-data'>
						<tr><td rowspan='2'>Skema Sertifikasi<br />(KKNI/Okupasi/Klaster)</td><td>Judul</td><td>$gs[judul]</td></tr>
						<tr><td>Nomor</td><td>$gs[kode_skema]</td></tr>
						<tr><td colspan='2'>Tujuan Asesmen</td><td>
												<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi1' value='Sertifikasi'"; if ($gstas['tujuan_sertifikasi']=="Sertifikasi"){echo " checked";}else{echo " checked";} echo ">
												Sertifikasi<br>
												<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi2' value='Sertifikasi Ulang'"; if ($gstas['tujuan_sertifikasi']=="Sertifikasi Ulang"){echo " checked";}else{echo "";} echo ">
												Sertifikasi Ulang<br>
												<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi3' value='Pengakuan Kompetensi Terkini (PKT)'"; if ($gstas['tujuan_sertifikasi']=="Pengakuan Kompetensi Terkini (PKT)"){echo " checked";}else{echo "";} echo ">
												Pengakuan Kompetensi Terkini (PKT)<br>
												<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi4' value='Rekognisi Pembelajaran Lampau'"; if ($gstas['tujuan_sertifikasi']=="Rekognisi Pembelajaran Lampau"){echo " checked";}else{echo "";} echo ">
												Rekognisi Pembelajaran Lampau<br>
												<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi5' value='Lainnya'"; if ($gstas['tujuan_sertifikasi']=="Lainnya"){echo " checked";}else{echo "";} echo ">
												Lainnya : <input type='text' name='tujuan_lainnya' class='form-control' value='$gstas[tujuan_lainnya]'/>
					</td></tr>
					</table>
					<h3>Daftar Unit Kompetensi sesuai kemasan:</h3>
					<div style='overflow-x:auto;'>
					<table id='example' class='table table-bordered table-striped'>
						<thead><tr><th>No</th><th>Kode Unit</th><th>Judul Unit</th><th>Jenis Standar<br />(Standar Khusus/ Standar Internasional/ SKKNI)</th></tr></thead>
						<tbody>";
						$no=1;
						$sqllsp="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$gs[id]' ORDER BY `id` ASC";
						$lsp=$conn->query($sqllsp);
						while ($pm=$lsp->fetch_assoc()){
							echo "<tr class=gradeX><td>$no</td>";
							echo "</td><td><b>$pm[kode_unit]</b></td><td>$pm[judul]";
							echo "&nbsp;<input name='ukom".$pm['id']."' type='checkbox' value='$pm[id]' ";
							$sqlgetukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `id_unitkompetensi`='$pm[id]'";
							$getukom=$conn->query($sqlgetukom);
							$ukomnya=$getukom->num_rows;
							echo "checked";
							echo " required/></td><td>"; 
							$sqlgetskkni="SELECT * FROM `skkni` WHERE `id`='$pm[id_skkni]'";
							$getskkni=$conn->query($sqlgetskkni);
							$skkx=$getskkni->fetch_assoc();
							echo $skkx['no_skkni'];
							echo"</td></tr>";
							$no++;
						}
					echo "</tbody>
					</table>
					</div>
					<h2>Bagian 3: Bukti Kelengkapan Pemohon</h2>
					<h3 id='docsyarat'>Bukti Persyaratan Dasar Pemohon</h3>";
					echo "<div style='overflow-x:auto;'>
					<table id='table-example' class='table table-bordered table-striped'>
					<thead><tr><th>No.</th><th>Persyaratan<th>File Pendukung</th><th>Status</th></tr></thead>
					<tbody>";
					$no=1;
					$sqlasesidoc="SELECT `asesi_doc`.`id` AS `id`, `asesi_doc`.`id_asesi`, `asesi_doc`.`id_skemakkni`, `asesi_doc`.`skema_persyaratan`, `asesi_doc`.`nama_doc`, `asesi_doc`.`tahun_doc`, `asesi_doc`.`nomor_doc`, `asesi_doc`.`tgl_doc`, `asesi_doc`.`file`, `asesi_doc`.`status`, `skema_persyaratan`.`id` AS `id_syarat`, `skema_persyaratan`.`persyaratan`, `skema_persyaratan`.`jenis_persyaratan` FROM `asesi_doc` RIGHT JOIN `skema_persyaratan` ON `asesi_doc`.`skema_persyaratan`=`skema_persyaratan`.`id` WHERE `asesi_doc`.`id_asesi`='$as[no_pendaftaran]' AND `asesi_doc`.`id_skemakkni`='$_GET[id]' AND `skema_persyaratan`.`jenis_persyaratan`='Dasar' ORDER BY `skema_persyaratan`.`id` ASC";
					$asesidoc=$conn->query($sqlasesidoc);
					$jumsydasar=$asesidoc->num_rows;
					if($jumsydasar==0){
						echo "<tr class=gradeX><td colspan='4'><span class='text-red'><b>PERINGATAN!.<br/>Persyaratan dasar skema belum diunggah.</b></span></td></tr>";
					}else{
						while ($pm=$asesidoc->fetch_assoc()){
							switch ($pm['status']){
								default:
									$statusnya="<font color='blue'><b>Menunggu Persetujuan</b></font>";
								break;
								case "A":
									$statusnya="<font color='green'><b>Disetujui</b></font>";
								break;
								case "R":
									$statusnya="<font color='red'><b>Ditolak</b></font>";
								break;
							}
							// cek apakah sudah direvisi atau tidakwajibkan
							$sqlcekrevdoc="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `status`!='R'";
							$cekrevdoc=$conn->query($sqlcekrevdoc);
							$jumrevdoc=$cekrevdoc->num_rows;
							//=======================================================
							if ($jumrevdoc>0 && $pm['status']<>'R'){
								$portfolioskpi=$conn->query("SELECT * FROM `skema_persyaratan` WHERE `id`='$pm[skema_persyaratan]'");
								$prt=$portfolioskpi->fetch_assoc();
								echo "<tr class=gradeX><td>$no</td><td>";
								if(empty($prt['persyaratan'])){
									echo "<span class='text-red'><b>PERINGATAN!.<br/>Persyaratan skema tidak dipilih/ tidak sesuai</b>";
									echo "<br>$pm[nama_doc]<br>No. Dokumen : <b><a href='#myModal".$pm['id']."' data-toggle='modal' data-id='".$pm['id']."'>$pm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pm['tgl_doc'])."</b></span></td><td>"; 
								}else{
									echo "<b>$prt[persyaratan]</b>";
									echo "<br>$pm[nama_doc]<br>No. Dokumen : <b><a href='#myModal".$pm['id']."' data-toggle='modal' data-id='".$pm['id']."'>$pm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pm['tgl_doc'])."</b></td><td>"; 
								}
								if (!empty($pm['file'])){
									echo"<a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Dokumen Berhasil Diunggah'></span></a>";
									echo"&nbsp;<a href='#myModal".$pm['id']."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='".$pm['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>";
								}else{
									echo "<span class='text-red'>Tidak ada dokumen</span>";
								}
								echo"</td><td>$statusnya";
								echo "<br />
								<input type='hidden' name='iddeldocasesi".$pm['id']."' value='$pm[id]'>
								<input type='submit' name='hapusdocasesi".$pm['id']."' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'>";
								echo "</td></tr>";
								$no++;
							}
							echo "<script>
								$(function(){
											$(document).on('click','.edit-record',function(e){
												e.preventDefault();
												$('#myModal".$pm['id']."').modal('show');
											});
									});
							</script>
							<!-- Modal -->
							<div class='modal fade' id='myModal".$pm['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
								<div class='modal-dialog'>
									<div class='modal-content'>
										<div class='modal-header'>
											<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
											<h4 class='modal-title' id='myModalLabel'>Dokumen Persyaratan Skema : ".$pm['nama_doc']."</h4>
											<h5 class='modal-title' id='myModalLabel'>Dokumen Persyaratan ".$as['nama'].", No. Pendaftaran ".$as['no_pendaftaran']."</h5>
										</div>";
										if (substr($pm['file'],0,4)=="http"){
											if (substr($pm['file'],-3)=="pdf" || substr($pm['file'],-3)=="PDF"){
												switch($yourbrowser){
													case "Apple Safari":
														echo "<div class='modal-body'><iframe src='".$pm['file']."' height='400' width='100%' frameborder='0' id='myiframe'></iframe>";
													break;
													case "Google Chrome":
														echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
													break;
													default:
														echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
													break;
												}
												echo 'Jenis File : '.substr($pm['file'],-3);
												//echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
											}else{
												echo "<div class='modal-body'><embed src='$pm[file]' width='100%'/>";
											}
											echo "</div>
											<div class='modal-footer'>";
												echo"<a class='btn btn-default' href='$pm[file]' download>Unduh</a><button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
											</div>";
										}else{
											if (substr($pm['file'],-3)=="pdf" || substr($pm['file'],-3)=="PDF"){
												switch($yourbrowser){
													case "Apple Safari":
														echo "<div class='modal-body'><iframe src='../foto_asesi/".$pm['file']."' height='400' width='100%' frameborder='0' id='myiframe'></iframe>";
													break;
													case "Google Chrome":
														echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
														//echo "<div class='modal-body'><object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_asesi/".$pm['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_asesi/".$pm['file']."' type='application/pdf'/></object>";
													break;
													default:
														echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
													break;
												}
												echo 'Jenis File : '.substr($pm['file'],-3);
												//echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
											}else{
												echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%'/>";
											}
											if(substr($pm['file'],-3)=="pdf" || substr($pm['file'],-3)=="PDF"){
												echo "<br/>Browser Anda : $yourbrowser $yourbrowser2<br/><span class='text-red'>Pada beberapa perangkat <b>Android</b> tidak dapat menampilkan file PDF secara langsung tanpa plugin. Untuk melihat file silahkan tekan tombol <b>Unduh</b></span></span>";
											}
											echo "</div>";
											echo "<div class='modal-footer'>";
												echo"<a class='btn btn-default' href='../foto_asesi/$pm[file]' download>Unduh</a><button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
											</div>";
										}
									echo "</div>
									</div>
							</div>";
						}
						//==============================================

					}
					echo "</tbody>
					</table>
					</div>";		
					echo "<h3 id='docsyarat'>Bukti Administratif</h3>";					
					echo "<div style='overflow-x:auto;'>
					<table id='table-example' class='table table-bordered table-striped'>
					<thead><tr><th>No.</th><th>Persyaratan<th>File Pendukung</th><th>Status</th></tr></thead>
					<tbody>";
					$noadm=1;
					$sqlasesidocadm="SELECT `asesi_doc`.`id` AS `id`, `asesi_doc`.`id_asesi`, `asesi_doc`.`id_skemakkni`, `asesi_doc`.`skema_persyaratan`, `asesi_doc`.`nama_doc`, `asesi_doc`.`tahun_doc`, `asesi_doc`.`nomor_doc`, `asesi_doc`.`tgl_doc`, `asesi_doc`.`file`, `asesi_doc`.`status`, `skema_persyaratan`.`id` AS `id_syarat`, `skema_persyaratan`.`persyaratan`, `skema_persyaratan`.`jenis_persyaratan` AS `jnsy` FROM `asesi_doc` RIGHT JOIN `skema_persyaratan` ON `asesi_doc`.`skema_persyaratan`=`skema_persyaratan`.`id` WHERE `asesi_doc`.`id_asesi`='$as[no_pendaftaran]' AND `asesi_doc`.`id_skemakkni`='$_GET[id]' AND `skema_persyaratan`.`jenis_persyaratan`='Administratif' ORDER BY `skema_persyaratan`.`id` ASC";
					$asesidocadm=$conn->query($sqlasesidocadm);
					$jumsydadminadm=$asesidocadm->num_rows;
					if($jumsydadminadm==0){
						echo "<tr class=gradeX><td colspan='4'><span class='text-red'><b>PERINGATAN!.<br/>Persyaratan administratif skema belum diunggah.</b></span></td></tr>";
					}else{
						while ($pmadm=$asesidocadm->fetch_assoc()){
							switch ($pmadm['status']){
								default:
									$statusnyaadm="<font color='blue'><b>Menunggu Persetujuan</b></font>";
								break;
								case "A":
									$statusnyaadm="<font color='green'><b>Disetujui</b></font>";
								break;
								case "R":
									$statusnyaadm="<font color='red'><b>Ditolak</b></font>";
								break;
							}
							// cek apakah sudah direvisi atau tidakwajibkan
							$sqlcekrevdocadm="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `status`!='R'";
							$cekrevdocadm=$conn->query($sqlcekrevdocadm);
							$jumrevdocadm=$cekrevdocadm->num_rows;
							//=======================================================
							if ($jumrevdocadm>0 && $pmadm['status']<>'R'){
								$portfolioskpiadm=$conn->query("SELECT * FROM `skema_persyaratan` WHERE `id`='$pmadm[skema_persyaratan]'");
								$prtadm=$portfolioskpiadm->fetch_assoc();
								echo "<tr class=gradeX><td>$noadm</td><td>";
								if(empty($prtadm['persyaratan'])){
									echo "<span class='text-red'><b>PERINGATAN!.<br/>Persyaratan skema tidak dipilih/ tidak sesuai</b>";
									echo "<br>$pmadm[nama_doc]<br>No. Dokumen : <b><a href='#myModal".$pmadm['id']."' data-toggle='modal' data-id='".$pmadm['id']."'>$pmadm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmadm['tgl_doc'])."</b></span></td><td>"; 
								}else{
									echo "<b>$prtadm[persyaratan]</b>";
									echo "<br>$pmadm[nama_doc]<br>No. Dokumen : <b><a href='#myModal".$pmadm['id']."' data-toggle='modal' data-id='".$pmadm['id']."'>$pmadm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmadm['tgl_doc'])."</b></td><td>"; 
								}
								if (!empty($pmadm['file'])){
									echo"<a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Dokumen Berhasil Diunggah'></span></a>";
									echo"&nbsp;<a href='#myModal".$pmadm['id']."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='".$pmadm['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>";
								}else{
									echo "<span class='text-red'>Tidak ada dokumen</span>";
								}
								echo"</td><td>$statusnyaadm";
								echo "<br />
								<input type='hidden' name='iddeldocasesi".$pmadm['id']."' value='$pmadm[id]'>
								<input type='submit' name='hapusdocasesi".$pmadm['id']."' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'>";
								echo "</td></tr>";
								$noadm++;
							}
							echo "<script>
								$(function(){
											$(document).on('click','.edit-record',function(e){
												e.preventDefault();
												$('#myModal".$pmadm['id']."').modal('show');
											});
									});
							</script>
							<!-- Modal -->
							<div class='modal fade' id='myModal".$pmadm['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
								<div class='modal-dialog'>
									<div class='modal-content'>
										<div class='modal-header'>
											<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
											<h4 class='modal-title' id='myModalLabel'>Dokumen Persyaratan Skema : ".$pmadm['nama_doc']."</h4>
											<h5 class='modal-title' id='myModalLabel'>Dokumen Persyaratan ".$as['nama'].", No. Pendaftaran ".$as['no_pendaftaran']."</h5>
										</div>";
										if (substr($pmadm['file'],0,4)=="http"){
											if (substr($pmadm['file'],-3)=="pdf" || substr($pmadm['file'],-3)=="PDF"){
												switch($yourbrowser){
													case "Apple Safari":
														echo "<div class='modal-body'><iframe src='".$pmadm['file']."' height='400' width='100%' frameborder='0' id='myiframe'></iframe>";
													break;
													case "Google Chrome":
														echo "<div class='modal-body'><embed src='$pmadm[file]' width='100%' height='600px'/>";
													break;
													default:
														echo "<div class='modal-body'><embed src='$pmadm[file]' width='100%' height='600px'/>";
													break;
												}
												echo 'Jenis File : '.substr($pmadm['file'],-3);
												//echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
											}else{
												echo "<div class='modal-body'><embed src='$pmadm[file]' width='100%'/>";
											}
											echo "</div>
											<div class='modal-footer'>";
												echo"<a class='btn btn-default' href='$pmadm[file]' download>Unduh</a><button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
											</div>";
										}else{
											if (substr($pmadm['file'],-3)=="pdf" || substr($pmadm['file'],-3)=="PDF"){
												switch($yourbrowser){
													case "Apple Safari":
														echo "<div class='modal-body'><iframe src='../foto_asesi/".$pmadm['file']."' height='400' width='100%' frameborder='0' id='myiframe'></iframe>";
													break;
													case "Google Chrome":
														echo "<div class='modal-body'><embed src='../foto_asesi/$pmadm[file]' width='100%' height='600px'/>";
														//echo "<div class='modal-body'><object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_asesi/".$pm['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_asesi/".$pm['file']."' type='application/pdf'/></object>";
													break;
													default:
														echo "<div class='modal-body'><embed src='../foto_asesi/$pmadm[file]' width='100%' height='600px'/>";
													break;
												}
												echo 'Jenis File : '.substr($pmadm['file'],-3);
												//echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
											}else{
												echo "<div class='modal-body'><embed src='../foto_asesi/$pmadm[file]' width='100%'/>";
											}
											if(substr($pmadm['file'],-3)=="pdf" || substr($pmadm['file'],-3)=="PDF"){
												echo "<br/>Browser Anda : $yourbrowser $yourbrowser2<br/><span class='text-red'>Pada beberapa perangkat <b>Android</b> tidak dapat menampilkan file PDF secara langsung tanpa plugin. Untuk melihat file silahkan tekan tombol <b>Unduh</b></span></span>";
											}
											echo "</div>";
											echo "<div class='modal-footer'>";
												echo"<a class='btn btn-default' href='../foto_asesi/$pmadm[file]' download>Unduh</a><button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
											</div>";
										}
									echo "</div>
									</div>
							</div>";
						}
						//==============================================
					}
					echo "</tbody></table>
					</div>";
					$jumpm=$jumsydasar+$jumsydadminadm;
					if ($jumpm<>$jumpsdev){
						echo "<br><h2><font color='red'>Proses pendaftaran dapat dilakukan bila Anda telah mengunggah SEMUA DOKUMEN PERSYARATAN SKEMA.</font></h2>";
					}
					echo "<input type='hidden' name='biaya_asesmen' value='$totbiaya'>";
					// cek tandatangan digital
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$namanya' ORDER BY `waktu` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					?>
							<div class="col-md-12">
								<label class="" for="">Tanda Tangan:</label>
								<br/>
								<div id="sig" ></div>
								<br/>
								<button id="clear">Hapus Tanda Tangan</button>
								<textarea id="signature64" name="signed" style="display: none"></textarea>
							</div>
					<script type="text/javascript">
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$("#signature64").val('');
						});
					</script>
					<?php
					  echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
						<a class='btn btn-default' id=reset-validate-form href='?module=home'>Kembali</a>
					</div>
					<div align='right' class='col-md-6 col-sm-6 col-xs-6'>";
						if ($jumpm==$jumpsdev){
							echo "<input type='submit' class='btn btn-success' name='daftarasesmen' value='Proses Pendaftaran'>";
						}else{
							echo "<input type='submit' class='btn btn-success' name='daftarasesmen' title='Tombol aktif bila semua persyaratan telah diunggah' value='Proses Pendaftaran' disabled>";
						}
					echo"</div>
					</form>";
				}
			}
			echo "</div>
		</div>
	  </div>
	</div>
</div>
<!--accordion-->
	  </div><!--col-->
		</div><!--row-->
		</section>";
}
// Bagian Input Syarat Skema LSP ==========================================================================================================
elseif ($_GET['module']=='updatesyarat'){
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$getasesi=$conn->query($sqlasesi);
	$as=$getasesi->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();
	$max_upload = (int)(ini_get('upload_max_filesize'));
	$max_post = (int)(ini_get('post_max_size'));
	$memory_limit = (int)(ini_get('memory_limit'));
	$upload_mb = min($max_upload, $max_post, $memory_limit);
	function uploadDoc($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_asesi/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
	if( isset( $_REQUEST['tambahdocasesi'] )){
		$file = $_FILES['file'];
		if(!empty($_POST['kategori'])){
			// Apabila tidak ada file yang diupload
			if (empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				echo "<script>alert('Maaf Dokumen belum terunggah/dipilih'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
			}else{
				// bila ada file yang diupload
				$id_asesi=addslashes($_SESSION['namauser']);
				$id_skemakkni=addslashes($_GET['id']);
				$skema_persyaratan=addslashes($_POST['kategori']);
				$sqlselectkat0="SELECT * FROM `skema_persyaratan` WHERE `id`='$skema_persyaratan' ORDER BY `id` ASC";
				$tampilkat0=$conn->query($sqlselectkat0);
				$ndc=$tampilkat0->fetch_assoc();
				$sqlgetasesinya="SELECT `nama` FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
				$getasesinya=$conn->query($sqlgetasesinya);
				$asss=$getasesinya->fetch_assoc();
				$nama_doc=$ndc['persyaratan']." ".$asss['nama'];
				$tgl_doc=addslashes($_POST['tgl_dokumen']);
				$tahun_doc=substr($tgl_doc,0,4);
				$nomor_doc=addslashes($_POST['nomor_dokumen']);
				$tgl_doc=date('Y-m-d');
				// jika ada file yang diunggah
				$alamatfile = uploadDoc($file);
				$query = "INSERT INTO `asesi_doc`(`id_asesi`, `id_skemakkni`, `skema_persyaratan`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[id]','$_POST[kategori]','$nama_doc','$tahun_doc','$nomor_doc','$tgl_doc','$alamatfile')";
			}
			$querycek = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$nama_doc' AND `tahun_doc`='$tahun_doc' AND `nomor_doc`='$nomor_doc' AND `tgl_doc`='$tgl_doc'";
			$resultc=$conn->query($querycek);
			$row_cnt = $resultc->num_rows;
			$querycekr = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$nama_doc' AND `tahun_doc`='$tahun_doc' AND `nomor_doc`='$nomor_doc' AND `tgl_doc`='$tgl_doc' AND `status`='R'";
			$resultcr=$conn->query($querycekr);
			$row_cntr = $resultcr->num_rows;
			if ($row_cnt>0){
				if ($row_cnt>0){
					$conn->query($query);
					//header('location:media.php?module=syarat&id=$_GET[id]');
					echo "<div class='alert alert-success alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-check'></i> Perbaikan Data Dokumen Sukses</h4>
					Anda Telah Berhasil Mengunggah Data Perbaikan/Revisi Dokumen <b>Persyaratan Sertifikasi</b></div>";
				}else{
					echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
				}
			}else{
				$conn->query($query);
				//header('location:media.php?module=syarat&id=$_GET[id]');
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
				Anda Telah Berhasil Mengunggah Data <b>Persyaratan Sertifikasi</b></div>";
			}
		}else{
			echo "<script>alert('Maaf Jenis Persyaratan Belum Dipilih!.'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	if( isset( $_REQUEST['addfromlib'] )){
		if(!empty($_POST['kategori'])){
			$alamatfile = $_POST['file_lib'];
			$query = "INSERT INTO `asesi_doc`(`id_asesi`, `id_skemakkni`, `skema_persyaratan`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[id]','$_POST[kategori]','$_POST[nama_dokumen]','$_POST[tahun_dokumen]','$_POST[nomor_dokumen]','$_POST[tgl_dokumen]','$alamatfile')";
			$querycek = "SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$_POST[kategori]' AND `nama_doc`='$_POST[nama_dokumen]' AND `tahun_doc`='$_POST[tahun_dokumen]' AND `nomor_doc`='$_POST[nomor_dokumen]' AND `tgl_doc`='$_POST[tgl_dokumen]'";
			$resultc=$conn->query($querycek);
			$row_cnt = $resultc->num_rows;
			if ($row_cnt>0){
				echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=syarat&id=$_GET[id]'</script>";
			}else{
				$conn->query($query);
				//header('location:media.php?module=syarat&id=$_GET[id]');
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
				Anda Telah Berhasil Mengunggah Data <b>Persyaratan Sertifikasi</b></div>";
			}
		}else{
			echo "<script>alert('Maaf Jenis Persyaratan Belum Dipilih!.'); window.location = 'media.php?module=syarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	if( isset( $_REQUEST['daftarasesmen'] )){
		$tgl_daftar=date("Y-m-d");
		switch($_POST['tujuan_sertifikasi']){
			case "Sertifikasi":
				$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
				$biayanya=$conn->query($sqlbiaya);
				$bys=$biayanya->fetch_assoc();
				$POSTbiaya_asesmen=$bys['nominal'];
			break;
			case "Sertifikasi Ulang":
				$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='2'";
				$biayanya=$conn->query($sqlbiaya);
				$bys=$biayanya->fetch_assoc();
				$POSTbiaya_asesmen=$bys['nominal'];
			break;
			case "Pengakuan Kompetensi Terkini (PKT)":
				$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
				$biayanya=$conn->query($sqlbiaya);
				$bys=$biayanya->fetch_assoc();
				$POSTbiaya_asesmen=$bys['nominal'];
			break;
			case "Rekognisi Pembelajaran Lampau":
				$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
				$biayanya=$conn->query($sqlbiaya);
				$bys=$biayanya->fetch_assoc();
				$POSTbiaya_asesmen=$bys['nominal'];
			break;
			default:
				$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]' AND `jenis_biaya`='1'";
				$biayanya=$conn->query($sqlbiaya);
				$bys=$biayanya->fetch_assoc();
				$POSTbiaya_asesmen=$bys['nominal'];
			break;
		}
		if ($_POST['tujuan_sertifikasi']=="Lainnya"){
			$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `tujuan_lainnya`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_POST[tujuan_lainnya]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
		}else{
			$querydas = "INSERT INTO `asesi_asesmen`(`tujuan_sertifikasi`, `id_asesi`, `id_skemakkni`, `tgl_daftar`,`biaya`) VALUES ('$_POST[tujuan_sertifikasi]', '$_SESSION[namauser]','$_GET[id]','$tgl_daftar','$POSTbiaya_asesmen')";
		}
		if (!empty($_POST['nama_kantor'])){
			$sqlupdatekantor="UPDATE `asesi` SET `jabatan`='$_POST[jabatan]', `nama_kantor`='$_POST[nama_kantor]', `alamat_kantor`='$_POST[alamat_kantor]', `telp_kantor`='$_POST[telp_kantor]', `fax_kantor`='$_POST[fax_kantor]', `email_kantor`='$_POST[email_kantor]' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
			$conn->query($sqlupdatekantor);
		}
		$querycek = "SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `status_asesmen`!='BK' AND `tujuan_sertifikasi` = '$_POST[tujuan_sertifikasi]'";
		$resultc=$conn->query($querycek);
		$row_cntasm = $resultc->num_rows;
		if ($row_cntasm === 0){
			$conn->query($querydas);
			//Notifikasi Email dan SMS====================================================
			$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
			$getskema=$conn->query($sqlgetskema);
			$gs=$getskema->fetch_assoc();
			$email=$as['email'];
			$namanya=$as['nama'];
			$no_hp=$as['nohp'];
			// Kirim email dalam format HTML ke Pendaftar
			// cek LSP Konstruksi
			$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
			$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
			$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
			if ($jumlspkonstruksi>0){
				$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
					ID Asesi: $_SESSION[namauser] <br />
					Nama: $namanya <br />
					Nomor Handphone: $as[nohp] <br />
					Skema: $gs[kode_skema] - $gs[judul]<br />
					<br /><br />Silahkan tunggu email berikutnya berisi informasi <b>PERSETUJUAN<b> dari Admin LSP beserta <b>INVOICE (TAGIHAN)</b> dan lakukan pembayaran setelah Anda menerima persetujuan dan Jadwal Asesmen. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
				$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
				$getbank=$conn->query($sqlgetbank);
				while ($rek=$getbank->fetch_assoc()){
					$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
				}
				$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
				$dari = "From: noreply@".$urldomain."\r\n";
				$dari .= "Content-type: text/html\r\n";
			}else{
				$POSTbiaya_asesmentampil="Rp. ".number_format($POSTbiaya_asesmen,0,",",".").",-";
				$pesan="Terimakasih telah melakukan pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
					ID Asesi: $_SESSION[namauser] <br />
					Nama: $namanya <br />
					Nomor Handphone: $as[nohp] <br />
					Skema: $gs[kode_skema] - $gs[judul]<br />
					Biaya: $POSTbiaya_asesmentampil<br />";
					if($dtlsp['jenis_lsp'] <> 'P2'){
						echo "<br /><br />Silahkan lakukan pembayaran sejumlah $POSTbiaya_asesmentampil. Pembayaran dapat dilakukan secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
					}
				$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
				$getbank=$conn->query($sqlgetbank);
				while ($rek=$getbank->fetch_assoc()){
					$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
				}
				$pesan.="Selanjutnya lakukan konfirmasi pembayaran di laman asesi<br>";
				$subjek="Terimakasih telah melakukan Pendaftaran Asesmen di $iden[nama_lsp]";
				$dari = "From: noreply@".$urldomain."\r\n";
				$dari .= "Content-type: text/html\r\n";
			}
			// Kirim email ke member
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();
			$sqlidentitas="SELECT * FROM `identitas`";
			$identitas=$conn->query($sqlidentitas);
			$iden=$identitas->fetch_assoc();
			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//SMS Pendaftar
			if ($pupr>0){
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lakukan pembayaran biaya asesmen sesuai yang dikirimkan ke email Anda.";
			}else{
				if($dtlsp['jenis_lsp'] <> 'P2'){
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lakukan pembayaran biaya asesmen $POSTbiaya_asesmentampil sesuai yang dikirimkan ke email Anda";
				}else{
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lihat informasi yang dikirimkan ke email Anda";
				}
			}
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
			//============================================================================
			// clear data asesmen_unitkompetensi
			$conn->query("DELETE FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]'");
			$sqllsp00="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
			$lsp00=$conn->query($sqllsp00);
			while ($pm00=$lsp00->fetch_assoc()){
				$postukom='ukom'.$pm00['id'];
				$idunx=$_POST[$postukom];
				$conn->query("INSERT INTO `asesmen_unitkompetensi`(`id_asesi`, `id_skemakkni`, `id_unitkompetensi`) VALUES ('$_SESSION[namauser]', '$_GET[id]', '$idunx')");
			}
			//=====================update data usia=========================================================
			$sqlkalkulasiusia="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
			$kalkulasiusia=$conn->query($sqlkalkulasiusia);
			$kus=$kalkulasiusia->fetch_assoc();
			$tgl_lahir = $kus['tgl_lahir'];
			// ubah ke format Ke Date Time
			$lahir = new DateTime($tgl_lahir);
			$hari_ini = new DateTime();
			$diff = $hari_ini->diff($lahir);
			$usia=$diff->y;
			$sqlupdateusia="UPDATE `asesi` SET `usia`='$usia' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
			$updateusia=$conn->query($sqlupdateusia);
			//---------------------------------------------------		
			function saveBase64ImageSecure($base64String, $folderPath) {
				// Cek format base64 valid
				if (strpos($base64String, ';base64,') === false) {
					return ['status' => false, 'error' => 'Format base64 tidak valid'];
				}

				// Pisahkan metadata dan data
				list($meta, $data) = explode(';base64,', $base64String);
				$data = base64_decode($data);

				if ($data === false) {
					return ['status' => false, 'error' => 'Gagal decode base64'];
				}

				// Validasi MIME type dari konten
				$imageInfo = getimagesizefromstring($data);
				$mime = $imageInfo['mime'] ?? '';

				// Daftar tipe yang diperbolehkan
				$allowedTypes = [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp'
				];

				if (!array_key_exists($mime, $allowedTypes)) {
					return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
				}

				// Buat nama file dan path penyimpanan
				$ext = $allowedTypes[$mime];
				$filename = uniqid('img_', true) . '.' . $ext;
				$filepath = rtrim($folderPath, '/') . '/' . $filename;

				// Buat folder jika belum ada
				if (!is_dir($folderPath)) {
					if (!mkdir($folderPath, 0755, true)) {
						return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
					}
				}

				// Simpan file
				if (file_put_contents($filepath, $data) === false) {
					return ['status' => false, 'error' => 'Gagal menyimpan file'];
				}

				return ['status' => true, 'filename' => $filename, 'path' => $filepath];
			}
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
				Anda Telah Berhasil mendaftarkan diri pada skema ini<b></b></div>";
				}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
					$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
				Anda Telah Berhasil mendaftarkan diri pada skema ini<b></b><br><b>Tanda Tangan Sukses Diupload</b></div>";
			}
		}else{
			//$conn->query($querydas);
			//Notifikasi Email dan SMS====================================================
			$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
			$getskema=$conn->query($sqlgetskema);
			$gs=$getskema->fetch_assoc();
			$email=$as['email'];
			$namanya=$as['nama'];
			$no_hp=$as['nohp'];
			// Kirim email dalam format HTML ke Pendaftar
			if ($pupr>0){
				$pesan="Terimakasih telah melakukan pemutakhiran data pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
					ID Asesi: $_SESSION[namauser] <br />
					Nama: $namanya <br />
					Nomor Handphone: $as[nohp] <br />
					Skema: $gs[kode_skema] - $gs[judul]<br />
					<br /><br />Silahkan lakukan pembayaran melalui transfer ke salah satu rekening berikut:<br /><br />";
			}else{
				$POSTbiaya_asesmentampil="Rp. ".number_format($POSTbiaya_asesmen,0,",",".").",-";
				$pesan="Terimakasih telah melakukan pemutakhiran data pendaftaran Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
					ID Asesi: $_SESSION[namauser] <br />
					Nama: $namanya <br />
					Nomor Handphone: $as[nohp] <br />
					Skema: $gs[kode_skema] - $gs[judul]<br />
					Biaya: $POSTbiaya_asesmentampil<br />";
					if($dtlsp['jenis_lsp'] <> 'P2'){
						echo "<br /><br />Silahkan lakukan pembayaran sejumlah $POSTbiaya_asesmentampil secara tunai atau melalui transfer ke salah satu rekening berikut:<br /><br />";
					}
			}
			$sqlgetbank="SELECT * FROM `rekeningbayar` WHERE `metode`!='Tunai' AND `aktif`='Y'";
			$getbank=$conn->query($sqlgetbank);
			while ($rek=$getbank->fetch_assoc()){
				$pesan.="Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]<br>";
			}
				$subjek="Terimakasih telah melakukan pemutakhiran data Pendaftaran Asesmen di $iden[nama_lsp]";
				$dari = "From: noreply@".$urldomain."\r\n";
				$dari .= "Content-type: text/html\r\n";
			// Kirim email ke member
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();
			$sqlidentitas="SELECT * FROM `identitas`";
			$identitas=$conn->query($sqlidentitas);
			$iden=$identitas->fetch_assoc();
			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//SMS Pendaftar
			if ($pupr>0){
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lakukan pembayaran biaya asesmen sesuai yang dikirimkan ke email Anda.";
			}else{
				if($dtlsp['jenis_lsp'] <> 'P2'){
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lakukan pembayaran biaya asesmen $POSTbiaya_asesmentampil sesuai yang dikirimkan ke email Anda";
				}else{
					$isisms="Yth. $namanya Pendaftaran Asesmen Skema $gs[kode_skema]-$gs[judul] berhasil, silahkan lihat informasi yang dikirimkan ke email Anda";
				}
			}
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
				}
			//============================================================================
			// clear data asesmen_unitkompetensi
			$conn->query("DELETE FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]'");
			$sqllsp00="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
			$lsp00=$conn->query($sqllsp00);
			while ($pm00=$lsp00->fetch_assoc()){
				$postukom='ukom'.$pm00['id'];
				$idunx=$_POST[$postukom];
				$conn->query("INSERT INTO `asesmen_unitkompetensi`(`id_asesi`, `id_skemakkni`, `id_unitkompetensi`) VALUES ('$_SESSION[namauser]', '$_GET[id]', '$idunx')");
			}
			//=====================update data usia=========================================================
			$sqlkalkulasiusia="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
			$kalkulasiusia=$conn->query($sqlkalkulasiusia);
			$kus=$kalkulasiusia->fetch_assoc();
			$tgl_lahir = $kus['tgl_lahir'];
			// ubah ke format Ke Date Time
			$lahir = new DateTime($tgl_lahir);
			$hari_ini = new DateTime();
			$diff = $hari_ini->diff($lahir);
			$usia=$diff->y;
			$sqlupdateusia="UPDATE `asesi` SET `usia`='$usia' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
			$updateusia=$conn->query($sqlupdateusia);
			//---------------------------------------------------		
			function saveBase64ImageSecure($base64String, $folderPath) {
				// Cek format base64 valid
				if (strpos($base64String, ';base64,') === false) {
					return ['status' => false, 'error' => 'Format base64 tidak valid'];
				}

				// Pisahkan metadata dan data
				list($meta, $data) = explode(';base64,', $base64String);
				$data = base64_decode($data);

				if ($data === false) {
					return ['status' => false, 'error' => 'Gagal decode base64'];
				}

				// Validasi MIME type dari konten
				$imageInfo = getimagesizefromstring($data);
				$mime = $imageInfo['mime'] ?? '';

				// Daftar tipe yang diperbolehkan
				$allowedTypes = [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp'
				];

				if (!array_key_exists($mime, $allowedTypes)) {
					return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
				}

				// Buat nama file dan path penyimpanan
				$ext = $allowedTypes[$mime];
				$filename = uniqid('img_', true) . '.' . $ext;
				$filepath = rtrim($folderPath, '/') . '/' . $filename;

				// Buat folder jika belum ada
				if (!is_dir($folderPath)) {
					if (!mkdir($folderPath, 0755, true)) {
						return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
					}
				}

				// Simpan file
				if (file_put_contents($filepath, $data) === false) {
					return ['status' => false, 'error' => 'Gagal menyimpan file'];
				}

				return ['status' => true, 'filename' => $filename, 'path' => $filepath];
			}
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
				Anda Telah Berhasil mendaftarkan diri pada skema ini<b></b></div>";
				}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
					$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Pendaftaran Asesmen Sukses</h4>
				Anda Telah Berhasil mendaftarkan diri pada skema ini<b></b><br><b>Tanda Tangan Sukses Diupload</b></div>";
			}
			echo "<script>alert('Anda telah memperbarui data pendaftaran uji kompetensi pada skema ini'); window.location = 'media.php?module=updatesyarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
		}
	}
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_GET[id]'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();
	echo "
    <!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Persyaratan Uji Kompetensi
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li><a href='media.php?module=skema'><i class='fa fa fa-edit'></i> Skema Sertifikasi</a></li>
        <li class='active'>Data Persyaratan</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box-group' id='accordion'>
	<!-- we are adding the .panel class so bootstrap.js collapse plugin detects it -->
	<div class='panel box box-primary'>
	  <div class='box-header with-border'>
		<h4 class='box-title'>
		  <a data-toggle='collapse' data-parent='#accordion' href='#collapseOne'>
			Persyaratan Umum Skema Sertifikasi Profesi
		  </a>
		</h4>
	  </div>
	  <div id='collapseOne' class='panel-collapse collapse in'>
		<div class='box-body'>
			<h2>$gs[judul] <b>($gs[kode_skema])</b></h2>
			<div style='overflow-x:auto;'>
			<table id='example' class='table table-bordered table-striped'>
				<thead><tr><th>No</th><th>Persyaratan</th></tr></thead>
				<tbody>";
				$no=1;
				$sqllsp="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$gs[id]' ORDER BY `id` ASC";
				$lsp=$conn->query($sqllsp);
				$jumpsdev=$lsp->num_rows;
				while ($pspm=$lsp->fetch_assoc()){
					echo "<tr class=gradeX><td>$no</td>";
					echo "</td><td>$pspm[persyaratan]</td></tr>";
					$no++;
				}
			echo "</tbody>
			</table></div>
		</div>
	  </div>
	</div>";
	if($dtlsp['jenis_lsp']<>'P2'){
		echo "<div class='panel box box-default'>
		<div class='box-header with-border'>
			<h4 class='box-title'>
			<a data-toggle='collapse' data-parent='#accordion' href='#collapseTwo'>
				Persyaratan Biaya
			</a>
			</h4>
		</div>
		<div id='collapseTwo' class='panel-collapse collapse in'>
			<div class='box-body'>
				<div style='overflow-x:auto;'>
				<table id='example' class='table table-bordered table-striped'>
				<thead><tr><th>Jenis Biaya</th><th>Nominal</th></tr></thead>
					<tbody>";
					$sqlbiaya="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$gs[id]'";
					$biayanya=$conn->query($sqlbiaya);
					$totbiaya===0;
					while ($bys=$biayanya->fetch_assoc()){
						$tampilbiaya="Rp. ".number_format($bys['nominal'],0,",",".");
						$sqljenisbi="SELECT * FROM `biaya_jenis` WHERE `id`='$bys[jenis_biaya]'";
						$jenisbi=$conn->query($sqljenisbi);
						$jnb=$jenisbi->fetch_assoc();
						echo "<tr><td>$jnb[jenis_biaya]</td><td>$tampilbiaya</td></tr>";
						$totbiaya=$totbiaya+$bys['nominal'];
					}
					$totbiayatampil="Rp. ".number_format($totbiaya,0,",",".");
					echo"</tbody>
					<!--<tfoot><tr><th>Total Biaya</th><th>$totbiayatampil</th></tr></tfoot>-->
				</table></div>";
				if ($pupr>0){
					echo "<font color='red'>Catatan : BIAYA TERSEBUT <b>BELUM TERMASUK BIAYA OPERASIONAL</b> DI MASING-MASING WILAYAH/PENYELENGGARA/TEMPAT UJI KOMPETENSI</font>";
				}
			echo "</div>
		</div>
		</div>";
	}
	echo "<div class='panel box box-success'>
	  <div class='box-header with-border'>
		<h4 class='box-title'>
		  <a data-toggle='collapse' data-parent='#accordion' href='#collapseThree'>
			Pendaftaran Uji Kompetensi Skema $gs[judul]
		  </a>
		</h4>
	  </div>
	  <div id='collapseThree' class='panel-collapse collapse in'>
		<div class='box-body'>";
			function getAge($date) { // Y-m-d format
				$now = explode("-", date('Y-m-d'));
				$dob = explode("-", $date);
				$dif = $now[0] - $dob[0];
				if ($dob[1] > $now[1]) { // birthday month has not hit this year
					$dif -= 1;
				}
				elseif ($dob[1] == $now[1]) { // birthday month is this month, check day
					if ($dob[2] > $now[2]) {
						$dif -= 1;
					}
					elseif ($dob[2] == $now[2]) { // Happy Birthday!
						$dif = $dif;
					};
				};
				return $dif;
			}
			if ($as['tgl_lahir']!=NULL){
				$usia=getAge($as['tgl_lahir']);
			}else{
				$usia===0;
			}
			if ($usia<101){
				$syaratusia="<font color='green'><b>Anda telah memenuhi Persyaratan Usia</b></font>";
			}else{
				$syaratusia="<font color='red'><b>Maaf, Anda tidak memenuhi Persyaratan Usia</b></font>";
			}
			$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$as[pendidikan]'";
			$pendidikan=$conn->query($sqlpendidikan);
			$pdas=$pendidikan->fetch_assoc();
			if ($as['pendidikan']>1){
				$syaratpend="<font color='green'><b>Anda telah memenuhi Persyaratan Pendidikan</b></font>";
			}else{
				if(!empty($as['pendidikan'])){
					$syaratpend="<font color='blue'><b>Anda merupakan asesi Non-Pendidikan</b></font>";
				}else{
					$syaratpend="<font color='red'><b>Anda belum melengkapi informasi data Pendidikan/ Non-Pendidikan, silahkan lengkapi profil ada melalui menu Profil</b></font>";
				}
			}			echo"<p>Untuk mengikuti uji kompetensi pada skema ini, silahkan lengkapi persyaratan dan dokumen berikut:<br>
			Usia Anda adalah <b>$usia tahun</b>, $syaratusia<br>
			Pendidikan terakhir Anda adalah <b>$pdas[jenjang_pendidikan]</b>, $syaratpend<br></p>";
			/* if ($as['pendidikan']>1){
				if(empty($as['foto']) || empty($as['ktp']) || empty($as['ijazah'])){
					$sydokpokok="kosong";
					echo "<div class='alert alert-warning alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum mengunggah Dokumen Pokok !</h4>
					Silahkan unggah dokumen pokok Anda (Foto, KTP, dan Ijazah Terakhir) melalui menu <b><a href='media.php?module=unggahfile'>Profil Anda</a></b></div>";
				}else{
					$sydokpokok="lengkap";
				}
			}else{
				if(empty($as['foto']) || empty($as['ktp'])){
					$sydokpokok="kosong";
					echo "<div class='alert alert-warning alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum mengunggah Dokumen Pokok !</h4>
					Silahkan unggah dokumen pokok Anda (Foto dan KTP) melalui menu <b><a href='media.php?module=unggahfile'>Profil Anda</a></b></div>";
				}else{
					$sydokpokok="lengkap";
				}
			} */
			if ($usia<101 && !empty($as['pendidikan'])){
				echo "<h4>Input Persyaratan Uji Kompetensi</h4>
				<span>Masukkan data persyaratan/pengalaman/portfolio Anda, beserta informasi yang dibutuhkan, kemudian klik <b><a class='btn btn-primary btn-xs'>Tambahkan</a></b></span> 
				<div class='row'>
					<div class='box-body'>
					  <div class='col-md-12'>
						<form role='form' method='POST' enctype='multipart/form-data'>
						<div class='form-group'>
							<label>Jenis Persyaratan</label>
							<select name='kategori' class='form-control' id='kategori'>
							<option value=''>--Pilih Kategori Persyaratan--</option>";
							$sqlselectkat="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
							$tampilkat=$conn->query($sqlselectkat);
							while($rr=$tampilkat->fetch_assoc()){
								$sqlcekpersyaratan="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$rr[id]' AND `status`!='R' ORDER BY `id` DESC";
								$asesidocps=$conn->query($sqlcekpersyaratan);
								$jumpsx=$asesidocps->num_rows;
								$sqlcekpersyaratanp="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `skema_persyaratan`='$rr[id]' AND `status`='R' ORDER BY `id` DESC";
								$asesidocpsp=$conn->query($sqlcekpersyaratanp);
								$jumpsxp=$asesidocpsp->num_rows;
								if ($jumpsx===0){
									if($jumpsxp>0){
										echo "<option value='$rr[id]'>$rr[persyaratan] (perbaikan/revisi)</option>";
									}else{
										echo "<option value='$rr[id]'>$rr[persyaratan]</option>";
									}
								}else{
									echo "";
								}
							}
							echo"</select>";
						echo"</div>
					  </div>";
					  echo "<div class='col-md-6'>
						<div class='form-group'>
							<label>Nomor Dokumen/SK</label>
							<input type='text' name='nomor_dokumen' class='form-control' placeholder='Nomor Dokumen' required>
						</div>
					  </div>";
					  echo "<div class='col-md-3'>
						<div class='form-group'>
							<label>Tanggal Dokumen/SK</label>
							<input type='date' name='tgl_dokumen' class='form-control' required>
						</div>
					  </div>
					  <div class='col-md-3'>
						<div class='form-group'>
							<label>File Pendukung</label>
							<label for='fileID'>
							<input type='file' name='file' id='fileID' accept='.pdf, image/*' onchange='readURL(this);'>
							<span>File pdf/jpg/png, maks. $upload_mb Mb</span>
						</div>
					  </div>
					  <div class='col-md-3'>
						<div class='form-group'>
						<button type='submit' class='btn btn-primary' name='tambahdocasesi'>Tambahkan</button>
						</form>
						</div>
					  </div>
					  <div class='col-md-12'>
						<div class='form-group'>
						<a href='#myModalLib".$as['no_pendaftaran']."' class='btn btn-primary' data-toggle='modal' data-id='".$as['id']."'>Tambahkan dokumen dari <em>Library</em> (pustaka anda)</a>
						</div>
					  </div>
					  <script>
					$(function(){
								$(document).on('click','.edit-record',function(e){
									e.preventDefault();
									$('#myModal".$as['no_pendaftaran']."').modal('show');
								});
						});
				</script>
				<!-- Modal -->
					<div class='modal fade' id='myModalLib".$as['no_pendaftaran']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
						<div class='modal-dialog'>
							<div class='modal-content'>
								<div class='modal-header'>
									<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
									<h4 class='modal-title' id='myModalLabel'><em>Library</em> (Pustaka) Dokumen ".$as['no_pendaftaran']."</h4>
								</div>
								<div class='modal-body'>
									<div style='overflow-x:auto; overflow-y:auto;'>
									<table id='example1' class='table table-bordered table-striped'>
										<thead><tr><th>Dokumen</th><th>Aksi</th></tr></thead>
										<tbody>";
											$sqlasesidocx="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' ORDER BY `id` DESC";
											$asesidocx=$conn->query($sqlasesidocx);
											while ($pmx=$asesidocx->fetch_assoc()){
												echo "<tr><td width='50%'>Nama Dokumen : $pmx[nama_doc]<br>No. Dokumen : <b><a href='#myModalM".$pmx['id']."' data-toggle='modal' data-id='".$pmx['id']."'>$pmx[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmx['tgl_doc'])."</b></td>
												<td width='50%'>
													<form role='form' method='POST' enctype='multipart/form-data'>
													<input type='hidden' name='nama_dokumen' value='$pmx[nama_doc]'>
													<input type='hidden' name='nomor_dokumen' value='$pmx[nomor_doc]'>
													<input type='hidden' name='tgl_dokumen' value='$pmx[tgl_doc]'>
													<input type='hidden' name='tahun_dokumen' value='$pmx[tahun_doc]'>
													<input type='hidden' name='file_lib' value='$pmx[file]'>
													<div class='col-md-12'>
													<label>Jenis Persyaratan</label>";
														$sqlselectkat="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$_GET[id]' ORDER BY `id` ASC";
														$tampilkat=$conn->query($sqlselectkat);
														while($rr=$tampilkat->fetch_assoc()){
															echo "<br><input type='radio' name='kategori' id='options$rr[id]' value='$rr[id]' required>
															 $rr[persyaratan] &nbsp;&nbsp;&nbsp;";
														}
													echo"</div><div class='col-md-12'>
													<button type='submit' name='addfromlib' class='btn btn-primary btn-block'>Gunakan</button></div>
													</form>
												</td></tr>";
												echo "<script>
													$(function(){
																$(document).on('click','.edit-record',function(e){
																	e.preventDefault();
																	$('#myModalM".$pmx['id']."').modal('show');
																});
														});
												</script>
												<!-- ModalM -->
													<div class='modal fade' id='myModalM".$pmx['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalMLabel' aria-hidden='true'>
														<div class='modal-dialog'>
															<div style='overflow-y:auto;'>
															<div class='modal-content'>
																<div class='modal-header'>
																	<h4 class='modal-title' id='myModalMLabel'>Library Dokumen Porfolio ".$pmx['nama_doc']."</h4>
																</div>";
																if (substr($pmx['file'],0,4)=="http"){
																	echo "<div class='modal-body'><embed src='$pmx[file]' width='100%' height='500px'/>";
																}else{
																	echo "<div class='modal-body'><embed src='../foto_asesi/$pmx[file]' width='100%' height='500px'/>";
																}
																echo "</div>
																<div class='modal-footer'>
																	<em><font color='red'>klik di area gelap untuk menutup</font></em>
																</div>
															</div>
															</div>
														   </div><!-- End Overflow-->
													</div>
												<!-- ModalM End-->";
											}
										echo "</tbody>
									</table>
									</div>
								</div>
								<div class='modal-footer'>
									<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
								</div>
							</div>
							</div>
					</div>
					<!-- Modal End -->
					</div>
				</div>
				<h1>FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI</h1>
				<h2>Bagian 1: Rincian Data Pemohon Sertifikasi</h2>
				<h3>a. Data Pribadi</h3>
				<table id='example1' class='table table-bordered table-striped'>
					<tr><td width='25%'>Nama Lengkap</td><td>";
					$namanya=strtoupper($as['nama']);
					echo "$namanya</td></tr>
					<tr><td>Tempat/ Tgl. Lahir</td><td>";
					$ttl=ucwords(strtolower($as['tmp_lahir'])).", ".tgl_indo($as['tgl_lahir']);
					echo "$ttl</td></tr>
					<tr><td>Jenis Kelamin</td><td>";
					switch ($as['jenis_kelamin']){
						case "L":
							$jeniskelamin="Laki-laki";
						break;
						case "P":
							$jeniskelamin="Perempuan";
						break;
						default:
							$jeniskelamin="Laki-laki / Perempuan*";
						break;
					}
					echo "$jeniskelamin</td></tr>
					<tr><td>Kebangsaan</td><td>";
					$kebangsaan=ucwords(strtolower($as['kebangsaan']));
					echo "$kebangsaan</td></tr>
					<tr><td>Alamat Rumah</td><td>";
					$alamat=$as['alamat']." RT ".$as['RT']." RW ".$as['RW']." Kel./Desa ".$as['kelurahan'];
					$sqlwil1c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[kecamatan]'";
					$wilayah1c=$conn->query($sqlwil1c);
					$wil1c=$wilayah1c->fetch_assoc();
					$sqlwil2c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[kota]'";
					$wilayah2c=$conn->query($sqlwil2c);
					$wil2c=$wilayah2c->fetch_assoc();
					$sqlwil3c="SELECT * FROM `data_wilayah` WHERE `id_wil`='$as[propinsi]'";
					$wilayah3c=$conn->query($sqlwil3c);
					$wil3c=$wilayah3c->fetch_assoc();
					$alamat2=trim($wil1c['nm_wil']).", ".trim($wil2c['nm_wil']).", ".trim($wil3c['nm_wil'])." Kodepos ".$as['kodepos'];
					$alamattampil=strtoupper($alamat)." ".strtoupper($alamat2);
					echo "$alamattampil</td></tr>
					<tr><td>No. Telp/ Email</td><td>Rumah : $as[nohp]<br />Kantor : $as[telp_kantor]<br />HP : $as[nohp]<br />Email : $as[email]</td></tr>
					<tr><td>Pendidikan Terakhir</td><td>";
					$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$as[pendidikan]'";
					$pendidikan=$conn->query($sqlpendidikan);
					$pdd=$pendidikan->fetch_assoc();
					$pendidikannyaa=$pdd['jenjang_pendidikan'];
					echo "$pendidikannyaa</td></tr>
				</table>
				<h3>b. Data Pekerjaan Sekarang</h3>
				<table id='example1' class='table table-bordered table-striped'>
					<tr><td width='25%'>Nama lembaga/ perusahaan</td><td>
					<form role='form' method='POST' enctype='multipart/form-data'>";
					$namakantornya=strtoupper($as['nama_kantor']);
					echo "<input type='text' name='nama_kantor' value='$namakantornya' class='form-control'></td></tr>
					<tr><td>Jabatan</td><td>";
					$sqlgetpekerjaan="SELECT * FROM `pekerjaan` WHERE `id`='$as[pekerjaan]'";
					$getpekerjaan=$conn->query($sqlgetpekerjaan);
					$askrj=$getpekerjaan->fetch_assoc();
					$jabatannya=strtoupper($askrj['pekerjaan']);
					echo "<input type='text' name='jabatan' value='$as[jabatan]' class='form-control'></td></tr>
					<tr><td>Alamat</td><td>";
					echo "<input type='text' name='alamat_kantor' value='$as[alamat_kantor]' class='form-control'></td></tr>
					<tr><td>No. Telp./ Fax./ Email</td><td>";
					echo "Telp.: <input type='text' name='telp_kantor' value='$as[telp_kantor]' class='form-control'><br />Fax. : <input type='text' name='fax_kantor' value='$as[fax_kantor]' class='form-control'><br />Email : <input type='text' name='email_kantor' value='$as[email_kantor]' class='form-control'></td></tr>
				</table>
				<h2>Bagian 2: Data Sertifikasi</h2>
				<table id='example1' class='table table-bordered table-striped'>";
				$querycek2 = "SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `status_asesmen`!='K'";
				$resultc2=$conn->query($querycek2);
				$gstas=$resultc2->fetch_assoc();
				echo "
					<tr><td rowspan='2'>Skema Sertifikasi<br />(KKNI/Okupasi/Klaster)</td><td>Judul</td><td>$gs[judul]</td></tr>
					<tr><td>Nomor</td><td>$gs[kode_skema]</td></tr>
					<tr><td colspan='2'>Tujuan Asesmen</td><td>
						<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi1' value='Sertifikasi'"; if ($gstas['tujuan_sertifikasi']=="Sertifikasi"){echo " checked";}else{echo " checked";} echo ">
						Sertifikasi<br>
						<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi2' value='Sertifikasi Ulang'"; if ($gstas['tujuan_sertifikasi']=="Sertifikasi Ulang"){echo " checked";}else{echo "";} echo ">
						Sertifikasi Ulang<br>
						<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi3' value='Pengakuan Kompetensi Terkini (PKT)'"; if ($gstas['tujuan_sertifikasi']=="Pengakuan Kompetensi Terkini (PKT)"){echo " checked";}else{echo "";} echo ">
						Pengakuan Kompetensi Terkini (PKT)<br>
						<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi4' value='Rekognisi Pembelajaran Lampau'"; if ($gstas['tujuan_sertifikasi']=="Rekognisi Pembelajaran Lampau"){echo " checked";}else{echo "";} echo ">
						Rekognisi Pembelajaran Lampau<br>
						<input type='radio' required='required' name='tujuan_sertifikasi' id='tujuansertifikasi5' value='Lainnya'"; if ($gstas['tujuan_sertifikasi']=="Lainnya"){echo " checked";}else{echo "";} echo ">
						Lainnya : <input type='text' name='tujuan_lainnya' class='form-control' value='$gstas[tujuan_lainnya]'/>
				</td></tr>
				</table>
				<h3>Daftar Unit Kompetensi sesuai kemasan:</h3>
				<div style='overflow-x:auto;'>
				<table id='example' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Kode Unit</th><th>Judul Unit</th><th>Jenis Standar<br />(Standar Khusus/ Standar Internasional/ SKKNI)</th></tr></thead>
					<tbody>";
					$no=1;
					$sqllsp="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$gs[id]' ORDER BY `id` ASC";
					$lsp=$conn->query($sqllsp);
					while ($pmun=$lsp->fetch_assoc()){
						echo "<tr class=gradeX><td>$no</td>";
						echo "</td><td><b>$pmun[kode_unit]</b></td><td>$pmun[judul]";
						echo "&nbsp;<input name='ukom".$pmun['id']."' type='checkbox' value='$pmun[id]' ";
						$sqlgetukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$_GET[id]' AND `id_unitkompetensi`='$pmun[id]'";
						$getukom=$conn->query($sqlgetukom);
						$ukomnya=$getukom->num_rows;
						//if ($ukomnya>0){
							echo "checked";
						//}
						echo " required/></td><td>";
						if(!empty($pmun['id_skkni'])){
							$sqlgetskkni="SELECT * FROM `skkni` WHERE `id`='$pmun[id_skkni]'";
							$getskkni=$conn->query($sqlgetskkni);
							$skkx=$getskkni->fetch_assoc();
							echo $skkx['no_skkni'];
						}else{
							echo "";
						}
						echo"</td></tr>";
						$no++;
					}
				echo "</tbody>
				</table></div>
				<h2>Bagian 3: Bukti Kelengkapan Pemohon</h2>
				<h3>Bukti Persyaratan Dasar Pemohon</h3>
				<div class='row'>
				<div class='box-body'>
				<h3>Data Dokumen Persyaratan</h3>
				<div style='overflow-x:auto;'>
				<table id='table-example' class='table table-bordered table-striped'>
				<thead><tr><th>No.</th><th>Persyaratan<th>File Pendukung</th><th>Status</th></tr></thead>
				<tbody>";
				$no=1;
				$sqlasesidoc="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$_GET[id]' AND `status` != 'R' ORDER BY `id` DESC";
				$asesidoc=$conn->query($sqlasesidoc);
				$jumpm=$asesidoc->num_rows;
				while ($pm=$asesidoc->fetch_assoc()){
					$hapusdocasesi='hapusdocasesi'.$pm['id'];
					$iddeldocasesi='iddeldocasesi'.$pm['id'];
					if( isset( $_REQUEST[$hapusdocasesi] )){
						$cekdu="SELECT * FROM `asesi_doc` WHERE `id`='".$_POST[$iddeldocasesi]."'";
						$result = $conn->query($cekdu);
						if ($result->num_rows > 0){
							$sqlhapus="DELETE FROM `asesi_doc` WHERE `id`='".$_POST[$iddeldocasesi]."'";
							$conn->query($sqlhapus);
							echo "<div class='alert alert-danger alert-dismissible'>
								<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
								<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
								Anda Telah Berhasil Menghapus Data <b>Persyaratan Sertifikasi</b></div>";
							echo "<script>alert('Anda telah berhasil menghapus dokumen persyaratan uji kompetensi pada skema ini'); window.location = 'media.php?module=updatesyarat&id=$_GET[id]&ida=$_SESSION[namauser]'</script>";
						}else{
							echo "<script>alert('Maaf Persyaratan Skema dengan tersebut Tidak Ditemukan');</script>";
						}
					}
					switch ($pm['status']){
					default:
						$statusnya="<font color='blue'><b>Menunggu<br />Persetujuan</b></font>";
					break;
					case "A":
						$statusnya="<font color='green'><b>Disetujui</b></font>";
					break;
					case "R":
						$statusnya="<font color='red'><b>Ditolak</b></font>";
					break;
					}
					$portfolioskpi=$conn->query("SELECT * FROM `skema_persyaratan` WHERE `id`='$pm[skema_persyaratan]'");
					$prt=$portfolioskpi->fetch_assoc();
					echo "<tr class=gradeX><td>$no</td><td><b>$prt[persyaratan]</b><br>$pm[nama_doc]<br>No. Dokumen : <b><a href='#myModal".$pm['id']."' data-toggle='modal' data-id='".$pm['id']."'>$pm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pm['tgl_doc'])."</b></td><td>"; 
					if (!empty($pm['file'])){
						echo"<a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Dokumen Berhasil Diunggah'></span></a>";
						echo"&nbsp;<a href='#myModal".$pm['id']."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='".$pm['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>";
					}else{
						echo "<span class='text-red'>Tidak ada dokumen</span>";
					}
					echo"</td><td>$statusnya";
					//if ($pm['status']=='P'){
						echo "<br />
						<input type='hidden' name='iddeldocasesi".$pm['id'],"' value='$pm[id]'>
						<input type='submit' name='hapusdocasesi".$pm['id']."' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'>";
					//}
					echo "</td></tr>";
					$no++;
					echo "<script>
						$(function(){
								$(document).on('click','.edit-record',function(e){
									e.preventDefault();
									$('#myModal".$pm['id']."').modal('show');
								});
						});
					</script>
					<!-- Modal -->
					<div class='modal fade' id='myModal".$pm['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
						<div class='modal-dialog'>
							<div class='modal-content'>
								<div class='modal-header'>
									<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
									<h4 class='modal-title' id='myModalLabel'>Dokumen Porfolio ".$pm['nama_doc']."</h4>
								</div>";
								if (substr($pm['file'],0,4)=="http"){
									if (substr($pm['file'],-3)=="pdf"){
										echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
									}else{
										echo "<div class='modal-body'><embed src='$pm[file]' width='100%'/>";
									}
								}else{
									if (substr($pm['file'],-3)=="pdf"){
										echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
									}else{
										echo "<div class='modal-body'><embed src='../foto_asesi/$pm[file]' width='100%' height='600px'/>";
									}
								}
								echo "</div>
								<div class='modal-footer'>
									<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
								</div>
							</div>
						</div>
					</div>";
				}
				echo "</tbody></table></div>";
				if ($jumpm<>$jumpsdev){
					echo "<br><h2><font color='red'>Proses pendaftaran dapat dilakukan bila Anda telah mengunggah SEMUA DOKUMEN PERSYARATAN SKEMA.</font></h2>";
				}
				echo "<input type='hidden' name='biaya_asesmen' value='$totbiaya'>";
				// cek tandatangan digital
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$namanya' ORDER BY `waktu` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				?>
						<div class="col-md-12">
							<label class="" for="">Tanda Tangan:</label>
							<br/>
							<div id="sig" ></div>
							<br/>
							<button id="clear">Hapus Tanda Tangan</button>
							<textarea id="signature64" name="signed" style="display: none"></textarea>
						</div>
				<script type="text/javascript">
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$("#signature64").val('');
					});
				</script>
				<?php
				  echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
					<a class='btn btn-default' id=reset-validate-form href='?module=home'>Kembali</a>
				</div>
				<div align='right' class='col-md-6 col-sm-6 col-xs-6'>";
					if ($jumpm==$jumpsdev){
						echo "<input type='submit' class='btn btn-success' name='daftarasesmen' value='Proses Pendaftaran'>";
					}else{
						echo "<input type='submit' class='btn btn-success' name='daftarasesmen' title='Tombol aktif bila semua persyaratan telah diunggah' value='Proses Pendaftaran' disabled>";
					}
				echo"</div>
				</form>";
			}
			echo "</div>
		</div>
	  </div>
	</div>
</div>
<!--accordion-->
	  </div><!--col-->
		</div><!--row-->
		</section>";
}
// Bagian Profil Asesi
elseif ($_GET['module']=='profil'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Profil Asesi
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Profil Asesi</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-md-3'>
          <!-- Profile Image -->
          <div class='box box-primary'>
            <div class='box-body box-profile'>";
		if (empty($rowAgen['foto'])){
              		echo"<img class='profile-user-img img-responsive img-circle' src='images/default.jpg' alt='User profile picture' style='width:128px; height:128px;'>";
		}else{
              	if (substr($rowAgen['foto'],0,4)=="http"){
					echo"<img class='profile-user-img img-responsive img-circle' src='$rowAgen[foto]' alt='User profile picture' style='width:128px; height:128px;'>";
				}else{
					echo"<img class='profile-user-img img-responsive img-circle' src='../foto_asesi/$rowAgen[foto]' alt='User profile picture' style='width:128px; height:128px;'>";
				}
		}
              echo "<h3 class='profile-username text-center'>$rowAgen[nama]</h3>
              <p class='text-muted text-center'>$rowAgen[no_pendaftaran]</p>
			  <br>
			  <a href='?module=editprofil' class='btn btn-block btn-primary'>Ubah Profil</a>
			  <br>
			  <a href='?module=unggahfile' class='btn btn-block btn-primary'>Unggah Dokumen</a>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
        <div class='col-md-9'>		
		<!-- About Me Box -->
          <div class='box box-primary'>
            <div class='box-header with-border'>
              <strong><h3 class='box-title'>Detail Data</h3></strong>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
			<br>
              <strong class='col-md-3'>Nomor Registrasi (Pendaftaran)</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'><b>$rowAgen[no_pendaftaran]</b></span>
			   <br><br>
              <strong class='col-md-3'>Nomor KTP</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'>$rowAgen[no_ktp]</span>
			   <br><br>
              <strong class='col-md-3'>Nama Lengkap</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'>$rowAgen[nama]</span>
			   <br><br>
              <strong class='col-md-3'>Tempat, Tanggal Lahir</strong>";
				$date = date_create($rowAgen['tgl_lahir']);
				$tanggal_lahir = date_format($date, 'd F Y');
			  echo"<span class='col-md-9 col-sm-12 col-xs-12'>$rowAgen[tmp_lahir], $tanggal_lahir</span>
			   <br><br>
              <strong class='col-md-3'>Alamat</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'>";
			$sqlwil1="SELECT * FROM `data_wilayah` WHERE `id_wil`='$rowAgen[kecamatan]'";
			$wilayah1=$conn->query($sqlwil1);
			$wil1=$wilayah1->fetch_assoc();
			$sqlwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$rowAgen[kota]'";
			$wilayah2=$conn->query($sqlwil2);
			$wil2=$wilayah2->fetch_assoc();
			$sqlwil3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$rowAgen[propinsi]'";
			$wilayah3=$conn->query($sqlwil3);
			$wil3=$wilayah3->fetch_assoc();
			echo $rowAgen['alamat']." RT ".$rowAgen['RT'].", RW ".$rowAgen['RW'].", ".$wil1['nm_wil'].", ".$wil2['nm_wil'].", ".$wil3['nm_wil']." ".$rowAgen['kodepos'];
			   echo"</span><br><br>
                           <strong class='col-md-3'>Nomor HP</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'>$rowAgen[nohp]</span>
			   <br><br>
              <strong class='col-md-3'>Email</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'><a href='mailto:$rowAgen[email]'>$rowAgen[email]</a></span>
			   <br><br>
              <strong class='col-md-3'>Pendidikan Terakhir</strong>
               <span class='col-md-9 col-sm-12 col-xs-12'>";
			$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$rowAgen[pendidikan]'";
			$pendidikan=$conn->query($sqlpendidikan);
			$jpen=$pendidikan->fetch_assoc();
				echo"$jpen[jenjang_pendidikan]</span>
			   <br><br>
              <hr>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Ubah Profil
elseif ($_GET['module']=='editprofil'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		<h1>
		Ubah Data Profil
			<small></small>
		</h1>
		<ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li><a href='media.php?module=profil'>Profil Asesi</a></li>
			<li class='active'>Edit</li>
		</ol>
		</section>";
	function uploadFoto($file) {

		// Ekstensi gambar yang diizinkan
		$allowed_ext = ['jpg','jpeg','png','gif','JPG','JPEG','PNG','GIF'];

		// Folder tujuan
		$destination = "../foto_asesi/";

		// Jika ada error upload
		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Validasi ukuran file (maksimal 5MB)
		$max_size = 5 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 5MB).";
			return null;
		}

		// 3. Validasi apakah benar file gambar
		$img = @getimagesize($file_tmp);
		if ($img === false) {
			echo "File bukan gambar atau file rusak.";
			return null;
		}

		// 4. Validasi MIME gambar
		$allowed_mime = ['image/jpeg','image/png','image/gif'];
		if (!in_array($img['mime'], $allowed_mime)) {
			echo "Tipe gambar tidak valid.";
			return null;
		}

		// 5. Buat nama file baru yang aman dan unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 6. Upload file ke folder tujuan
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		// 7. Return nama file yang berhasil diupload
		return $alamatfile;
	}
	if( isset( $_REQUEST['simpan'] ))
	{				
		$nama=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(strtoupper(str_replace("'","`",$_POST['nama'])),ENT_QUOTES))));
		$no_ktp=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['no_ktp'],ENT_QUOTES))));
		$tmp_lahir=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['tmp_lahir'],ENT_QUOTES))));
		$alamat=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(str_replace("'","`",$_POST['alamat']),ENT_QUOTES))));
		$rt=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['rt'],ENT_QUOTES))));
		$rw=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['rw'],ENT_QUOTES))));
		$kelurahan=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['kelurahan'],ENT_QUOTES))));
		$kecamatan=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['kecamatan'],ENT_QUOTES))));
		$kota=$_POST['kota'];
		$propinsi=$_POST['propinsi'];
		$kodepos=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['kodepos'],ENT_QUOTES))));
		$no_hp=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['no_hp'],ENT_QUOTES))));
		$email=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['email'],ENT_QUOTES))));
		$pendidikan_terakhir=$_POST['pendidikan_terakhir'];
		$prodi=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['prodi'],ENT_QUOTES))));
		$tahun_lulus=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['tahun_lulus'],ENT_QUOTES))));
		$jenis_kelamin=$_POST['jenis_kelamin'];
		$kebangsaan=$_POST['kebangsaan'];
		$lembaga_pendidikan=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(str_replace("'","`",$_POST['lembaga_pendidikan']),ENT_QUOTES))));
		$jabatan=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['jabatan'],ENT_QUOTES))));
		$nama_kantor=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(str_replace("'","`",$_POST['nama_kantor']),ENT_QUOTES))));
		$alamat_kantor=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(str_replace("'","`",$_POST['alamat_kantor']),ENT_QUOTES))));
		$telp_kantor=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['telp_kantor'],ENT_QUOTES))));
		$fax_kantor=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['fax_kantor'],ENT_QUOTES))));
		$email_kantor=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['email_kantor'],ENT_QUOTES))));
		$file = $_FILES['file'];
		if(empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name']))
		{
			$alamatfile=$rowAgen['foto'];
		}else {
			if(!empty($rowAgen['foto'])){
				if (substr($rowAgen['foto'],0,4)!="http"){
					unlink('../foto_asesi/'.$rowAgen['foto']);
				}
				$alamatfile = uploadFoto($file);
			}else{
				$alamatfile = uploadFoto($file);
			}
		}
		if($dtlsp['jenis_lsp']=='P1-LDP'){
			$no_induknya=mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars(strtoupper(str_replace("'","`",$_POST['no_induk'])),ENT_QUOTES))));
			$query = "UPDATE `asesi` SET `no_induk`='$no_induknya', `nama`='$nama', `tmp_lahir`='$tmp_lahir',`tgl_lahir`='$_POST[tgl_lahir]',`email`='$email',`nohp`='$no_hp',`no_ktp`='$no_ktp',`alamat`='$alamat',`RT`='$rt',`RW`='$rw',`kelurahan`='$kelurahan',`kecamatan`='$kecamatan',`kota`='$kota',`propinsi`='$propinsi',`kodepos`='$kodepos',`pendidikan`='$pendidikan_terakhir',`lembaga_pendidikan`='$lembaga_pendidikan',`prodi`='$prodi',`tahun_lulus`='$tahun_lulus',`jenis_kelamin`='$jenis_kelamin',`kebangsaan`='$kebangsaan',`foto`='$alamatfile', `pekerjaan`='$_POST[pekerjaan]',`jabatan`='$jabatan',`nama_kantor`='$nama_kantor',`alamat_kantor`='$alamat_kantor',`telp_kantor`='$telp_kantor',`fax_kantor`='$fax_kantor',`email_kantor`='$email_kantor' WHERE `no_pendaftaran` = '$_SESSION[namauser]'";
		}else{
			$query = "UPDATE `asesi` SET `nama`='$nama', `tmp_lahir`='$tmp_lahir',`tgl_lahir`='$_POST[tgl_lahir]',`email`='$email',`nohp`='$no_hp',`no_ktp`='$no_ktp',`alamat`='$alamat',`RT`='$rt',`RW`='$rw',`kelurahan`='$kelurahan',`kecamatan`='$kecamatan',`kota`='$kota',`propinsi`='$propinsi',`kodepos`='$kodepos',`pendidikan`='$pendidikan_terakhir',`lembaga_pendidikan`='$lembaga_pendidikan',`prodi`='$prodi',`tahun_lulus`='$tahun_lulus',`jenis_kelamin`='$jenis_kelamin',`kebangsaan`='$kebangsaan',`foto`='$alamatfile', `pekerjaan`='$_POST[pekerjaan]',`jabatan`='$jabatan',`nama_kantor`='$nama_kantor',`alamat_kantor`='$alamat_kantor',`telp_kantor`='$telp_kantor',`fax_kantor`='$fax_kantor',`email_kantor`='$email_kantor' WHERE `no_pendaftaran` = '$_SESSION[namauser]'";
		}
		if ($conn->query($query) == TRUE) {
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Ubah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Data <b>Profil Anda</b></div>";
		//echo('<script>location.href = 'Location: editdata.php?type=$type&id=$id&edit=sukses';</script>');
			die("<script>location.href = 'media.php?module=profil'</script>");
		} else {
			echo "Error: " . $conn->error;
		}
	}
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            <form role='form' method='POST' enctype='multipart/form-data'>
              <div class='box-body'>";
		if ($rowAgen['tgl_lahir']==NULL){
			echo "<div class='alert alert-info alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-info'></i> Lengkapi Data Profil Anda</h4>
			Silahkan lengkapi data <b>Profil Anda</b> untuk dapat melanjutkan</div>";
		}
		echo"<div class='row'>
		    <div class='col-md-6'>			  
				<div class='col-md-12'>			  
					<div class='form-group'>
						<label for='fileID'>";
						if (empty($rowAgen['foto'])){
				              		echo"<img class='profile-user-img img-responsive img-circle' src='images/default.jpg' alt='User profile picture' style='width:150px; height:150px;'>";
						}else{
							if (substr($rowAgen['foto'],0,4)=="http"){
								echo"<img class='profile-user-img img-responsive img-circle' src='$rowAgen[foto]' alt='User profile picture' style='width:150px; height:150px;'>";
							}else{
								echo"<img class='profile-user-img img-responsive img-circle' src='../foto_asesi/$rowAgen[foto]' alt='User profile picture' style='width:150px; height:150px;'>";
							}
						}
						echo "</label>
						<input type='file' name='file' id='fileID' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
				</div>
				<div class='col-md-6'>  
					<div class='form-group'>
						<label>Nama</label>
						<input required type='text'  name='nama' value='$rowAgen[nama]' class='form-control'>
					</div>
				</div>
				<div class='col-md-6'>  
					<div class='form-group'>
						<label>Nomor KTP</label>
						<input required type='text'  name='no_ktp' value='$rowAgen[no_ktp]' class='form-control'>
					</div>
				</div>";
				if($dtlsp['jenis_lsp']=='P1-LDP'){
					echo "<div class='col-md-6'>  
						<div class='form-group'>
							<label>Nomor Induk/ NIS/ NIM/ NPM</label>
							<input required type='text'  name='no_induk' value='$rowAgen[no_induk]' class='form-control'>
						</div>
					</div>";
				}
				echo "<div class='col-md-6'>
					<div class='form-group'>
						<label>Jenis Kelamin</label>
						<select required class='form-control' name='jenis_kelamin'>";		
							echo "<option value='L'";
							if ($rowAgen['jenis_kelamin']=='L'){
								echo "selected";
							}
							echo ">Laki-laki</option>";					
							echo "<option value='P'";
							if ($rowAgen['jenis_kelamin']=='P'){
								echo "selected";
							}
							echo ">Perempuan</option>";
						echo "</select>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Pendidikan Terakhir</label>
						<select required class='form-control' name='pendidikan_terakhir'>
							<option>--pilih jenis pendidikan--</option>";
						$sqlpendidikan="SELECT * FROM `pendidikan` ORDER BY `id` ASC";
						$pendidikan=$conn->query($sqlpendidikan);
						while ($pdd=$pendidikan->fetch_assoc()){
							echo "<option value='$pdd[id]'";
							if ($pdd['id']==$rowAgen['pendidikan'] || (empty($rowAgen['pendidikan']) && $pdd['id']==4)){
								echo "selected";
							}
							echo ">$pdd[jenjang_pendidikan]</option>";					
						}
						echo "</select>
					</div>
				</div>
				<div class='col-md-12'>  
					<div class='form-group'>
						<label>Universitas/ Lembaga Pendidikan</label>
						<input required type='text'  name='lembaga_pendidikan' value='$rowAgen[lembaga_pendidikan]' class='form-control'>
					</div>
				</div>
				<div class='col-md-9'>  
					<div class='form-group'>
						<label>Jurusan/Program Studi</label>
						<input required type='text'  name='prodi' value='$rowAgen[prodi]' class='form-control'>
					</div>
				</div>
				<div class='col-md-3'>  
					<div class='form-group'>
						<label>Tahun Lulus</label>
						<input required type='text'  name='tahun_lulus' value='$rowAgen[tahun_lulus]' class='form-control'>
					</div>
				</div>
				<div class='col-md-6'>			  
					<div class='form-group'>
						<label>Tempat Lahir</label>
						<input required type='text'  name='tmp_lahir' value='$rowAgen[tmp_lahir]' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-6'>			  
					<div class='form-group'>
						<label>Tanggal Lahir</label>
						<input required type='date'  name='tgl_lahir' value='$rowAgen[tgl_lahir]' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-12'>
					<div class='form-group'>
						<label>Kebangsaan</label>
						<select required class='form-control' name='kebangsaan'>";
						$sqlkebangsaan="SELECT * FROM `kebangsaan` ORDER BY `negara` ASC";
						$kebangsaan=$conn->query($sqlkebangsaan);
						while ($bgs=$kebangsaan->fetch_assoc()){
							echo "<option value='$bgs[negara]'";
							if ($bgs['negara']==$rowAgen['kebangsaan']){
								echo "selected";
							}
							echo ">$bgs[negara]</option>";					
						}
						echo "</select>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Nomor HP</label>
						<input required type='text' name='no_hp' value='$rowAgen[nohp]' class='form-control' maxlength='14'>
					</div>
				</div>
				<div class='col-md-6'>			
					<div class='form-group'>
						<label>E-mail</label>
						<input required type='text' name='email' value='$rowAgen[email]' class='form-control'>
					</div>				
				</div>
		</div>
		<div class='col-md-6'>			  
				<div class='col-md-12'>				
					<div class='form-group'>
						<label>Alamat</label>
						<input required type='text'  name='alamat' value='$rowAgen[alamat]' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-3'>
					<div class='form-group'>
						<label>RT</label>
						<input required type='text' name='rt' value='$rowAgen[RT]' class='form-control'>
					</div>
				</div>
				<div class='col-md-3'>
					<div class='form-group'>
						<label>RW</label>
						<input required type='text' name='rw' value='$rowAgen[RW]'class='form-control'>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Provinsi</label>
						<div class='form-group'>
						<select name='propinsi' class='form-control' id='propinsi'>";
						$sqlpropinsi="SELECT * FROM  `data_wilayah` WHERE  id_level_wil='1' AND id_induk_wilayah!='NULL' ORDER BY id_wil ASC";
						$propinsi=$conn->query($sqlpropinsi);
   						while($prop=$propinsi->fetch_assoc()){
   							echo "<option value='$prop[id_wil]'";
							if ($prop['id_wil']==$rowAgen['propinsi']){
								echo "selected";
							}
							echo ">$prop[nm_wil]</option>";
						}
						echo"</select>";
					echo"</div>
					</div>
				</div>
				<div class='col-md-6'>				
					<div class='form-group'>
						<label>Kota</label>
						<select name='kota' class='form-control' id='kota'>";
						$sqlkota="SELECT * FROM  `data_wilayah` WHERE  id_wil='$rowAgen[kota]'";
						$kota=$conn->query($sqlkota);
						$nk=$kota->fetch_assoc();
						echo"<option value='$rowAgen[kota]'>$nk[nm_wil]</option>";
						echo"</select>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Kecamatan</label>
						<select name='kecamatan' class='form-control' id='kecamatan'>";
						$sqlkecamatan="SELECT * FROM  `data_wilayah` WHERE  id_wil='$rowAgen[kecamatan]'";
						$kec=$conn->query($sqlkecamatan);
						$kc=$kec->fetch_assoc();
						echo"<option value='$rowAgen[kecamatan]'>$kc[nm_wil]</option>";
						echo"</select>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Kelurahan</label>
						<select name='kelurahan' class='form-control' id='kelurahan'>";
						$sqldesa="SELECT * FROM  `data_wilayah` WHERE  id_wil='$rowAgen[kelurahan]'";
						$desa=$conn->query($sqldesa);
						$ds=$desa->fetch_assoc();
						echo"<option value='$rowAgen[kelurahan]'>$ds[nm_wil]</option>";
						echo"</select>
					</div>
				</div>
				<div class='col-md-6'>
					<div class='form-group'>
						<label>Kode Pos</label>
						<input type='text' name='kodepos' value='$rowAgen[kodepos]' class='form-control'"; if($pupr>0){echo " required";} echo ">
					</div>
				</div>
				<div class='col-md-12'>  
					<div class='form-group'>
						<label>Pekerjaan/ Pengalaman Magang</label>
						<select  name='pekerjaan' class='form-control'>";
							$sqlgetpekerjaan="SELECT * FROM `pekerjaan` ORDER BY `id` ASC";
							$getpekerjaan=$conn->query($sqlgetpekerjaan);
							while ($krj=$getpekerjaan->fetch_assoc()){
								echo "<option value='$krj[id]' ";if ($krj['id']==$rowAgen['pekerjaan'] || (empty($rowAgen['pekerjaan']) && $krj['id']==3)){echo "selected";}echo ">$krj[pekerjaan]</option>";
							}
						echo "</select>
					</div>
				</div>
				<div class='col-md-12'>			
					<div class='form-group'>
						<label>Jabatan / Posisi saat magang</label>
						<input required type='text'  name='jabatan' value='".(trim($rowAgen['jabatan'])!==''?$rowAgen['jabatan']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-12'>			
					<div class='form-group'>
						<label>Nama Perusahaan</label>
						<input required type='text'  name='nama_kantor' value='".(trim($rowAgen['nama_kantor'])!==''?$rowAgen['nama_kantor']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-12'>			
					<div class='form-group'>
						<label>Alamat Perusahaan/Alamat Magang</label>
						<input required type='text'  name='alamat_kantor' value='".(trim($rowAgen['alamat_kantor'])!==''?$rowAgen['alamat_kantor']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-6'>			
					<div class='form-group'>
						<label>Telp. Perusahaan/Magang</label>
						<input required type='text'  name='telp_kantor' value='".(trim($rowAgen['telp_kantor'])!==''?$rowAgen['telp_kantor']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-6'>			
					<div class='form-group'>
						<label>Fax. Perusahaan/Magang</label>
						<input required type='text'  name='fax_kantor' value='".(trim($rowAgen['fax_kantor'])!==''?$rowAgen['fax_kantor']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
				<div class='col-md-12'>			
					<div class='form-group'>
						<label>Email Perusahaan/Magang</label>
						<input required type='text'  name='email_kantor' value='".(trim($rowAgen['email_kantor'])!==''?$rowAgen['email_kantor']:'-')."' class='form-control'>
						</select>
					</div>
				</div>
              </div>
              <!-- /.box-body -->
	</div>
	<!-- /.row -->
              <div class='box-footer'>
                <center><button type='submit' class='btn btn-primary form-control' name='simpan'>Simpan</button></center>
              </div>
            </form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Konfirmasi Pembayaran
elseif ($_GET['module']=='konfirmbayar'){
    //include "modul/mod_password/password.php";
}
// Bagian Password
elseif ($_GET['module']=='password'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
if( isset( $_REQUEST['ubahpassword'] ))
	{				
		$pass_lama=md5($_POST['pass_lama']);
		$pass_baru=md5($_POST['pass_baru']);
		if (empty($_POST['pass_baru']) OR empty($_POST['pass_lama']) OR empty($_POST['pass_ulangi'])){
			echo "<div class='alert alert-danger alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Ubah Password Gagal</h4>
			Maaf Ubah Password Gagal!. <b>Anda harus mengisikan semua data pada form Ganti Password.</b></div>";
		}else{ 
			if (strlen($_POST['pass_baru'])<8){
				echo "<div class='alert alert-danger alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Ubah Password Gagal</h4>
				Maaf Ubah Password Gagal!. <b>Password minimal 8 karakter</b></div>";
			}else{
				// Apabila password lama cocok dengan password admin di database
				if ($pass_lama==$_POST['password']){
					// Pastikan bahwa password baru yang dimasukkan sebanyak dua kali sudah cocok
					if ($_POST['pass_baru']==$_POST['pass_ulangi']){
						$query="UPDATE `asesi` SET `password` = '$pass_baru' WHERE `no_pendaftaran`='$_SESSION[namauser]'";
						if ($conn->query($query) == TRUE) {
							echo "<div class='alert alert-success alert-dismissible'>
							<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
							<h4><i class='icon fa fa-check'></i> Ubah Password Sukses</h4>
							Ganti Kata Sandi (Password) Berhasil<b></b></div>";
							//die("<script>location.href = 'media.php?module=password'</script>");
						} else {
							echo "Error: " . $query . "<br>" . $conn->error;
						}
					}else{
    						echo "<div class='alert alert-danger alert-dismissible'>
						<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
						<h4><i class='icon fa fa-warning'></i> Ubah Password Gagal</h4>
						Maaf Ubah Password Gagal!. <b>Password baru yang Anda masukkan sebanyak dua kali belum cocok.</b></div>";
  					}
				}else{
  					echo "<div class='alert alert-danger alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-warning'></i> Ubah Password Gagal</h4>
					Maaf Ubah Password Gagal!. <b>Anda salah memasukkan Password Lama Anda.</b></div>";
				}
			}
		}
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Ubah Kata Sandi (Password)
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Ubah Password</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
		<form role='form' method='POST' enctype='multipart/form-data'>
          	<input type='hidden' name='no_pendaftaran' value='$r[no_pendaftaran]'>
		  <input type='hidden' name='password' value='$r[password]'>
		  <div class='col-md-5 col-sm-5 col-xs-12'>
			<strong>Masukkan Password Lama (sebelumnya)</strong>
		  </div>
		  <div class='col-md-7 col-sm-7 col-xs-12'>
			<div class='form-group'>				
				<input class='form-control' type=text name='pass_lama'>
			</div>
		  </div>
		  <div class='col-md-5 col-sm-5 col-xs-12'>
			<strong>Masukkan Password Baru</strong>
		  </div>
		  <div class='col-md-7 col-sm-7 col-xs-12'>
			<div class='form-group'>				
				<input class='form-control' type=text name='pass_baru'>
				<span class='help-block'>minimal 8 karakter</span>
			</div>
		  </div>
		  <div class='col-md-5 col-sm-5 col-xs-12'>
			<strong>Masukkan Lagi Password Baru</strong>
		  </div>
		  <div class='col-md-7 col-sm-7 col-xs-12'>
			<div class='form-group'>				
				<input class='form-control' type=text name='pass_ulangi'>
				<span class='help-block'>minimal 8 karakter</span>
			</div>
		  </div>
		  <div align='left' class='col-md-6 col-sm-6 col-xs-6'>
				<a class='btn btn-default' id=reset-validate-form href='?module=home'>Batal</a>
		  </div>
		  <div align='right' class='col-md-6 col-sm-6 col-xs-6'>
				<input class='btn btn-success' type=submit class='tombol' value='Ubah Password' name='ubahpassword'>
		  </div>
		  </form>
		</div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Konfirmasi Pembayaran
elseif ($_GET['module']=='konfpay'){
	$sqlasesi="SELECT `id`,`no_pendaftaran` FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$asesi=$conn->query($sqlasesi);
	$r=$asesi->fetch_array();
	$max_upload = (int)(ini_get('upload_max_filesize'));
	$max_post = (int)(ini_get('post_max_size'));
	$memory_limit = (int)(ini_get('memory_limit'));
	$upload_mb = min($max_upload, $max_post, $memory_limit);
	function uploadFotoBayar($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_asesibayar/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
if( isset( $_REQUEST['konfirmbayar'] ))
	{				
	$_POSTskema=addslashes($_POST['skema']);
	$_SESSnamauser=addslashes($_SESSION['namauser']);
	$sqlskemaasesi2="SELECT `id`,`id_skemakkni` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSnamauser' AND `id`='$_POSTskema'";
	$skemaasesi2=$conn->query($sqlskemaasesi2);
	$ska2=$skemaasesi2->fetch_assoc();
	$id_skemakkni=addslashes($ska2['id_skemakkni']);
	$_POSTpembayaran=addslashes($_POST['pembayaran']);
	$_POSTjalurpembayaran=addslashes($_POST['jalurpembayaran']);
	$_POSTrekening=addslashes($_POST['rekening']);
	$_POSTnominal=addslashes($_POST['nominal']);
	$_POSTtgl_bayar=addslashes($_POST['tgl_bayar']);
	$_POSTjam_bayar=addslashes($_POST['jam_bayar']);
	$sqlcekbayar="SELECT `id` FROM `asesi_pembayaran` WHERE `id_asesmen`='$_POSTskema' AND `id_asesi`='$_SESSnamauser' AND `id_skemakkni`='$id_skemakkni' AND `metode_bayar`='$_POSTpembayaran' AND `jalur_bayar`='$_POSTjalurpembayaran' AND `tujuan_rek`='$_POSTrekening' AND `nominal`='$_POSTnominal' AND `tgl_bayar`='$_POSTtgl_bayar' AND `jam_bayar`='$_POSTjam_bayar'";
	$cekbayar=$conn->query($sqlcekbayar);
	if ($cekbayar->num_rows===0){
		$file = $_FILES['file'];
		if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
			$alamatfile = uploadFotoBayar($file);
			$sqlinputbayar="INSERT INTO `asesi_pembayaran`(`id_asesmen`,`id_asesi`, `id_skemakkni`, `metode_bayar`, `jalur_bayar`, `tujuan_rek`, `nominal`, `tgl_bayar`, `jam_bayar`, `file`) VALUES ('$_POSTskema','$_SESSnamauser','$id_skemakkni','$_POSTpembayaran','$_POSTjalurpembayaran','$_POSTrekening','$_POSTnominal','$_POSTtgl_bayar','$_POSTjam_bayar', '$alamatfile')";
			$inputbayar=$conn->query($sqlinputbayar);
		}else{
			$sqlinputbayar="INSERT INTO `asesi_pembayaran`(`id_asesmen`,`id_asesi`, `id_skemakkni`, `metode_bayar`, `jalur_bayar`, `tujuan_rek`, `nominal`, `tgl_bayar`, `jam_bayar`) VALUES ('$_POSTskema','$_SESSnamauser','$id_skemakkni','$_POSTpembayaran','$_POSTjalurpembayaran','$_POSTrekening','$_POSTnominal','$_POSTtgl_bayar','$_POSTjam_bayar')";
			$inputbayar=$conn->query($sqlinputbayar);
		}
		$sqlupdatebayar="UPDATE `asesi_asesmen` SET `biaya_asesmen`='K' WHERE `id`='$_POSTskema'";
		$updatebayar=$conn->query($sqlupdatebayar);
		echo "<div class='alert alert-success alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-check'></i> Konfirmasi Pembayaran Berhasil</h4>
		Terimakasih, Anda telah berhasil <b>melakukan Konfirmasi Pembayaran.</b></div>";
	}else{
		$file = $_FILES['file'];
		if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
			$alamatfile = uploadFotoBayar($file);
			$sqlinputbayar="UPDATE `asesi_pembayaran` SET `metode_bayar`='$_POSTpembayaran', `jalur_bayar`='$_POSTjalurpembayaran', `tujuan_rek`='$_POSTrekening', `nominal`='$_POSTnominal', `tgl_bayar`='$_POSTtgl_bayar', `jam_bayar`='$_POSTjam_bayar', `file`='$alamatfile', `status`='P' WHERE `id_asesmen`='$_POSTskema' AND `id_asesi`='$_SESSnamauser'";
			$inputbayar=$conn->query($sqlinputbayar);
		}else{
			$sqlinputbayar="UPDATE `asesi_pembayaran` SET `metode_bayar`='$_POSTpembayaran', `jalur_bayar`='$_POSTjalurpembayaran', `tujuan_rek`='$_POSTrekening', `nominal`='$_POSTnominal', `tgl_bayar`='$_POSTtgl_bayar', `jam_bayar`='$_POSTjam_bayar', `status`='P' WHERE `id_asesmen`='$_POSTskema' AND `id_asesi`='$_SESSnamauser'";
			$inputbayar=$conn->query($sqlinputbayar);
		}
		$sqlupdatebayar="UPDATE `asesi_asesmen` SET `biaya_asesmen`='K' WHERE `id`='$_POSTskema'";
		$updatebayar=$conn->query($sqlupdatebayar);

		echo "<div class='alert alert-success alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-warning'></i> Pembaruan Konfirmasi Berhasil</h4>
		Maaf <b>Data yang telah Anda konfirmasi sebelumnya, berhasil diperbarui.</b></div>";
	}
}
if( isset( $_REQUEST['hapuskonfpay'] )){
	$cekdu="SELECT `id`,`id_asesmen`,`file` FROM `asesi_pembayaran` WHERE `id`='$_POST[iddelkonfpay]'";
	$result = $conn->query($cekdu);
	$cnfbyr=$result->fetch_assoc();
	if ($result->num_rows != 0){
		unlink("../foto_asesibayar/".$cnfbyr['file']);
		$sqlupdatebayar="UPDATE `asesi_asesmen` SET `biaya_asesmen`='P' WHERE `id`='$cnfbyr[id_asesmen]'";
		$updatebayar=$conn->query($sqlupdatebayar);
		$conn->query("DELETE FROM `asesi_pembayaran` WHERE `id`='$_POST[iddelkonfpay]'");
        echo "<div class='alert alert-danger alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
			Anda Telah Berhasil Menghapus Data <b>Konfirmasi Pembayaran</b></div>";
			die("<script>location.href = '?module=konfpay'</script>");
	}else{
		echo "<script>alert('Maaf Data Konfirmasi Pembayaran dengan ID tersebut Tidak Ditemukan');</script>";
	}
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Konfirmasi Pembayaran Biaya Asesmen
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Konfirmasi Pembayaran</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>";
	    $sqlcekasesmen="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
	    $cekasesmen=$conn->query($sqlcekasesmen);
	    $getasesmen=$cekasesmen->num_rows;
	    if ($getasesmen>0){
			$sqlcekasesmenx="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `biaya_asesmen`!='L'";
	    	$cekasesmenx=$conn->query($sqlcekasesmenx);
			$getasesmenx=$cekasesmenx->num_rows;
			if ($getasesmenx>0){
				echo "<!-- form start -->
				<form role='form' method='POST' enctype='multipart/form-data'>
					<input type='hidden' name='no_pendaftaran' value='$r[no_pendaftaran]'>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Skema Sertifikasi yang Anda ikuti</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>				
						<select name='skema' class='form-control' required>
							<option>-- Pilih Skema --</option>";
						$sqlskemaasesi="SELECT `id`,`id_skemakkni` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
						$skemaasesi=$conn->query($sqlskemaasesi);
						while ($ska=$skemaasesi->fetch_assoc()){
							$sqlskema="SELECT `id`,`kode_skema`,`judul` FROM `skema_kkni` WHERE `id`='$ska[id_skemakkni]'";
							$skema=$conn->query($sqlskema);
							$skm=$skema->fetch_assoc();
							echo "<option value='$ska[id]'>$skm[kode_skema] - $skm[judul]</option>";
						}
						echo "</select>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Metode Pembayaran</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>				
						<select name='pembayaran' id='pembayaran' class='form-control' required>
							<option>-- Pilih Metode Pembayaran --</option>
							<option value='Tunai'>Tunai</option>
							<option value='Transfer'>Transfer Rekening</option>
						</select>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Jalur Pembayaran</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>				
						<select name='jalurpembayaran' id='jalurpembayaran' class='form-control' required>
							<option></option>
						</select>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Tujuan Transfer</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>				
						<select name='rekening' id='rekening' class='form-control' required>
							<option></option>
						</select>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Nominal Pembayaran/Transfer</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>				
						<input class='form-control' type='text' name='nominal' id='nominal' required>
						<span class='help-block'>ketik hanya angka, misal: 750000</span>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Waktu Pembayaran</strong>
				</div>
				<div class='col-md-4 col-sm-4 col-xs-12'>
					<div class='form-group'>				
						<input class='form-control' type='date' name='tgl_bayar' required>
						<span class='help-block'>Tanggal Pembayaran/Transfer</span>
					</div>
				</div>
				<div class='col-md-3 col-sm-3 col-xs-12'>
					<div class='form-group'>				
						<input class='form-control' type='time' name='jam_bayar'>
						<span class='help-block'>Jam Pembayaran/Transfer</span>
					</div>
				</div>
				<div class='col-md-5 col-sm-5 col-xs-12'>
					<strong>Bukti Pembayaran</strong>
				</div>
				<div class='col-md-7 col-sm-7 col-xs-12'>
					<div class='form-group'>
						<label for='fileID'>
						<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'>
						<span class='help-block'>File pdf/jpg/png, maks. $upload_mb Mb</span>
					</div>
				</div>
				<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
						<a class='btn btn-default' id=reset-validate-form href='?module=home'>Batal</a>
				</div>
				<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
						<input class='btn btn-success' type=submit class='tombol' value='Konfirmasi' name='konfirmbayar'>
				</div>
				</form>";
			}else{
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Semua pembayaran telah Anda konfirmasi</h4>
				Terimakasih, Anda telah <b>melakukan Konfirmasi Pembayaran.</b></div>";
				echo "<table id='table-example' class='table table-bordered table-striped'>
				<thead>
				<tr>
					<th>No.</th>
					<th>Data Pembayaran</th>
				</tr>
				</thead>
				<tbody>";
				$no=1;
					$sqlskema="SELECT * FROM `asesi_pembayaran` WHERE `id_asesi`='$_SESSION[namauser]'";
					$skema=$conn->query($sqlskema);
					while ($skm=$skema->fetch_assoc()){
						if ($skm['status']=='P'){
							$stbayar="<span class='text-blue'>Menunggu Validasi<span>";
						}else{
							$stbayar="<span class='text-green'>Telah divalidasi</span>";
						}
						echo "<tr>
						<td>$no</td>
						<td>Waktu Pembayaran : <b>$skm[tgl_bayar] - $skm[jam_bayar]</b><br>Metode Pembayaran : <b>$skm[metode_bayar] - $skm[jalur_bayar]</b><br>Nominal : <b>$skm[nominal]</b><br>Status : <b>$stbayar</b>";
						if ($skm['file']!="NULL"){
							echo" <a href='#myModalfoto' class='btn btn-primary btn-xs' data-toggle='modal' data-id='foto'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat Dokumen Bukti Pembayaran'></span></a>";
						}
						echo "&nbsp;<form role='form' method='POST' enctype='multipart/form-data'>
						<input type='hidden' name='iddelkonfpay' value='$skm[id]'>
						<input type='submit' name='hapuskonfpay' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'></form>";
					echo "<script>
					$(function(){
								$(document).on('click','.edit-record',function(e){
									e.preventDefault();
									$('#myModalfoto').modal('show');
								});
						});
					</script>
					<!-- Modal -->
					<div class='modal fade' id='myModalfoto' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
						<div class='modal-dialog'>
							<div class='modal-content'>
								<div class='modal-header'>
									<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
									<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti Pembayaran</h4>
								</div>
								<div class='modal-body'><embed src='../foto_asesibayar/$skm[file]' width='100%' height='500px'/>
								</div>
								<div class='modal-footer'>
									<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
								</div>
							</div>
							</div>
					</div>";
						echo"</td>
						</tr>";
						$no++;
					}
				echo "</tbody>
				</table>";
			}
	    }else{
			echo "<div class='alert alert-warning alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum melakukan Pendaftaran Skema Asesmen !</h4>
			Anda dapat melakukan pendaftaran melalui menu <b><a href='media.php?module=skema'>Lihat Skema Sertifikasi</a></b></div>";
	    }
		echo"</div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Asesmen yang Diikuti
elseif ($_GET['module']=='asesmen'){
$sqlasesi="SELECT `id`,`no_pendaftaran` FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_assoc();
if( isset( $_REQUEST['batalkanasesmen'] ))
	{				
		echo "<div class='alert alert-danger alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-warning'></i> Konfirmasi Gagal</h4>
		Maaf <b>Data telah Anda konfirmasi sebelumnya</b></div>";
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Skema Asesmen yang Anda Ikuti
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Asesmen Saya</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>";
	    $sqlcekasesmen="SELECT `id`,`id_skemakkni`,`tujuan_sertifikasi`,`id_jadwal`,`status`,`status_asesmen`,`biaya_asesmen` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
	    $cekasesmen=$conn->query($sqlcekasesmen);
		$getasesmen=$cekasesmen->num_rows;
	    if ($getasesmen===0){
		echo "<div class='alert alert-warning alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum melakukan Pendaftaran Skema Asesmen !</h4>
			Anda dapat melakukan pendaftaran melalui menu <b><a href='media.php?module=skema'>Lihat Skema Sertifikasi</a></b></div>";
	    }else{
            echo "<div style='overflow-x:auto;'>
			<table id='table-example' class='table table-bordered table-striped'>
			<thead>
				<tr>
					<th>No.</th>
					<th>Skema</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>";
			$no=1;
			// cek LSP Konstruksi
			$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
			$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
			$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
			while ($asas=$cekasesmen->fetch_assoc()){
				$sqlskema="SELECT `id`,`kode_skema`,`judul`,`apl02` FROM `skema_kkni` WHERE `id`='$asas[id_skemakkni]'";
				$skema=$conn->query($sqlskema);
				$skm=$skema->fetch_assoc();
				switch ($asas['status']){
					case "P":
						if($dtlsp['jenis_lsp']<>'P2'){
							switch ($asas['biaya_asesmen']){
								case "P":
									$pesannya1="<span class='text-orange'><b>Menunggu Pembayaran</b></span>";
									if ($jumlspkonstruksi>0){
										$aksinya="";
									}else{
										$aksinya="<a class='btn btn-primary form-control' href='media.php?module=konfpay'>Konfirmasi Pembayaran</a>";
									}
								break;
								case "K":
									$pesannya1="<span class='text-green'><b>Telah dibayar</b></span>, menunggu <span class='text-orange'><b>Validasi Pembayaran</b></span>";
									$aksinya="";
								break;
								case "L":
									$pesannya1="<span class='text-blue'><b>Pembayaran Telah Divalidasi</b></span>";
									$aksinya="";
								break;
							}
							$pesannya=$pesannya1;
						}
					break;
					case "A":
						if($dtlsp['jenis_lsp']<>'P2'){
							switch ($asas['biaya_asesmen']){
								case "L":
									$pesannya1="<span class='text-blue'><b>Pembayaran Telah Divalidasi</b></span>";
									$aksinya="";
								break;
								case "P":
									$pesannya1="<span class='text-orange'><b>Menunggu Pembayaran</b></span>";
									if ($jumlspkonstruksi>0){
										$aksinya="";
									}else{
										$aksinya="<a class='btn btn-primary form-control' href='media.php?module=konfpay'>Konfirmasi Pembayaran</a>";
									}
								break;
								case "K":
									$pesannya1="<span class='text-green'><b>Telah dibayar</b></span>, menunggu <span class='text-orange'><b>Validasi Pembayaran</b></span>";
									$aksinya="";
								break;
							}
						}
						switch ($asas['status_asesmen']){
						case "P":
							if ($jumlspkonstruksi>0){
								$pesannya2="<span class='text-green'><b>Diterima dan dijadwalkan</b></span>";
								$aksinya="<a class='btn btn-primary form-control' href='media.php?module=konfpay'>Konfirmasi Pembayaran</a><br/>
								<a class='btn btn-primary form-control' href='media.php?module=jadwal&idj=$asas[id_jadwal]'>Lihat Jadwal</a>";
							}else{
								$pesannya2="<span class='text-green'><b>Diterima dan dijadwalkan</b></span>";
								$aksinya="<a class='btn btn-primary form-control' href='media.php?module=jadwal&idj=$asas[id_jadwal]'>Lihat Jadwal</a>";
							}
						break;
						case "K":
							$pesannya2="<span class='text-black'><b>Selesai</b>, dan dinyatakan</span> <span class='text-green'><b>KOMPETEN</b></span>";
							$aksinya="<a class='btn btn-success form-control' href='media.php?module=sertifikat'>Lihat Data Sertifikat</a><br/><a class='btn btn-primary form-control' href='media.php?module=jadwal&idj=$asas[id_jadwal]'>Lihat Jadwal</a>";
						break;
						case "BK":
							$pesannya2="<span class='text-black'><b>Selesai</b>, dan dinyatakan</span> <span class='text-red'><b>BELUM KOMPETEN</b></span>";
							$aksinya="<a class='btn btn-warning form-control' href='media.php?module=banding&idass=$asas[id]&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]'>Ajukan Banding</a><br/><a class='btn btn-primary form-control' href='media.php?module=jadwal&idj=$asas[id_jadwal]'>Lihat Jadwal</a>";
						break;
						case "TL":
							$pesannya2="<span class='text-black'><b>Selesai</b>, dan dinyatakan</span> <span class='text-red'><b>BELUM KOMPETEN DAN PERLU TINDAK LANJUT</b></span>";
							$aksinya="<a class='btn btn-default form-control' href='media.php?module=pelatihan'>Ajukan Pelatihan</a>";
						break;
						}
						$pesannya=$pesannya2;

						//$pesannya3="<span class='text-green'><b>Permohonan Disetujui, Lanjut ke Pra Asesmen</b></span>";
					break;
					case "R":
						$pesannya3="<span class='text-red'><b>Ditolak</b></span>";
						$aksinya="";
						$pesannya=$pesannya3;

					break;
				}
				// cek kelengkapan persyaratan
				$sqlceksyarat="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$asas[id_skemakkni]'";
				$ceksyarat=$conn->query($sqlceksyarat);
				$syaratkurang="";
				while ($syx=$ceksyarat->fetch_assoc()){
					$sqlceksylengkap="SELECT * FROM `asesi_doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$asas[id_skemakkni]' AND `skema_persyaratan`='$syx[id]'";
					$ceksylengkap=$conn->query($sqlceksylengkap);
					$sylengkap=$ceksylengkap->num_rows;
					if ($sylengkap>0){
						$syaratkurang="";
					}else{
						$syaratkurang="<br><font color='red'>Kurang dokumen ".$syx['persyaratan']."</font>";
					}
				}
				if($asas['tujuan_sertifikasi']=='Sertifikasi Ulang'){
					echo "<tr style='background: #faf6ca;'>";
				}else{
					echo "<tr>";
				}
					echo "<td>$no</td>
					<td>$skm[kode_skema] - $skm[judul]<br/>Tujuan : <b>$asas[tujuan_sertifikasi]</b><br/>Status : $pesannya $syaratkurang</td>
					<td>$aksinya
					<br>";
					switch($asas['status_asesmen']){
						case "K":
							echo "";
						break;
						case "BK":
							echo "";
						break;
						default:
							echo "<a href='media.php?module=updatesyarat&id=$asas[id_skemakkni]&ida=$_SESSION[namauser]' class='btn btn-success btn-block'>Lengkapi Persyaratan Pendaftaran APL-01</a>";
							// cek apl 02
							$sqlcekapl02="SELECT `id`,`id_asesi`,`id_asesmen` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$asas[id]' OR `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$asas[id_jadwal]'";
							$cekapl02=$conn->query($sqlcekapl02);
							$jumapl02x=$cekapl02->num_rows;
							if($jumapl02x>0){
								if($skm['apl02']=='elemen'){
									if(!empty($asas['id_jadwal'])){
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-success btn-block'>Update Asesmen Mandiri APL-02</a>";
									}else{
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idsk=$skm[id]' class='btn btn-primary btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02-el&idss=$asas[id]&ida=$_SESSION[namauser]' class='btn btn-success btn-block'>Update Asesmen Mandiri APL-02</a>";
									}
								}else{
									if(!empty($asas['id_jadwal'])){
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-success btn-block'>Update Asesmen Mandiri APL-02</a>";
									}else{
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idsk=$skm[id]' class='btn btn-primary btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02&idss=$asas[id]&ida=$_SESSION[namauser]' class='btn btn-success btn-block'>Update Asesmen Mandiri APL-02</a>";
									}
								}
							}else{
								if($skm['apl02']=='elemen'){
									if(!empty($asas['id_jadwal'])){
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-block'>Input Asesmen Mandiri APL-02</a>";
									}else{
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idsk=$skm[id]' class='btn btn-primary btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02-el&idss=$asas[id]&ida=$_SESSION[namauser]' class='btn btn-primary btn-block'>Input Asesmen Mandiri APL-02</a>";
									}
								}else{
									if(!empty($asas['id_jadwal'])){
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02&ida=$_SESSION[namauser]&idj=$asas[id_jadwal]' class='btn btn-primary btn-block'>Input Asesmen Mandiri APL-02</a>";
									}else{
										echo "<a href='?module=portfolio&ida=$_SESSION[namauser]&idsk=$skm[id]' class='btn btn-primary btn-block'>Unggah Portfolio</a><br>";
										echo "<a href='media.php?module=form-apl-02&idss=$asas[id]&ida=$_SESSION[namauser]' class='btn btn-primary btn-block'>Input Asesmen Mandiri APL-02</a>";
									}
								}
							}
						break;
					}
					if($pupr>0){
						echo "";
					}else{
						$sqlgetdatakonfirm="SELECT * FROM `asesi_pembayaran` WHERE `id_asesmen`='$asas[id]'";
						$getdatakonfirm=$conn->query($sqlgetdatakonfirm);
						$jumkonfirmasi=$getdatakonfirm->num_rows;
						if($jumkonfirmasi>0){
							$dkf=$getdatakonfirm->fetch_assoc();
							if($dkf['status']=='P'){
								echo "<hr><p>Untuk mencetak Invoice/Tagihan Anda dapat mengunduh melalui tombol berikut :</p><a href='../admin/invoice.php?idsk=$skm[id]&ida=$_SESSION[namauser]&idas=$asas[id]' class='btn btn-success' name='cetakinvoice' title='Cetak Invoice/Tagihan'>Cetak Invoice/Tagihan</a>";
							}else{
								echo "<hr><p>Setelah pembayaran telah divalidasi, Anda dapat mencetak bukti pembayaran/ kwitansi melalui tombol berikut :</p><a href='../admin/kwitansi.php?idsk=$skm[id]&ida=$_SESSION[namauser]&idas=$asas[id]' class='btn btn-success' name='cetakkwitansi' title='Cetak Kwitansi'>Cetak Kwitansi</a>";
							}
						}else{
							if($dtlsp['jenis_lsp']<>'P2'){
								echo "<hr><font color='red'>Anda belum melakukan konfirmasi pembayaran</font>";
							}
						}
					}
					echo "</td>
				</tr>";
				$no++;
			}
			echo "</tbody>
			</table></div>";
		}
		echo"</div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Unggah Persyaratan
elseif ($_GET['module']=='unggahsyarat'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Unggah Dokumen Persyaratan Pokok Asesi
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Unggah Dokumen</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>";
			// get setting persyaratan
			if($skortot>0){
				echo "<div class='alert alert-warning alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-warning'></i> Maaf, Anda belum mengunggah Dokumen Pokok dengan lengkap!</h4>
				Silahkan unggah dokumen pokok Anda ($pesyaratanpk) melalui menu <b><a href='media.php?module=unggahfile'>Profil Anda</a></b></div>";
			}
            echo "<div class='box-header'>
              <h3 class='box-title'>Skema Sertifikasi Profesi yang Anda ikuti</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Skema Sertifikasi</th><th>Persyaratan</th><th>Biaya</th></tr></thead>
					<tbody>";
					$no=1;
					$sqlasesiikut="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
					$asesiikut=$conn->query($sqlasesiikut);
					while ($pm0=$asesiikut->fetch_assoc()){
						$sqllsp="SELECT * FROM `skema_kkni` WHERE `id`='$pm0[id_skemakkni]'";
						$lsp=$conn->query($sqllsp);
						$pm=$lsp->fetch_assoc();
						echo "<tr class=gradeX><td>$no</td><td><b>$pm[kode_skema]</b><br>$pm[judul]</td>";
						$sqlgetsyarat="SELECT * FROM `asesi_doc` WHERE `id_skemakkni`='$pm[id]' AND `id_asesi`='$_SESSION[namauser]'";
						$getsyarat=$conn->query($sqlgetsyarat);
						$numsyarat=$getsyarat->num_rows;
						if ($numsyarat===0){
							echo "<td><a href='?module=syarat&id=$pm[id]' class='btn btn-primary btn-xs'>Unggah Dokumen</a></td>";
						}else{
							echo "<td><b>( $numsyarat ) Dokumen terunggah</b><br><a href='?module=syarat&id=$pm[id]' class='btn btn-success btn-xs'>Lengkapi/Tambah Dokumen</a></td>";
						}
						echo "<td>";
						//$sqlbiaya="SELECT SUM(`nominal`) AS `jumnominal` FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$pm[id]'";
						//$biayanya=$conn->query($sqlbiaya);
						//while ($bys=$biayanya->fetch_assoc()){
							$tampilbiaya="Rp. ".number_format($pm0['biaya'],0,",",".");
							echo "<b>$tampilbiaya</b>";
						//}
					    	echo "</td></tr>";
						$no++;
					}
				echo "</tbody></table>
			</div>
		  </div>
	</section>
    <!-- /.content -->";
}
// Bagian Biaya
elseif ($_GET['module']=='biaya'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Biaya Asesmen
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Biaya</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Biaya Skema Sertifikasi Profesi yang Anda ikuti</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Skema Sertifikasi</th><th>Biaya</th></tr></thead>
					<tbody>";
					$no=1;
					$sqlasesiikut="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
					$asesiikut=$conn->query($sqlasesiikut);
					while ($pm0=$asesiikut->fetch_assoc()){
						$sqllsp="SELECT * FROM `skema_kkni` WHERE `id`='$pm0[id_skemakkni]'";
						$lsp=$conn->query($sqllsp);
						$pm=$lsp->fetch_assoc();
						echo "<tr class=gradeX><td>$no</td><td><b>$pm[kode_skema]</b><br>$pm[judul]</td>";
						echo "<td>";
						//$sqlbiaya="SELECT SUM(`nominal`) AS `jumnominal` FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$pm[id]'";
						//$biayanya=$conn->query($sqlbiaya);
						//while ($bys=$biayanya->fetch_assoc()){
							$tampilbiaya="Rp. ".number_format($pm0['biaya'],0,",",".");
							echo "<b>$tampilbiaya</b>";
						//}
					    	echo "</td></tr>";
						$no++;
					}
				echo "</tbody></table>
	   </div>
	</div>
	<div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Pembayaran Biaya Skema Sertifikasi Profesi</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
		<p>Pembayaran biaya asesmen sertifikasi dapat dilakukan secara tunai maupun transfer, dengan beberapa cara sebagai berikut:</p>";
		$sqlcarabayar="SELECT DISTINCT `metode` FROM `rekeningbayar` ORDER BY `metode` ASC";
		$carabayar=$conn->query($sqlcarabayar);
		while ($cb=$carabayar->fetch_assoc()){
			echo "<h3>$cb[metode]</h3>
			<div class='row'>";
			$sqlcarabayar2="SELECT * FROM `rekeningbayar` WHERE `metode`='$cb[metode]'";
			$carabayar2=$conn->query($sqlcarabayar2);
			$no=1;
			while ($cb2=$carabayar2->fetch_assoc()){
				if ($cb2['metode']!='Tunai'){
					echo "<div class='col-md-4'>
					<div class='box box-widget widget-user-2'>
					<div class='widget-user-header bg-gray'>
              				<div class='widget-user-image'>
                				<img class='img-circle' src='../images/$cb2[logo]' alt='cb2[logo]'>
              				</div>
              				<!-- /.widget-user-image -->
              				<h3 class='widget-user-username'>Transfer Rekening</h3>
              				<h5 class='widget-user-desc'>$cb2[bank]</h5>
            				</div>
					<div class='box-footer no-padding'>
						<ul class='nav nav-stacked'>
						<li><a>Nomor Rekening <span class='pull-right'>$cb2[norek]</span></a></li>
						<li><a>Atas Nama <span class='pull-right'>$cb2[atasnama]</span></a></li>
						</ul>
            				</div>
					</div>
					</div>";
					$no++;
				}else{
					echo "<div class='col-md-12'>
					<div class='box box-widget widget-user-2'>
					<div class='widget-user-header bg-orange'>
              				<h3 class='widget-user-username'>$cb2[norek]</h3>
              				<h5 class='widget-user-desc'>Melalui $cb2[atasnama]</h5>
            				</div>
					</div>
					</div>";
				}
			}
			echo "</div>";
		}
	   echo"</div>
	</div>
    </section>
    <!-- /.content -->";
}
// Bagian Sertifikat
elseif ($_GET['module']=='sertifikat'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Sertifikat Kompetensi
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Sertifikat</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Data Sertifikat Profesi Anda</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Skema Sertifikasi</th><th>Nomor Sertifikat</th></tr></thead>
					<tbody>";
					$no=1;
					$sqlasesiikut="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]'";
					$asesiikut=$conn->query($sqlasesiikut);
					while ($pm0=$asesiikut->fetch_assoc()){
						$sqllsp="SELECT * FROM `skema_kkni` WHERE `id`='$pm0[id_skemakkni]'";
						$lsp=$conn->query($sqllsp);
						$pm=$lsp->fetch_assoc();
						//$sqlcert="SELECT * FROM `sertifikat` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$pm0[id]'";
						//$cert=$conn->query($sqlcert);
						//$cr=$cert->fetch_assoc();
						if ($pm0['no_serisertifikat']==''){
							$sertifikat="<span class='text-red'>Belum ada data</span>";
						}else{
							$tglsertifikat=tgl_indo($pm0['masa_berlaku']);
							$sertifikat="<span class='text-green'>No. Seri : $pm0[no_serisertifikat]<br>No. Lisensi : $pm0[no_lisensi]</span>";
						}
						echo "<tr class=gradeX><td>$no</td><td><b>$pm[kode_skema]</b><br>$pm[judul]</td>";
						echo "<td>";
						echo "<b>$sertifikat<br>Masa Berlaku : $tglsertifikat</b><br>";
						if (!empty($pm0['file_pernyataancert'])){
							echo "<a href='../foto_asesicert/$pm0[foto_sertifikat]' class='btn btn-success' target='_blank' title='Unduh Sertifikat Kompetensi No. $pm0[no_serisertifikat]'>Unduh Sertifikat</a>";
						}else{
							echo "<a class='btn btn-success' target='_blank' title='Unduh Sertifikat Kompetensi No. $pm0[no_serisertifikat]' disabled>Unduh Sertifikat</a><br/><span class='text-red'>Sertifikat dapat diunduh setelah Anda mengunggah Surat Pernyataan Pemegang Sertifikat<span>";
						}
						echo "<br/>Surat Pernyataan Pemegang Sertifikat :<br/><a href='../asesor/pemegang-sertifikat.php?ida=$pm0[id_asesi]&idj=$pm0[id_jadwal]' class='btn btn-success' target='_blank'>Unduh Pernyataan Pemegang Sertifikat</a>";
						// input dokumentasi foto asesmen
						echo "<br/><a href='#myModalFotoPernyataanCert".$pm0['id_asesi']."' data-toggle='modal' data-id='".$pm0['id_asesi']."' class='btn btn-primary' title='Unggah Scan/ Pindaian Pernyataan Pemegang Sertifikat No. $pm0[no_serisertifikat]'><i class='fa fa-camera'></i> Unggah Scan/ Pindaian Pernyataan Pemegang Sertifikat No. Blangko $pm0[no_serisertifikat]</a>";
						if (!empty($pm0['file_pernyataancert'])){
							echo "<span class='fa fa-check' aria-hidden='true'></span>";
						}
						echo "<script>
							$(function(){
										$(document).on('click','.edit-record',function(e){
											e.preventDefault();
											$('#myModalFotoPernyataanCert".$pm0['id_asesi']."').modal('show');
										});
								});
						</script>
						<!-- Modal -->
							<form role='form' action='uploadpernyataancert.php' method='POST' enctype='multipart/form-data'>
							<div class='modal fade' id='myModalFotoPernyataanCert".$pm0['id_asesi']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
								<div class='modal-dialog'>
									<div class='modal-content'>
										<div class='modal-header'>
											<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
											<h4 class='modal-title' id='myModalLabel'>Unggah Dokumen Pernyataan Pemegang Sertifikat (No. Seri : ".$pm0['no_serisertifikat']."<br>No. Lisensi : ".$pm0['no_lisensi'].")</h4>
										</div>
										<div class='modal-body'>
											<input type='hidden' class='form-control' name='id_asesmen' value='$pm0[id]'/>
											<input type='hidden' class='form-control' name='id_jadwal' value='$_GET[idj]'/>
											<input type='hidden' class='form-control' name='id_skemakkni' value='$pm0[id_skemakkni]'/>
											<div class='input-group'>";
												if (!empty($pm0['file_pernyataancert'])){
													echo "<embed src='../foto_pernyataancert/$pm0[file_pernyataancert]' width='500px'/>
													<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'></span>
													<p class='help-block'>Silahkan unggah scan/pindaian Surat Pernyataan, setelah ditandatangani di atas Materai</p>";
												}else{
													echo "<span class='input-group-addon'><i class='fa fa-camera'></i>
													<label for='fileID'>";
													echo "</label>
													<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'></span>
													<p class='help-block'>Silahkan unggah scan/pindaian Surat Pernyataan, setelah ditandatangani di atas Materai</p>";
												}
											echo "</div>
										</div>
										<div class='modal-footer'>
											<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
												<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
											</div>
											<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
												<button type='submit' class='btn btn-success' name='uploadpernyataancert".$pm0['id']."'>Upload Scan/Pindaian Surat Pernyataan</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							</form>
						<!-- Modal -->";
						//===================================================================
						echo "</td></tr>";
						$no++;
					}
				echo "</tbody></table>
	   </div>
	</div>
	<div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Informasi Sertifikat Kompetensi Profesi</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
		<p>Sertifikat Kompetensi dikeluarkan oleh Badan Nasional Sertifikasi Profesi (BNSP), dimana proses dilakukan oleh BNSP Pusat. Data sertifikat di atas adalah data permohonan sertifikat yang telah dikirimkan ke BNSP Pusat.</p>";
	   echo"</div>
	</div>
    </section>
    <!-- /.content -->";
}
// Bagian Jadwal
elseif ($_GET['module']=='jadwal'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Jadwal Asesmen Anda
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Jadwal Asesmen</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Jadwal Asesmen Sertifikasi Profesi</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
			<div style='overflow-x:auto;'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Skema Sertifikasi, Asesor, Waktu dan Tempat</th><th>Aksi</th></tr></thead>
					<tbody>";
					$no=1;
					if (!empty($_GET['idj'])){
						$_GETidj=addslashes($_GET['idj']);
						$sqlasesiikut="SELECT `id`,`id_skemakkni`,`id_jadwal`,`status_asesmen` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GETidj'";
					}else{
						$sqlasesiikut="SELECT `id`,`id_skemakkni`,`id_jadwal`,`status_asesmen` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`!=''";
					}
					$asesiikut=$conn->query($sqlasesiikut);
					while ($pm0=$asesiikut->fetch_assoc()){
						$sqllsp="SELECT `id`,`judul` FROM `skema_kkni` WHERE `id`='$pm0[id_skemakkni]'";
						$lsp=$conn->query($sqllsp);
						$pm=$lsp->fetch_assoc();
						$sqllsp3="SELECT `id`,`id_skemakkni`,`tempat_asesmen`,`tgl_pra_asesmen`,`tgl_asesmen`,`jam_asesmen`,`versi_muk`,`url_meeting` FROM `jadwal_asesmen` WHERE `id`='$pm0[id_jadwal]'";
						$lsp3=$conn->query($sqllsp3);
						$pm3=$lsp3->fetch_assoc();
						$sqllsp4="SELECT * FROM `tuk` WHERE `id`='$pm3[tempat_asesmen]'";
						$lsp4=$conn->query($sqllsp4);
						$pm4=$lsp4->fetch_assoc();
						$sqlwil1="SELECT * FROM `data_wilayah` WHERE `id_wil`='$pm4[id_wilayah]'";
						$wilayah1=$conn->query($sqlwil1);
						$wil1=$wilayah1->fetch_assoc();
						$sqlwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1[id_induk_wilayah]'";
						$wilayah2=$conn->query($sqlwil2);
						$wil2=$wilayah2->fetch_assoc();
						$sqlwil3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2[id_induk_wilayah]'";
						$wilayah3=$conn->query($sqlwil3);
						$wil3=$wilayah3->fetch_assoc();
						$noasr=1;
						$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$pm3[id]'");
						while ($gas=$getasesor->fetch_assoc()){
							$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
							$asesor=$conn->query($sqlasesor);
							$asr=$asesor->fetch_assoc();
							if (!empty($asr['gelar_depan'])){
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
								}
							}else{
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['nama'];
								}
							}
							//echo "<b>$noasr. $namaasesor</b><br>";
							$noasr++;
						}
						echo "<tr class=gradeX><td>$no</td><td>Skema : <b>$pm[judul]</b><br>Asesor : <b>$namaasesor</b><br>Tanggal Pra Asesmen: <b>".tgl_indo($pm3['tgl_pra_asesmen'])."</b><br>Tanggal Asesmen: <b>".tgl_indo($pm3['tgl_asesmen'])."</b> Pukul <b>$pm3[jam_asesmen]</b><br>Tempat :<br><b>$pm4[nama]<br>$pm4[alamat]<br>$pm4[kelurahan] $wil1[nm_wil] $wil2[nm_wil] $wil3[nm_wil]</b>";
						$sqlcekparametersjj="SELECT * FROM `parameter` WHERE `shortcode`='SJJ'";
						$cekparametersjj=$conn->query($sqlcekparametersjj);
						$cprmsjj=$cekparametersjj->fetch_assoc();
						if($cprmsjj['aktif']=='Y'){
							if(!empty($pm3['url_meeting'])){
								echo "<br/>URL Meeting (Zoom/ Gmeet/ Teams) :
								<br/><b><a href='$pm3[url_meeting]' target='_blank' class='btn btn-primary btn-xs'>Buka Online Meeting</a></b>";
							}else{
								echo "<br/>URL Meeting (Zoom/ Gmeet/ Teams) :
								<br/><b><font color='red'>belum tersedia</font></b>";
							}
						}
						echo "</td>
						<td width='30%'>";
						switch ($pm0['status_asesmen']){
							case "K":
								echo "<a href='?module=form-fr-ak-03&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-block'>Input Umpan Balik dan Catatan Asesmen (FORM-AK-03)</a><br>";
								if (empty($pm0['no_serisertifikat'])){
									$sertifikat="<span class='text-red'>Belum ada data</span>";
								}else{
									$tglsertifikat=tgl_indo($pm0['masa_berlaku']);
									$sertifikat="<span class='text-green'>No. Seri : $pm0[no_serisertifikat]<br>No. Lisensi : $pm0[no_lisensi]</span>
									<br>Masa Berlaku : $tglsertifikat";
								}		
								echo "<b>$sertifikat</b><br>";
								if (!empty($pm0['file_pernyataancert'])){
									echo "<a href='../foto_asesicert/$pm0[foto_sertifikat]' class='btn btn-success' target='_blank' title='Unduh Sertifikat Kompetensi No. $pm0[no_serisertifikat]'>Unduh Sertifikat</a>";
								}else{
									echo "<a class='btn btn-success' target='_blank' title='Unduh Sertifikat Kompetensi No. $pm0[no_serisertifikat]' disabled>Unduh Sertifikat</a><br/><span class='text-red'>Sertifikat dapat diunduh setelah Anda mengunggah Surat Pernyataan Pemegang Sertifikat<span>";
								}
								echo "<br/>Surat Pernyataan Pemegang Sertifikat :<br/><a href='../asesor/pemegang-sertifikat.php?ida=$pm0[id_asesi]&idj=$pm0[id_jadwal]' class='btn btn-success' target='_blank'>Unduh Pernyataan Pemegang Sertifikat</a>";
								// input dokumentasi foto asesmen
								echo "<br/><a href='#myModalFotoPernyataanCert".$pm0['id_asesi']."' data-toggle='modal' data-id='".$pm0['id_asesi']."' class='btn btn-primary' title='Unggah Scan/ Pindaian Pernyataan Pemegang Sertifikat No. $pm0[no_serisertifikat]'><i class='fa fa-camera'></i> Unggah Scan/ Pindaian Pernyataan Pemegang Sertifikat No. Blangko $pm0[no_serisertifikat]</a>";
								if (!empty($pm0['file_pernyataancert'])){
									echo "<span class='fa fa-check' aria-hidden='true'></span>";
								}
								echo "<script>
									$(function(){
												$(document).on('click','.edit-record',function(e){
													e.preventDefault();
													$('#myModalFotoPernyataanCert".$pm0['id_asesi']."').modal('show');
												});
										});
								</script>
								<!-- Modal -->
									<form role='form' action='uploadpernyataancert.php' method='POST' enctype='multipart/form-data'>
									<div class='modal fade' id='myModalFotoPernyataanCert".$pm0['id_asesi']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
										<div class='modal-dialog'>
											<div class='modal-content'>
												<div class='modal-header'>
													<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
													<h4 class='modal-title' id='myModalLabel'>Unggah Dokumen Pernyataan Pemegang Sertifikat (No. Seri : ".$pm0['no_serisertifikat']."<br>No. Lisensi : ".$pm0['no_lisensi'].")</h4>
												</div>
												<div class='modal-body'>
													<input type='hidden' class='form-control' name='id_asesmen' value='$pm0[id]'/>
													<input type='hidden' class='form-control' name='id_jadwal' value='$_GET[idj]'/>
													<input type='hidden' class='form-control' name='id_skemakkni' value='$pm0[id_skemakkni]'/>
													<div class='input-group'>";
														if (!empty($pm0['file_pernyataancert'])){
															echo "<embed src='../foto_pernyataancert/$pm0[file_pernyataancert]' width='500px'/>
															<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'></span>
															<p class='help-block'>Silahkan unggah scan/pindaian Surat Pernyataan, setelah ditandatangani di atas Materai</p>";
														}else{
															echo "<span class='input-group-addon'><i class='fa fa-camera'></i>
															<label for='fileID'>";
															echo "</label>
															<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'></span>
															<p class='help-block'>Silahkan unggah scan/pindaian Surat Pernyataan, setelah ditandatangani di atas Materai</p>";
														}
													echo "</div>
												</div>
												<div class='modal-footer'>
													<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
														<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
													</div>
													<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
														<button type='submit' class='btn btn-success' name='uploadpernyataancert".$pm0['id']."'>Upload Scan/Pindaian Surat Pernyataan</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									</form>
								<!-- Modal -->";
								//===================================================================
							break;
							case "BK":
								echo "<a href='?module=form-fr-ak-03&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-block'>Input Umpan Balik dan Catatan Asesmen (FORM-AK-03)</a><br>";
								echo "<a href='?module=banding&idass=$pm0[id]&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Ajukan Banding Asesmen (FORM-AK-04)</a><br>";
								echo "<a href='../asesor/form-fr-ak-04.php?idass=$pm0[id]&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-warning btn-xs btn-block'>Unduh Form Banding Asesmen (FORM-AK-04)</a>";
							break;
							default:
								echo "<a href='../asesor/form-apl-01.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unduh FORM-APL-01</a><br>
								<a href='?module=portfolio&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unggah Portfolio</a><br>";
								$sqlcekjawaban="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$pm3[id_skemakkni]' AND `id_jadwal`='$pm0[id_jadwal]'";
								$cekjawaban=$conn->query($sqlcekjawaban);
								$jjw=$cekjawaban->num_rows;
								$cekjenisapl02="SELECT `apl02` FROM `skema_kkni` WHERE `id`='$pm3[id_skemakkni]'";
								$jenisapl02=$conn->query($cekjenisapl02);
								$jnsapl02=$jenisapl02->fetch_assoc();
								if ($jnsapl02['apl02']=='elemen'){
									if ($jjw===0){
										echo "<a href='?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Input Asesmen Mandiri (FORM-APL-02)</a>";
									}else{
										echo "<a href='?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Telah Asesmen Mandiri (FORM-APL-02)</a><br>";
										echo "<a href='../asesor/form-apl-02-el.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Unduh Form Asesmen Mandiri (FORM-APL-02)</a><br>";
										if($pupr>0){
											echo "<a href='../asesor/perjanjian-sertifikasi.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Unduh Surat Perjanjian Sertifikasi</a><br>";
										}
									}
								}else{
									if ($jjw===0){
										echo "<a href='?module=form-apl-02&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-primary btn-xs btn-block'>Input Asesmen Mandiri (FORM-APL-02)</a>";
									}else{
										echo "<a href='?module=form-apl-02&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Telah Asesmen Mandiri (FORM-APL-02)</a><br>";
										echo "<a href='../asesor/form-apl-02.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Unduh Form Asesmen Mandiri (FORM-APL-02)</a><br>";
									}
								}
								echo "<a href='?module=presensipra&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Presensi (Daftar Hadir) Pra Asesmen</a><br>";
								echo "<a href='?module=presensi&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Presensi (Daftar Hadir) Asesmen</a><br>";
								echo "<a href='?module=form-fr-ak-01&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Input Persetujuan Asesmen (FORM-AK-01)</a><br>";
								echo "<a href='?module=form-fr-ak-07&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Input Ceklis Penyesuaian (FORM-AK-07)</a><br>";
								echo "<a href='?module=form-fr-ak-02&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Input Persetujuan Rekaman Asesmen (FORM-AK-02)</a><br>";
								if($pm3['versi_muk']=='2023'){
									// Cek apakah MUK IA 01 atau IA 02 dipilih
									$sqlgetmapa2ia01="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat5`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat5`='1'";
									$getmapa2ia01=$conn->query($sqlgetmapa2ia01);
									$adamukia01=$getmapa2ia01->num_rows;
									if($adamukia01>0){
										// cek tandatangan pada formulir FR.IA.02
										$urltandatangania02=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-02&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
										$urltandatanganaltia02=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-02&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
										$sqlcekttdasesiia02="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.02.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania02' OR `nama_dokumen` LIKE 'FR.IA.02.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia02' ORDER BY `id` DESC";
										$cekttdasesiia02=$conn->query($sqlcekttdasesiia02);
										$jumttdasesiia02=$cekttdasesiia02->num_rows;
										if($jumttdasesiia02 >0 ){
											echo "<a href='../asesor/form-fr-ia-02-2023.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Unduh Tugas Praktik Demonstrasi (FORM-IA-02)</a><br>";
										}else{
											echo "<a href='../asesor/form-fr-ia-02-2023.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Unduh Tugas Praktik Demonstrasi (FORM-IA-02)</a><br>";
										}
										// cek tandatangan pada formulir FR.IA.01
										$urltandatangania01=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
										$urltandatanganaltia01=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
										$sqlcekttdasesiia01="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.01.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania01' OR `nama_dokumen` LIKE 'FR.IA.01.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia01' ORDER BY `id` DESC";
										$cekttdasesiia01=$conn->query($sqlcekttdasesiia01);
										$jumttdasesiia01=$cekttdasesiia01->num_rows;
										if($jumttdasesiia01 > 0){
											echo "<a href='?module=form-fr-ia-01-2023&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Ceklis Observasi (FORM-IA-01)</a><br>";
										}else{
											echo "<a href='?module=form-fr-ia-01-2023&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Ceklis Observasi (FORM-IA-01)</a><br>";
										}
									}
									echo "<a href='../asesor/form-fr-ia-04a-2023.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Unduh Daftar Instruksi Terstruktur (FORM-IA-04A)</a><br>";
								}else{
									// Cek apakah MUK IA 01 atau IA 02 dipilih
									$sqlgetmapa2ia01="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='1' AND `kandidat5`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='2' AND `kandidat5`='1'";
									$getmapa2ia01=$conn->query($sqlgetmapa2ia01);
									$adamukia01=$getmapa2ia01->num_rows;
									if($adamukia01>0){
										// cek tandatangan pada formulir FR.IA.02
										$urltandatangania02=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-02&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
										$urltandatanganaltia02=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-02&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
										$sqlcekttdasesiia02="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.02.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania02' OR `nama_dokumen` LIKE 'FR.IA.02.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia02' ORDER BY `id` DESC";
										$cekttdasesiia02=$conn->query($sqlcekttdasesiia02);
										$jumttdasesiia02=$cekttdasesiia02->num_rows;
										if($jumttdasesiia02 >0 ){
											echo "<a href='../asesor/form-fr-ia-02.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Unduh Tugas Praktik Demonstrasi (FORM-IA-02)</a><br>";
										}else{
											echo "<a href='../asesor/form-fr-ia-02.php?ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Unduh Tugas Praktik Demonstrasi (FORM-IA-02)</a><br>";
										}
										// cek tandatangan pada formulir FR.IA.01
										$urltandatangania01=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
										$urltandatanganaltia01=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
										$sqlcekttdasesiia01="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.01.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania01' OR `nama_dokumen` LIKE 'FR.IA.01.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia01' ORDER BY `id` DESC";
										$cekttdasesiia01=$conn->query($sqlcekttdasesiia01);
										$jumttdasesiia01=$cekttdasesiia01->num_rows;
										if($jumttdasesiia01 > 0){
											echo "<a href='?module=form-fr-ia-01&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Ceklis Observasi (FORM-IA-01)</a><br>";
										}else{
											echo "<a href='?module=form-fr-ia-01&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Ceklis Observasi (FORM-IA-01)</a><br>";
										}
									}
								}
								// Cek apakah MUK IA 03 dipilih
								$sqlgetmapa2ia03="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='3' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='3' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='3' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='3' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='3' AND `kandidat5`='1'";
								$getmapa2ia03=$conn->query($sqlgetmapa2ia03);
								$adamukia03=$getmapa2ia03->num_rows;
								if($adamukia03>0){
									// cek tandatangan pada formulir FR.IA.03
									$urltandatangania03=$iden['url_domain']."/asesi/media.php?module=form-ia-03&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia03=$iden['url_domain']."/asesi/media.php?module=form-ia-03&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia03="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.03.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania03' OR `nama_dokumen` LIKE 'FR.IA.03.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia03' ORDER BY `id` DESC";
									$cekttdasesiia03=$conn->query($sqlcekttdasesiia03);
									$jumttdasesiia03=$cekttdasesiia03->num_rows;
									if($jumttdasesiia03 > 0){
										echo "<a href='?module=form-ia-03&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Pertanyaan Pendukung Observasi (FORM-IA-03)</a><br>";
									}else{
										echo "<a href='?module=form-ia-03&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Pertanyaan Pendukung Observasi (FORM-IA-03)</a><br>";
									}
								}
								// Cek apakah MUK IA 04A atau IA 04B dipilih
								$sqlgetmapa2ia04="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='4' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='4' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='4' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='4' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='4' AND `kandidat5`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='5' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='5' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='5' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='5' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='5' AND `kandidat5`='1'";
								$getmapa2ia04=$conn->query($sqlgetmapa2ia04);
								$adamukia04=$getmapa2ia04->num_rows;
								if($adamukia04>0){
									// cek tandatangan pada formulir FR.IA.04A
									$urltandatangania04A=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-04a&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia04A=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-04a&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia04A="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.04A.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania04A' OR `nama_dokumen` LIKE 'FR.IA.04A.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia04A' ORDER BY `id` DESC";
									$cekttdasesiia04A=$conn->query($sqlcekttdasesiia04A);
									$jumttdasesiia04A=$cekttdasesiia04A->num_rows;
									if($jumttdasesiia04A > 0){
										echo "<a href='?module=fr-ia-04a&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Daftar Instruksi Terstruktur (FORM-IA-04A)</a><br>";
									}else{
										echo "<a href='?module=fr-ia-04a&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Daftar Instruksi Terstruktur (FORM-IA-04A)</a><br>";
									}
									// cek tandatangan pada formulir FR.IA.04B
									$urltandatangania04B=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-04b&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia04B=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-04b&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia04B="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.04B.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania04B' OR `nama_dokumen` LIKE 'FR.IA.04B.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia04B' ORDER BY `id` DESC";
									$cekttdasesiia04B=$conn->query($sqlcekttdasesiia04B);
									$jumttdasesiia04B=$cekttdasesiia04B->num_rows;
									if($jumttdasesiia04B > 0){
										echo "<a href='?module=fr-ia-04b&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Penilaia Daftar Instruksi Terstruktur (FORM-IA-04B)</a><br>";
									}else{
										echo "<a href='?module=fr-ia-04b&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Penilaia Daftar Instruksi Terstruktur (FORM-IA-04B)</a><br>";
									}

								}
								// Cek apakah MUK IA 05 dipilih
								$sqlgetmapa2ia05="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='6' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='6' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='6' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='6' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='6' AND `kandidat5`='1'";
								$getmapa2ia05=$conn->query($sqlgetmapa2ia05);
								$adamukia05=$getmapa2ia05->num_rows;
								if($adamukia05>0){
									// cek tandatangan pada formulir FR.IA.05
									$urltandatangania05=$iden['url_domain']."/asesi/media.php?module=form-ia-05&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia05=$iden['url_domain']."/asesi/media.php?module=form-ia-05&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia05="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.05.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania05' OR `nama_dokumen` LIKE 'FR.IA.05.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia05' ORDER BY `id` DESC";
									$cekttdasesiia05=$conn->query($sqlcekttdasesiia05);
									$jumttdasesiia05=$cekttdasesiia05->num_rows;
									if($jumttdasesiia05 > 0){
										echo "<a href='?module=form-ia-05&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Tes Tulis Pilihan Ganda (FORM-IA-05)</a><br>";
									}else{
										echo "<a href='?module=form-ia-05&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Tes Tulis Pilihan Ganda (FORM-IA-05)</a><br>";
									}
								}
								// Cek apakah MUK IA 06 dipilih
								$sqlgetmapa2ia06="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='7' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='7' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='7' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='7' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='7' AND `kandidat5`='1'";
								$getmapa2ia06=$conn->query($sqlgetmapa2ia06);
								$adamukia06=$getmapa2ia06->num_rows;
								if($adamukia06>0){
									// cek tandatangan pada formulir FR.IA.06
									$urltandatangania06=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-06&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia06=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-06&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia06="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.06.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania06' OR `nama_dokumen` LIKE 'FR.IA.06.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia06' ORDER BY `id` DESC";
									$cekttdasesiia06=$conn->query($sqlcekttdasesiia06);
									$jumttdasesiia06=$cekttdasesiia06->num_rows;
									if($jumttdasesiia06 > 0){
										echo "<a href='?module=form-ia-06&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Buka Tes Tulis Esai (FORM-IA-06)</a><br>";
									}else{
										echo "<a href='?module=form-ia-06&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Buka Tes Tulis Esai (FORM-IA-06)</a><br>";
									}
								}
								// Cek apakah MUK IA 07 dipilih
								$sqlgetmapa2ia07="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='8' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='8' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='8' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='8' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='8' AND `kandidat5`='1'";
								$getmapa2ia07=$conn->query($sqlgetmapa2ia07);
								$adamukia07=$getmapa2ia07->num_rows;
								if($adamukia07>0){
									// cek tandatangan pada formulir FR.IA.07
									$urltandatangania07=$iden['url_domain']."/asesi/media.php?module=form-ia-07&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia07=$iden['url_domain']."/asesi/media.php?module=form-ia-07&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia07="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.07.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania07' OR `nama_dokumen` LIKE 'FR.IA.07.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia07' ORDER BY `id` DESC";
									$cekttdasesiia07=$conn->query($sqlcekttdasesiia07);
									$jumttdasesiia07=$cekttdasesiia07->num_rows;
									if($jumttdasesiia07 > 0){
										echo "<a href='?module=form-ia-07&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Persetujuan Hasil Tes Lisan (FORM-IA-07)</a><br>";
									}else{
										echo "<a href='?module=form-ia-07&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Persetujuan Hasil Tes Lisan (FORM-IA-07)</a><br>";
									}
								
								}
								// Cek apakah MUK IA 08 atau IA 09 dipilih
								$sqlgetmapa2ia08="SELECT `id_muk` FROM `asesmen_mapa2_23` WHERE `id_asesmen`='$pm0[id]' AND `id_muk`='9' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='9' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='9' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='9' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='9' AND `kandidat5`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='10' AND `kandidat1`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='10' AND `kandidat2`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='10' AND `kandidat3`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='10' AND `kandidat4`='1' OR `id_asesmen`='$pm0[id]' AND `id_muk`='10' AND `kandidat5`='1'";
								$getmapa2ia08=$conn->query($sqlgetmapa2ia08);
								$adamukia08=$getmapa2ia08->num_rows;
								if($adamukia08>0){
									// cek tandatangan pada formulir FR.IA.08
									$urltandatangania08=$iden['url_domain']."/asesi/media.php?module=form-ia-08&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia08=$iden['url_domain']."/asesi/media.php?module=form-ia-08&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia08="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.08.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania08' OR `nama_dokumen` LIKE 'FR.IA.08.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia08' ORDER BY `id` DESC";
									$cekttdasesiia08=$conn->query($sqlcekttdasesiia08);
									$jumttdasesiia08=$cekttdasesiia08->num_rows;
									if($jumttdasesiia08 > 0){
										echo "<a href='?module=form-ia-08&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Persetujuan Ceklis Verifikasi Portfolio (FORM-IA-08)</a><br>";
									}else{
										echo "<a href='?module=form-ia-08&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Persetujuan Ceklis Verifikasi Portfolio (FORM-IA-08)</a><br>";
									}
									// cek tandatangan pada formulir FR.IA.09
									$urltandatangania09=$iden['url_domain']."/asesi/media.php?module=form-ia-09&amp;ida=".$_SESSION['namauser']."&amp;idj=".$pm0['id_jadwal'];
									$urltandatanganaltia09=$iden['url_domain']."/asesi/media.php?module=form-ia-09&amp;ida=".$_SESSION['namauser']."&amp;idss=".$pm0['id'];
									$sqlcekttdasesiia09="SELECT `id` FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.IA.09.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatangania09' OR `nama_dokumen` LIKE 'FR.IA.09.%' AND `penandatangan`='$r[nama]' AND `url_ditandatangani`='$urltandatanganaltia09' ORDER BY `id` DESC";
									$cekttdasesiia09=$conn->query($sqlcekttdasesiia09);
									$jumttdasesiia09=$cekttdasesiia09->num_rows;
									if($jumttdasesiia09 > 0){
										echo "<a href='?module=form-ia-09&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-success btn-xs btn-block'>Persetujuan Hasil Wawancara (FORM-IA-09)</a><br>";
									}else{
										echo "<a href='?module=form-ia-09&ida=$_SESSION[namauser]&idj=$pm0[id_jadwal]' class='btn btn-default btn-xs btn-block'>Persetujuan Hasil Wawancara (FORM-IA-09)</a><br>";
									}
								}
							break;
						}
						echo"</td></tr>";
						$no++;
					}
				echo "</tbody></table>
			</div>
		     </div>
		  </div>
		</div>
            </div>
	</section>
    <!-- /.content -->";
}
// Bagian Banding Asesmen ================================================================================================================
elseif ($_GET['module']=='banding'){
	$sqljadwaltuk="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$jadwaltuk=$conn->query($sqljadwaltuk);
	$jd=$jadwaltuk->fetch_assoc();
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	$sqllsp="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$lsp=$conn->query($sqllsp);
	$pm=$lsp->fetch_assoc();
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ak04` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Permohonan Banding Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Permohonan Banding Asesmen atas hasil asesmen Anda pada Skema $pm[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="UPDATE `asesmen_ak04` SET `pertanyaan1`='$_POST[pertanyaan1]',`pertanyaan2`='$_POST[pertanyaan2]',`pertanyaan3`='$_POST[pertanyaan3]',`alasan_banding`='$_POST[alasan_banding]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.04. BANDING ASESMEN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Permohonan Banding Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Permohonan Banding Asesmen atas hasil asesmen Anda pada Skema $pm[judul] dan tanda tangan Anda telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="UPDATE `asesmen_ak04` SET `pertanyaan1`='$_POST[pertanyaan1]',`pertanyaan2`='$_POST[pertanyaan2]',`pertanyaan3`='$_POST[pertanyaan3]',`alasan_banding`='$_POST[alasan_banding]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Permohonan Banding Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Permohonan Banding Asesmen atas hasil asesmen Anda pada Skema $pm[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="INSERT INTO `asesmen_ak04`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `pertanyaan1`, `pertanyaan2`, `pertanyaan3`, `alasan_banding`, `waktu`) VALUES ('$_SESSION[namauser]','$jd[id_skemakkni]','$_GET[idj]','$_POST[pertanyaan1]','$_POST[pertanyaan2]','$_POST[pertanyaan3]','$_POST[alasan_banding]','$tglsekarang')";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.04. BANDING ASESMEN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Permohonan Banding Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Permohonan Banding Asesmen atas hasil asesmen Anda pada Skema $pm[judul] dan tanda tangan Anda telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				if (isset($_POST['pertanyaan1'])){
					$pertanyaan1=$_POST['pertanyaan1'];
				}else{
					$pertanyaan1='0';
				}
				if (isset($_POST['pertanyaan2'])){
					$pertanyaan2=$_POST['pertanyaan2'];
				}else{
					$pertanyaan2='0';
				}
				if (isset($_POST['pertanyaan3'])){
					$pertanyaan3=$_POST['pertanyaan3'];
				}else{
					$pertanyaan3='0';
				}
				if (isset($_POST['alasan_banding'])){
					$alasan_banding=$_POST['alasan_banding'];
				}else{
					$alasan_banding='';
				}
				$sqlinputak01="INSERT INTO `asesmen_ak04`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `pertanyaan1`, `pertanyaan2`, `pertanyaan3`, `alasan_banding`, `waktu`) VALUES ('$_SESSION[namauser]','$jd[id_skemakkni]','$_GET[idj]','$pertanyaan1','$pertanyaan2','$pertanyaan3','$alasan_banding','$tglsekarang')";
				$conn->query($sqlinputak01);
			}
		}
	}
	$sqlcekbanding="SELECT * FROM `asesmen_ak04` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
	$cekbanding=$conn->query($sqlcekbanding);
	$cbd=$cekbanding->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
    echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Formulir Banding Hasil Asesmen
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Banding Hasil Asesmen</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>FR.AK.04. BANDING ASESMEN</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
			<div style='overflow-x:auto;'>
			<form role='form' method='POST' enctype='multipart/form-data'>
				<table id='example1' class='table table-bordered table-striped'>
					<tbody>";
					$no=1;
					echo "<tr><td>Nama Asesi</td><td colspan='4'>$rowAgen[nama]</td>";
					echo "<tr><td>Nama Asesor</td><td colspan='4'>$namaasesor</td>";
					echo "<tr><td>Tanggal Asesmen</td><td colspan='4'>$tanggalasesmen</td>";
					echo "<tr><td colspan='4'><b>Jawablah dengan Ya atau Tidak pertanyaan-pertanyaan berikut ini :</b></td>";
					echo "<tr><td colspan='3'>Apakah Proses Banding telah dijelaskan kepada Anda?</td><td colspan='2'>
					<label>
						<input type='radio' name='pertanyaan1' id='pertanyaan1_1' value='1'"; if ($cbd['pertanyaan1']=='1'){echo " checked";}else{echo "";}echo">YA &nbsp;&nbsp;&nbsp;
					</label>
					<label>
						<input type='radio' name='pertanyaan1' id='pertanyaan1_2' value='0'"; if ($cbd['pertanyaan1']=='0'){echo " checked";}else{echo "";}echo">TIDAK
					</label>
					</td>";
					echo "<tr><td colspan='3'>Apakah Anda telah mendiskusikan Banding dengan Asesor?</td><td colspan='2'>
					<label>
						<input type='radio' name='pertanyaan2' id='pertanyaan2_1' value='1'"; if ($cbd['pertanyaan2']=='1'){echo " checked";}else{echo "";}echo">YA &nbsp;&nbsp;&nbsp;
					</label>
					<label>
						<input type='radio' name='pertanyaan2' id='pertanyaan2_2' value='0'"; if ($cbd['pertanyaan2']=='0'){echo " checked";}else{echo "";}echo">TIDAK
					</label>
					</td>";
					echo "<tr><td colspan='3'>Apakah Anda mau melibatkan 'orang lain' membantu Anda dalam Proses Banding?</td><td colspan='2'>
					<label>
						<input type='radio' name='pertanyaan3' id='pertanyaan3_1' value='1'"; if ($cbd['pertanyaan3']=='1'){echo " checked";}else{echo "";}echo">YA &nbsp;&nbsp;&nbsp;
					</label>
					<label>
						<input type='radio' name='pertanyaan3' id='pertanyaan3_2' value='0'"; if ($cbd['pertanyaan3']=='0'){echo " checked";}else{echo "";}echo">TIDAK
					</label>
					</td>";
					echo "<tr><td colspan='5'>Banding ini diajukan atas Keputusan Asesmen yang dibuat terhadap Skema Sertifikasi (Kualifikasi/ Klaster/ Okupasi) berikut :</td>";
					echo "<tr><td>Skema Sertifikasi</td><td colspan='4'>: $pm[judul]</td>";
					echo "<tr><td>No. Skema Sertifikasi</td><td colspan='4'>: $pm[kode_skema]</td>";
					echo "<tr><td colspan='5'>Banding ini diajukan atas alasan sebagai berikut :<br/>
					<textarea name='alasan_banding' class='form-control' placeholder='isi alasan Anda mengajukan banding di sini'>"; if (!empty($cbd['alasan_banding'])){echo "$cbd[alasan_banding]";}else{echo "";}echo"</textarea></td>";
					echo "<tr><td colspan='5'>Anda mempunyai hak mengajukan banding jika Anda menilai proses asesmen tidak sesuai SOP dan tidak memenuhi Prinsip Asesmen.</td>";
					echo "</tbody></table>
			</div>";
			// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC LIMIT 1";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ak-04.php?idass=$_GET[idass]&ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Formulir</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>";
			echo "</div>
		  </div>
		</div>
	  </div>
	</section>";
}
// Bagian SMS Notifikasi
elseif ($_GET['module']=='sms'){
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$asesi=$conn->query($sqlasesi);
$r=$asesi->fetch_array();
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  SMS Notifikasi
        <small></small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>SMS</li>
      </ol>
    </section>";
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-header'>
              <h3 class='box-title'>Notifikasi SMS yang dikirim ke Anda</h3>
            </div>
            <!-- /.box-header -->
            <div class='box-body'>
			<div style='overflow-x:auto;'>
				<table id='example1' class='table table-bordered table-striped'>
					<thead><tr><th>No</th><th>Waktu Pengiriman</th><th>Isi Pesan</th><th>Status</th></tr></thead>
					<tbody>";
					$no=1;
					$sqlasesiikut="SELECT * FROM `sentitems` WHERE `DestinationNumber`='$r[nohp]' ORDER BY `SendingDateTime` DESC";
					$asesiikut=$conn->query($sqlasesiikut);
					while ($pm0=$asesiikut->fetch_assoc()){
						switch ($pm0['Status']){
						case 'SendingOK':
							$statuskirim="<span class='btn-success btn-flat btn-xs'>Terkirim</span>";
						break;
						case 'SendingOKNoReport':
							$statuskirim="<span class='btn-success btn-flat btn-xs'>Terkirim</span>";
						break;
						case 'SendingError':
							$statuskirim="<span class='btn-danger btn-flat btn-xs'>Gagal Terkirim</span>";
						break;
						case 'DeliveryOK':
							$statuskirim="<span class='btn-success btn-flat btn-xs'>Terkirim</span>";
						break;
						case 'DeliveryFailed':
							$statuskirim="<span class='btn-danger btn-flat btn-xs'>Gagal Terkirim</span>";
						break;
						case 'DeliveryPending':
							$statuskirim="<span class='btn-warning btn-flat btn-xs'>Tertahan</span>";
						break;
						case 'DeliveryUnknown':
							$statuskirim="<span class='btn-info btn-flat btn-xs'>Status tidak diketahui</span>";
						break;
						case 'Error':
							$statuskirim="<span class='btn-danger btn-flat btn-xs'>Terjadi kesalahan sistem</span>";
						break;
						}
						echo "<tr class=gradeX><td>$no</td><td><b>$pm0[SendingDateTime]</b></td><td>$pm0[TextDecoded]</td><td>$statuskirim</td></tr>";
						$no++;
					}
					$sqlasesiikut2="SELECT * FROM `outbox` WHERE `DestinationNumber`='$r[nohp]' ORDER BY `SendingDateTime` DESC";
					$asesiikut2=$conn->query($sqlasesiikut2);
					while ($pm02=$asesiikut2->fetch_assoc()){
						$statuskirim="<span class='btn-danger btn-flat btn-xs'>menunggu</span>";
						echo "<tr class=gradeX><td>$no</td><td><b>$pm02[SendingDateTime]</b></td><td>$pm02[TextDecoded]</td><td>$statuskirim</td></tr>";
						$no++;
					}
				echo "</tbody></table>
			</div>
		</div>
	 </div>
  </section>
    <!-- /.content -->";
}
// Bagian Unggah Dokumen
elseif ($_GET['module']=='unggahfile'){
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$getasesi=$conn->query($sqlasesi);
	$as=$getasesi->fetch_assoc();
	$sqlasesidoc="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
	$asesidoc=$conn->query($sqlasesidoc);
	$pm=$asesidoc->fetch_assoc();
	$sqlpendidikan="SELECT * FROM `pendidikan` WHERE `id`='$pm[pendidikan]'";
	$pendidikan=$conn->query($sqlpendidikan);
	$pdd=$pendidikan->fetch_assoc();
	$max_upload = (int)(ini_get('upload_max_filesize'));
	$max_post = (int)(ini_get('post_max_size'));
	$memory_limit = (int)(ini_get('memory_limit'));
	$upload_mb = min($max_upload, $max_post, $memory_limit);
	/* function uploadDoc2($file){
		//direktori file
		$vdir_upload = "../foto_asesi/";
		$vfile_upload = $vdir_upload . $fupload_name;
		$tipe_file   = $_FILES['file']['type'];
		//Simpan gambar dalam ukuran sebenarnya
		move_uploaded_file($_FILES["file"]["tmp_name"], $vfile_upload);
	} */
	function uploadDoc($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_asesi/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
if( isset( $_REQUEST['tambahdocasesi'] )){
	$file = $_FILES['file'];
	switch ($_POST['kategori']){
		case "foto":
			$ketdata="Pas Foto";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `foto`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "ktp":
			$ketdata="KTP No. $pm[no_ktp]";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `ktp`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "ijazah":
			$ketdata="Ijazah ($pdd[jenjang_pendidikan] $pm[prodi])";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `ijazah`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "transkrip":
			$ketdata="Transkrip Nilai/Daftar Nilai";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `transkrip`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "kk":
			$ketdata="Kartu Keluarga";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `kk`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "suket":
			$ketdata="Surat Keterangan Kerja/Magang dari $pm[nama_kantor]";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `suket`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "cv":
			$ketdata="Riwayat Hidup/ Curriculum Vitae (CV)";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `cv`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "sertifikat":
			$ketdata="Sertifikat Pelatihan";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `sertifikat`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "pttds":
			$ketdata="Pernyataan Tandatangan Spesimen";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `pttds`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;
		case "tidakbutawarna":
			$ketdata="Surat Keterangan Tidak Buta Warna";
			// Apabila ada file yang diupload
			if (!empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
				$alamatfile = uploadDoc($file);
				$query = "UPDATE `asesi` SET `tidakbutawarna`='$alamatfile' WHERE `no_pendaftaran`='$as[no_pendaftaran]'";
			}
			$conn->query($query);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Dokumen <b>$ketdata</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
		break;

	}
}
if( isset( $_REQUEST['hapusdocasesi'] )){
	$cekdu="SELECT * FROM `asesi` WHERE `".$_POST['iddeldocasesi']."`='$_POST[iddeldocasesifile]' AND `no_pendaftaran`='$as[no_pendaftaran]'";
	$result = $conn->query($cekdu);
	if ($result->num_rows != 0){
		unlink("../foto_asesi/".$_POST['iddeldocasesifile']);
		$conn->query("UPDATE `asesi` SET `".$_POST['iddeldocasesi']."`='' WHERE `no_pendaftaran`='$as[no_pendaftaran]'");
        echo "<div class='alert alert-danger alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
			Anda Telah Berhasil Menghapus Data <b>Persyaratan</b></div>";
			die("<script>location.href = '?module=unggahfile'</script>");
	}else{
		echo "<script>alert('Maaf Persyaratan dengan tersebut Tidak Ditemukan');</script>";
	}
}
    echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Data Pokok Asesi
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Unggah Data Pokok Asesi</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
		<div class='box-body'>";
			echo "<h3>Input Dokumen Pokok Asesi</h3>
				<span>Masukkan data pokok Anda, kemudian klik <b><a class='btn btn-primary btn-xs'>Tambahkan</a></b></span> 
			<form role='form' method='POST' enctype='multipart/form-data'>
			<div class='row'>
				<div class='box-body'>
				  <div class='col-md-6'>
					<div class='form-group'>
						<label>Jenis Dokumen Persyaratan</label>
						<select name='kategori' class='form-control' id='kategori'>";
							$sqlgetpersyaratanpokok="SELECT * FROM `asesi_persyaratanpokok` WHERE `aktif`='Y' ORDER BY `id` ASC";
							$getpersyaratanpokok=$conn->query($sqlgetpersyaratanpokok);
							while ($pspk=$getpersyaratanpokok->fetch_assoc()){
								echo "<option value='$pspk[shortcode]'>$pspk[persyaratan] "; if ($pspk['wajib']=='Y'){echo "(wajib)";}else{echo "(tambahan)";} echo "</option>";
							}
						echo "</select>";
					echo"</div>
				  </div>
				  <div class='col-md-3'>
					<div class='form-group'>
						<label>File Pendukung</label>
						<label for='fileID'>
						<input type='file' name='file' id='fileID' accept='image/*, .pdf' onchange='readURL(this);'>
						<span>File pdf/jpg/png, maks. $upload_mb Mb</span>
					</div>
				  </div>
				  <div class='col-md-3'>
					<div class='form-group'>
					<button type='submit' class='btn btn-primary' name='tambahdocasesi'>Tambahkan</button>
					</div>
				  </div>
				</div>
				</div>
			</form>
			<div class='row'>
		    <div class='box-body'>
			<h3>Data Dokumen Persyaratan</h3>
			<div style='overflow-x:auto;'>
			<table id='table-example' class='table table-bordered table-striped'>
			<thead><tr><th>No.</th><th>Persyaratan<th>File Pendukung</th><th>Status</th></tr></thead>
			<tbody>";
			// -------------------------------------data dokumen foto -----------------------------------
			$sqlgetpersyaratanpokok="SELECT * FROM `asesi_persyaratanpokok` WHERE `aktif`='Y' ORDER BY `id` ASC";
			$getpersyaratanpokok=$conn->query($sqlgetpersyaratanpokok);
			$nodoc=1;
			while ($pspk=$getpersyaratanpokok->fetch_assoc()){
				$shorcodenya=$pspk['shortcode'];
				echo "<tr><td>$nodoc</td><td><b>Dokumen $pspk[persyaratan]</b> ("; if ($pspk['wajib']=='Y'){echo "wajib";}else{echo "tambahan";} echo")<br>Dokumen : <b><a href='#myModal".$shorcodenya."' data-toggle='modal' data-id='".$shorcodenya."'>$pm[$shorcodenya]</a></b></td><td>"; 
				if (!empty($pm[$shorcodenya])){
					echo"<a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Dokumen Berhasil Diunggah'></span></a>";
					echo"&nbsp;<a href='#myModal".$shorcodenya."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='$shorcodenya'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>";
				}else{
					if ($pspk['wajib']=='Y'){
						echo "<span class='text-red'>Tidak ada dokumen</span>";
					}else{
						echo "<span class='text-blue'>Tidak wajib</span>";
					}
				}
				echo"</td><td>";
				if (!empty($pm[$shorcodenya])){
					echo "<br /><form role='form' method='POST' enctype='multipart/form-data'>
					<input type='hidden' name='iddeldocasesi' value='$shorcodenya'>
					<input type='hidden' name='iddeldocasesifile' value='".$pm[$shorcodenya]."'>
					<input type='submit' name='hapusdocasesi' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'></form>";
					echo "</td></tr>";
					echo "<script>
					$(function(){
								$(document).on('click','.edit-record',function(e){
									e.preventDefault();
									$('#myModal".$shorcodenya."').modal('show');
								});
						});
					</script>
					<!-- Modal -->
					<div class='modal fade' id='myModal".$shorcodenya."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
						<div class='modal-dialog'>
							<div class='modal-content'>
								<div class='modal-header'>
									<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
									<h4 class='modal-title' id='myModalLabel'>Dokumen $shorcodenya</h4>
								</div>";
								if (substr($pm[$shorcodenya],0,4)=="http"){
									echo "<div class='modal-body'><embed src='".$pm[$shorcodenya]."' width='100%' height='500px'/>";
								}else{
									echo "<div class='modal-body'><embed src='../foto_asesi/".$pm[$shorcodenya]."' width='100%' height='500px'/>";
								}
								echo "</div>
								<div class='modal-footer'>
									<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
								</div>
							</div>
							</div>
					</div>";
				}
				$nodoc++;
			}
			echo "</tbody></table></div>";
			echo "<br/>Surat Pernyataan Persetujuan Penggunaan Spesimen Tandatangan :<br/><a href='../asesor/pernyataan-ttdigital.php?ida=$_SESSION[namauser]' class='btn btn-primary btn-xs' target='_blank'>Unduh Template Pernyataan Persetujuan</a>";
			echo "</div>
		</div>
	  </div>
	</div>
	  </div><!--col-->
		</div><!--row-->
		</section>";
}
// Bagian Unggah Dokumen
elseif ($_GET['module']=='unggahfile2'){
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$asesi=$conn->query($sqlasesi);
	$r=$asesi->fetch_array();
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		<h1>
		Dokumen Pokok Asesi
			<small></small>
		</h1>
		<ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Unggah Dokumen Pendukung</li>
		</ol>
		</section>";
	if( isset( $_REQUEST['simpan'] )){				
		function uploadFoto($file){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($file['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $file['name'];
			$file_tmp   = $file['tmp_name'];
			$file_size  = $file['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfile;
		}
		function uploadFotoktp($filektp){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($filektp['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $filektp['name'];
			$file_tmp   = $filektp['tmp_name'];
			$file_size  = $filektp['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfilektp = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfilektp)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfilektp;
		}
		function uploadFotoijazahs1($files1){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($files1['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $files1['name'];
			$file_tmp   = $files1['tmp_name'];
			$file_size  = $files1['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfiles1 = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfiles1)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfiles1;
		}
		function uploadFototranskrip1($filetrs1){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($filetrs1['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $filetrs1['name'];
			$file_tmp   = $filetrs1['tmp_name'];
			$file_size  = $filetrs1['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfiletranskrip1 = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfiletranskrip1)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfiletranskrip1;
		}
		function uploadFotokk($filekk){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($filekk['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $filekk['name'];
			$file_tmp   = $filekk['tmp_name'];
			$file_size  = $filekk['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfilekk = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfilekk)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfilekk;
		}
		$file = $_FILES['file'];
		if(empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name']))
		{
			$alamatfile=$r["foto"];
		}else {
			unlink("../foto_asesi/".$r["foto"]);
			$alamatfile = uploadFoto($file);
		}
		// Unggah File KTP
		$filektp = $_FILES['filektp'];
		if(empty($_FILES['filektp']['tmp_name']) || !is_uploaded_file($_FILES['filektp']['tmp_name']))
		{
			$alamatfilektp=$r["ktp"];
		}else {
			unlink("../foto_asesi/".$r["ktp"]);
			$alamatfilektp = uploadFotoktp($filektp);
		}
		// Unggah File Ijazah S1
		$files1 = $_FILES['fileijazahs1'];
		if(empty($_FILES['fileijazahs1']['tmp_name']) || !is_uploaded_file($_FILES['fileijazahs1']['tmp_name']))
		{
			$alamatfiles1=$r["ijazah"];
		}else {
			unlink("../foto_asesi/".$r["ijazah"]);
			$alamatfiles1 = uploadFotoijazahs1($files1);
		}
		// Unggah File Transkrip S1
		$filetrs1 = $_FILES['filetranskrip1'];
		if(empty($_FILES['filetranskrip1']['tmp_name']) || !is_uploaded_file($_FILES['filetranskrip1']['tmp_name']))
		{
			$alamatfiletranskrip1=$r["transkrip"];
		}else {
			unlink("../foto_asesi/".$r["transkrip"]);
			$alamatfiletranskrip1 = uploadFototranskrip1($filetrs1);
		}
		// Unggah File Kartu Keluarga
		$filekk = $_FILES['filekk'];
		if(empty($_FILES['filekk']['tmp_name']) || !is_uploaded_file($_FILES['filekk']['tmp_name']))
		{
			$alamatfilekk=$r["kk"];
		}else {
			unlink("../foto_asesi/".$r["kk"]);
			$alamatfilekk = uploadFotokk($filekk);
		}
		//--------------------------------------------------
		$query = "UPDATE `asesi` set 
				`foto`='$alamatfile',
				`ktp`='$alamatfilektp',
				`kk`='$alamatfilekk',
				`ijazah`='$alamatfiles1',
				`transkrip`='$alamatfiletranskrip1' where `no_pendaftaran`='$_SESSION[namauser]'";
		if ($conn->query($query) == TRUE) {					
			die("<script>location.href = '?module=unggahfile'</script>");
		} else {
			echo "Error: " . $query . "<br>" . $conn->error;
		}
	}
echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            <form role='form' method='POST' enctype='multipart/form-data'>
              <div class='box-body'>
				<div class='col-md-6'>			  
					<div class='form-group'>
						<label for='fileID'>
						<label>Pas Foto 3x4</label><br /><img src='../foto_asesi/$r[foto]' style='width:200px; height:300px; margin-bottom:10px;' id='fotoProfil'></label>
						<input type='file' name='file' id='fileID' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
					<div class='form-group'>
						<label for='fileIDktp'>
						<label>Scan KTP</label><br /><img src='../foto_asesi/$r[ktp]' style='width:250px; height:150px; margin-bottom:10px;' id='fotoktp'></label>
						<input type='file' name='filektp' id='fileIDktp' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
					<div class='form-group'>
						<label for='fileIDkk'>
						<label>Scan Kartu Keluarga</label><br /><img src='../foto_asesi/$r[kk]' style='width:250px; height:150px; margin-bottom:10px;' id='fotokk'></label>
						<input type='file' name='filekk' id='fileIDkk' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
				</div>
				<div class='col-md-6'>				
					<div class='form-group'>
						<label for='fileIDijazahs1'>
						<label>Scan Ijazah Terakhir</label><br /><img src='../foto_asesi/$r[ijazah]' style='width:250px; height:150px; margin-bottom:10px;' id='fotoIjazahs1'></label>
						<input type='file' name='fileijazahs1' id='fileIDijazahs1' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
					<div class='form-group'>
						<label for='fileIDtranskrip1'>
						<label>Scan Transkrip Nilai</label><br /><img src='../foto_asesi/$r[transkrip]' style='width:250px; margin-bottom:10px;' id='fototranskrip1'></label>
						<input type='file' name='filetranskrip1' id='fileIDtranskrip1' accept='image/*' onchange='readURL(this);'>
						<p class='help-block'>Ukuran foto maksimal 2 MB.</p>
					</div>
				</div>
              </div>
              <!-- /.box-body -->
              <div class='box-footer'>
                <center><button type='submit' class='btn btn-primary' style='width:250px;' name='simpan'>Simpan</button></center>
              </div>
            </form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Asesmen Mandiri FORM-APL-02 Sistem Per Elemen
elseif ($_GET['module']=='form-apl-02-el'){
	$sqllogin="SELECT `id`,`no_pendaftaran`,`nama` FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	if(isset($_GET['idj'])){
		$sqlgetasesmen="SELECT `id`,`id_asesi`,`id_skemakkni`,`status_asesmen` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `status_asesmen`!='K' OR `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `status_asesmen`!='BK'";
	}else{
		$sqlgetasesmen="SELECT `id`,`id_asesi`,`id_skemakkni`,`status_asesmen` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id`='$_GET[idss]' AND `status_asesmen`!='K' OR `id_asesi`='$_SESSION[namauser]' AND `id`='$_GET[idss]' AND `status_asesmen`!='BK'";
	}
	$getasesmen=$conn->query($sqlgetasesmen);
	$gasm=$getasesmen->fetch_assoc();
	// get parameter aplikasi
	$sqlgetparameter="SELECT `shortcode`,`aktif` FROM `parameter` WHERE `shortcode`='APL02K'";
	$getparameter=$conn->query($sqlgetparameter);
	$param=$getparameter->fetch_assoc();
	$paramAPL02=$param['aktif'];
	//---------------------------------
	if(isset($_GET['idj'])){
		$sqlgetjadwal="SELECT `id`,`id_skemakkni` FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
		$getjadwal=$conn->query($sqlgetjadwal);
		$jd=$getjadwal->fetch_assoc();
	}
	$sqlgetskema="SELECT `id`,`kode_skema`,`judul` FROM `skema_kkni` WHERE `id`='$gasm[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	if( isset( $_REQUEST['simpandata'] ))
	{				
		$sqlgetunitkompetensi2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
		$getunitkompetensi2=$conn->query($sqlgetunitkompetensi2);
		while ($unk2=$getunitkompetensi2->fetch_assoc()){
		  $sqlcekukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk2[id]'";
		  $cekukom=$conn->query($sqlcekukom);
		  $ukom=$cekukom->num_rows;
		  if ($ukom>0){
			$sqlgetelemen2="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk2[id]' ORDER BY `id` ASC";
			$getelemen2=$conn->query($sqlgetelemen2);
			while ($el2=$getelemen2->fetch_assoc()){
				$id_jawaban='optionsRadios'.$el2['id'];
				$keterangan_bukti='bukti'.$el2['id'];
				$sqlcekjawaban="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
				$cekjawaban=$conn->query($sqlcekjawaban);
				$jjw=$cekjawaban->num_rows;
				$postjawaban=$_POST[$id_jawaban];
				$postketeranganbukti=addslashes($_POST[$keterangan_bukti]);
				if ($jjw>0){
					if (isset($_POST[$id_jawaban])){
						$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$_POST[$id_jawaban]',`keterangan_bukti`='$postketeranganbukti' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
						$conn->query($sqlinputjawaban);
					}else{
						$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`=NULL WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
						$conn->query($sqlinputjawaban);
					}
				}else{
					if (isset($_POST[$id_jawaban])){
						$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_asesmen`, `jawaban`,`keterangan_bukti`) VALUES ('$_SESSION[namauser]','$el2[id]','$sk[id]','$gasm[id]','$postjawaban','$postketeranganbukti')";
						$conn->query($sqlinputjawaban);
					}else{
						echo "<script>alert('Maaf Anda belum memilih K (Kompeten) atau BK (Belum Kompeten) pada elemen ".$el2['elemen_kompetensi']."');</script>";
						$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_asesmen`, `jawaban`) VALUES ('$_SESSION[namauser]','$el2[id]','$sk[id]','$gasm[id]',NULL)";
						$conn->query($sqlinputjawaban);
					}
				}
			}
		  }
		}
    	function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
	$imageInfo = getimagesizefromstring($data);
	$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
    	$folderPath = "../foto_tandatangan/";
		if(empty($_POST['signed'])){
			if(isset($_POST['spesimenttd'])){
				$filespesimen=$_POST['spesimenx'];
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				// url_ditandatangani harus cocok dgn pencarian di asesor/form-apl-02-el.php
				// (berbasis url_domain, bukan HTTP_HOST/REQUEST_URI yang beda di lokal/subdir)
				if(isset($_GET['idj'])){
					$escaped_url=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;ida=".$rowAgen['no_pendaftaran']."&amp;idj=".$_GET['idj'];
				}else{
					$escaped_url=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;idss=".$_GET['idss']."&amp;ida=".$rowAgen['no_pendaftaran'];
				}
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.APL.02. ASESMEN MANDIRI','$rowAgen[nama]','$filespesimen','$alamatip')";
				$conn->query($sqlinputdigisign);	
			}
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
			Terimakasih, Anda telah melakukan <b>Asesmen Mandiri untuk Skema $sk[judul].</b></div>";
    	}else{
			$image_parts = explode(";base64,", $_POST['signed']); 
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
			$file = $image_base64['path'] . $image_base64['filename'];
			file_put_contents($file, $image_base64);
			$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$iddokumen=md5($url);
			// url_ditandatangani harus cocok dgn pencarian di asesor/form-apl-02-el.php
			// (berbasis url_domain, bukan HTTP_HOST/REQUEST_URI yang beda di lokal/subdir)
			if(isset($_GET['idj'])){
				$escaped_url=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;ida=".$rowAgen['no_pendaftaran']."&amp;idj=".$_GET['idj'];
			}else{
				$escaped_url=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;idss=".$_GET['idss']."&amp;ida=".$rowAgen['no_pendaftaran'];
			}
			$alamatip=$_SERVER['REMOTE_ADDR'];
			$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.APL.02. ASESMEN MANDIRI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
    		$conn->query($sqlinputdigisign);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
			Terimakasih, Anda telah melakukan <b>Asesmen Mandiri untuk Skema $sk[judul].</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
		}
	}
	if( isset( $_REQUEST['hapusdocasesi'] )){
		$cekdu="SELECT `id` FROM `asesi_apl02doc` WHERE `id`='$_POST[iddeldocasesi]'";
		$result = $conn->query($cekdu);
		$getr=$result->fetch_assoc();
		if ($result->num_rows > 0){
			$conn->query("DELETE FROM `asesi_apl02doc` WHERE `id`='$_POST[iddeldocasesi]'");
			//unlink("../foto_apl02/".$getr['file']);
			echo "<div class='alert alert-danger alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
				Anda Telah Berhasil Menghapus Data <b>Bukti Kompetensi</b></div>";
		}else{
			echo "<script>alert('Maaf Dokumen Bukti tersebut Tidak Ditemukan');</script>";
		}
	}
	?>
	<script type="text/javascript">
		function save(){
			var query = $('#formId').serialize();
			var url = "saveapl02.php";
			$.post(url, query, function (response) {
			//alert ('Pilihan berhasil tersimpan');
			});
		}
	</script>
	<?php
	echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  FR.APL.02
        <small>Asesmen Mandiri</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Asesmen Mandiri</li>
      </ol>
    </section>";
	function uploadBukti($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_apl02/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'><!-- /.start box-body main-->
              <!-- form start -->
              <form role='form' id='formId' method='POST' enctype='multipart/form-data'>
				<div class='box-body box-success'>
				<h2>FR.APL.02. ASESMEN MANDIRI</h2>
				<table class='table table-bordered table-striped'>
				<tr><th rowspan='2'>Skema Sertifikasi<br/>(KKNI/Okupasi/Klaster)</th><th>Judul</th><th>:</th><th>$sk[judul]</th></tr>
				<tr><th>Nomor</th><th>:</th><th>$sk[kode_skema]</th></tr>
				</table>
				<table class='table table-bordered table-striped'>
				<tr><th>PANDUAN ASESMEN MANDIRI</th></tr>
				<tr><td>
				<p>Instruksi:</p>
				<p>
					<ol>
						<li>Baca setiap pertanyaan di kolom sebelah kiri</li>
						<li>Beri tanda centang (V) pada kotak jika Anda yakin dapat melakukan tugas yang dijelaskan.</li>
						<li>Isi kolom di sebelah kanan dengan menuliskan bukti yang relevan anda miliki untuk menunjukkan bahwa anda melakukan pekerjaan.</li>
					</ol>
				</p></td></tr>
				</table>
				<input type='hidden' name='id_skemakkni' value='$sk[id]'>
				<input type='hidden' name='id_asesmen' value='$gasm[id]'>";
				// cek apakah ada yang BK==========
				$sqlcekjawabanbk="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `jawaban`='0'";
				$cekjawabanbk=$conn->query($sqlcekjawabanbk);
				$jjwbk=$cekjawabanbk->num_rows;
				if ($jjwbk>0){
					echo "<div class='alert alert-danger alert-dismissible'>
					<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<h4><i class='icon fa fa-check'></i> Maaf Asesmen Tidak Dapat Dilanjutkan</h4>
					Pada formulir Asesmen Mandiri Anda terdapat jawaban yang menyatakan <b>Belum Kompeten</b> pada elemen kompetensi tertentu, sehingga asesmen tidak dapat dilanjutkan. Silahkan perbaiki (revisi) jawaban Anda untuk dapat Asesmen Anda dapat dilanjutkan ke tahap berikutnya.</div>";
	
				}
				//=================================
				echo "<div style='overflow-x:auto;'>";
				$sqlgetunitkompetensi="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
				$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
				$no=1;
				while ($unk=$getunitkompetensi->fetch_assoc()){
					$sqlcekukom="SELECT `id` FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk[id]'";
					$cekukom=$conn->query($sqlcekukom);
					$ukom=$cekukom->num_rows;
					if ($ukom>0){
						echo "<table class='table table-bordered table-striped'>";
						//echo"<div class='box box-solid'><div class='col-md-3'>";	  //satu

						//echo"<div class='box box-solid'><!-- start box unit kompetensi-->";
							echo "<tr>
								<td rowspan='2' width='15%'><b>Unit Kompetensi $no</b></td>
								<td width='10%'>Kode Unit</td><td width='2%'>:</td><td><b>$unk[kode_unit]</b></td>
							</tr>
							<tr>
								<td>Judul Unit</td><td>:</td><td><b>$unk[judul]</b></td>
							</tr>
							</table>
							<table class='table table-bordered table-striped'>
							<tr>
								<th width='55%'>Dapatkah Saya.....?</th><th width='5%'>K</th><th width='5%'>BK</th><th width='35%'>Bukti yang relevan</th>
							</tr>
								<!-- start box elemen kompetensi-->";
								$no2=1;
								$sqlgetelemen="SELECT `id`,`elemen_kompetensi` FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
								$getelemen=$conn->query($sqlgetelemen);
								while ($el=$getelemen->fetch_assoc()){
									$no3=1;
									echo "<tr>
										<td><div class='col-md-12'>
											<h4 class='text-blue'>Elemen Kompetensi : <b>$no.$no2. $el[elemen_kompetensi]</b></h4>";
											echo "<div class='form-group'>
												<label>Kriteria Unjuk Kerja :</label>";
												$sqlgetkriteria="SELECT `id`,`kriteria` FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
												$getkriteria=$conn->query($sqlgetkriteria);
												while($kr=$getkriteria->fetch_assoc()){
														echo "<p>$no.$no2.$no3. $kr[kriteria]</p>";
													$no3++;
												}
											echo "</div>
											</div>
										</td>";// end box KUK 12
										//echo "<div class='col-md-12 col-lg-4'>"; // start box jawaban lg-4
										if(isset($_GET['idj'])){
											$sqlcekjawaban0="SELECT `id`,`jawaban`,`keterangan_bukti` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
										}else{
											$sqlcekjawaban0="SELECT `id`,`jawaban`,`keterangan_bukti` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
										}
										$cekjawaban0=$conn->query($sqlcekjawaban0);
										$jjw0=$cekjawaban0->fetch_assoc();
										$numjjw0=$cekjawaban0->num_rows;
										if ($numjjw0>0){
											echo "<td>";
											if ($jjw0['jawaban']==='1'){
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options1$el[id]' value='1' onclick='save()' checked>
													<a class='btn btn-success btn-xs'>K</a> &nbsp;&nbsp;&nbsp;
												</label>";
											}else{
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options1$el[id]' value='1' onclick='save()'>
													K &nbsp;&nbsp;&nbsp;
												</label>";
											}
											echo "</td><td>";
											if ($jjw0['jawaban']==='0'){
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options2$el[id]' value='0' onclick='save()' checked>
													 <a class='btn btn-danger btn-xs'>BK</a>
												</label>";
											}else{
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options2$el[id]' value='0' onclick='save()'>
													 BK
												</label>";
											}
											echo "</td>";
										}else{
											echo "<td>";
											if($paramAPL02=='Y'){
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options1$el[id]' value='1' onclick='save()' checked>
													K &nbsp;&nbsp;&nbsp;
												</label>";
											}else{
												echo "<label>
													<input type='radio' name='optionsRadios$el[id]' id='options1$el[id]' value='1' onclick='save()'>
													K &nbsp;&nbsp;&nbsp;
												</label>";
											}
											echo "</td><td>";
											echo "<label>
												<input type='radio' name='optionsRadios$el[id]' id='options2$el[id]' value='0' onclick='save()'>
													BK
											</label>";
											echo "</td>";
										}
										echo "<td>";
										//echo "</div>"; // end box jawaban lg-4
										//echo "<div class='col-md-12 col-lg-4'>"; // start box bukti unjuk kerja lg-4
										//upload bukti
										$kritvar=$el['id'];
										$unggahbuktix="unggahbukti".$kritvar;
										$unggahbuktixall="unggahbuktiall".$kritvar;
										$unggahbuktixallunit="unggahbuktiallunit".$kritvar;
										if( isset( $_REQUEST[$unggahbuktix] )){
											$filex='file'.$el['id'];
											$file = $_FILES[$filex];
											// Apabila ada file yang diupload
											if (empty($_FILES[$filex]['tmp_name']) || !is_uploaded_file($_FILES[$filex]['tmp_name'])){
												echo "<script>alert('Anda belum memilih dokumen Bukti Kriteria Unjuk Kerja $el[elemen_kompetensi]'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";	
											}else{
												function uploadDoc($file){
													// Ekstensi yang diperbolehkan
													$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

													// Folder tujuan
													$destination = "../foto_portfolio/";

													if ($file['error'] !== 0) {
														return null;
													}

													// Informasi file
													$filename   = $file['name'];
													$file_tmp   = $file['tmp_name'];
													$file_size  = $file['size'];
													$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

													// 1. Validasi ekstensi
													if (!in_array($file_ext, $allowed_ext)) {
														echo "Jenis file ini tidak diperbolehkan.";
														return null;
													}

													// 2. Batas ukuran maksimal (8MB)
													$max_size = 8 * 1024 * 1024;
													if ($file_size > $max_size) {
														echo "Ukuran file terlalu besar (maksimal 8MB).";
														return null;
													}

													// 3. Validasi sesuai tipenya
													$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
													$is_pdf   = ($file_ext === 'pdf');

													// === Validasi GAMBAR ===
													if ($is_image) {
														$img = @getimagesize($file_tmp);
														if ($img === false) {
															echo "File gambar tidak valid atau rusak.";
															return null;
														}

														// Validasi MIME gambar
														$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
														if (!in_array($img['mime'], $allowed_mime_img)) {
															echo "Tipe gambar tidak valid.";
															return null;
														}
													}

													// === Validasi PDF ===
													if ($is_pdf) {
														$finfo = finfo_open(FILEINFO_MIME_TYPE);
														$mime  = finfo_file($finfo, $file_tmp);
														finfo_close($finfo);

														if ($mime !== 'application/pdf') {
															echo "File PDF palsu atau rusak.";
															return null;
														}

														// Tambahan keamanan: cek signature PDF %PDF-
														$fp = fopen($file_tmp, 'r');
														$header = fread($fp, 5);
														fclose($fp);

														if ($header !== "%PDF-") {
															echo "File PDF tidak valid.";
															return null;
														}
													}

													// 4. Buat nama file baru aman & unik
													$alamatfileapl02 = time() . "_" . md5(uniqid()) . "." . $file_ext;

													// 5. Upload file
													if (!move_uploaded_file($file_tmp, $destination . $alamatfileapl02)) {
														echo "Gagal meng-upload file.";
														return null;
													}

													return $alamatfileapl02;
												}											
												$tgl_dokumen='tgl_dokumen'.$el['id'];
												$POSTtgl_dokumen=addslashes($_POST[$tgl_dokumen]);
												$POSTtahun_dokumen=substr($POSTtgl_dokumen,0,4);
												$id_skemakkni='id_skemakkni'.$el['id'];
												$POSTid_skemakkni=addslashes($_POST[$id_skemakkni]);
												$jenis_portfolio='jenis_portfolio'.$el['id'];
												$POSTjenis_portfolio=addslashes($_POST[$jenis_portfolio]);
												$nama_dokumen='nama_dokumen'.$el['id'];
												$POSTnama_dokumen=addslashes($_POST[$nama_dokumen]);
												$nomor_dokumen='nomor_dokumen'.$el['id'];
												$POSTnomor_dokumen=addslashes($_POST[$nomor_dokumen]);
												$filepost='file'.$el['id'];
												$file = $_FILES[$filepost];
												if(!empty($_GET['idj'])){
													$id_jadwal=addslashes($_GET['idj']);
												}else{
													$id_asesmen=addslashes($_GET['idss']);
													$sqlgetidjadwal="SELECT `id`,`id_jadwal` FROM `asesi_asesmen` WHERE `id`='$id_asesmen'";
													$getidjadwal=$conn->query($sqlgetidjadwal);
													$gidj=$getidjadwal->fetch_assoc();
													$id_jadwal=addslashes($gidj['id_jadwal']);
												}
												// Apabila tidak ada file yang diupload
												if (empty($_FILES[$filepost]['tmp_name']) || !is_uploaded_file($_FILES[$filepost]['tmp_name'])){
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}
												// apabila ada file yang diupload
												}else{
													$alamatfileapl02 = uploadDoc($file);
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_asesmen`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[idss]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$_GET[idss]' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}
												}
												$alamatfile = uploadBukti($file);
												$resultc=$conn->query($querycek);
												$row_cnt = $resultc->num_rows;
												if ($row_cnt>0){
													// satu elemen dalam unit kompetensi
													$prtxnya=$resultc->fetch_assoc();
													$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$el[id]','$sk[id]','$id_jadwal','$alamatfile','$prtxnya[file]')";
													$conn->query($queryapl02dx);
													if(!empty($_GET['idj'])){
														echo "<script>alert('Maaf Data Tersebut Sudah Ada, dan telah disesuaikan dengan data portfolio yang ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]'</script>";
													}else{
														echo "<script>alert('Maaf Data Tersebut Sudah Ada, dan telah disesuaikan dengan data portfolio yang ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]'</script>";
													}
												}else{
													$conn->query($query);
													$conn->query($query2);
													// satu elemen dalam unit kompetensi
													$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$el[id]','$sk[id]','$id_jadwal','$alamatfile','$alamatfileapl02')";
													$conn->query($queryapl02dx);
													
													//header('location:media.php?module=syarat&id=$_GET[id]');
													echo "<div class='alert alert-success alert-dismissible'>
													<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
													<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
													Anda Telah Berhasil Mengunggah Data <b>Portfolio</b></div>";

												}
												// ==========================================simpan kompeten atau belum kompeten=============================
												$id_jawaban='optionsRadios'.$el['id'];
												$POSTid_jawaban=$_POST[$id_jawaban];
												$sqlcekjawabanall="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]'";
												$cekjawabanall=$conn->query($sqlcekjawabanall);
												$jjwall=$cekjawabanall->num_rows;
												if ($jjwall>0){
													if (isset($_POST[$id_jawaban])){
														$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$POSTid_jawaban' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
														$conn->query($sqlinputjawaban);
													}else{
														$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`=NULL WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
														$conn->query($sqlinputjawaban);
													}
												}else{
													if (isset($_POST[$id_jawaban])){
														$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]','$POSTid_jawaban')";
														$conn->query($sqlinputjawaban);
													}else{
														$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]',NULL)";
														$conn->query($sqlinputjawaban);
													}
												}
												
												if(empty($_GET['idj'])){
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk ELEMEN DALAM UNIT KOMPETENSI INI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";
												}else{
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk ELEMEN DALAM UNIT KOMPETENSI INI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]';</script>";
												}

											}
											// akhir semua elemen dalam unit kompetensi 
											//===========================================================================================================
										}
										//upload bukti untuk semua elemen
										if( isset( $_REQUEST[$unggahbuktixall] )){
											$filex='file'.$el['id'];
											$file = $_FILES[$filex];
											// Apabila ada file yang diupload
											if (empty($_FILES[$filex]['tmp_name']) || !is_uploaded_file($_FILES[$filex]['tmp_name'])){
												echo "<script>alert('Anda belum memilih dokumen Bukti Kriteria Unjuk Kerja $el[elemen_kompetensi]'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";	
											}else{
												function uploadDoc($file){
													// Ekstensi yang diperbolehkan
													$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

													// Folder tujuan
													$destination = "../foto_portfolio/";

													if ($file['error'] !== 0) {
														return null;
													}

													// Informasi file
													$filename   = $file['name'];
													$file_tmp   = $file['tmp_name'];
													$file_size  = $file['size'];
													$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

													// 1. Validasi ekstensi
													if (!in_array($file_ext, $allowed_ext)) {
														echo "Jenis file ini tidak diperbolehkan.";
														return null;
													}

													// 2. Batas ukuran maksimal (8MB)
													$max_size = 8 * 1024 * 1024;
													if ($file_size > $max_size) {
														echo "Ukuran file terlalu besar (maksimal 8MB).";
														return null;
													}

													// 3. Validasi sesuai tipenya
													$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
													$is_pdf   = ($file_ext === 'pdf');

													// === Validasi GAMBAR ===
													if ($is_image) {
														$img = @getimagesize($file_tmp);
														if ($img === false) {
															echo "File gambar tidak valid atau rusak.";
															return null;
														}

														// Validasi MIME gambar
														$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
														if (!in_array($img['mime'], $allowed_mime_img)) {
															echo "Tipe gambar tidak valid.";
															return null;
														}
													}

													// === Validasi PDF ===
													if ($is_pdf) {
														$finfo = finfo_open(FILEINFO_MIME_TYPE);
														$mime  = finfo_file($finfo, $file_tmp);
														finfo_close($finfo);

														if ($mime !== 'application/pdf') {
															echo "File PDF palsu atau rusak.";
															return null;
														}

														// Tambahan keamanan: cek signature PDF %PDF-
														$fp = fopen($file_tmp, 'r');
														$header = fread($fp, 5);
														fclose($fp);

														if ($header !== "%PDF-") {
															echo "File PDF tidak valid.";
															return null;
														}
													}

													// 4. Buat nama file baru aman & unik
													$alamatfileapl02 = time() . "_" . md5(uniqid()) . "." . $file_ext;

													// 5. Upload file
													if (!move_uploaded_file($file_tmp, $destination . $alamatfileapl02)) {
														echo "Gagal meng-upload file.";
														return null;
													}

													return $alamatfileapl02;
												}											
												$tgl_dokumen='tgl_dokumen'.$el['id'];
												$POSTtgl_dokumen=addslashes($_POST[$tgl_dokumen]);
												$POSTtahun_dokumen=substr($POSTtgl_dokumen,0,4);
												$id_skemakkni='id_skemakkni'.$el['id'];
												$POSTid_skemakkni=addslashes($_POST[$id_skemakkni]);
												$jenis_portfolio='jenis_portfolio'.$el['id'];
												$POSTjenis_portfolio=addslashes($_POST[$jenis_portfolio]);
												$nama_dokumen='nama_dokumen'.$el['id'];
												$POSTnama_dokumen=addslashes($_POST[$nama_dokumen]);
												$nomor_dokumen='nomor_dokumen'.$el['id'];
												$POSTnomor_dokumen=addslashes($_POST[$nomor_dokumen]);
												$filepost='file'.$el['id'];
												$file = $_FILES[$filepost];
												if(!empty($_GET['idj'])){
													$id_jadwal=addslashes($_GET['idj']);
												}else{
													$id_asesmen=addslashes($_GET['idss']);
													$sqlgetidjadwal="SELECT `id_jadwal` FROM `asesi_asesmen` WHERE `id`='$id_asesmen'";
													$getidjadwal=$conn->query($sqlgetidjadwal);
													$gidj=$getidjadwal->fetch_assoc();
													$id_jadwal=addslashes($gidj['id_jadwal']);
												}
												// Apabila tidak ada file yang diupload
												if (empty($_FILES[$filepost]['tmp_name']) || !is_uploaded_file($_FILES[$filepost]['tmp_name'])){
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}
												// apabila ada file yang diupload
												}else{
													$alamatfileapl02 = uploadDoc($file);
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_asesmen`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[idss]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$_GET[idss]' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}
												}
												$alamatfile = uploadBukti($file);

												$resultc=$conn->query($querycek);
												$row_cnt = $resultc->num_rows;
												if ($row_cnt>0){
													$prtxnya=$resultc->fetch_assoc();
													$sqlgetelemenxx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
													$getelemenxx=$conn->query($sqlgetelemenxx);
													while ($elxx=$getelemenxx->fetch_assoc()){
														$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$elxx[id]','$sk[id]','$_GET[idj]','$alamatfile','$prtxnya[file]')";
														$conn->query($queryapl02dx);
	
													}	
													if(!empty($_GET['idj'])){
														echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]'</script>";
													}else{
														echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]'</script>";
													}
												}else{
													$conn->query($query);
													$conn->query($query2);
													// semua elemen dalam unit kompetensi
													$sqlgetelemenxx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
													$getelemenxx=$conn->query($sqlgetelemenxx);
													while ($elxx=$getelemenxx->fetch_assoc()){
														$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$elxx[id]','$sk[id]','$_GET[idj]','$alamatfile','$alamatfileapl02')";
														$conn->query($queryapl02dx);
														// ==========================================simpan kompeten atau belum kompeten=============================
														$id_jawaban='optionsRadios'.$el['id'];
														$POSTid_jawaban=$_POST[$id_jawaban];
														$sqlcekjawabanall="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]'";
														$cekjawabanall=$conn->query($sqlcekjawabanall);
														$jjwall=$cekjawabanall->num_rows;
														if ($jjwall>0){
															if (isset($_POST[$id_jawaban])){
																$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$POSTid_jawaban' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																$conn->query($sqlinputjawaban);
															}else{
																$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`=NULL WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																$conn->query($sqlinputjawaban);
															}
														}else{
															if (isset($_POST[$id_jawaban])){
																$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]','$POSTid_jawaban')";
																$conn->query($sqlinputjawaban);
															}else{
																$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]',NULL)";
																$conn->query($sqlinputjawaban);
															}
														}
													}

													//header('location:media.php?module=syarat&id=$_GET[id]');
													echo "<div class='alert alert-success alert-dismissible'>
													<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
													<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
													Anda Telah Berhasil Mengunggah Data <b>Portfolio</b></div>";

												}
												if(empty($_GET['idj'])){
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk SEMUA ELEMEN DALAM UNIT KOMPETENSI INI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";
												}else{
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk SEMUA ELEMEN DALAM UNIT KOMPETENSI INI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]';</script>";
												}

											}
											// akhir semua elemen dalam unit kompetensi 
											//===========================================================================================================
										}
										//upload bukti untuk semua elemen dan semua unit
										if( isset( $_REQUEST[$unggahbuktixallunit] )){
											$filex='file'.$el['id'];
											$file = $_FILES[$filex];
											// Apabila ada file yang diupload
											if (empty($_FILES[$filex]['tmp_name']) || !is_uploaded_file($_FILES[$filex]['tmp_name'])){
												echo "<script>alert('Anda belum memilih dokumen Bukti Kriteria Unjuk Kerja $el[elemen_kompetensi]'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";	
											}else{
												function uploadDoc($file){
													// Ekstensi yang diperbolehkan
													$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

													// Folder tujuan
													$destination = "../foto_portfolio/";

													if ($file['error'] !== 0) {
														return null;
													}

													// Informasi file
													$filename   = $file['name'];
													$file_tmp   = $file['tmp_name'];
													$file_size  = $file['size'];
													$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

													// 1. Validasi ekstensi
													if (!in_array($file_ext, $allowed_ext)) {
														echo "Jenis file ini tidak diperbolehkan.";
														return null;
													}

													// 2. Batas ukuran maksimal (8MB)
													$max_size = 8 * 1024 * 1024;
													if ($file_size > $max_size) {
														echo "Ukuran file terlalu besar (maksimal 8MB).";
														return null;
													}

													// 3. Validasi sesuai tipenya
													$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
													$is_pdf   = ($file_ext === 'pdf');

													// === Validasi GAMBAR ===
													if ($is_image) {
														$img = @getimagesize($file_tmp);
														if ($img === false) {
															echo "File gambar tidak valid atau rusak.";
															return null;
														}

														// Validasi MIME gambar
														$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
														if (!in_array($img['mime'], $allowed_mime_img)) {
															echo "Tipe gambar tidak valid.";
															return null;
														}
													}

													// === Validasi PDF ===
													if ($is_pdf) {
														$finfo = finfo_open(FILEINFO_MIME_TYPE);
														$mime  = finfo_file($finfo, $file_tmp);
														finfo_close($finfo);

														if ($mime !== 'application/pdf') {
															echo "File PDF palsu atau rusak.";
															return null;
														}

														// Tambahan keamanan: cek signature PDF %PDF-
														$fp = fopen($file_tmp, 'r');
														$header = fread($fp, 5);
														fclose($fp);

														if ($header !== "%PDF-") {
															echo "File PDF tidak valid.";
															return null;
														}
													}

													// 4. Buat nama file baru aman & unik
													$alamatfileapl02 = time() . "_" . md5(uniqid()) . "." . $file_ext;

													// 5. Upload file
													if (!move_uploaded_file($file_tmp, $destination . $alamatfileapl02)) {
														echo "Gagal meng-upload file.";
														return null;
													}

													return $alamatfileapl02;
												}											
												$tgl_dokumen='tgl_dokumen'.$el['id'];
												$POSTtgl_dokumen=addslashes($_POST[$tgl_dokumen]);
												$POSTtahun_dokumen=substr($POSTtgl_dokumen,0,4);
												$id_skemakkni='id_skemakkni'.$el['id'];
												$POSTid_skemakkni=addslashes($_POST[$id_skemakkni]);
												$jenis_portfolio='jenis_portfolio'.$el['id'];
												$POSTjenis_portfolio=addslashes($_POST[$jenis_portfolio]);
												$nama_dokumen='nama_dokumen'.$el['id'];
												$POSTnama_dokumen=addslashes($_POST[$nama_dokumen]);
												$nomor_dokumen='nomor_dokumen'.$el['id'];
												$POSTnomor_dokumen=addslashes($_POST[$nomor_dokumen]);
												$filepost='file'.$el['id'];
												$file = $_FILES[$filepost];
												if(!empty($_GET['idj'])){
													$id_jadwal=addslashes($_GET['idj']);
												}else{
													$id_asesmen=addslashes($_GET['idss']);
													$sqlgetidjadwal="SELECT `id_jadwal` FROM `asesi_asesmen` WHERE `id`='$id_asesmen'";
													$getidjadwal=$conn->query($sqlgetidjadwal);
													$gidj=$getidjadwal->fetch_assoc();
													$id_jadwal=addslashes($gidj['id_jadwal']);
												}
												// Apabila tidak ada file yang diupload
												if (empty($_FILES[$filepost]['tmp_name']) || !is_uploaded_file($_FILES[$filepost]['tmp_name'])){
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
													}
												// apabila ada file yang diupload
												}else{
													$alamatfileapl02 = uploadDoc($file);
													if(!empty($_GET['idj'])){
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}else{
														$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_asesmen`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$_GET[idss]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfileapl02')";
														$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$_GET[idss]' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
													}
												}
												$alamatfile = uploadBukti($file);
												$resultc=$conn->query($querycek);
												$row_cnt = $resultc->num_rows;
												if ($row_cnt>0){
													$prtxnya=$resultc->fetch_assoc();
													$sqlsemuaunit="SELECT `id` FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
													$semuaunit=$conn->query($sqlsemuaunit);
													while($unsm=$semuaunit->fetch_assoc()){
														$sqlgetelemenxx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unsm[id]' ORDER BY `id` ASC";
														$getelemenxx=$conn->query($sqlgetelemenxx);
														while ($elxx=$getelemenxx->fetch_assoc()){
															$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$elxx[id]','$sk[id]','$_GET[idj]','$alamatfile','$prtxnya[file]')";
															$conn->query($queryapl02dx);
														}
													}	
													if(!empty($_GET['idj'])){
														echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]'</script>";
													}else{
														echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]'</script>";
													}
												}else{
													// semua elemen pada semua unit kompetensi
													$sqlsemuaunit="SELECT `id` FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
													$semuaunit=$conn->query($sqlsemuaunit);
													while($unsm=$semuaunit->fetch_assoc()){
														$sqlgetelemenxx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unsm[id]' ORDER BY `id` ASC";
														$getelemenxx=$conn->query($sqlgetelemenxx);
														while ($elxx=$getelemenxx->fetch_assoc()){
															$queryapl02dx = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`, `file_portfolio`) VALUES ('$_SESSION[namauser]','semua','$elxx[id]','$sk[id]','$_GET[idj]','$alamatfile','$alamatfileapl02')";
															$conn->query($queryapl02dx);
															// ==========================================simpan kompeten atau belum kompeten=============================
															$id_jawaban='optionsRadios'.$el['id'];
															$POSTid_jawaban=$_POST[$id_jawaban];
															$sqlcekjawabanall="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]'";
															$cekjawabanall=$conn->query($sqlcekjawabanall);
															$jjwall=$cekjawabanall->num_rows;
															if ($jjwall>0){
																if (isset($_POST[$id_jawaban])){
																	$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$POSTid_jawaban' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																	$conn->query($sqlinputjawaban);
																}else{
																	$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`=NULL WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$elxx[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																	$conn->query($sqlinputjawaban);
																}
															}else{
																if (isset($_POST[$id_jawaban])){
																	$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]','$POSTid_jawaban')";
																	$conn->query($sqlinputjawaban);
																}else{
																	$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`) VALUES ('$_SESSION[namauser]','$elxx[id]','$sk[id]','$_GET[idj]',NULL)";
																	$conn->query($sqlinputjawaban);
																}
															}
														}	
													}
													$conn->query($query);
													$conn->query($query2);
													//header('location:media.php?module=syarat&id=$_GET[id]');
													echo "<div class='alert alert-success alert-dismissible'>
													<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
													<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
													Anda Telah Berhasil Mengunggah Data <b>Portfolio</b></div>";

												}
												if(empty($_GET['idj'])){
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk SEMUA ELEMEN PADA SEMUA UNIT KOMPETENSI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";
												}else{
													echo "<script>alert('Anda Telah Berhasil Mengunggah Bukti Kriteria Unjuk Kerja untuk SEMUA ELEMEN PADA SEMUA UNIT KOMPETENSI'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]';</script>";
												}

											}
											// akhir semua elemen pada semua unit kompetensi 
										}
										//===========================================================================================================
										//echo "<br><label>Bukti unjuk kerja elemen:</label><br>";
											echo "<div class='apl02-simpel-asesi' style='display:none'>"; // sembunyikan unggah/portfolio, sisakan catatan (UI asesi simpel)
										$getfilebukti="SELECT `id`,`file_portfolio`,`file` FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]'";
										$filebukti=$conn->query($getfilebukti);
										$nodokumen=1;
										while ($fbk=$filebukti->fetch_assoc()){
											$sqlcekgetnama="SELECT `nama_doc` FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `file`='$fbk[file_portfolio]'";
											$cekgetnama=$conn->query($sqlcekgetnama);
											$jmnmpor=$cekgetnama->num_rows;
											echo "<form role='form' method='POST' enctype='multipart/form-data'>";
											if($jmnmpor>0){
												$nmport=$cekgetnama->fetch_assoc();
												echo $nmport['nama_doc'];
											}else{
												echo "Dokumen Elemen $no.$no2.-($nodokumen)";
											}
											echo "&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>
											<input type='hidden' name='iddeldocasesi' value='$fbk[id]'>
											<input type='submit' name='hapusdocasesi' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'></form><br>";
											echo "<script>
												$(function(){
															$(document).on('click','.edit-record',function(e){
																e.preventDefault();
																$('#myModal".$fbk['id']."').modal('show');
															});
													});
											</script>
											<!-- Modal -->
												<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
													<div class='modal-dialog'>
														<div class='modal-content'>
															<div class='modal-header'>
																<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$el['elemen_kompetensi']."</h4>
															</div>";
															if(substr($fbk['file'],0,4)=='foto'){
																echo "<div class='modal-body'><embed src='../$fbk[file]' width='100%' height='500px'/>";
															}else{
																if(!empty($fbk['file_portfolio'])){
																	echo "<div class='modal-body'><embed src='../foto_portfolio/$fbk[file_portfolio]' width='100%' height='500px'/><br/>Nama File : $fbk[file_portfolio]";
																}else{
																	echo "<div class='modal-body'><embed src='../foto_apl02/$fbk[file]' width='100%' height='500px'/><br/>Nama File : $fbk[file]";
																}
															}
															echo "</div>
															<div class='modal-footer'>
																<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
															</div>
														</div>
													</div>
												</div>
											<!-- Modal End -->";
											$nodokumen++;
										}
										echo "<input type='hidden' name='id_asesi$el[id]' value='$_SESSION[namauser]'>
										<input type='hidden' name='id_kriteria$el[id]' value='$el[id]'>
										<input type='hidden' name='id_skemakkni$el[id]' value='$sk[id]'>
										<input type='hidden' name='id_elemenkompetensi$el[id]' value='$el[id]'>";
										if(isset($_GET['idj'])){
											echo "<input type='hidden' name='id_jadwal$el[id]' value='$_GET[idj]'>";
										}else{
											echo "<input type='hidden' name='id_asesmen$el[id]' value='$_GET[idss]'>";
										}
										echo "<div class='col-md-12'>
										<div class='form-group'>
											<label>Jenis Pengalaman/ Portfolio</label>
											<select name='jenis_portfolio$el[id]' class='form-control' id='jenis_portfolio'>
												<option>-- Pilih Jenis Portfolio --</option>";
												$sqlgetjenisport="SELECT * FROM `portfolio_jenis` ORDER BY `jenis_portfolio` ASC";
												$getjenisport=$conn->query($sqlgetjenisport);
												while ($jnpr=$getjenisport->fetch_assoc()){
													echo "<option value='$jnpr[jenis_portfolio]'>$jnpr[deskripsi]</option>";
												}
											echo"</select>";
										echo"</div>
									  </div>
									  <div class='col-md-12'>
										<div class='form-group'>
											<label>Nama Dokumen</label>
											<input type='text' name='nama_dokumen$el[id]' class='form-control' placeholder='Nama Pengalaman'>
										</div>
									  </div>
									  <div class='col-md-6'>
										<div class='form-group'>
											<label>Nomor Dokumen/SK</label>
											<input type='text' name='nomor_dokumen$el[id]' class='form-control' placeholder='Nomor Dokumen'>
										</div>
									  </div>
									  <div class='col-md-6'>
										<div class='form-group'>
											<label>Tanggal Dokumen/SK</label>
											<input type='date' name='tgl_dokumen$el[id]' class='form-control'>
										</div>
									  </div>
										<input type='file' name='file$el[id]' id='file$el[id]' accept='.pdf, image/*' onchange='readURL(this);'>
										<button type='submit' class='btn btn-success btn-xs' name='unggahbukti$el[id]'>Unggah/ Tambah Bukti</button>&nbsp;&nbsp;
										<button type='submit' class='btn btn-success btn-xs' name='unggahbuktiall$el[id]'>Unggah/ Tambah Bukti untuk Semua Elemen</button>&nbsp;&nbsp;
										<button type='submit' class='btn btn-success btn-xs' name='unggahbuktiallunit$el[id]'>Unggah/ Tambah Bukti untuk Semua Unit Kompetensi</button><br>atau<br>
										<a href='#myModalLib".$el['id']."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='".$el['id']."'>Tambahkan dokumen dari <em>Library</em> (pustaka) atau <em>Portfolio</em> Anda</a>";
										// add bukti from library
										$kritvar=$el['id'];
										$addfromlibel="addfromlib".$kritvar;
										if( isset( $_REQUEST[$addfromlibel] )){
											$id_kriteriax="id_elemenkompetensi".$kritvar;
											$id_elemenkompetensix="id_elemenkompetensi".$kritvar;
											$id_skemakknix="id_skemakkni".$kritvar;
											$filex="file".$kritvar;
											if(isset($_GET['idj'])){
												if($_POST[$id_elemenkompetensix]=='semua'){
													$sqlgetelemenx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
													$getelemenx=$conn->query($sqlgetelemenx);
													while ($elx=$getelemenx->fetch_assoc()){
														$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$elx[id]','$_POST[$id_skemakknix]','$_GET[idj]','$_POST[$filex]')";
														$conn->query($query);
														echo "<script>alert('Anda Telah Berhasil Menambahkan Bukti Kriteria Unjuk Kerja untuk semua Elemen dalam Unit Kompetensi dari Library'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]';</script>";
													}
												}else{
													$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$_POST[$id_elemenkompetensix]','$_POST[$id_skemakknix]','$_GET[idj]','$_POST[$filex]')";
													$conn->query($query);
													echo "<script>alert('Anda Telah Berhasil Menambahkan Bukti Kriteria Unjuk Kerja $el[elemen_kompetensi] dari Library'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idj=$_GET[idj]';</script>";
												}
											}else{
												if($_POST[$id_elemenkompetensix]=='semua'){
													$sqlgetelemenx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
													$getelemenx=$conn->query($sqlgetelemenx);
													while ($elx=$getelemenx->fetch_assoc()){
														$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_asesmen`, `file`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$elx[id]','$_POST[$id_skemakknix]','$_GET[idss]','$_POST[$filex]')";
														$conn->query($query);
														echo "<script>alert('Anda Telah Berhasil Menambahkan Bukti Kriteria Unjuk Kerja untuk semua Elemen dalam Unit Kompetensi dari Library'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";
													}
												}else{
													$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_asesmen`, `file`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$_POST[$id_elemenkompetensix]','$_POST[$id_skemakknix]','$_GET[idss]','$_POST[$filex]')";
													$conn->query($query);
													echo "<script>alert('Anda Telah Berhasil Menambahkan Bukti Kriteria Unjuk Kerja $el[elemen_kompetensi] dari Library'); window.location = 'media.php?module=form-apl-02-el&ida=$_SESSION[namauser]&idss=$_GET[idss]';</script>";
												}
											}
										}
										// mengambil dari library bukti unjuk kerja
										echo "<script>
											$(function(){
														$(document).on('click','.edit-record',function(e){
															e.preventDefault();
															$('#myModalLib".$el['id']."').modal('show');
														});
												});
										</script>
										<!-- Modal -->
											<div class='modal fade' id='myModalLib".$el['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLibLabel' aria-hidden='true'>
												<div class='modal-dialog'>
													<div class='modal-content'>
														<div class='modal-header'>
															<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
															<h4 class='modal-title' id='myModalLibLabel'><em>Library</em> (Pustaka) Dokumen ".$rowAgen['no_pendaftaran']." Unit $unk[judul]</h4>
														</div>
														<div class='modal-body'>";
 														  echo "<div style='overflow-x:auto; overflow-y:auto;'>";
															echo "<table id='example3' class='table table-bordered table-striped'>
																<thead><tr><th>Dokumen</th></tr></thead>
																<tbody>";
																	$sqlasesidocx="SELECT DISTINCT `file` FROM `asesi_apl02doc` WHERE `id_asesi`='$rowAgen[no_pendaftaran]'";
																	$asesidocx=$conn->query($sqlasesidocx);
																	while ($pmx0=$asesidocx->fetch_assoc()){
																		$sqlasesidocxy="SELECT `id`,`file`,`file_portfolio`,`waktu` FROM `asesi_apl02doc` WHERE `file`='$pmx0[file]' ORDER BY `id` DESC";
																		$asesidocxy=$conn->query($sqlasesidocxy);
																		$pmx=$asesidocxy->fetch_assoc();
																		echo "<tr>
																			<td>
																				<form role='form' method='POST' enctype='multipart/form-data'>
																				<div class='col-md-4'>
																				Dokumen : <embed src='../foto_portfolio/$pmx[file_portfolio]' width='100%' height='500px'/><br>Tanggal Diunggah: <b>".tgl_indo($pmx['waktu'])."</b>
																				</div>
																				<div class='col-md-8'>
																					<input type='hidden' name='id_asesi$el[id]' value='$_SESSION[namauser]'>
																					<input type='hidden' name='id_skemakkni$el[id]' value='$sk[id]'>";
																					if(isset($_GET['idj'])){
																						echo "<input type='hidden' name='id_jadwal$el[id]' value='$_GET[idj]'>";
																					}else{
																						echo "<input type='hidden' name='id_asesmen$el[id]' value='$_GET[idss]'>";
																					}
																					echo "<input type='hidden' name='file$el[id]' value='$pmx[file]'>
																					<label>Pilih Elemen Kompetensi</label>
																					<div class='input-group input-group-sm'>
																						<select name='id_elemenkompetensi$el[id]' class='form-control'>
																							<option value='semua'>Untuk semua elemen unit kompetensi</option>";
																							$sqlgetelemenx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
																							$getelemenx=$conn->query($sqlgetelemenx);
																							while ($elx=$getelemenx->fetch_assoc()){
																								echo "<option value='$elx[id]'>$elx[elemen_kompetensi]</option>";
																							}
																						echo "</select>
																						<span class='input-group-btn'>
																							<button type='submit' name='addfromlib$el[id]' class='btn btn-primary btn-xs btn-block'>Gunakan</button>
																						</span>
																					</div>
																				</div>
																				</form>
																			</td>
																		</tr>";
																	}
																	$sqlasesidocxp="SELECT `file`,`updated` FROM `asesi_portfolio` WHERE `id_asesi`='$rowAgen[no_pendaftaran]' AND `id_skemakkni`='$sk[id]'";
																	$asesidocxp=$conn->query($sqlasesidocxp);
																	while ($pmx0p=$asesidocxp->fetch_assoc()){
																		echo "<tr>
																			<td>
																				<form role='form' method='POST' enctype='multipart/form-data'>
																				<div class='col-md-4'>
																				Dokumen Portfolio : <embed src='../foto_portfolio/$pmx0p[file]' width='100%' height='500px'/><br>Tanggal Diunggah: <b>".tgl_indo($pmx0p['updated'])."</b>
																				</div>
																				<div class='col-md-8'>
																					<input type='hidden' name='id_asesi$el[id]' value='$_SESSION[namauser]'>
																					<input type='hidden' name='id_skemakkni$el[id]' value='$sk[id]'>";
																					if(isset($_GET['idj'])){
																						echo "<input type='hidden' name='id_jadwal$el[id]' value='$_GET[idj]'>";
																					}else{
																						echo "<input type='hidden' name='id_asesmen$el[id]' value='$_GET[idss]'>";
																					}
																					echo "<input type='hidden' name='file$el[id]' value='foto_portfolio/$pmx0p[file]'>
																					<label>Pilih Elemen Kompetensi</label>
																					<div class='input-group input-group-sm'>
																						<select name='id_elemenkompetensi$el[id]' class='form-control'>
																							<option value='semua'>Untuk semua elemen unit kompetensi</option>";
																							$sqlgetelemenx="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
																							$getelemenx=$conn->query($sqlgetelemenx);
																							while ($elx=$getelemenx->fetch_assoc()){
																								echo "<option value='$elx[id]'>$elx[elemen_kompetensi]</option>";
																							}
																						echo "</select>
																						<span class='input-group-btn'>
																							<button type='submit' name='addfromlib$el[id]' class='btn btn-primary btn-xs btn-block'>Gunakan</button>
																						</span>
																					</div>
																				</div>
																				</form>
																			</td>
																		</tr>";
																	}
																echo "</tbody>
															</table>";
														  echo "</div><!-- End overflow Table -->
														  <font color='red'><b>PERINGATAN :</b><br>Bila Anda menghapus data pada <em>library</em> akan menghapus data portfolio seluruh asesmen anda yang bersangkutan</font>";
														echo "</div>
														<div class='modal-footer'>
															<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
														</div>
													</div>
												</div>
											</div>
										<!-- Modal End -->";
										//echo "</div>";
										//echo "</div>"; // end box bukti unjuk kerja lg-4
										//echo "<div class='col-md-12 col-lg-12'>"; // start box catatan bukti kompetensi lg-4
											echo "</div>"; // tutup wrapper simpel APL02 asesi
										echo "<br/><label>
										Catatan Bukti-bukti Kompetensi :
										</label><br>";
										echo "<textarea name='bukti".$el['id']."' id='bukti".$el['id']."' class='form-control' placeholder='isikan bukti-bukti kompetensi'>$jjw0[keterangan_bukti]</textarea>";
										echo "<button type='button' class='btn btn-success btn-xs pull-left' name='simpandata' onclick='save()'>Simpan</button>";
										//echo "</div>"; // end box catatan bukti kompetrensi lg-4
										echo "</td>
									</tr>";
									$no2++;
								}
								//echo "</div>"; // end box elemen md-12
								//echo "</td>";
							//echo "<div><!-- /.end box-body unit kompetensi-->";
						$no++;
						//echo "</tr>";
						echo "</table>";
					}else{
						echo "<div class='box-body'><font color='red'>Maaf Anda belum memilih Unit Kompetensi saat mendaftar ke Skema</font></div>";
					}
				}
				echo "</div>"; // div x-auto scroll kanan kiri
				echo "<div class='box-footer'>";
				// cek tandatangan digital
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
				echo "<div class='col-md-12'>
					<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
					<br/><img src='$spesimenttdx[file]' width='400px'/>
					<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
					<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
				</div>";
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script>";
              echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>";
			  			if(isset($_GET['idj'])){
							echo "<a class='btn btn-default' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>";
						}else{
							echo "<a class='btn btn-default' id=reset-validate-form href='?module=jadwal'>Kembali</a>";
						}
					echo "</div>
					<div align='right' class='col-md-6 col-sm-6 col-xs-6'>";
						if(isset($_GET['idj'])){
							echo "<a href='../asesor/form-apl-02-el.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary'>Unduh Formulir</a>";
						}else{
							echo "<a href='../asesor/form-apl-02-el.php?ida=$_SESSION[namauser]&idss=$_GET[idss]' class='btn btn-primary'>Unduh Formulir</a>";
						}
						echo "<button type='submit' class='btn btn-success' name='simpandata'>Simpan Jawaban</button>
					</div>
				</div><!-- /.box-footer --></form>			
            </div>
            <!-- /.end box-body main-->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Asesmen Mandiri FORM-APL-02
elseif ($_GET['module']=='form-apl-02'){
$sqllogin="SELECT `id`,`nama`,`no_pendaftaran` FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT `id`,`id_skemakkni` FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
	if( isset( $_REQUEST['simpandata'] ))
	{				
		$sqlgetunitkompetensi2="SELECT `id` FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
		$getunitkompetensi2=$conn->query($sqlgetunitkompetensi2);
		while ($unk2=$getunitkompetensi2->fetch_assoc()){
		$sqlcekukom="SELECT `id` FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk2[id]'";
		$cekukom=$conn->query($sqlcekukom);
		$ukom=$cekukom->num_rows;
		  if ($ukom>0){
			$sqlgetelemen2="SELECT `id` FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk2[id]' ORDER BY `id` ASC";
			$getelemen2=$conn->query($sqlgetelemen2);
			while ($el2=$getelemen2->fetch_assoc()){
				$sqlgetkriteria2="SELECT `id` FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el2[id]' ORDER BY `id` ASC";
				$getkriteria2=$conn->query($sqlgetkriteria2);
				while($kr2=$getkriteria2->fetch_assoc()){
					$id_jawaban='optionsRadios'.$kr2['id'];
					$keterangan_bukti='bukti'.$kr2['id'];
					$sqlcekjawaban="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_kriteria`='$kr2[id]' AND `id_skemakkni`='$sk[id]'";
					$cekjawaban=$conn->query($sqlcekjawaban);
					$jjw=$cekjawaban->num_rows;
					$postjawaban=$_POST[$id_jawaban];
					$postketeranganbukti=addslashes($_POST[$keterangan_bukti]);
					if ($jjw===0){
						$sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_kriteria`, `id_elemen`, `id_skemakkni`, `id_jadwal`, `jawaban`, `keterangan_bukti`) VALUES ('$_SESSION[namauser]','$kr2[id]','$el2[id]','$sk[id]','$_GET[idj]','$postjawaban','$postketeranganbukti')";
						$conn->query($sqlinputjawaban);
					}else{
						$sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$postjawaban', `keterangan_bukti`='$postketeranganbukti' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_kriteria`='$kr2[id]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
						$conn->query($sqlinputjawaban);
					}
				}
			}
		  }
		}
    	function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
    	$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
			Terimakasih, Anda telah melakukan <b>Asesmen Mandiri untuk Skema $sk[judul].</b></div>";
    	}else{
			$image_parts = explode(";base64,", $_POST['signed']); 
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
			$file = $image_base64['path'] . $image_base64['filename'];
			file_put_contents($file, $image_base64);
			$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$iddokumen=md5($url);
			$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
			$alamatip=$_SERVER['REMOTE_ADDR'];
			$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.APL.02. ASESMEN MANDIRI','$rowAgen[nama]','$image_base64[path]','$alamatip')";
    			$conn->query($sqlinputdigisign);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
			Terimakasih, Anda telah melakukan <b>Asesmen Mandiri untuk Skema $sk[judul].</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
		}
	}
if( isset( $_REQUEST['hapusdocasesi'] )){
	$cekdu="SELECT `id`,`file` FROM `asesi_apl02doc` WHERE `id`='$_POST[iddeldocasesi]'";
	$result = $conn->query($cekdu);
	$getr=$result->fetch_assoc();
	if ($result->num_rows != 0){
		$conn->query("DELETE FROM `asesi_apl02doc` WHERE `id`='$_POST[iddeldocasesi]'");
		unlink("../foto_apl02/".$getr['file']);
        echo "<div class='alert alert-danger alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
			Anda Telah Berhasil Menghapus Data <b>Bukti Kompetensi</b></div>";
	}else{
		echo "<script>alert('Maaf Dokumen Bukti tersebut Tidak Ditemukan');</script>";
	}
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Asesmen Mandiri (FORM-APL-02)
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Asesmen Mandiri</li>
      </ol>
    </section>";
	function uploadBukti($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_apl02/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            	<div class='box-body'>
		<h2>Formulir Asesmen Mandiri</h2>
            <form role='form' method='POST' enctype='multipart/form-data'>
		<p>Pada bagian ini, anda diminta untuk menilai diri sendiri terhadap unit (unit-unit) kompetensi yang akan di-ases.</p>
		<p>
			<ol>
				<li>Pelajari seluruh standar <b>Kriteria Unjuk Kerja  (KUK)</b>, batasan variabel, panduan penilaian dan aspek kritis serta yakinkan bahwa anda sudah benar-benar memahami seluruh isinya.</li>
				<li>Laksanakan penilaian mandiri dengan mempelajari dan menilai kemampuan yang anda miliki secara obyektif terhadap seluruh daftar pertanyaan yang ada, serta tentukan apakah sudah <b>kompeten (K)</b> atau <b>belum kompeten (BK)</b>.</li>
				<li>Siapkan bukti-bukti yang anda anggap relevan terhadap unit kompetensi, serta &quot;<em>matching</em>&quot;-kan setiap bukti yang ada terhadap setiap elemen/KUK, konteks variable, pengetahuan dan keterampilan yang dipersyaratkan serta aspek kritis</li>
				<li>Asesor dan asesi menandatangani form Asesmen Mandiri</li>
			</ol>
		</p>";
		$sqlgetunitkompetensi="SELECT `id`,`judul` FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
		$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
		$no=1;
		while ($unk=$getunitkompetensi->fetch_assoc()){
			$sqlcekukom="SELECT `id` FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk[id]'";
			$cekukom=$conn->query($sqlcekukom);
			$ukom=$cekukom->num_rows;
			if ($ukom>0){
			echo"<div class='box box-solid'>";	  
				echo "<div class='box-header with-border'>
					<h3 class='box-title text-green'><b>Unit Kompetensi : $no. $unk[judul]</b></h3>
				</div>
				<div class='box-body'>";
						$no2=1;
						$sqlgetelemen="SELECT `id`,`elemen_kompetensi` FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
						$getelemen=$conn->query($sqlgetelemen);
						while ($el=$getelemen->fetch_assoc()){
							$no3=1;
							echo "<label>Elemen Kompetensi : $no.$no2. $el[elemen_kompetensi]</label>";
							echo "<div class='form-group'>
								<label>Kriteria Unjuk Kerja :</label>";
								$sqlgetkriteria="SELECT `id`,`kriteria` FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
								$getkriteria=$conn->query($sqlgetkriteria);
								while($kr=$getkriteria->fetch_assoc()){
									$sqlcekjawaban0="SELECT `id`,`jawaban`,`keterangan_bukti` FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_kriteria`='$kr[id]' AND `id_skemakkni`='$sk[id]'";
									$cekjawaban0=$conn->query($sqlcekjawaban0);
									$jjw0=$cekjawaban0->fetch_assoc();
									$numjjw0=$cekjawaban0->num_rows;
									if ($numjjw0===0){
										echo "<p>$no.$no2.$no3. $kr[kriteria]</p>";
										echo "<label>
											<input type='radio' name='optionsRadios$kr[id]' id='options1$kr[id]' value='1'>
											 Kompeten &nbsp;&nbsp;&nbsp;
										</label>
										<label>
											<input type='radio' name='optionsRadios$kr[id]' id='options2$kr[id]' value='0'>
											 Belum Kompeten
										</label>";
									}else{
										echo "<p>$no.$no2.$no3. $kr[kriteria]</p>";
										if ($jjw0['jawaban']==='1'){
											echo "<label>
												<input type='radio' name='optionsRadios$kr[id]' id='options1$kr[id]' value='1' checked>
												 Kompeten &nbsp;&nbsp;&nbsp;
											</label>";
										}else{
											echo "<label>
												<input type='radio' name='optionsRadios$kr[id]' id='options1$kr[id]' value='1'>
												 Kompeten &nbsp;&nbsp;&nbsp;
											</label>";
										}
										if ($jjw0['jawaban']===0){
											echo "<label>
												<input type='radio' name='optionsRadios$kr[id]' id='options2$kr[id]' value='0' checked>
												 Belum Kompeten
											</label>";
										}else{
											echo "<label>
												<input type='radio' name='optionsRadios$kr[id]' id='options2$kr[id]' value='0'>
												 Belum Kompeten
											</label>";
										}
									}
									//upload bukti
									$kritvar=$kr['id'];
									$id_kriteriax="id_kriteria".$kritvar;
									$id_elemenkompetensix="id_elemenkompetensi".$kritvar;
									$id_skemakknix="id_skemakkni".$kritvar;
									$unggahbuktix="unggahbukti".$kritvar;
									$filex="file".$kritvar;
									if( isset( $_REQUEST[$unggahbuktix] )){
										$file = $_FILES[$filex];
										// Apabila ada file yang diupload
										if (empty($_FILES[$filex]['tmp_name']) || !is_uploaded_file($_FILES[$filex]['tmp_name'])){
											$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$_POST[$id_elemenkompetensix]','$_POST[$id_skemakknix]','$_GET[idj]')";
										}else{
											$alamatfile = uploadBukti($file);
											$query = "INSERT INTO `asesi_apl02doc`(`id_asesi`, `id_kriteria`, `id_elemenkompetensi`, `id_skemakkni`, `id_jadwal`, `file`) VALUES ('$_SESSION[namauser]','$_POST[$id_kriteriax]','$_POST[$id_elemenkompetensix]','$_POST[$id_skemakknix]','$_GET[idj]','$alamatfile')";
										}
										$conn->query($query);
										echo "<div class='alert alert-success alert-dismissible'>
										<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
										<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
										Anda Telah Berhasil Mengunggah Bukti <b>Kriteria Unjuk Kerja $kr[kriteria]</b></div>";
									}
									echo "<br><label>Bukti unjuk kerja:</label><br>";
									$getfilebukti="SELECT `id`,`file` FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_kriteria`='$kr[id]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
									$filebukti=$conn->query($getfilebukti);
												$nodokumen=1;
												while ($fbk=$filebukti->fetch_assoc()){
													//$fbk[file];
													echo "<form role='form' method='POST' enctype='multipart/form-data'>Dokumen $no.$no2.$no3.$nodokumen&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>
													<input type='hidden' name='iddeldocasesi' value='$fbk[id]'>
													<input type='submit' name='hapusdocasesi' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'></form><br>";
													echo "<script>
														$(function(){
																	$(document).on('click','.edit-record',function(e){
																		e.preventDefault();
																		$('#myModal".$fbk['id']."').modal('show');
																	});
															});
													</script>
													<!-- Modal -->
														<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
															<div class='modal-dialog'>
																<div class='modal-content'>
																	<div class='modal-header'>
																		<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																		<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$kr['kriteria']."</h4>
																	</div>
																	<div class='modal-body'><embed src='../foto_apl02/$fbk[file]' width='100%' height='500px'/>
																	</div>
																	<div class='modal-footer'>
																		<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																	</div>
																</div>
															</div>
														</div>
													<!-- Modal End -->";
													$nodokumen++;
												}
													echo "<input type='hidden' name='id_asesi$kr[id]' value='$_SESSION[namauser]'>
													<input type='hidden' name='id_kriteria$kr[id]' value='$kr[id]'>
													<input type='hidden' name='id_skemakkni$kr[id]' value='$sk[id]'>
													<input type='hidden' name='id_elemenkompetensi$kr[id]' value='$el[id]'>
													<input type='hidden' name='id_jadwal$kr[id]' value='$_GET[idj]'>
													<input type='file' name='file$kr[id]' id='file$kr[id]' accept='.pdf, image/*' onchange='readURL(this);'>
													<button type='submit' class='btn btn-success btn-xs' name='unggahbukti$kr[id]'>Unggah/ Tambah Bukti</button><a href='#myModalLib".$rowAgen['no_pendaftaran']."' class='btn btn-primary' data-toggle='modal' data-id='".$rowAgen['id']."'>Tambahkan dokumen dari <em>Library</em> (pustaka anda)</a>";
												// mengambil dari library bukti unjuk kerja
												echo "<script>
													$(function(){
																$(document).on('click','.edit-record',function(e){
																	e.preventDefault();
																	$('#myModalLib".$rowAgen['no_pendaftaran']."').modal('show');
																});
														});
												</script>
												<!-- Modal -->
													<div class='modal fade' id='myModalLib".$rowAgen['no_pendaftaran']."' tabindex='-1' role='dialog' aria-labelledby='myModalLibLabel' aria-hidden='true'>
														<div class='modal-dialog'>
															<div class='modal-content'>
																<div style='overflow-y:auto;'>
																<div class='modal-header'>
																	<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																	<h4 class='modal-title' id='myModalLibLabel'><em>Library</em> (Pustaka) Dokumen ".$rowAgen['no_pendaftaran']."</h4>
																</div>
																<div class='modal-body'>
																	<div style='overflow-x:auto; overflow-y:auto;'>
																	<table id='example1' class='table table-bordered table-striped'>
																		<thead><tr><th>Dokumen</th><th>Aksi</th></tr></thead>
																		<tbody>";
																			$sqlasesidocx="SELECT DISTINCT `file` FROM `asesi_apl02doc` WHERE `id_asesi`='$rowAgen[no_pendaftaran]'";
																			$asesidocx=$conn->query($sqlasesidocx);
																			while ($pmx0=$asesidocx->fetch_assoc()){
																				$sqlasesidocxy="SELECT * FROM `asesi_apl02doc` WHERE `file`='$pmx0[file]' ORDER BY `id` DESC";
																				$asesidocxy=$conn->query($sqlasesidocxy);
																				$pmx=$asesidocxy->fetch_assoc();
																				echo "<tr><td width='50%'>Nama Dokumen : $pmx[nama_doc]<br>Nomor Dokumen : <b><a href='#myModalM".$pmx['id']."' data-toggle='modal' data-id='".$pmx['id']."'>$pmx[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmx['tgl_doc'])."</b></td>
																				<td width='50%'>
																				<form role='form' method='POST' enctype='multipart/form-data'>
																					<input type='hidden' name='id_asesi$kr[id]' value='$_SESSION[namauser]'>
																					<input type='hidden' name='id_kriteria$kr[id]' value='$kr[id]'>
																					<input type='hidden' name='id_skemakkni$kr[id]' value='$sk[id]'>
																					<input type='hidden' name='id_elemenkompetensi$kr[id]' value='$el[id]'>
																					<input type='hidden' name='id_jadwal$kr[id]' value='$_GET[idj]'>
																					<input type='hidden' name='file_lib' value='$pmx[file]'>
																				<div class='col-md-6'>
																					<button type='submit' name='addfromlib' class='btn btn-primary btn-xs btn-block'>Gunakan</button></div>
																				</form>
																				<div class='col-md-6'><form role='form' method='POST' enctype='multipart/form-data'>
																				<input type='hidden' name='iddellibasesi' value='$pmx[id]'>
																				<input type='hidden' name='file_del' value='$pmx[file]'>
																				<input type='submit' name='hapuslibasesi' class='btn btn-danger btn-xs btn-block' onclick='return confirmation()' title='Hapus' value='Hapus'></form></div></td></tr>";
																				echo "<script>
																					$(function(){
																								$(document).on('click','.edit-record',function(e){
																									e.preventDefault();
																									$('#myModalM".$pmx['id']."').modal('show');
																								});
																						});
																				</script>
																				<!-- ModalM -->
																					<div class='modal fade' id='myModalM".$pmx['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalMLabel' aria-hidden='true'>
																						<div class='modal-dialog'>
																							<div style='overflow-y:auto;'>
																							<div class='modal-content'>
																								<div class='modal-header'>
																									<h4 class='modal-title' id='myModalMLabel'>Library Dokumen Porfolio ".$pmx['nama_doc']."</h4>
																								</div>
																								<div class='modal-body'><embed src='../foto_apl02/$pmx[file]' width='100%' height='500px'/>
																								</div>
																								<div class='modal-footer'>
																									<em><font color='red'>klik di area gelap untuk menutup</font></em>
																								</div>
																							</div>
																							</div>
																						   </div><!-- End Overflow-->
																					</div>
																				<!-- ModalM End-->";
																			}
																		echo "</tbody>
																	</table>
																	</div>
																	<font color='red'><b>PERINGATAN :</b><br>Bila Anda menghapus data pada <em>library</em> akan menghapus data portfolio seluruh asesmen anda yang bersangkutan</font>
																</div>
																<div class='modal-footer'>
																	<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																</div>
															   </div><!-- End Overflow-->
															</div>
															</div>
													</div>
												<!-- Modal End -->";
									$no3++;
									echo "<br/><label>
									Catatan Bukti-bukti Kompetensi :
									</label><br>";
									echo "<textarea name='bukti$kr[id]' id='bukti$kr[id]' class='form-control' placeholder='isikan bukti-bukti kompetensi'>$jjw0[keterangan_bukti]</textarea>";
								}
							echo "</div>";
							$no2++;
						}
						echo "<button type='submit' class='btn btn-success pull-right' name='simpandata'>Simpan</button>";
				echo "<div><!-- /.box-body-->
			</div></div><!-- /.box box-solid-->";
			$no++;
			}
		}
              echo "</div>
	      <div class='box-footer'>";
				// cek tandatangan digital
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `id_dokumen`='$iddokumen'";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script>";
              	echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>";
			  		if(isset($_GET['idj'])){
						echo "<a class='btn btn-default' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>";
					}else{
						echo "<a class='btn btn-default' id=reset-validate-form href='?module=jadwal'>Kembali</a>";
					}
				echo "</div>
				<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
						<!--<a href='admin/form-apl-02.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary'>Unduh Form Jawaban</a>-->
						<button type='submit' class='btn btn-success' name='simpandata'>Simpan Jawaban</button>
				</div>
              </div>
            </form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Portfolio ==========================================================================================================
elseif ($_GET['module']=='portfolio'){
	$id_jadwal=addslashes($_GET['idj']);
	$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' ORDER BY `id` DESC LIMIT 1";
	$getasesmen=$conn->query($sqlgetasesmen);
	$idasm=$getasesmen->fetch_assoc();
	$id_skemanya=$idasm['id_skemakkni'];
	$id_asesmen=$idasm['id'];
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$getasesi=$conn->query($sqlasesi);
	$as=$getasesi->fetch_assoc();
	$max_upload = (int)(ini_get('upload_max_filesize'));
	$max_post = (int)(ini_get('post_max_size'));
	$memory_limit = (int)(ini_get('memory_limit'));
	$upload_mb = min($max_upload, $max_post, $memory_limit);
	function uploadDoc($file){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_portfolio/";

		if ($file['error'] !== 0) {
			return null;
		}

		// Informasi file
		$filename   = $file['name'];
		$file_tmp   = $file['tmp_name'];
		$file_size  = $file['size'];
		$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		// 1. Validasi ekstensi
		if (!in_array($file_ext, $allowed_ext)) {
			echo "Jenis file ini tidak diperbolehkan.";
			return null;
		}

		// 2. Batas ukuran maksimal (8MB)
		$max_size = 8 * 1024 * 1024;
		if ($file_size > $max_size) {
			echo "Ukuran file terlalu besar (maksimal 8MB).";
			return null;
		}

		// 3. Validasi sesuai tipenya
		$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
		$is_pdf   = ($file_ext === 'pdf');

		// === Validasi GAMBAR ===
		if ($is_image) {
			$img = @getimagesize($file_tmp);
			if ($img === false) {
				echo "File gambar tidak valid atau rusak.";
				return null;
			}

			// Validasi MIME gambar
			$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
			if (!in_array($img['mime'], $allowed_mime_img)) {
				echo "Tipe gambar tidak valid.";
				return null;
			}
		}

		// === Validasi PDF ===
		if ($is_pdf) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mime  = finfo_file($finfo, $file_tmp);
			finfo_close($finfo);

			if ($mime !== 'application/pdf') {
				echo "File PDF palsu atau rusak.";
				return null;
			}

			// Tambahan keamanan: cek signature PDF %PDF-
			$fp = fopen($file_tmp, 'r');
			$header = fread($fp, 5);
			fclose($fp);

			if ($header !== "%PDF-") {
				echo "File PDF tidak valid.";
				return null;
			}
		}

		// 4. Buat nama file baru aman & unik
		$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $alamatfile;
	}
	if( isset( $_REQUEST['tambahdocasesi'] )){
		$POSTtgl_dokumen=addslashes($_POST['tgl_dokumen']);
		$POSTtahun_dokumen=substr($POSTtgl_dokumen,0,4);
		$POSTid_skemakkni=addslashes($_POST['id_skemakkni']);
		$POSTjenis_portfolio=addslashes($_POST['jenis_portfolio']);
		$POSTnomor_dokumen=addslashes($_POST['nomor_dokumen']);
		$POSTnama_dokumen=addslashes($_POST['nama_dokumen']);
		$file = $_FILES['file'];
		// Apabila ada file yang diupload
		if (empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])){
			if(!empty($_GET['idj'])){
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
			}else{
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen')";
			}
		}else{
			$alamatfile = uploadDoc($file);
			if(!empty($_GET['idj'])){
				if($idasm['balai']=='Y'){
					$POSTnama_proyek=addslashes($_POST['nama_proyek']);
					$POSTlokasi_proyek=addslashes($_POST['lokasi_proyek']);
					$POSTtanggal_awal=addslashes($_POST['tanggal_awal']);
					$POSTtanggal_akhir=addslashes($_POST['tanggal_akhir']);
					$POSTjabatan=addslashes($_POST['jabatan']);
					$POSTnilai_proyek=addslashes($_POST['nilai_proyek']);
					$POSTpemberi_kerja=addslashes($_POST['pemberi_kerja']);
					$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `nama_proyek`, `lokasi_proyek`, `tanggal_awal`, `tanggal_akhir`, `jabatan`, `nilai_proyek`, `jenis_pengalaman`, `pemberi_kerja`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$POSTnama_proyek', '$POSTlokasi_proyek', '$POSTtanggal_awal', '$POSTtanggal_akhir', '$POSTjabatan', '$POSTnilai_proyek', '$POSTjenis_portfolio', '$POSTpemberi_kerja','$alamatfile')";
				}else{
					$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
					$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
					$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
				}
			}else{
				if($idasm['balai']=='Y'){
					$POSTnama_proyek=addslashes($_POST['nama_proyek']);
					$POSTlokasi_proyek=addslashes($_POST['lokasi_proyek']);
					$POSTtanggal_awal=addslashes($_POST['tanggal_awal']);
					$POSTtanggal_akhir=addslashes($_POST['tanggal_akhir']);
					$POSTjabatan=addslashes($_POST['jabatan']);
					$POSTnilai_proyek=addslashes($_POST['nilai_proyek']);
					$POSTpemberi_kerja=addslashes($_POST['pemberi_kerja']);
					$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, , `nama_proyek`, `lokasi_proyek`, `tanggal_awal`, `tanggal_akhir`, `jabatan`, `nilai_proyek`, `jenis_pengalaman`, `pemberi_kerja`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$POSTnama_proyek', '$POSTlokasi_proyek', '$POSTtanggal_awal', '$POSTtanggal_akhir', '$POSTjabatan', '$POSTnilai_proyek', '$POSTjenis_portfolio', '$POSTpemberi_kerja','$alamatfile')";
				}else{
					$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
					$query2 = "INSERT INTO `asesi_portfoliolib`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
					$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_asesmen`='$id_asesmen' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
				}
			}
		}
		$resultc=$conn->query($querycek);
		$row_cnt = $resultc->num_rows;
		if ($row_cnt>0){
			echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=portfolio&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
		}else{
			$conn->query($query);
			$conn->query($query2);
			//header('location:media.php?module=syarat&id=$_GET[id]');
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Data <b>Portfolio</b></div>";
		}
	}
	if( isset( $_REQUEST['addfromlib'] )){
		$POSTtgl_dokumen=addslashes($_POST['tgl_dokumen']);
		$POSTtahun_dokumen=substr($POSTtgl_dokumen,0,4);
		$POSTid_skemakkni=addslashes($_POST['id_skemakkni']);
		$POSTjenis_portfolio=addslashes($_POST['jenis_portfolio']);
		$POSTnomor_dokumen=addslashes($_POST['nomor_dokumen']);
		$POSTnama_dokumen=addslashes($_POST['nama_dokumen']);
		$alamatfile = $_POST['file_lib'];
		if(!empty($_GET['idj'])){
			if($idasm['balai']=='Y'){
				$POSTnama_proyek=addslashes($_POST['nama_proyek']);
				$POSTlokasi_proyek=addslashes($_POST['lokasi_proyek']);
				$POSTtanggal_awal=addslashes($_POST['tanggal_awal']);
				$POSTtanggal_akhir=addslashes($_POST['tanggal_akhir']);
				$POSTjabatan=addslashes($_POST['jabatan']);
				$POSTnilai_proyek=addslashes($_POST['nilai_proyek']);
				$POSTpemberi_kerja=addslashes($_POST['pemberi_kerja']);
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `nama_proyek`, `lokasi_proyek`, `tanggal_awal`, `tanggal_akhir`, `jabatan`, `nilai_proyek`, `jenis_pengalaman`, `pemberi_kerja`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$POSTnama_proyek', '$POSTlokasi_proyek', '$POSTtanggal_awal', '$POSTtanggal_akhir', '$POSTjabatan', '$POSTnilai_proyek', '$POSTjenis_portfolio', '$POSTpemberi_kerja','$alamatfile')";

			}else{
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_jadwal`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$id_jadwal','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
			}
		}else{
			if($idasm['balai']=='Y'){
				$POSTnama_proyek=addslashes($_POST['nama_proyek']);
				$POSTlokasi_proyek=addslashes($_POST['lokasi_proyek']);
				$POSTtanggal_awal=addslashes($_POST['tanggal_awal']);
				$POSTtanggal_akhir=addslashes($_POST['tanggal_akhir']);
				$POSTjabatan=addslashes($_POST['jabatan']);
				$POSTnilai_proyek=addslashes($_POST['nilai_proyek']);
				$POSTpemberi_kerja=addslashes($_POST['pemberi_kerja']);
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, , `nama_proyek`, `lokasi_proyek`, `tanggal_awal`, `tanggal_akhir`, `jabatan`, `nilai_proyek`, `jenis_pengalaman`, `pemberi_kerja`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$POSTnama_proyek', '$POSTlokasi_proyek', '$POSTtanggal_awal', '$POSTtanggal_akhir', '$POSTjabatan', '$POSTnilai_proyek', '$POSTjenis_portfolio', '$POSTpemberi_kerja','$alamatfile')";
			}else{
				$query = "INSERT INTO `asesi_portfolio`(`id_asesi`, `id_skemakkni`, `jenis_portfolio`, `nama_doc`, `tahun_doc`, `nomor_doc`, `tgl_doc`, `file`) VALUES ('$_SESSION[namauser]','$POSTid_skemakkni','$POSTjenis_portfolio','$POSTnama_dokumen','$POSTtahun_dokumen','$POSTnomor_dokumen','$POSTtgl_dokumen','$alamatfile')";
			}
		}
		$querycek = "SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_skemakkni`='$POSTid_skemakkni' AND `nama_doc`='$POSTnama_dokumen' AND `tahun_doc`='$POSTtahun_dokumen' AND `nomor_doc`='$POSTnomor_dokumen' AND `tgl_doc`='$POSTtgl_dokumen'";
		$resultc=$conn->query($querycek);
		$row_cnt = $resultc->num_rows;
		//if ($row_cnt===0){
			$conn->query($query);
			//header('location:media.php?module=syarat&id=$_GET[id]');
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Tambah Data Sukses</h4>
			Anda Telah Berhasil Mengunggah Data <b>Persyaratan Sertifikasi</b></div>";
		//}else{
		//	echo "<script>alert('Maaf Data Tersebut Sudah Ada'); window.location = 'media.php?module=portfolio&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
		//}
	}
	if( isset( $_REQUEST['hapusdocasesi'] )){
		$cekdu="SELECT * FROM `asesi_portfolio` WHERE `id`='$_POST[iddeldocasesi]'";
		$result = $conn->query($cekdu);
		$getr=$result->fetch_assoc();
		if ($result->num_rows != 0){
			$conn->query("DELETE FROM `asesi_portfolio` WHERE `id`='$_POST[iddeldocasesi]'");
			unlink("../foto_portfolio/".$getr['file']);
			echo "<div class='alert alert-danger alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
				Anda Telah Berhasil Menghapus Data <b>Portfolio</b></div>";
		}else{
			echo "<script>alert('Maaf Dokumen Portfolio tersebut Tidak Ditemukan');</script>";
		}
	}
	if( isset( $_REQUEST['hapuslibasesi'] )){
		$cekdu="SELECT * FROM `asesi_portfoliolib` WHERE `id`='$_POST[iddellibasesi]' OR `file`='$_POST[file_del]'";
		$result = $conn->query($cekdu);
		$getr=$result->fetch_assoc();
		if ($result->num_rows != 0){
			$conn->query("DELETE FROM `asesi_portfoliolib` WHERE `id`='$_POST[iddellibasesi]' OR `file`='$_POST[file_del]'");
			$conn->query("DELETE FROM `asesi_portfolio` WHERE `id`='$_POST[iddellibasesi]' OR `file`='$_POST[file_del]'");
			unlink("../foto_portfolio/".$getr['file']);
			echo "<div class='alert alert-danger alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Hapus Data Sukses</h4>
				Anda Telah Berhasil Menghapus Data <b>Portfolio</b></div>";
		}else{
			echo "<script>alert('Maaf Persyaratan Skema dengan tersebut Tidak Ditemukan');</script>";
		}
	}
	if(!empty($_GET['idj'])){
		$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
		$getjadwal=$conn->query($sqlgetjadwal);
		$jdw=$getjadwal->fetch_assoc();
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jdw[id_skemakkni]'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
	}else{
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemanya'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
	}
	echo "
    <!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
        Persyaratan Portfolio Uji Kompetensi
        <small>Input Data</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li><a href='media.php?module=jadwal'><i class='fa fa fa-calendar'></i> Jadwal Asesmen</a></li>
        <li class='active'>Data Persyaratan Portfolio</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box-group' id='accordion'>
	<!-- we are adding the .panel class so bootstrap.js collapse plugin detects it -->
	<div class='panel box box-success'>
	  <div class='box-header with-border'>
		<h4 class='box-title'>
		  <a data-toggle='collapse' data-parent='#accordion' href='#collapseZero'>
			Dokumen Portfolio Uji Kompetensi Skema $gs[judul]
		  </a>
		</h4>
	  </div>
	  <div id='collapseThree' class='panel-collapse collapse in'>
		<div class='box-body'>";
			echo"<p>Untuk mengikuti uji kompetensi pada skema ini, silahkan lengkapi persyaratan dan dokumen portfolio berikut:</p>";
			echo "<h3>Input Portfolio Persyaratan Uji Kompetensi</h3>
				<span>Masukkan data pengalaman/portfolio Anda, beserta informasi yang dibutuhkan, kemudian klik <b><a class='btn btn-primary btn-xs'>Tambahkan</a></b></span> 
			<form role='form' method='POST' enctype='multipart/form-data'>
			<input type='hidden' name='id_skemakkni' value='$gs[id]'>
			<div class='row'>
				<div class='box-body'>
				  <div class='col-md-12'>
					<div class='form-group'>
						<label>Jenis Pengalaman/ Portfolio</label>
						<select name='jenis_portfolio' class='form-control' id='jenis_portfolio'>
							<option>-- Pilih Jenis Portfolio --</option>";
							if($idasm['balai']=='Y'){
								echo "<option value='Riwayat Pekerjaan'>Riwayat Pekerjaan</option>";
							}else{
								$sqlgetjenisport="SELECT * FROM `portfolio_jenis` ORDER BY `jenis_portfolio` ASC";
								$getjenisport=$conn->query($sqlgetjenisport);
								while ($jnpr=$getjenisport->fetch_assoc()){
									echo "<option value='$jnpr[jenis_portfolio]'>$jnpr[deskripsi]</option>";
								}
							}
						echo"</select>";
					echo"</div>
				  </div>
				  <div class='col-md-12'>
					<div class='form-group'>
						<label>Nama Dokumen</label>
						<input type='text' name='nama_dokumen' class='form-control' placeholder='Nama Pengalaman' required>
					</div>
				  </div>
				  <div class='col-md-3'>
					<div class='form-group'>
						<label>Nomor Dokumen/SK</label>
						<input type='text' name='nomor_dokumen' class='form-control' placeholder='Nomor Dokumen' required>
					</div>
				  </div>
				  <div class='col-md-3'>
					<div class='form-group'>
						<label>Tanggal Dokumen/SK</label>
						<input type='date' name='tgl_dokumen' class='form-control' required>
					</div>
				  </div>";
				  if($idasm['balai']=='Y'){
					echo "<div class='col-md-12'>
						<div class='form-group'>
							<label>Nama Proyek</label>
							<input type='text' name='nama_proyek' class='form-control' required>
						</div>
					</div>";
					echo "<div class='col-md-6'>
						<div class='form-group'>
							<label>Lokasi Proyek</label>
							<select name='lokasi_proyek' class='form-control' id='lokasi_proyek'>
							<option>-- Pilih Lokasi --</option>";
							$sqlgetlokasiproyek="SELECT * FROM `data_wilayah` WHERE `id_level_wil`='1' ORDER BY `id_wil` ASC";
							$getlokasiproyek=$conn->query($sqlgetlokasiproyek);
							while ($lpry=$getlokasiproyek->fetch_assoc()){
								echo "<option value='$lpry[id_wil]'>$lpry[nm_wil]</option>";
							}
						echo"</select>
						</div>
					</div>";
					echo "<div class='col-md-3'>
						<div class='form-group'>
							<label>Tanggal Awal</label>
							<input type='date' name='tanggal_awal' class='form-control' required>
						</div>
					</div>";
					echo "<div class='col-md-3'>
						<div class='form-group'>
							<label>Tanggal Akhir</label>
							<input type='date' name='tanggal_akhir' class='form-control' required>
						</div>
					</div>";
					echo "<div class='col-md-6'>
						<div class='form-group'>
							<label>Jabatan</label>
							<input type='text' name='jabatan' class='form-control' required>
						</div>
					</div>";
					echo "<div class='col-md-6'>
						<div class='form-group'>
							<label>Nilai Proyek</label>
							<input type='text' name='nilai_proyek' class='form-control' placeholder='(isi tanpa tanda baca)' required>
						</div>
					</div>";
					echo "<div class='col-md-12'>
						<div class='form-group'>
							<label>Pemberi Kerja</label>
							<input type='text' name='pemberi_kerja' class='form-control' placeholder='(isi nama institusi/lembaga)' required>
						</div>
					</div>";
				  }
				  echo "<div class='col-md-3'>
					<div class='form-group'>
						<label>File Pendukung</label>
						<label for='fileID'>
						<input type='file' name='file' id='fileID' accept='.pdf, image/*' onchange='readURL(this);'>
						<span>File pdf/jpg/png, maks. $upload_mb Mb</span>
					</div>
				  </div>
				  <div class='col-md-3'>
					<div class='form-group'>
					<button type='submit' class='btn btn-primary' name='tambahdocasesi'>Tambahkan</button>
					</div>
				  </div>
			</form>
				  <!--<div class='col-md-12'>
					<div class='form-group'>
					<a href='#myModalLib".$as['no_pendaftaran']."' class='btn btn-primary' data-toggle='modal' data-id='".$as['id']."'>Tambahkan dokumen dari <em>Library</em> (pustaka anda)</a>
					</div>
				  </div>-->
			<script>
				$(function(){
							$(document).on('click','.edit-record',function(e){
								e.preventDefault();
								$('#myModalLib".$as['no_pendaftaran']."').modal('show');
							});
					});
			</script>
			<!-- Modal -->
				<div class='modal fade' id='myModalLib".$as['no_pendaftaran']."' tabindex='-1' role='dialog' aria-labelledby='myModalLibLabel' aria-hidden='true'>
					<div class='modal-dialog'>
						<div class='modal-content'>
						    <div style='overflow-y:auto;'>
							<div class='modal-header'>
								<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
								<h4 class='modal-title' id='myModalLibLabel'><em>Library</em> (Pustaka) Dokumen ".$as['no_pendaftaran']."</h4>
							</div>
							<div class='modal-body'>
								<div style='overflow-x:auto; overflow-y:auto;'>
								<table id='example1' class='table table-bordered table-striped'>
									<thead><tr><th>Dokumen</th><th>Aksi</th></tr></thead>
									<tbody>";
										$sqlasesidocx="SELECT DISTINCT `file` FROM `asesi_portfoliolib` WHERE `id_asesi`='$as[no_pendaftaran]'";
										$asesidocx=$conn->query($sqlasesidocx);
										while ($pmx0=$asesidocx->fetch_assoc()){
											$sqlasesidocxy="SELECT * FROM `asesi_portfoliolib` WHERE `file`='$pmx0[file]' ORDER BY `id` DESC";
											$asesidocxy=$conn->query($sqlasesidocxy);
											$pmx=$asesidocxy->fetch_assoc();
											echo "<tr><td width='50%'>Nama Dokumen : $pmx[nama_doc]<br>Nomor Dokumen : <b><a href='#myModalM".$pmx['id']."' data-toggle='modal' data-id='".$pmx['id']."'>$pmx[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pmx['tgl_doc'])."</b></td>
											<td width='50%'>
											<form role='form' method='POST' enctype='multipart/form-data'>
												<input type='hidden' name='id_skemakkni' value='$gs[id]'>
												<input type='hidden' name='nama_dokumen' value='$pmx[nama_doc]'>
												<input type='hidden' name='nomor_dokumen' value='$pmx[nomor_doc]'>
												<input type='hidden' name='tgl_dokumen' value='$pmx[tgl_doc]'>
												<input type='hidden' name='tahun_dokumen' value='$pmx[tahun_doc]'>
												<input type='hidden' name='jenis_portfolio' value='$pmx[jenis_portfolio]'>
												<input type='hidden' name='peran_portfolio' value='$pmx[peran_portfolio]'>
												<input type='hidden' name='file' value='$pmx[file]'>
											<div class='col-md-6'>
												<button type='submit' name='addfromlib' class='btn btn-primary btn-xs btn-block'>Gunakan</button></div>
											</form>
											<div class='col-md-6'><form role='form' method='POST' enctype='multipart/form-data'>
											<input type='hidden' name='iddellibasesi' value='$pmx[id]'>
											<input type='hidden' name='file' value='$pmx[file]'>
											<input type='submit' name='hapuslibasesi' class='btn btn-danger btn-xs btn-block' onclick='return confirmation()' title='Hapus' value='Hapus'></form></div></td></tr>";
											echo "<script>
												$(function(){
															$(document).on('click','.edit-record',function(e){
																e.preventDefault();
																$('#myModalM".$pmx['id']."').modal('show');
															});
													});
											</script>
											<!-- ModalM -->
												<div class='modal fade' id='myModalM".$pmx['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalMLabel' aria-hidden='true'>
													<div class='modal-dialog'>
													    <div style='overflow-y:auto;'>
														<div class='modal-content'>
															<div class='modal-header'>
																<h4 class='modal-title' id='myModalMLabel'>Library Dokumen Porfolio ".$pmx['nama_doc']."</h4>
															</div>
															<div class='modal-body'><embed src='../foto_portfolio/$pmx[file]' width='100%' height='500px'/>
															</div>
															<div class='modal-footer'>
																<em><font color='red'>klik di area gelap untuk menutup</font></em>
															</div>
														</div>
														</div>
													   </div><!-- End Overflow-->
												</div>
											<!-- ModalM End-->";
										}
									echo "</tbody>
								</table>
								</div>
								<font color='red'><b>PERINGATAN :</b><br>Bila Anda menghapus data pada <em>library</em> akan menghapus data portfolio seluruh asesmen anda yang bersangkutan</font>
							</div>
							<div class='modal-footer'>
								<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
							</div>
						   </div><!-- End Overflow-->
						</div>
						</div>
				</div>
			<!-- Modal End -->
				</div>
				</div>
			<div class='row'>
		    <div class='box-body'>
			<h3>Data Dokumen Portfolio Persyaratan</h3>
			<div style='overflow-x:auto;'>
			<table id='table-example' class='table table-bordered table-striped'>
			<thead><tr><th>No.</th><th>Portfolio<th>File Pendukung</th><th>Status</th></tr></thead>
			<tbody>";
			$no=1;
			$sqlasesidoc="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$as[no_pendaftaran]' AND `id_skemakkni`='$gs[id]' ORDER BY `id` DESC";
			$asesidoc=$conn->query($sqlasesidoc);
			$jumpm=$asesidoc->num_rows;
			while ($pm=$asesidoc->fetch_assoc()){
				switch ($pm['status']){
				default:
					$statusnya="<font color='blue'><b>Menunggu<br />Persetujuan</b></font>";
				break;
				case "A":
					$statusnya="<font color='green'><b>Disetujui</b></font>";
				break;
				case "R":
					$statusnya="<font color='red'><b>Ditolak</b></font>";
				break;
				}
			echo "<tr class=gradeX><td>$no</td><td><b>$pm[nama_doc]</b><br>No. Dokumen : <b><a href='#myModal".$pm['id']."' data-toggle='modal' data-id='".$pm['id']."'>$pm[nomor_doc]</a></b><br>Tanggal Dok.: <b>".tgl_indo($pm['tgl_doc'])."</b></td><td>"; 
			if (!empty($pm['file'])){
				echo"<a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Dokumen Berhasil Diunggah'></span></a>";
				echo"&nbsp;<a href='#myModal".$pm['id']."' class='btn btn-primary btn-xs' data-toggle='modal' data-id='".$pm['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a>";
			}else{
				echo "<span class='text-red'>Tidak ada dokumen</span>";
			}
			echo"</td><td>$statusnya";
			if ($pm['status']=='P'){
				echo "<br /><form role='form' method='POST' enctype='multipart/form-data'>
				<input type='hidden' name='iddeldocasesi' value='$pm[id]'>
				<input type='submit' name='hapusdocasesi' class='btn btn-danger btn-xs' onclick='return confirmation()' title='Hapus' value='Hapus'></form>";
			}
			echo "</td></tr>";
			$no++;
			echo "<script>
				$(function(){
							$(document).on('click','.edit-record',function(e){
								e.preventDefault();
								$('#myModal".$pm['id']."').modal('show');
							});
					});
			</script>
			<!-- Modal -->
				<div class='modal fade' id='myModal".$pm['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
					<div class='modal-dialog'>
						<div class='modal-content'>
							<div class='modal-header'>
								<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
								<h4 class='modal-title' id='myModalLabel'>Dokumen Porfolio ".$pm['nama_doc']."</h4>
							</div>
							<div class='modal-body'>";
							if (substr($pm['file'],0,4)=="http"){
								if (substr($pm['file'],-3)=="pdf"){
									echo "<div class='modal-body'><embed src='$pm[file]' width='100%' height='600px'/>";
								}else{
									echo "<div class='modal-body'><embed src='$pm[file]' width='100%'/>";
								}
							}else{
								if (substr($pm['file'],-3)=="pdf"){
									echo "<div class='modal-body'><embed src='../foto_portfolio/$pm[file]' width='100%' height='600px'/>";
								}else{
									echo "<div class='modal-body'><embed src='../foto_portfolio/$pm[file]' width='100%' height='600px'/>";
								}
							}
							echo "</div>
							<div class='modal-footer'>
								<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
							</div>
						</div>
						</div>
				</div>";
			}
			echo "</tbody></table></div>";
			if ($jumpm===0){
				echo "<br><p><font color='red'>Proses asesmen dapat dilakukan bila Anda telah mengunggah dokumen persyaratan portfolio.</font></p>";
			}
			echo "<form role='form' method='POST' enctype='multipart/form-data'>
			<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
				<a class='btn btn-default' id=reset-validate-form href='?module=asesmen'>Kembali</a>
			</div>
			<div align='right' class='col-md-6 col-sm-6 col-xs-6'>";
			echo"</div>
			</form>";
			echo "</div>
		</div>
	  </div>
	</div>
</div>
<!--accordion-->
	  </div><!--col-->
		</div><!--row-->
		</section>";
}
// Bagian Input Presensi Pra Asesmen Asesor
elseif ($_GET['module']=='presensipra'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_GET[ida]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqlgetasesordata="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
$getasesordata=$conn->query($sqlgetasesordata);
$asr=$getasesordata->fetch_assoc();
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$tukjenis=$conn->query($sqltukjenis);
$tukjen=$tukjenis->fetch_assoc();
$noasr=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$noasr++;
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  PRESENSI 
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Presensi Pra Asesmen</li>
      </ol>
    </section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_presensipra` WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI PRA ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);
				}
				$sqlinputak01="UPDATE `asesmen_presensipra` SET `tanggal`='$tglsekarang' WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Pra Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensipra&ida=$_GET[ida]&idj=$_GET[idj]'</script>";

			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = base64_decode($image_parts[1]);
				$file = $folderPath . uniqid() . '.'.$image_type;
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI PRA ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$file','$alamatip')";
				$conn->query($sqlinputdigisign);
				$sqlinputak01="UPDATE `asesmen_presensi` SET `tanggal`='$tglsekarang' WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Pra Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensipra&ida=$_GET[ida]&idj=$_GET[idj]'</script>";

			}
		}else{
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI PRA ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);
				}
				$sqlinputak01="INSERT INTO `asesmen_presensipra`(`id_asesi`, `id_jadwal`, `tanggal`) VALUES ('$asr[id]','$_GET[idj]','$tglsekarang')";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Pra Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensipra&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = base64_decode($image_parts[1]);
				$file = $folderPath . uniqid() . '.'.$image_type;
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI PRA ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$file','$alamatip')";
				$conn->query($sqlinputdigisign);
				$sqlinputak01="INSERT INTO `asesmen_presensipra`(`id_asesi`, `id_jadwal`, `tanggal`) VALUES ('$asr[id]','$_GET[idj]','$tglsekarang')";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Pra Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensipra&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}
		}
	}
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            	<div class='box-body'>
					<h2>PRESENSI PRA ASESMEN KOMPETENSI OLEH ASESI</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td colspan='3'>Dengan menandatangani daftar hadir ini, maka Anda setuju untuk menggunakan spesimen tandatangan untuk digunakan pada formulir-formulir asesmen.</td></tr>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>";
						$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
						$jumasesor=$getasesor->num_rows;
						$noasr=1;
						while ($gas=$getasesor->fetch_assoc()){
							$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
							$asesor=$conn->query($sqlasesor);
							$asr=$asesor->fetch_assoc();
							if (!empty($asr['gelar_depan'])){
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
								}
							}else{
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['nama'];
								}
							}
							$noregasesor=$asr['no_induk'];
							$namaasesor=$noasr.'. '.$namaasesor;
							$noregasesor=$noasr.'. '.$noregasesor;
							if ($jumasesor>1){
								if ($noasr==1){
									$namaasesortampil=$namaasesor;
								}else{
									$namaasesortampil=$namaasesortampil."; ".$namaasesor;
								}
							}else{
								$namaasesortampil=$namaasesor;
							}
							$noasr++;
						}
						
						echo "<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesortampil</td></tr>";
						echo "<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='3' width='25%'>Jadwal Pelaksanaan Pra Asesmen pada:</td><td>";
							$tanggal = $jd['tgl_pra_asesmen'];
							$day = date('D', strtotime($tanggal));
							$dayList = array(
								'Sun' => 'Minggu',
								'Mon' => 'Senin',
								'Tue' => 'Selasa',
								'Wed' => 'Rabu',
								'Thu' => 'Kamis',
								'Fri' => 'Jumat',
								'Sat' => 'Sabtu'
							);
							$jadwal = $dayList[$day].", ".tgl_indo($tanggal);
							echo "Hari/ Tanggal";
							echo "</td><td>";
							echo "$jadwal";
							echo "</td>
						</tr>
						<tr><td>";
							echo "TUK";
							echo "</td><td>$tq[nama]</td>
						</tr>
					</table>
					<p><b>Asesi :</b><br />
					</p>";
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='../$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesor/media.php?module=form-apl-02-el";
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='PRESENSI PRA ASESMEN OLEH ASESI' AND `penandatangan`='$_SESSION[namalengkap]' AND `url_ditandatangani` LIKE '$urltandatangan%' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				if($jumspesimenttd>0){
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";	
				}
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Presensi Asesi
elseif ($_GET['module']=='presensi'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_GET[ida]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqlgetasesordata="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
$getasesordata=$conn->query($sqlgetasesordata);
$asr=$getasesordata->fetch_assoc();
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$tukjenis=$conn->query($sqltukjenis);
$tukjen=$tukjenis->fetch_assoc();
$noasr=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$noasr++;
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  PRESENSI 
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>Presensi Asesmen</li>
      </ol>
    </section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_presensi` WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);
				}
				$sqlinputak01="UPDATE `asesmen_presensi` SET `tanggal`='$tglsekarang' WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensi&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = base64_decode($image_parts[1]);
				$file = $folderPath . uniqid() . '.'.$image_type;
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$file','$alamatip')";
				$conn->query($sqlinputdigisign);
				$sqlinputak01="UPDATE `asesmen_presensi` SET `tanggal`='$tglsekarang' WHERE `id_asesi`='$asr[id]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensi&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}
		}else{
			$folderPath = "../foto_tandatangan/";
			if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);
				}
				$sqlinputak01="INSERT INTO `asesmen_presensi`(`id_asesi`, `id_jadwal`, `tanggal`) VALUES ('$asr[id]','$_GET[idj]','$tglsekarang')";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensi&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = base64_decode($image_parts[1]);
				$file = $folderPath . uniqid() . '.'.$image_type;
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','PRESENSI ASESMEN OLEH ASESI','$_SESSION[namalengkap]','$file','$alamatip')";
				$conn->query($sqlinputdigisign);
				$sqlinputak01="INSERT INTO `asesmen_presensi`(`id_asesi`, `id_jadwal`, `tanggal`) VALUES ('$asr[id]','$_GET[idj]','$tglsekarang')";
				$conn->query($sqlinputak01);
				echo "<script>alert('Presensi Asesmen untuk Skema $sk[judul] berhasil'); window.location = '?module=presensi&ida=$_GET[ida]&idj=$_GET[idj]'</script>";
			}
		}
	}
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            	<div class='box-body'>
					<h2>PRESENSI ASESMEN KOMPETENSI OLEH ASESI</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td colspan='3'>Dengan menandatangani daftar hadir ini, maka Anda setuju untuk menggunakan spesimen tandatangan untuk digunakan pada formulir-formulir asesmen.</td></tr>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>";
						$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
						$jumasesor=$getasesor->num_rows;
						$noasr=1;
						while ($gas=$getasesor->fetch_assoc()){
							$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
							$asesor=$conn->query($sqlasesor);
							$asr=$asesor->fetch_assoc();
							if (!empty($asr['gelar_depan'])){
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
								}
							}else{
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['nama'];
								}
							}
							$noregasesor=$asr['no_induk'];
							$namaasesor=$noasr.'. '.$namaasesor;
							$noregasesor=$noasr.'. '.$noregasesor;
							if ($jumasesor>1){
								if ($noasr==1){
									$namaasesortampil=$namaasesor;
								}else{
									$namaasesortampil=$namaasesortampil."; ".$namaasesor;
								}
							}else{
								$namaasesortampil=$namaasesor;
							}
							$noasr++;
						}
						
						echo "<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesortampil</td></tr>";
						echo "<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='3' width='25%'>Jadwal Pelaksanaan Asesmen pada:</td><td>";
							$tanggal = $jd['tgl_asesmen'];
							$day = date('D', strtotime($tanggal));
							$dayList = array(
								'Sun' => 'Minggu',
								'Mon' => 'Senin',
								'Tue' => 'Selasa',
								'Wed' => 'Rabu',
								'Thu' => 'Kamis',
								'Fri' => 'Jumat',
								'Sat' => 'Sabtu'
							);
							$jadwal = $dayList[$day].", ".tgl_indo($tanggal);
							$jamasesmen = "Pukul ".$jd['jam_asesmen'];
							echo "Hari/ Tanggal";
							echo "</td><td>";
							echo "$jadwal";
							echo "</td>
						</tr>
						<tr><td>";
							echo "Waktu";
							echo "</td><td>$jamasesmen</td>
						</tr>
						<tr><td>";
							echo "TUK";
							echo "</td><td>$tq[nama]</td>
						</tr>
					</table>
					<p><b>Asesi :</b><br />
					</p>";
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='../$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesor/media.php?module=form-apl-02-el";
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='PRESENSI ASESMEN OLEH ASESI' AND `penandatangan`='$_SESSION[namalengkap]' AND `url_ditandatangani` LIKE '$urltandatangan%' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				if($jumspesimenttd>0){
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";	
				}
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.AK.01
elseif ($_GET['module']=='form-fr-ak-01'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$tukjenis=$conn->query($sqltukjenis);
$tukjen=$tukjenis->fetch_assoc();
$noasr=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$noasr++;
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Input FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>FR.AK.01</li>
      </ol>
    </section>";
	if( isset( $_REQUEST['simpandata'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ak01` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Persetujuan Asesmen dan Kerahasiaan untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="UPDATE `asesmen_ak01` SET `persetujuan_asesi`='$_POST[persetujuan]',`tanggal_asesittd`='$tglsekarang' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Persetujuan Asesmen dan Kerahasiaan untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="UPDATE `asesmen_ak01` SET `persetujuan_asesi`='$_POST[persetujuan]',`tanggal_asesittd`='$tglsekarang' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				if(isset($_POST['checkboxVP'])){
					$postVP=$_POST['checkboxVP'];
				}else{
					$postVP="0";
				} 
				if(isset($_POST['checkboxCL'])){
					$postCL=$_POST['checkboxCL'];
					//$postDPT="1";
				}else{
					$postCL="0";
					//$postDPT="0";
				}
				if(isset($_POST['checkboxDPT'])){
					$postDPT=$_POST['checkboxDPT'];
				}else{
					$postDPT="0";
				}
				if(isset($_POST['checkboxDPL'])){
					$postDPL=$_POST['checkboxDPL'];
				}else{
					$postDPL="0";
				}
				if(isset($_POST['checkboxPW'])){
					$postPW=$_POST['checkboxPW'];
				}else{
					$postPW="0";
				}
				if(isset($_POST['checkboxCRP'])){
					$postCRP=$_POST['checkboxCRP'];
				}else{
					$postCRP="0";
				}
				if(isset($_POST['checkboxDIT'])){
					$postDIT=$_POST['checkboxDIT'];
				}else{
					$postDIT="0";
				}
				if(isset($_POST['checkboxLainnya'])){
					$postLainnya=$_POST['checkboxLainnya'];
				}else{
					$postLainnya="0";
				}
				if(isset($_POST['ket_lainnya'])){
					$postKetLainnya=addslashes($_POST['ket_lainnya']);
				}else{
					$postKetLainnya="0";
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Persetujuan Asesmen dan Kerahasiaan untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="INSERT INTO `asesmen_ak01`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `VP`, `CL`, `CRP`,`DIT`,`DPT`, `DPL`, `PW`, `Lainnya`, `ket_lainnya`, `persetujuan_asesi`, `tanggal_asesittd`) VALUES ('$_SESSION[namauser]','$jd[id_skemakkni]','$_GET[idj]','$postVP','$postCL','$postCRP','$postDIT','$postDPT','$postDPL','$postPW','$postLainnya','$postKetLainnya','$_POST[persetujuan]','$tglsekarang')";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Persetujuan Asesmen dan Kerahasiaan untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				if(isset($_POST['checkboxVP'])){
					$postVP=$_POST['checkboxVP'];
				}else{
					$postVP="0";
				} 
				if(isset($_POST['checkboxCL'])){
					$postCL=$_POST['checkboxCL'];
					//$postDPT="1";
				}else{
					$postCL="0";
					//$postDPT="0";
				}
				if(isset($_POST['checkboxDPT'])){
					$postDPT=$_POST['checkboxDPT'];
				}else{
					$postDPT="0";
				}
				if(isset($_POST['checkboxDPL'])){
					$postDPL=$_POST['checkboxDPL'];
				}else{
					$postDPL="0";
				}
				if(isset($_POST['checkboxPW'])){
					$postPW=$_POST['checkboxPW'];
				}else{
					$postPW="0";
				}
				if(isset($_POST['checkboxCRP'])){
					$postCRP=$_POST['checkboxCRP'];
				}else{
					$postCRP="0";
				}
				if(isset($_POST['checkboxDIT'])){
					$postDIT=$_POST['checkboxDIT'];
				}else{
					$postDIT="0";
				}
				if(isset($_POST['checkboxLainnya'])){
					$postLainnya=$_POST['checkboxLainnya'];
				}else{
					$postLainnya="0";
				}
				if(isset($_POST['ket_lainnya'])){
					$postKetLainnya=addslashes($_POST['ket_lainnya']);
				}else{
					$postKetLainnya="0";
				}
				$sqlinputak01="INSERT INTO `asesmen_ak01`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `VP`, `CL`, `CRP`,`DIT`,`DPT`, `DPL`, `PW`, `Lainnya`, `ket_lainnya`, `persetujuan_asesi`, `tanggal_asesittd`) VALUES ('$_SESSION[namauser]','$jd[id_skemakkni]','$_GET[idj]','$postVP','$postCL','$postCRP','$postDIT','$postDPT','$postDPL','$postPW','$postLainnya','$postKetLainnya','$_POST[persetujuan]','$tglsekarang')";
				$conn->query($sqlinputak01);
			}
		}
	}
	$sqlgetak01="SELECT * FROM `asesmen_ak01` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
	$getak01=$conn->query($sqlgetak01);
	$jjw=$getak01->fetch_assoc();
	$tgl_sekarang=date("Y-m-d");
	echo "<!-- Main content -->
	<section class='content'>
		<div class='row'>
		<div class='col-xs-12'>
			<div class='box'>
			<div class='box-body'>
				<!-- form start -->
				<div class='box-body'>
					<h2>FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td colspan='3'>Persetujuan Asesmen ini untuk menjamin bahwa Asesi telah diberi arahan secara rinci tentang perencanaan dan proses asesmen</td></tr>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='4' width='25%'>Bukti yang akan dikumpulkan</td><td>";
							echo "<input type='checkbox' class='flat-red' name='checkboxVP' id='optionsVP' value='1'";if ($jjw['VP']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Verifikasi Portfolio";
							echo "</td><td colspan='2'>";
							echo "<input type='checkbox' class='flat-red' name='checkboxCRP' id='optionsCRP' value='1'";if ($jjw['CRP']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Reviu Produk";
							echo "</td>
						</tr>
						<tr><td>";
							echo "<input type='checkbox' class='flat-red' name='checkboxCL' id='optionsCL' value='1'";if ($jjw['CL']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Observasi Langsung";
							echo "</td><td colspan='2'>";
							echo "<input type='checkbox' class='flat-red' name='checkboxDIT' id='optionsDIT' value='1'";if ($jjw['DIT']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Kegiatan Terstruktur";
							echo "</td>
						</tr>
						<tr><td>";
							echo "<input type='checkbox' class='flat-red' name='checkboxDPT' id='optionsDPT' value='1'";if ($jjw['DPT']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Pertanyaan Tertulis";
							echo "</td><td colspan='2'>";
							echo "<input type='checkbox' class='flat-red' name='checkboxDPL' id='optionsDPL' value='1'";if ($jjw['DPL']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Pertanyaan Lisan";
							echo "</td>
						</tr>
						<tr><td>";
							echo "<input type='checkbox' class='flat-red' name='checkboxPW' id='optionsPW' value='1'";if ($jjw['PW']=="1"){echo "checked";}else{echo "";} echo" disabled> Hasil Tanya Jawab";
							echo "</td><td colspan='2'>";
							echo "<input type='checkbox' class='flat-red' name='checkboxLainnya' id='optionsLainnya' value='1'";if ($jjw['Lainnya']=="1"){echo "checked";}else{echo "";} echo" disabled> Lainnya <input type='text' class='form-control' name='ket_lainnya' ";if (!empty($jjw['ket_lainnya'])){ echo "value='$jjw[ket_lainnya]'";} echo "/>";
							echo "</td>
						</tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='3' width='25%'>Pelaksanaan asesmen disepakati pada:</td><td>";
							$tanggal = $jd['tgl_asesmen'];
							$day = date('D', strtotime($tanggal));
							$dayList = array(
								'Sun' => 'Minggu',
								'Mon' => 'Senin',
								'Tue' => 'Selasa',
								'Wed' => 'Rabu',
								'Thu' => 'Kamis',
								'Fri' => 'Jumat',
								'Sat' => 'Sabtu'
							);
							$tgl_cetak=tgl_indo($tanggal);
							$jadwal = $dayList[$day].", ".$tgl_cetak;
							$jamasesmen = "Pukul ".$jd['jam_asesmen']." - ";
							echo "Hari/ Tanggal";
							echo "</td><td>";
							echo "$jadwal";
							echo "</td>
						</tr>
						<tr><td>";
							echo "Waktu";
							echo "</td><td>$jamasesmen</td>
						</tr>
						<tr><td>";
							echo "TUK";
							echo "</td><td>$tq[nama]</td>
						</tr>
					</table>
					<p><b>Asesi :</b><br />
					<input type='checkbox' class='flat-red' name='persetujuan' id='optionsPersetujuan' value='Y'";if ($jjw['persetujuan_asesi']=="Y"){echo "checked";}else{echo "";} echo" required> Saya setuju mengikuti asesmen dengan pemahaman bahwa informasi yang dikumpulkan hanya digunakan untuk pengembangan profesional dan hanya dapat diakses oleh orang tertentu saja.
					</p>";
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
							</div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
				echo "<div class='col-md-12'>
					<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
					<br/><img src='$spesimenttdx[file]' width='400px'/>
					<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
					<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
				</div>";
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ak-01.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Formulir</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpandata'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
			</div>
			<!-- /.box-body -->
			</div>
			<!-- /.box -->
		</div>
		<!-- /.col -->
		</div>
		<!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Bagian Input FORMULIR REKAMAN ASESMEN KOMPETENSI FORM-FR.AK.02
elseif ($_GET['module']=='form-fr-ak-02'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$tukjenis=$conn->query($sqltukjenis);
$tukjen=$tukjenis->fetch_assoc();
$noasr=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$noasr++;
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Input FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>FR.AK.02</li>
      </ol>
    </section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$tglsekarang=date("Y-m-d");
		function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
		$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
			if(isset($_POST['spesimenttd'])){
				$filespesimen=$_POST['spesimenx'];
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
				$conn->query($sqlinputdigisign);	
			}
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Formulir REKAMAN ASESMEN KOMPETENSI berhasil disimpan</h4>
			Terimakasih, Anda telah mengisi <b>Formulir REKAMAN ASESMEN KOMPETENSI untuk Skema $sk[judul].</b></div>";				
		}else{
			$image_parts = explode(";base64,", $_POST['signed']); 
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
			$file = $image_base64['path'] . $image_base64['filename'];
			file_put_contents($file, $image_base64);
			$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$iddokumen=md5($url);
			$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
			$alamatip=$_SERVER['REMOTE_ADDR'];
			$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
			$conn->query($sqlinputdigisign);
			echo "<div class='alert alert-success alert-dismissible'>
			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
			<h4><i class='icon fa fa-check'></i> Formulir REKAMAN ASESMEN KOMPETENSI berhasil disimpan</h4>
			Terimakasih, Anda telah mengisi <b>Formulir REKAMAN ASESMEN KOMPETENSI untuk Skema $sk[judul].</b></div>";
		}
	}

	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            	<div class='box-body'>
					<h2>FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
						<tr><td width='25%'>Skema Sertifikasi (bila tersedia)</td><td colspan='2'>$sk[judul]</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>";
					//Data Asesmen
					$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
					$getkeputusan=$conn->query($sqlgetkeputusan);
					$getk=$getkeputusan->fetch_assoc();
					//unit kompetensi
					$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
					$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
					$jumunitnya0=$getunitkompetensi->num_rows;
					$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
					$noku=1;
					//while unitkompetensi ==================================================================
					while ($unk=$getunitkompetensi->fetch_assoc()){
						if ($noku===1){
							echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}else{
							echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}
						$noku++;
					}
					//end while unitkompetensi =============================================
					$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
					$tanggalasesmenakhir=tgl_indo($jd['tgl_asesmen_akhir']);
					echo "</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td width='25%'>Tanggal Mulainya</td><td colspan='2'>$tanggalasesmen</td></tr>
						<tr><td width='25%'>Tanggal Selesainya</td><td colspan='2'>$tanggalasesmenakhir</td></tr>
					</table>
					<h5>Beri tanda centang (V) di kolom yang sesuai untuk mencerminkan bukti yang diperoleh untuk menentukan Kompetensi asesi untuk setiap Unit Kompetensi.</h5>
					<table id='example9' class='table table-bordered table-striped'>
						<th>Unit Kompetensi</th><th>Observasi<br>demonstrasi</th><th>Portofolio</th><th>Pernyataan<br>Pihak<br>Ketiga<br>Pertanyaan<br>Wawancara</th><th>Pertanyaan<br>lisan</th><th>Pertanyaan<br>tertulis</th><th>Proyek<br>kerja</th><th>Lainnya</th>";
						$sqlgetunitkompetensi2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensi2=$conn->query($sqlgetunitkompetensi2);
						//while unitkompetensi ==================================================================
						while ($unk2=$getunitkompetensi2->fetch_assoc()){
							$sqlgetak01="SELECT * FROM `asesmen_ak02` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]' AND `id_unitkompetensi`='$unk2[id]'";
							$getak01=$conn->query($sqlgetak01);
							$jjw=$getak01->fetch_assoc();
							echo "<tr><td>$unk2[judul]</td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxCL".$unk2['id']."' id='optionsCL".$unk2['id']."' value='1'";if ($jjw['CL']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxVP".$unk2['id']."' id='optionsVP".$unk2['id']."' value='1'";if ($jjw['VP']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxPW".$unk2['id']."' id='optionsPW".$unk2['id']."' value='1'";if ($jjw['PW']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxDPL".$unk2['id']."' id='optionsDPL".$unk2['id']."' value='1'";if ($jjw['DPL']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxDPT".$unk2['id']."' id='optionsDPT".$unk2['id']."' value='1'";if ($jjw['DPT']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxCUP".$unk2['id']."' id='optionsCUP".$unk2['id']."' value='1'";if ($jjw['CUP']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "<td><input type='checkbox' class='flat-red' name='checkboxLainnya".$unk2['id']."' id='optionsLainnya".$unk2['id']."' value='1'";if ($jjw['Lainnya']=="1"){echo "checked";}else{echo "";} echo" disabled></td>";
							echo "</tr>";
						}
					echo "</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td width='25%'>Rekomendasi hasil asesmen</td><td colspan='2'>";
						switch($getk['keputusan_asesor']){
							default:
								echo "Kompeten / Belum kompeten";
							break;
							case "R":
								echo "Kompeten";
							break;
							case "NR":
								echo "Belum kompeten";
							break;

						}
						echo "</td></tr>
						<tr><td width='25%'><b>Tindak lanjut yang dibutuhkan</b><br>
						(Masukkan pekerjaan tambahan dan asesmen yang diperlukan untuk mencapai kompetensi)</td><td colspan='2'><textarea name='tindaklanjut' class='form-control' disabled>$getk[tindak_lanjut_ak02]</textarea></td></tr>
						<tr><td width='25%'>Komentar/ Observasi oleh asesor</td><td colspan='2'><textarea name='umpan_balik' class='form-control' disabled>$getk[umpan_balik]</textarea></td></tr>
					</table>
					<p><b>LAMPIRAN DOKUMEN:</b><br>
					<ol>";
						echo "<li><a href='../asesor/form-apl-01.php?ida=$getk[id_asesi]&idj=$_GET[idj]' target='_blank'>Dokumen APL 01 Peserta</a></li>";
						$sqlgetapl02="SELECT  * FROM `asesi_apl02` WHERE `id_asesi`='$getk[id_asesi]' AND `id_jadwal`='$_GET[idj]'";
						$getapl02=$conn->query($sqlgetapl02);
						$jumapl02=$getapl02->num_rows;
						if ($jumapl02>0){
							echo "<li><a href='../asesor/form-apl-02.php?ida=$getk[id_asesi]&idj=$_GET[idj]' target='_blank'>Dokumen APL 02 Peserta</a></li>";
						}else{
							echo "<li>Dokumen APL 02 Peserta</li>";
						}
						echo "<li><a href='../asesor/portfolio-asesi.php?ida=$getk[id_asesi]&idj=$_GET[idj]' target='_blank'>Bukti-bukti berkualitas Peserta</a></li>";
						$sqlgetia11="SELECT * FROM `asesmen_ia11` WHERE `id_asesi`='$getk[id_asesi]' AND `id_jadwal`='$_GET[idj]'";
						$getia11=$conn->query($sqlgetia11);
						$jumia11=$getia11->num_rows;
						if ($jumia11>0){
							echo "<li><a href='../asesor/form-fr-ia-11.php?ida=$getk[id_asesi]&idj=$_GET[idj]' target='_blank'>Tinjauan proses asesmen</a></li>";
						}else{
							echo "<li>Tinjauan proses asesmen</li>";
						}
					echo "</ol></p>
					<p><b>Asesi :</b>
					</p>";
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='$ttdx[file]' width='400px'/>
								<br/>
						  </div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
				echo "<div class='col-md-12'>
					<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
					<br/><img src='$spesimenttdx[file]' width='400px'/>
					<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
					<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
				</div>";
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ak-02.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Formulir</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Umpan Balik dan Catatan Asesmen FORM-FR.AK.03
elseif ($_GET['module']=='form-fr-ak-03'){
$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
$login=$conn->query($sqllogin);
$ketemu=$login->num_rows;
$rowAgen=$login->fetch_assoc();
$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
$getjadwal=$conn->query($sqlgetjadwal);
$jd=$getjadwal->fetch_assoc();
$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$tukjenis=$conn->query($sqltukjenis);
$tukjen=$tukjenis->fetch_assoc();
$noasr=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$noasr++;
}
echo "<!-- Content Header (Page header) -->
    <section class='content-header'>
      <h1>
	  Input FR.AK.03. FORMULIR UMPAN BALIK DAN CATATAN ASESMEN
        <small>Skema $sk[judul]</small>
      </h1>
      <ol class='breadcrumb'>
        <li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
        <li class='active'>FR.AK.03</li>
      </ol>
    </section>";
	if( isset( $_REQUEST['simpan'] ))
	{			
		$sqlcekgetak01="SELECT * FROM `asesmen_ak03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Umpan Balik dan Catatan Asesmen berhasil disimpan</h4>
				Terimakasih, Anda telah memberikan <b>Umpan Balik dan Catatan Asesmen untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
				$sqlinputak01="UPDATE `asesmen_ak03` SET `K1`='$_POST[radioK1]', `catatanK1`='$_POST[catatanK1]', `K2`='$_POST[radioK2]', `catatanK2`='$_POST[catatanK2]', `K3`='$_POST[radioK3]', `catatanK3`='$_POST[catatanK3]', `K4`='$_POST[radioK4]', `catatanK4`='$_POST[catatanK4]', `K5`='$_POST[radioK5]', `catatanK5`='$_POST[catatanK5]', `K6`='$_POST[radioK6]', `catatanK6`='$_POST[catatanK6]', `K7`='$_POST[radioK7]', `catatanK7`='$_POST[catatanK7]', `K8`='$_POST[radioK8]', `catatanK8`='$_POST[catatanK8]', `K9`='$_POST[radioK9]', `catatanK9`='$_POST[catatanK9]', `K10`='$_POST[radioK10]', `catatanK10`='$_POST[catatanK10]', `catatanL`='$_POST[catatanL]', `tanggal`='$tglsekarang', `tanggal_asesittd`='$tglsekarang' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Umpan Balik dan Catatan Asesmen berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Umpan Balik dan Catatan Asesmen untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
				$sqlinputak01="UPDATE `asesmen_ak03` SET `K1`='$_POST[radioK1]', `catatanK1`='$_POST[catatanK1]', `K2`='$_POST[radioK2]', `catatanK2`='$_POST[catatanK2]', `K3`='$_POST[radioK3]', `catatanK3`='$_POST[catatanK3]', `K4`='$_POST[radioK4]', `catatanK4`='$_POST[catatanK4]', `K5`='$_POST[radioK5]', `catatanK5`='$_POST[catatanK5]', `K6`='$_POST[radioK6]', `catatanK6`='$_POST[catatanK6]', `K7`='$_POST[radioK7]', `catatanK7`='$_POST[catatanK7]', `K8`='$_POST[radioK8]', `catatanK8`='$_POST[catatanK8]', `K9`='$_POST[radioK9]', `catatanK9`='$_POST[catatanK9]', `K10`='$_POST[radioK10]', `catatanK10`='$_POST[catatanK10]', `catatanL`='$_POST[catatanL]', `tanggal`='$tglsekarang', `tanggal_asesittd`='$tglsekarang' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01);
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Umpan Balik dan Catatan Asesmen berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Umpan Balik dan Catatan Asesmen untuk Skema $sk[judul].</b></div>";
				$sqlinputak01="INSERT INTO `asesmen_ak03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `K1`, `catatanK1`, `K2`, `catatanK2`, `K3`, `catatanK3`, `K4`, `catatanK4`, `K5`, `catatanK5`, `K6`, `catatanK6`, `K7`, `catatanK7`, `K8`, `catatanK8`, `K9`, `catatanK9`, `K10`, `catatanK10`, `catatanL`, `tanggal`, `tanggal_asesittd`) VALUES ('$_SESSION[namauser]', '$jd[id_skemakkni]', '$_GET[idj]', '$_POST[radioK1]', '$_POST[catatanK1]', '$_POST[radioK2]', '$_POST[catatanK2]', '$_POST[radioK3]', '$_POST[catatanK3]', '$_POST[radioK4]', '$_POST[catatanK4]', '$_POST[radioK5]', '$_POST[catatanK5]', '$_POST[radioK6]', '$_POST[catatanK6]', '$_POST[radioK7]', '$_POST[catatanK7]', '$_POST[radioK8]', '$_POST[catatanK8]', '$_POST[radioK9]', '$_POST[catatanK9]', '$_POST[radioK10]', '$_POST[catatanK10]', '$_POST[catatanL]', '$tglsekarang', '$tglsekarang')";
				$conn->query($sqlinputak01);
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Umpan Balik dan Catatan Asesmen berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Umpan Balik dan Catatan Asesmen untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
				$sqlinputak01="INSERT INTO `asesmen_ak03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `K1`, `catatanK1`, `K2`, `catatanK2`, `K3`, `catatanK3`, `K4`, `catatanK4`, `K5`, `catatanK5`, `K6`, `catatanK6`, `K7`, `catatanK7`, `K8`, `catatanK8`, `K9`, `catatanK9`, `K10`, `catatanK10`, `catatanL`, `tanggal`, `tanggal_asesittd`) VALUES ('$_SESSION[namauser]', '$jd[id_skemakkni]', '$_GET[idj]', '$_POST[radioK1]', '$_POST[catatanK1]', '$_POST[radioK2]', '$_POST[catatanK2]', '$_POST[radioK3]', '$_POST[catatanK3]', '$_POST[radioK4]', '$_POST[catatanK4]', '$_POST[radioK5]', '$_POST[catatanK5]', '$_POST[radioK6]', '$_POST[catatanK6]', '$_POST[radioK7]', '$_POST[catatanK7]', '$_POST[radioK8]', '$_POST[catatanK8]', '$_POST[radioK9]', '$_POST[catatanK9]', '$_POST[radioK10]', '$_POST[catatanK10]', '$_POST[catatanL]', '$tglsekarang', '$tglsekarang')";
				$conn->query($sqlinputak01);
			}
		}
	}
	$sqlgetak01="SELECT * FROM `asesmen_ak03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
	$getak01=$conn->query($sqlgetak01);
	$jjw=$getak01->fetch_assoc();
	$jumjjwx=$getak01->num_rows;
	echo "<!-- Main content -->
    <section class='content'>
      <div class='row'>
        <div class='col-xs-12'>
          <div class='box'>
            <div class='box-body'>
              <!-- form start -->
            	<div class='box-body'>
					<h2>FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td width='25%'>Nama Asesi</td><td>$rowAgen[nama]</td><td width='25%'>Hari/ Tanggal</td><td>";
							$tanggal = $jd['tgl_asesmen'];
							$day = date('D', strtotime($tanggal));
							$dayList = array(
								'Sun' => 'Minggu',
								'Mon' => 'Senin',
								'Tue' => 'Selasa',
								'Wed' => 'Rabu',
								'Thu' => 'Kamis',
								'Fri' => 'Jumat',
								'Sat' => 'Sabtu'
							);
							$tgl_cetak=tgl_indo($tanggal);
							$jadwal = $dayList[$day].", ".$tgl_cetak;
							echo "$jadwal</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td>$namaasesor</td><td width='25%'>Waktu</td><td>$jd[jam_asesmen]</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td colspan='3'>Umpan balik dari Asesi (diisi oleh Asesi setelah pengambilan keputusan) :</td>
						</tr>
						<tr><th>Komponen</th><th width='10%'>Hasil</th><th>Catatan/ Komentar Asesi</th>
						</tr>
						<tr><td>Saya mendapatkan penjelasan yang cukup memadai mengenai proses asesmen/ uji kompetensi</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK1' id='optionsRadio1K1' value='1'";if ($jumjjwx>0){if ($jjw['K1']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK1' id='optionsRadio2K1' value='0'";if ($jumjjwx>0){if ($jjw['K1']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK1' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK1]";} echo "</textarea></td>
						</tr>
						<tr><td>Saya diberikan kesempatan untuk mempelajari standar kompetensi yang akan diujikan dan menilai diri sendiri terhadap pencapaiannya</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK2' id='optionsRadio1K2' value='1'";if ($jumjjwx>0){if ($jjw['K2']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK2' id='optionsRadio2K2' value='0'";if ($jumjjwx>0){if ($jjw['K2']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK2' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK2]";} echo "</textarea></td>
						</tr>
						<tr><td>Asesor memberikan kesempatan untuk mendiskusikan/menegosiasikan metoda, instrumen dan sumber asesmen serta jadwal asesmen</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK3' id='optionsRadio1K3' value='1'";if ($jumjjwx>0){if ($jjw['K3']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK3' id='optionsRadio2K3' value='0'";if ($jumjjwx>0){if ($jjw['K3']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK3' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK3]";} echo "</textarea></td>
						</tr>
						<tr><td>Asesor berusaha menggali seluruh bukti pendukung yang sesuai dengan latar belakang pelatihan dan pengalaman yang saya miliki</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK4' id='optionsRadio1K4' value='1'";if ($jumjjwx>0){if ($jjw['K4']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK4' id='optionsRadio2K4' value='0'";if ($jumjjwx>0){if ($jjw['K4']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK4' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK4]";} echo "</textarea></td>
						</tr>
						<tr><td>Saya sepenuhnya diberikan kesempatan untuk mendemonstrasikan kompetensi yang saya miliki selama asesmen</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK5' id='optionsRadio1K5' value='1'";if ($jumjjwx>0){if ($jjw['K5']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK5' id='optionsRadio2K5' value='0'";if ($jumjjwx>0){if ($jjw['K5']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK5' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK5]";} echo "</textarea></td>
						</tr>
						<tr><td>Saya mendapatkan penjelasan yang memadai mengenai keputusan asesmen</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK6' id='optionsRadio1K6' value='1'";if ($jumjjwx>0){if ($jjw['K6']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK6' id='optionsRadio2K6' value='0'";if ($jumjjwx>0){if ($jjw['K6']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK6' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK6]";} echo "</textarea></td>
						</tr>
						<tr><td>Asesor memberikan umpan balik yang mendukung setelah asesmen serta tindak lanjutnya</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK7' id='optionsRadio1K7' value='1'";if ($jumjjwx>0){if ($jjw['K7']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK7' id='optionsRadio2K7' value='0'";if ($jumjjwx>0){if ($jjw['K7']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK7' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK7]";} echo "</textarea></td>
						</tr>
						<tr><td>Asesor bersama saya mempelajari semua dokumen asesmen serta menandatanganinya</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK8' id='optionsRadio1K8' value='1'";if ($jumjjwx>0){if ($jjw['K8']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK8' id='optionsRadio2K8' value='0'";if ($jumjjwx>0){if ($jjw['K8']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK8' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK8]";} echo "</textarea></td>
						</tr>
						<tr><td>Saya mendapatkan jaminan kerahasiaan hasil asesmen serta penjelasan penanganan dokumen asesmen</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK9' id='optionsRadio1K9' value='1'";if ($jumjjwx>0){if ($jjw['K9']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK9' id='optionsRadio2K9' value='0'";if ($jumjjwx>0){if ($jjw['K9']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK9' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK9]";} echo "</textarea></td>
						</tr>
						<tr><td>Asesor menggunakan keterampilan komunikasi yang efektif selama asesmen</td><td><div class='radio'>";
							echo "<input type='radio' class='flat-red' name='radioK10' id='optionsRadio1K10' value='1'";if ($jumjjwx>0){if ($jjw['K10']=="1"){echo "checked";}else{echo "";}} echo"> Ya<br />";
							echo "<input type='radio' class='flat-red' name='radioK10' id='optionsRadio2K10' value='0'";if ($jumjjwx>0){if ($jjw['K10']=="0"){echo "checked";}else{echo "";}} echo"> Tidak";
							echo "</div></td><td><textarea name='catatanK10' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanK10]";} echo "</textarea></td>
						</tr>						
					</table>
					<p><b>Catatan/ Komentar lainnya (apabila ada) :</b><br />
					<textarea name='catatanL' class='form-control'>";if ($jumjjwx>0){echo "$jjw[catatanL]";} echo "</textarea>
					<p><b>Asesi :</b>
					</p>";
				// cek tandatangan digital
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ak-03.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Formulir</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.AK.07 Asesi
elseif ($_GET['module']=='form-fr-ak-07'){
	$id_asesi=addslashes($_GET['ida']);
	$id_jadwal=addslashes($_GET['idj']);
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetasesmen="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getasesmen=$conn->query($sqlgetasesmen);
	$idasm=$getasesmen->fetch_assoc();
	$id_asesmen=$idasm['id'];
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	//$sqlgetasesordata="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
	//$getasesordata=$conn->query($sqlgetasesordata);
	//$asr=$getasesordata->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.AK.02</li>
		  </ol>
		</section>";
		if( isset( $_REQUEST['simpan'] ))
		{				
			$tglsekarang=date("Y-m-d");
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$postid_asesi=addslashes($id_asesi);
			$postid_asesmen=addslashes($id_asesmen);
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Formulir FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN berhasil disimpan</h4>
				Terimakasih, Anda telah mengisi <b>Formulir FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";				
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Formulir FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN berhasil disimpan</h4>
				Terimakasih, Anda telah mengisi <b>Formulir FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}
	$sqlgetak07="SELECT * FROM `asesmen_ak07` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen'";
	$getak07=$conn->query($sqlgetak07);
	$dtak07=$getak07->fetch_assoc();
	echo "<!-- Main content -->
	<section class='content'>
		<div class='row'>
		<div class='col-xs-12'>
			<div class='box'>
			<div class='box-body'>
				<!-- form start -->
				<div class='box-body'>
					<h2>FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table class='table table-bordered table-striped'>
						<tr><td width='25%'>Skema Sertifikasi (bila tersedia)</td><td colspan='2'>$sk[judul]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>Sewaktu/ Tempat Kerja/ Mandiri*</td></tr>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>";
						$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
						$jumasesor=$getasesor->num_rows;
						$noasr=1;
						while ($gas=$getasesor->fetch_assoc()){
							$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
							$asesor=$conn->query($sqlasesor);
							$asr=$asesor->fetch_assoc();
							if (!empty($asr['gelar_depan'])){
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
								}
							}else{
								if (!empty($asr['gelar_blk'])){
									$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
								}else{
									$namaasesor=$asr['nama'];
								}
							}
							$noregasesor=$asr['no_induk'];
							$namaasesor=$noasr.'. '.$namaasesor;
							$noregasesor=$noasr.'. '.$noregasesor;
							if ($jumasesor>1){
								if ($noasr==1){
									$namaasesortampil=$namaasesor;
								}else{
									$namaasesortampil=$namaasesortampil."; ".$namaasesor;
								}
							}else{
								$namaasesortampil=$namaasesor;
							}
							$noasr++;
						}
						echo "<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesortampil</td></tr>
						<tr><td width='25%'>Tanggal</td><td colspan='2'>".tgl_indo($jd['tgl_asesmen'])."</td></tr>
					</table>
					<p class='text-small'>Coret yang tidak perlu</p>
					<table class='table table-bordered table-striped'>
						<tr><td>PANDUAN BAGI ASESOR</td></tr>
						<tr><td>
							<ul>
								<li>Formulir ini digunakan pada saat pelaksanaan pra asesmen ada asesi yang mempunyai keterbatasan sesuai karakteristik yang dimilikinya sehinga diperlukan penyesuaian yang wajar dan beralasan dan atau ada penyesuaian rencana asesemen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.</li>
								<li>Formulir ini terdiri dari dua bagian yaitu bagian A, jika asesi mempunyai keterbatasan sesuai karakteristik yang dimilikinya dan agian B: penyesuaian rencana asesmen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.</li>
								<li>Coretalah pada tanda * yang tidak sesuai.</li>
								<li>Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan.</li>
								<li>Berilah tanda V pada kotak [  ] pada kolom potensi asesi</li>
								<li>Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan berilah tanda V di kotak [  ] yang tersedia dan pilihannya boleh lebih dari satu pilihan disesuiakan kebutuhan.</li>
								<li>Formulir ini juga digunakan untuk bagian B, jika rekaman rencana asesmen tervalidasi tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.</li>
								<li>Berilah tanda V Ya atau Tidak pada tanda** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan dengan *** tuliskan penyesuaian yang diperlukan .</li>
							</ul>
						</td></tr>
					</table>
					<table class='table table-bordered table-striped'>
						<tr><td rowspan='7'>Potensi Asesi</td><td colspan='2'>
							<input type='radio' id='kandidat1' name='kandidat' value='1'"; if ($dtak07['kandidat']=="1"){echo " checked";}else{echo "";} echo " disabled>&nbsp;<label>Hasil pelatihan dan / atau pendidikan, dimana Kurikulum dan fasilitas praktek mampu telusur terhadap standar kompetensi</label>
							<br/><input type='radio' id='kandidat2' name='kandidat' value='2'"; if ($dtak07['kandidat']=="2"){echo " checked";}else{echo "";} echo " disabled>&nbsp;<label>Hasil pelatihan dan / atau pendidikan, dimana kurikulum belum berbasis kompetensi</label>
							<br/><input type='radio' id='kandidat3' name='kandidat' value='3'"; if ($dtak07['kandidat']=="3"){echo " checked";}else{echo "";} echo " disabled>&nbsp;<label>Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yang dalam operasionalnya mampu telusur dengan standar kompetensi</label>
							<br/><input type='radio' id='kandidat4' name='kandidat' value='4'"; if ($dtak07['kandidat']=="4"){echo " checked";}else{echo "";} echo " disabled>&nbsp;<label>Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yang dalam operasionalnya belum berbasis kompetensi</label>
							<br/><input type='radio' id='kandidat5' name='kandidat' value='5'"; if ($dtak07['kandidat']=="5"){echo " checked";}else{echo "";} echo " disabled>&nbsp;<label>Pelatihan / Belajar Mandiri atau Otodidak</label>
						</td></tr>
					</table>
					<h5>Bagian A. Penyesuaian sesuai karekteristik asesi</h5>
					<table class='table table-bordered table-striped'>
						<tr><td rowspan='2'>No.</td><td rowspan='2'>Mengidentifikasi Persyaratan Modifikasi dan Kontekstualisasi (karaktersitik asesi):</td><td colspan='2'>Diperlukan penyesuaian)**</td><td colspan='2'>Keterangan</td></tr>
						<tr><td>Ya</td><td>Tidak</td></tr>
						<tr>
							<td rowspan='6'>1</td>
							<td rowspan='6'>Keterbatasan asesi terhadap persyaratan bahasa, literasi, numerasi.</td>
							<td rowspan='6'><input type='radio' id='bagian_1_1' name='bagian_1' value='1'"; if ($dtak07['bagian_1']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='6'><input type='radio' id='bagian_1_2' name='bagian_1' value='0'"; if ($dtak07['bagian_1']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='1a' id='options1a' value='1'";if ($dtak07['1a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Memerlukan dukungan pembaca, penerjemah, pelayan, penulis. untuk merekam jawaban asesi.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='1b' id='options1b' value='1'";if ($dtak07['1b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Melakukan asesmen verbal (gunakan pertanyaan lisan/pertanyaan wawancara) dengan dilengkapi gambar diagram dan bentuk-benbentuk visual.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='1c' id='options1c' value='1'";if ($dtak07['1c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan Hasil produksi</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='1d' id='options1d' value='1'";if ($dtak07['1d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Mengunakan Ceklis observasi/demonstrasi.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='1e' id='options1e' value='1'";if ($dtak07['1e']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan daftar instruksi terstruktur.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='1f' id='options1f' value='1'";if ($dtak07['1f']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='1f_ket' class='form-control' value='".$dtak07['1f_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='3'>2</td>
							<td rowspan='3'>Penyediaan dukungan pembaca, penerjemah, pelayan, penulis.</td>
							<td rowspan='3'><input type='radio' id='bagian_2_1' name='bagian_2' value='1'"; if ($dtak07['bagian_2']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='3'><input type='radio' id='bagian_2_2' name='bagian_2' value='0'"; if ($dtak07['bagian_2']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='2a' id='options2a' value='1'";if ($dtak07['2a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan pertanyaan lisan dengan dilengkapi gambar diagram dan bentuk-bentuk visual.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='2b' id='options2b' value='1'";if ($dtak07['2b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan pertanyaan wawancara dengan dilengkapi gambar diagram dan bentuk-bentuk visual.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='2c' id='options2c' value='1'";if ($dtak07['2c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='2c_ket' class='form-control' value='".$dtak07['2c_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='8'>3</td>
							<td rowspan='8'>Penggunaan teknologi adaptif atau peralatan khusus. (Tidak dapat menggunakan teknologi adaptif (misal: mengoperasikan komputer dan printer, peralatan digital dsb).</td>
							<td rowspan='8'><input type='radio' id='bagian_3_1' name='bagian_3' value='1'"; if ($dtak07['bagian_3']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='8'><input type='radio' id='bagian_3_2' name='bagian_3' value='0'"; if ($dtak07['bagian_3']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='3a' id='options3a' value='1'";if ($dtak07['3a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Ceklis observasi/demonstrasi Demonstrasi.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3b' id='options3b' value='1'";if ($dtak07['3b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan lisan.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3c' id='options3c' value='1'";if ($dtak07['3c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan tertulis.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3d' id='options3d' value='1'";if ($dtak07['3d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan wawancara.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3e' id='options3e' value='1'";if ($dtak07['3e']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Daftar instruksi terstruktur.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3f' id='options3f' value='1'";if ($dtak07['3f']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Ceklis verifikasi portfolio.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3g' id='options3g' value='1'";if ($dtak07['3g']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan dukungan operator komputer.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='3h' id='options3h' value='1'";if ($dtak07['3h']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='3h_ket' class='form-control' value='".$dtak07['3h_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='6'>4</td>
							<td rowspan='6'>Pelaksanaan asesmen secara fleksibel karena alasan keletihan atau keperluan pengobatan.</td>
							<td rowspan='6'><input type='radio' id='bagian_4_1' name='bagian_4' value='1'"; if ($dtak07['bagian_4']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='6'><input type='radio' id='bagian_4_2' name='bagian_4' value='0'"; if ($dtak07['bagian_4']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='4a' id='options4a' value='1'";if ($dtak07['4a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan juru tulis.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='4b' id='options4b' value='1'";if ($dtak07['4b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan kamaramen perekam vidio/ audio.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='4c' id='options4c' value='1'";if ($dtak07['4c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Memperbolehkan periode waktu yang lebih panjang untuk menyelesaikan tugas pekrejaan dalam asesmen.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='4d' id='options1d' value='1'";if ($dtak07['4d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Melakukan tugas pekerjaan dalam asesmen dengan waktu lebih pendek.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='4e' id='options4e' value='1'";if ($dtak07['4e']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan instruksi-instruksi spesifik pada proyek yang dapat dilakukan pada berbagai tingkatan.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='4f' id='options4f' value='1'";if ($dtak07['4f']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='4f_ket' class='form-control' value='".$dtak07['4f_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='3'>5</td>
							<td rowspan='3'>Penyediaan peralatan asesmen berupa braille, audio/video-tape.</td>
							<td rowspan='3'><input type='radio' id='bagian_5_1' name='bagian_5' value='1'"; if ($dtak07['bagian_5']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='3'><input type='radio' id='bagian_5_2' name='bagian_5' value='0'"; if ($dtak07['bagian_5']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='5a' id='options5a' value='1'";if ($dtak07['5a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan pertanyaan lisan.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='5b' id='options5b' value='1'";if ($dtak07['5b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan pertanyaan wawancara.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='5c' id='options5c' value='1'";if ($dtak07['5c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='5c_ket' class='form-control' value='".$dtak07['5c_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='7'>6</td>
							<td rowspan='7'>Penyesuaian tempat fisik/lingkungan asesmen.</td>
							<td rowspan='7'><input type='radio' id='bagian_6_1' name='bagian_6' value='1'"; if ($dtak07['bagian_6']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='7'><input type='radio' id='bagian_6_2' name='bagian_6' value='0'"; if ($dtak07['bagian_6']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='6a' id='options6a' value='1'";if ($dtak07['6a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan lisan.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6b' id='options6b' value='1'";if ($dtak07['6b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan tulis.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6c' id='options6c' value='1'";if ($dtak07['6c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Pertanyaan wawancara.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6d' id='options6d' value='1'";if ($dtak07['6d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Ceklis verifikasi portfolio.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6e' id='options6e' value='1'";if ($dtak07['6e']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Ceklis reviu produk.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6f' id='options6f' value='1'";if ($dtak07['6f']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Daftar instruksi terstruktur.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='6g' id='options6g' value='1'";if ($dtak07['6g']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='6g_ket' class='form-control' value='".$dtak07['6g_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='5'>7</td>
							<td rowspan='5'>Pertimbangan umur/usia lanjut/gender asesi. (Adanya perbedaan usia dengan asesor yang lebih muda).</td>
							<td rowspan='5'><input type='radio' id='bagian_7_1' name='bagian_7' value='1'"; if ($dtak07['bagian_7']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='5'><input type='radio' id='bagian_7_2' name='bagian_7' value='0'"; if ($dtak07['bagian_7']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='7a' id='options7a' value='1'";if ($dtak07['7a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan studi kasus/daftar instruksi terstruktur.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='7b' id='options7b' value='1'";if ($dtak07['7b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan instrumen asesmen dengan huruf normal jangan terlalu kecil.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='7c' id='options7c' value='1'";if ($dtak07['7c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan asesor dengan jenis kelamin yang sama dengan asesi.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='7d' id='options7d' value='1'";if ($dtak07['7d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan instrumen asesmen yang sama walaupun berbeda jenis kelamain (tidak boleh memberi tanda tambahan pada instrumen asesmen yang digunakan dengan tujuan untuk membedakan jenis kelamin).</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='7e' id='options7e' value='1'";if ($dtak07['7e']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='7e_ket' class='form-control' value='".$dtak07['7e_ket']."'/></td>
						</tr>
						<tr>
							<td rowspan='4'>8</td>
							<td rowspan='4'>Pertimbangan umur/usia lanjut/gender asesi. (Adanya perbedaan usia dengan asesor yang lebih muda).</td>
							<td rowspan='4'><input type='radio' id='bagian_8_1' name='bagian_8' value='1'"; if ($dtak07['bagian_8']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td rowspan='4'><input type='radio' id='bagian_8_2' name='bagian_8' value='0'"; if ($dtak07['bagian_8']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td><input type='checkbox' class='flat-red' name='8a' id='options8a' value='1'";if ($dtak07['8a']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan studi kasus/daftar instruksi terstruktur.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='8b' id='options8b' value='1'";if ($dtak07['8b']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan instrumen asesmen dengan huruf normal jangan terlalu kecil.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='8c' id='options8c' value='1'";if ($dtak07['8c']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td>Menggunakan asesor dengan jenis kelamin yang sama dengan asesi.</td>
						</tr>
						<tr>
							<td><input type='checkbox' class='flat-red' name='8d' id='options8d' value='1'";if ($dtak07['8d']=="1"){echo "checked";}else{echo "";} echo"></td>
							<td><input type='text' name='8d_ket' class='form-control' value='".$dtak07['8d_ket']."'/></td>
						</tr>
					</table>
					<h5>Bagian B. Penyesuaian rencana asesemen sesuai acuan pembanding ,potensi asesi dan konteks asesi</h5>
					<table class='table table-bordered table-striped'>
						<tr>
							<td colspan='2'>Rekaman Rencana Asesmen</td><td>Ya)**</td><td>Tidak)**</td><td width='40%'>Keputusan penyesuaian)***</td>
						</tr>
						<tr>
							<td>1</td>
							<td>Apakah rekaman rencana asesmen tervalidasi dibuat menggunakan acuan pembanding, minimal standar kompetensi kerja?</td>
							<td><input type='radio' id='bagian_b1_1' name='bagian_b1' value='1'"; if ($dtak07['bagian_b1']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td><input type='radio' id='bagian_b1_2' name='bagian_b1' value='0'"; if ($dtak07['bagian_b1']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td>Standar Industri:<br/>
							<textarea name='b1a' class='form-control'>".$dtak07['b1a']."</textarea>
							SOP (jika ada):<br/>
							<textarea name='b1b' class='form-control'>".$dtak07['b1b']."</textarea>
							Regulasi Teknik:<br/>
							<textarea name='b1c' class='form-control'>".$dtak07['b1c']."</textarea>
							</td>
						</tr>
						<tr>
							<td>2</td>
							<td>Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan potensi asesi yang akan diujikan?</td>
							<td><input type='radio' id='bagian_b2_1' name='bagian_b2' value='1'"; if ($dtak07['bagian_b2']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td><input type='radio' id='bagian_b2_2' name='bagian_b2' value='0'"; if ($dtak07['bagian_b2']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td>Metode Asesmen:<br/>
							<textarea name='b2a' class='form-control'>".$dtak07['b2a']."</textarea>
							Instrumen Asesmen:<br/>
							<textarea name='b2b' class='form-control' placeholder='FR IA ....'>".$dtak07['b2b']."</textarea>
							</td>
						</tr>
						<tr>
							<td>3</td>
							<td>Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan konteks asesi (berdasarkan rekaman APL.01 tervalidasi LSP dan rekaman APL.02 tervalidasi asesi?</td>
							<td><input type='radio' id='bagian_b3_1' name='bagian_b3' value='1'"; if ($dtak07['bagian_b3']=="1"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Ya</label></td>
							<td><input type='radio' id='bagian_b3_2' name='bagian_b3' value='0'"; if ($dtak07['bagian_b3']=="0"){echo " checked";}else{echo "";} echo ">&nbsp;<label>Tidak</label></td>
							<td>Metode Asesmen:<br/>
							<textarea name='b3a' class='form-control'>".$dtak07['b3a']."</textarea>
							Instrumen Asesmen:<br/>
							<textarea name='b3b' class='form-control' placeholder='FR IA ....'>".$dtak07['b3b']."</textarea>
							</td>
						</tr>
					</table>
					<table class='table table-bordered table-striped'>
						<tr>
							<td>A</td><td colspan='2'>Hasil penyesuaian sesuai karekteristik asesi</td>
						</tr>
						<tr>
							<td></td><td>1)</td><td>Acuan Pembanding Asesmen:<br/>
							<textarea name='hasil_a1' class='form-control' placeholder='(tuliskan nama acuan pembanding)'>".$dtak07['hasil_a1']."</textarea>
							</td>
						</tr>
						<tr>
							<td></td><td>2)</td><td>Metode Asesmen:<br/>
							<textarea name='hasil_a2' class='form-control' placeholder='(tuliskan nama metode asesmen)'>".$dtak07['hasil_a2']."</textarea>
							</td>
						</tr>
						<tr>
							<td></td><td>3)</td><td>Instrumen Asesmen:<br/>
							<textarea name='hasil_a3' class='form-control' placeholder='(tuliskan nama formulir instrumen asesmen)'>".$dtak07['hasil_a3']."</textarea>
							</td>
						</tr>
						<tr>
							<td>B</td><td colspan='2'>Hasil penyesuaian rencana asesemen sesuai acuan pembanding, potensi asesi dan konteks asesi.</td>
						</tr>
						<tr>
							<td></td><td>1)</td><td>Acuan Pembanding Asesmen:<br/>
							<textarea name='hasil_b1' class='form-control' placeholder='(tuliskan nama acuan pembanding)'>".$dtak07['hasil_b1']."</textarea>
							</td>
						</tr>
						<tr>
							<td></td><td>2)</td><td>Metode Asesmen:<br/>
							<textarea name='hasil_b2' class='form-control' placeholder='(tuliskan nama metode asesmen)'>".$dtak07['hasil_b2']."</textarea>
							</td>
						</tr>
						<tr>
							<td></td><td>3)</td><td>Instrumen Asesmen:<br/>
							<textarea name='hasil_b3' class='form-control' placeholder='(tuliskan nama formulir instrumen asesmen)'>".$dtak07['hasil_b3']."</textarea>
							</td>
						</tr>
					</table>
					<p><b>Asesi :</b>
					</p>";
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='../$ttdx[file]' width='400px'/>
								<br/>
							</div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
				$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el";
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$_SESSION[namalengkap]' AND `url_ditandatangani` LIKE '$urltandatangan%' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				if($jumspesimenttd>0){
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";	
				}
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				echo "<div class='box-footer bg-black'>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-ak-07.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Formulir</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				</div>
			</form>			
			</div>
			<!-- /.box-body -->
			</div>
			<!-- /.box -->
		</div>
		<!-- /.col -->
		</div>
		<!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.IA.01 Asesi
elseif ($_GET['module']=='form-ia-01'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetidasesmen="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='' AND `id_jadwal`=''";
	$getidasesmen=$conn->query($sqlgetidasesmen);
	$idasmx=$getidasesmen->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input Formulir FR.IA.01
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Ceklis Observasi di Tempat Kerja atau Tempat Kerja Simulasi</li>
		  </ol>
		</section>";
		function uploadFoto($file){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($file['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $file['name'];
			$file_tmp   = $file['tmp_name'];
			$file_size  = $file['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfile;
		}
		if( isset( $_REQUEST['simpan'] ))
		{				
			// keputusan tidak otomatis by sistem================
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan formulir berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>persetujuan ceklis observasi untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.01. CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan formulir berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>persetujuan ceklis observasi untuk Skema $sk[judul].</b></div>";
			}
		}
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				  <!-- form start -->
					<div class='box-body'>
						<h2>FR.IA.01 - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI</h2>
						<h2 class='text-green'>Nama Asesi : $rowAgen[nama] ($rowAgen[no_ktp])</h2>
							<form role='form' method='POST' enctype='multipart/form-data'>
						<p><b>Panduan Bagi Asesor</b></p>
						<p>
							<ol>
								<li>Lengkapi nama unit kompetensi, elemen, dan kriteria unjuk kerja sesuai kolom dalam tabel.</li>
								<li>Istilah Acuan Pembanding  dengan SOP/spesifikasi produk dari industri/organisasi dari tempat kerja atau simulasi tempat kerja.</li>
								<li>Beri tanda centang <input type='checkbox' checked> pada kolom <b>K</b> jika Anda yakin asesi dapat melakukan/ mendemonstrasikan tugas sesuai KUK, atau centang <input type='checkbox' checked> pada kolom <b>BK</b> bila sebaliknya.</li>
								<li>Penilaian Lanjut diisi bila hasil belum dapat disimpulkan, untuk itu gunakan metode lain sehingga keputusan dapat dibuat.</li>
							</ol>
						</p>";
						echo "<h2>Passing Grade : <b>$sk[skormin_ia01]</b></h2>";
						$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
						$no=1;
						while ($unk=$getunitkompetensi->fetch_assoc()){
							$sqlcekukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk[id]'";
							$cekukom=$conn->query($sqlcekukom);
							$ukom=$cekukom->num_rows;
							if ($ukom>0){
									echo"<div class='box box-solid'>";	  
										echo "<div class='box-header with-border'>
											<h3 class='box-title text-green'><b>Unit Kompetensi : $no. $unk[judul]</b></h3>
										</div>
										<div class='box-body'><div class='col-md-12'>";
												$no2=1;
												$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
												$getelemen=$conn->query($sqlgetelemen);
												while ($el=$getelemen->fetch_assoc()){
													$no3=1;
													echo "<label>Elemen Kompetensi : $no.$no2. $el[elemen_kompetensi]</label>";
													echo "<div class='form-group'>
														<label>Kriteria Unjuk Kerja :</label>";
														$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
														$getkriteria=$conn->query($sqlgetkriteria);
														while($kr=$getkriteria->fetch_assoc()){
															$kriteriatampil=str_replace("Anda",$rowAgen['nama'],$kr['kriteria']);
															$kriteriatampil2=str_replace("Apakah ","",$kriteriatampil);
															$kriteriatampil3=str_replace("?","",$kriteriatampil2);
															echo "<div class='col-md-12'><p>$no.$no2.$no3. $kriteriatampil3</p></div>";
															$no3++;
														}
													echo "</div>";
													$sqlcekjawaban0="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$idasmx[id]'";
													$cekjawaban0=$conn->query($sqlcekjawaban0);
													$jjw0=$cekjawaban0->fetch_assoc();
													$numjjw0=$cekjawaban0->num_rows;
													if ($numjjw0===0){
														echo "<div class='col-md-12'>
															<span class='text-red'><b>Belum menjawab</b></span>
														</div>";
													}else{
																if ($jjw0['jawaban']==='1'){
																	echo "<div class='col-md-12'>
																	<div class='col-md-2'>
																		<label>
																		Penilaian Mandiri Asesi :
																		</label><br><a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Kompeten'></span></a>&nbsp;&nbsp;Kompeten &nbsp;&nbsp;&nbsp;
																	</div>
																	<div class='col-md-4'>
																		<div class='form-group'><label>
																		Benchmark (SOP / spesifikasi produk industri) :
																		</label><br>";
																		$getfilebukti="SELECT * FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$idasmx[id]'";
																		$filebukti=$conn->query($getfilebukti);
																		$nodokumen=1;
																		while ($fbk=$filebukti->fetch_assoc()){
																			//$fbk[file];
																			echo "Dokumen $no.$no2.$no3.$nodokumen&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a><br>";
																			echo "<script>
																				$(function(){
																							$(document).on('click','.edit-record',function(e){
																								e.preventDefault();
																								$('#myModal".$fbk['id']."').modal('show');
																							});
																					});
																			</script>
																			<!-- Modal -->
																				<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
																					<div class='modal-dialog'>
																						<div class='modal-content'>
																							<div class='modal-header'>
																								<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																								<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$el['elemen_kompetensi']."</h4>
																							</div>
																							<div class='modal-body'>";
																				if(substr($fbk['file'],-3)=='pdf' || substr(substr($fbk['file'],-3))=='PDF'){
																					echo "<object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf'/></object>";
																				}else{
																					echo "<embed src='../foto_apl02/$fbk[file]' width='100%' height='100%'/>";
																				}
																				echo "</div>
																							<div class='modal-footer'>
																								<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																							</div>
																						</div>
																					</div>
																				</div>
																			<!-- Modal End -->";
																			$nodokumen++;
																		}
																		echo "<br><textarea name='bukti$el[id]' id='bukti$el[id]' class='form-control' placeholder='isikan Benchmark (SOP / spesifikasi produk industri)' disabled>$jjw0[benchmark]</textarea>";
																		echo "</div>
																	</div>
																	<div class='col-md-3'>
																		<div class='form-group'><label>
																		Penilaian Asesor :
																		</label><br>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox1$el[id]' id='options1$el[id]' value='V'";if ($jjw0['verifikasi_asesor1']=="V"){echo "checked";} echo" disabled>";
																		echo " Valid &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox2$el[id]' id='options2$el[id]' value='A'";if ($jjw0['verifikasi_asesor2']=="A"){echo "checked";} echo" disabled>";
																		echo " Autentik &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox3$el[id]' id='options3$el[id]' value='T'";if ($jjw0['verifikasi_asesor3']=="T"){echo "checked";} echo" disabled>";
																		echo " Terkini &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox4$el[id]' id='options4$el[id]' value='M'";if ($jjw0['verifikasi_asesor4']=="M"){echo "checked";} echo" disabled>";
																		echo " Memadai &nbsp;&nbsp;&nbsp;
																		</label></div>
																	</div>";
																	switch ($jjw0['pencapaian']){
																		case "K":
																			echo "<div class='col-md-3 bg-green'>";
																		break;
																		case "BK":
																			echo "<div class='col-md-3 bg-red'>";
																		break;
																		default:
																			echo "<div class='col-md-3'>";
																		break;
																	}
																		echo "<div class='form-group'><label>
																		Rekomendasi :
																		</label><br>
																		<label>";
																		echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options1c$el[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
																		echo " Kompeten (K)&nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options2c1$el[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo" disabled>";
																		echo " Belum Kompeten (BK)&nbsp;&nbsp;&nbsp;
																		</label>
																		</div>
																	</div>
																	<div class='col-md-12'>
																		<div class='form-group'><label>
																		Penilaian Lanjut :
																		</label><br>";			
																		echo "<br><textarea name='penilaian_lanjut$el[id]' id='penilaian_lanjut$el[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea>";
																		echo "</div>
																	</div></div>";
																}
																if ($jjw0['jawaban']===0){
																	echo "<div class='col-md-12'>
																	<div class='col-md-2'>
																		<label>
																		Penilaian Mandiri Asesi :
																		</label><br><a class='btn btn-danger btn-xs'><span class='glyphicon glyphicon-remove' aria-hidden='true' title='Belum Kompeten'></span></a>&nbsp;&nbsp;Belum Kompeten &nbsp;&nbsp;&nbsp;
																	</div>
																	<div class='col-md-4'>
																		<div class='form-group'><label>
																		Benchmark (SOP / spesifikasi produk industri) :
																		</label><br>";
																		$getfilebukti="SELECT * FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$idasmx[id]'";
																		$filebukti=$conn->query($getfilebukti);
																		$nodokumen=1;
																		while ($fbk=$filebukti->fetch_assoc()){
																			//$fbk[file];
																			echo "Dokumen $no.$no2.$no3.$nodokumen&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a><br>";
																			echo "<script>
																				$(function(){
																							$(document).on('click','.edit-record',function(e){
																								e.preventDefault();
																								$('#myModal".$fbk['id']."').modal('show');
																							});
																					});
																			</script>
																			<!-- Modal -->
																				<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
																					<div class='modal-dialog'>
																						<div class='modal-content'>
																							<div class='modal-header'>
																								<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																								<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$el['elemen_kompetensi']."</h4>
																							</div>
																							<div class='modal-body'>";
																				if(substr($fbk['file'],-3)=='pdf' || substr(substr($fbk['file'],-3))=='PDF'){
																					echo "<object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf'/></object>";
																				}else{
																					echo "<embed src='../foto_apl02/$fbk[file]' width='100%' height='100%'/>";
																				}
																				echo "</div>
																							<div class='modal-footer'>
																								<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																							</div>
																						</div>
																					</div>
																				</div>
																			<!-- Modal End -->";
																			$nodokumen++;
																		}
																		echo "<br><textarea name='bukti$el[id]' id='bukti$el[id]' class='form-control' placeholder='isikan Benchmark (SOP / spesifikasi produk industri)' disabled>$jjw0[benchmark]</textarea>";
																		echo "</div>
																	</div>
																	<div class='col-md-3'>
																		<div class='form-group'><label>
																		Penilaian Asesor :
																		</label><br>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox1$el[id]' id='options1$el[id]' value='V'";if ($jjw0['verifikasi_asesor1']=="V"){echo "checked";} echo" disabled>";
																		echo " Valid &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox2$el[id]' id='options2$el[id]' value='A'";if ($jjw0['verifikasi_asesor2']=="A"){echo "checked";} echo" disabled>";
																		echo " Autentik &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox3$el[id]' id='options3$el[id]' value='T'";if ($jjw0['verifikasi_asesor3']=="T"){echo "checked";} echo" disabled>";
																		echo " Terkini &nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='checkbox' class='flat-red' name='checkbox4$el[id]' id='options4$el[id]' value='M'";if ($jjw0['verifikasi_asesor4']=="M"){echo "checked";} echo" disabled>";
																		echo " Memadai &nbsp;&nbsp;&nbsp;
																		</label></div>
																	</div>";
																	switch ($jjw0['pencapaian']){
																		case "K":
																			echo "<div class='col-md-3 bg-green'>";
																		break;
																		case "BK":
																			echo "<div class='col-md-3 bg-red'>";
																		break;
																		default:
																			echo "<div class='col-md-3'>";
																		break;
																	}
																		echo "<div class='form-group'><label>
																		Rekomendasi :
																		</label><br>
																		<label>";
																		echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options1c$el[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
																		echo " Kompeten (K)&nbsp;&nbsp;&nbsp;
																		</label>
																		<label>";
																		echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options2c1$el[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo" disabled>";
																		echo " Belum Kompeten (BK)&nbsp;&nbsp;&nbsp;
																		</label>
																		</div>
																	</div>
																	<div class='col-md-12'>
																		<div class='form-group'><label>
																		Penilaian Lanjut :
																		</label><br>";			
																		echo "<br><textarea name='penilaian_lanjut$el[id]' id='penilaian_lanjut$el[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea>";
																		echo "</div>
																	</div></div>";
																}
															}
													$no2++;
												}
										echo "<div></div><!-- /.box-body-->
									</div></div><!-- /.box box-solid-->";
									$no++;
							}
						}
					echo "</div>";
					$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
					$getkeputusan=$conn->query($sqlgetkeputusan);
					$getk=$getkeputusan->fetch_assoc();
					echo "<div class='box-footer'>
					<div class='col-md-12'><label class='text-yellow'>
									Umpan Balik untuk Asesi : 
								</label><br>
								<textarea name='umpan_balik' id='umpan_balik' class='form-control' placeholder='isikan umpan balik untuk asesi' disabled>$getk[umpan_balik]</textarea><br>
					</div>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ia-01.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Form Hasil</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
					</div>
				  </div>
				</form>			
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
}
// Bagian Input Ceklis Observasi FORM-FR.IA.01 Asesi
elseif ($_GET['module']=='form-fr-ia-01'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	//$sqlgetasesordata="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
	//$getasesordata=$conn->query($sqlgetasesordata);
	//$asr=$getasesordata->fetch_assoc();
	$sqlgetidasesmen="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
	$getidasesmen=$conn->query($sqlgetidasesmen);
	$idasm=$getidasesmen->fetch_assoc();
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input Formulir FR.IA.01
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Ceklis Observasi di Tempat Kerja atau Tempat Kerja Simulasi</li>
		  </ol>
		</section>";
		function uploadFoto($file){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($file['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $file['name'];
			$file_tmp   = $file['tmp_name'];
			$file_size  = $file['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfile;
		}
		if( isset( $_REQUEST['simpan'] ))
		{				
			// keputusan tidak otomatis by sistem================
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Penilaian Asesor berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Penilaian Asesmen untuk Skema $sk[judul].</b><br>
				Asesi dinyatakan <b>$persentase % Jumlah Elemen Kompetensinya KOMPETEN</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.01. CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Penilaian Asesor berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Penilaian Asesmen untuk Skema $sk[judul].</b><br>
				Asesi dinyatakan <b>$persentase % Jumlah Elemen Kompetensinya KOMPETEN</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				  <!-- form start -->
					<div class='box-body'>
						<h2>FR.IA.01 - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI</h2>
						<h2 class='text-green'>Nama Asesi : $rowAgen[nama] ($rowAgen[no_ktp])</h2>
							<form role='form' method='POST' enctype='multipart/form-data'>
						<p><b>Panduan Bagi Asesor</b></p>
						<p>
							<ol>
								<li>Lengkapi nama unit kompetensi, elemen, dan kriteria unjuk kerja sesuai kolom dalam tabel.</li>
								<li>Istilah Acuan Pembanding  dengan SOP/spesifikasi produk dari industri/organisasi dari tempat kerja atau simulasi tempat kerja.</li>
								<li>Beri tanda centang <input type='checkbox' checked> pada kolom <b>K</b> jika Anda yakin asesi dapat melakukan/ mendemonstrasikan tugas sesuai KUK, atau centang <input type='checkbox' checked> pada kolom <b>BK</b> bila sebaliknya.</li>
								<li>Penilaian Lanjut diisi bila hasil belum dapat disimpulkan, untuk itu gunakan metode lain sehingga keputusan dapat dibuat.</li>
							</ol>
						</p>";
						$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
						$no=1;
						while ($unk=$getunitkompetensi->fetch_assoc()){
							$sqlcekukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk[id]'";
							$cekukom=$conn->query($sqlcekukom);
							$ukom=$cekukom->num_rows;
							if ($ukom>0){
									echo"<div class='box box-solid'>";	  
										echo "<div class='box-header with-border'>
											<h3 class='box-title text-green'><b>Unit Kompetensi : $no. $unk[judul]</b></h3>
										</div>
										<div class='box-body'><div class='col-md-12'>";
												$no2=1;
												$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
												$getelemen=$conn->query($sqlgetelemen);
												while ($el=$getelemen->fetch_assoc()){
													$no3=1;
													echo "<label>Elemen Kompetensi : $no.$no2. $el[elemen_kompetensi]</label>";
													echo "<div class='form-group'>
														<label>Kriteria Unjuk Kerja :</label>";
														$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
														$getkriteria=$conn->query($sqlgetkriteria);
														while($kr=$getkriteria->fetch_assoc()){
															$kriteriatampil=str_replace("Anda",$rowAgen['nama'],$kr['kriteria']);
															$kriteriatampil2=str_replace("Apakah ","",$kriteriatampil);
															$kriteriatampil3=str_replace("?","",$kriteriatampil2);
															echo "<div class='col-md-12'><p>$no.$no2.$no3. $kriteriatampil3</p></div>";
															$no3++;
														}
													echo "</div>";
													$sqlcekjawaban0="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$idasm[id]'";
													$cekjawaban0=$conn->query($sqlcekjawaban0);
													$jjw0=$cekjawaban0->fetch_assoc();
													$numjjw0=$cekjawaban0->num_rows;
													if ($numjjw0>0){
														if ($jjw0['jawaban']==1){
															echo "<div class='col-md-12'>
															<div class='col-md-2'>
																<label>
																Penilaian Mandiri Asesi :
																</label><br><a class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok' aria-hidden='true' title='Kompeten'></span></a>&nbsp;&nbsp;Kompeten &nbsp;&nbsp;&nbsp;
															</div>
															<div class='col-md-4'>
																<div class='form-group'><label>
																Benchmark (SOP / spesifikasi produk industri) :
																</label><br>";
																$getfilebukti="SELECT * FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																$filebukti=$conn->query($getfilebukti);
																$nodokumen=1;
																while ($fbk=$filebukti->fetch_assoc()){
																	//$fbk[file];
																	echo "Dokumen $no.$no2.$no3.$nodokumen&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a><br>";
																	echo "<script>
																		$(function(){
																					$(document).on('click','.edit-record',function(e){
																						e.preventDefault();
																						$('#myModal".$fbk['id']."').modal('show');
																					});
																			});
																	</script>
																	<!-- Modal -->
																		<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
																			<div class='modal-dialog'>
																				<div class='modal-content'>
																					<div class='modal-header'>
																						<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																						<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$el['elemen_kompetensi']."</h4>
																					</div>
																					<div class='modal-body'>";
																		if(substr($fbk['file'],-3)=='pdf' || substr(substr($fbk['file'],-3))=='PDF'){
																			echo "<object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf'/></object>";
																		}else{
																			echo "<embed src='../foto_apl02/$fbk[file]' width='100%' height='100%'/>";
																		}
																		echo "</div>
																					<div class='modal-footer'>
																						<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																					</div>
																				</div>
																			</div>
																		</div>
																	<!-- Modal End -->";
																	$nodokumen++;
																}
																echo "<br><textarea name='bukti$el[id]' id='bukti$el[id]' class='form-control' placeholder='isikan Benchmark (SOP / spesifikasi produk industri)' disabled>$jjw0[benchmark]</textarea>";
																echo "</div>
															</div>
															<div class='col-md-3'>
																<div class='form-group'><label>
																Penilaian Asesor :
																</label><br>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox1$el[id]' id='options1$el[id]' value='V'";if ($jjw0['verifikasi_asesor1']=="V"){echo "checked";} echo" disabled>";
																echo " Valid &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox2$el[id]' id='options2$el[id]' value='A'";if ($jjw0['verifikasi_asesor2']=="A"){echo "checked";} echo" disabled>";
																echo " Autentik &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox3$el[id]' id='options3$el[id]' value='T'";if ($jjw0['verifikasi_asesor3']=="T"){echo "checked";} echo" disabled>";
																echo " Terkini &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox4$el[id]' id='options4$el[id]' value='M'";if ($jjw0['verifikasi_asesor4']=="M"){echo "checked";} echo" disabled>";
																echo " Memadai &nbsp;&nbsp;&nbsp;
																</label></div>
															</div>";
															switch ($jjw0['pencapaian']){
																case "K":
																	echo "<div class='col-md-3 bg-green'>";
																break;
																case "BK":
																	echo "<div class='col-md-3 bg-red'>";
																break;
																default:
																	echo "<div class='col-md-3'>";
																break;
															}
																echo "<div class='form-group'><label>
																Rekomendasi :
																</label><br>
																<label>";
																echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options1c$el[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
																echo " Kompeten (K)&nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options2c1$el[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo" disabled>";
																echo " Belum Kompeten (BK)&nbsp;&nbsp;&nbsp;
																</label>
																</div>
															</div>
															<div class='col-md-12'>
																<div class='form-group'><label>
																Penilaian Lanjut :
																</label><br>";			
																echo "<br><textarea name='penilaian_lanjut$el[id]' id='penilaian_lanjut$el[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea>";
																echo "</div>
															</div></div>";
														}
														if ($jjw0['jawaban']==0){
															echo "<div class='col-md-12'>
															<div class='col-md-2'>
																<label>
																Penilaian Mandiri Asesi :
																</label><br><a class='btn btn-danger btn-xs'><span class='glyphicon glyphicon-remove' aria-hidden='true' title='Belum Kompeten'></span></a>&nbsp;&nbsp;Belum Kompeten &nbsp;&nbsp;&nbsp;
															</div>
															<div class='col-md-4'>
																<div class='form-group'><label>
																Benchmark (SOP / spesifikasi produk industri) :
																</label><br>";
																$getfilebukti="SELECT * FROM `asesi_apl02doc` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]'";
																$filebukti=$conn->query($getfilebukti);
																$nodokumen=1;
																while ($fbk=$filebukti->fetch_assoc()){
																	//$fbk[file];
																	echo "Dokumen $no.$no2.$no3.$nodokumen&nbsp;<a href='#myModal".$fbk['id']."' class='btn btn-success btn-xs' data-toggle='modal' data-id='".$fbk['id']."'><span class='glyphicon glyphicon-zoom-in' aria-hidden='true' title='Lihat/Unduh Dokumen'></span></a><br>";
																	echo "<script>
																		$(function(){
																					$(document).on('click','.edit-record',function(e){
																						e.preventDefault();
																						$('#myModal".$fbk['id']."').modal('show');
																					});
																			});
																	</script>
																	<!-- Modal -->
																		<div class='modal fade' id='myModal".$fbk['id']."' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
																			<div class='modal-dialog'>
																				<div class='modal-content'>
																					<div class='modal-header'>
																						<button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Tutup</span></button>
																						<h4 class='modal-title' id='myModalLabel'>Dokumen Bukti ".$el['elemen_kompetensi']."</h4>
																					</div>
																					<div class='modal-body'>";
																		if(substr($fbk['file'],-3)=='pdf' || substr(substr($fbk['file'],-3))=='PDF'){
																			echo "<object data='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf' width='600px' height='800px'><embed src='https://drive.google.com/viewerng/viewer?embedded=true&url=".$urldomain."/foto_apl02/".$fbk['file']."' type='application/pdf'/></object>";
																		}else{
																			echo "<embed src='../foto_apl02/$fbk[file]' width='100%' height='100%'/>";
																		}
																		echo "</div>
																					<div class='modal-footer'>
																						<button type='button' class='btn btn-default' data-dismiss='modal'>Tutup</button>
																					</div>
																				</div>
																			</div>
																		</div>
																	<!-- Modal End -->";
																	$nodokumen++;
																}
																echo "<br><textarea name='bukti$el[id]' id='bukti$el[id]' class='form-control' placeholder='isikan Benchmark (SOP / spesifikasi produk industri)' disabled>$jjw0[benchmark]</textarea>";
																echo "</div>
															</div>
															<div class='col-md-3'>
																<div class='form-group'><label>
																Penilaian Asesor :
																</label><br>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox1$el[id]' id='options1$el[id]' value='V'";if ($jjw0['verifikasi_asesor1']=="V"){echo "checked";} echo" disabled>";
																echo " Valid &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox2$el[id]' id='options2$el[id]' value='A'";if ($jjw0['verifikasi_asesor2']=="A"){echo "checked";} echo" disabled>";
																echo " Autentik &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox3$el[id]' id='options3$el[id]' value='T'";if ($jjw0['verifikasi_asesor3']=="T"){echo "checked";} echo" disabled>";
																echo " Terkini &nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='checkbox' class='flat-red' name='checkbox4$el[id]' id='options4$el[id]' value='M'";if ($jjw0['verifikasi_asesor4']=="M"){echo "checked";} echo" disabled>";
																echo " Memadai &nbsp;&nbsp;&nbsp;
																</label></div>
															</div>";
															switch ($jjw0['pencapaian']){
																case "K":
																	echo "<div class='col-md-3 bg-green'>";
																break;
																case "BK":
																	echo "<div class='col-md-3 bg-red'>";
																break;
																default:
																	echo "<div class='col-md-3'>";
																break;
															}
																echo "<div class='form-group'><label>
																Rekomendasi :
																</label><br>
																<label>";
																echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options1c$el[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
																echo " Kompeten (K)&nbsp;&nbsp;&nbsp;
																</label>
																<label>";
																echo "<input type='radio' class='minimal' name='pencapaian$el[id]' id='options2c1$el[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo"disabled>";
																echo " Belum Kompeten (BK)&nbsp;&nbsp;&nbsp;
																</label>
																</div>
															</div>
															<div class='col-md-12'>
																<div class='form-group'><label>
																Penilaian Lanjut :
																</label><br>";			
																echo "<br><textarea name='penilaian_lanjut$el[id]' id='penilaian_lanjut$el[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea>";
																echo "</div>
															</div></div>";
														}
													}else{
														echo "<div class='col-md-12'>
															<span class='text-red'><b>Belum menjawab</b></span>
														</div>";
													}
													$no2++;
												}
										//echo "<button type='submit' class='btn btn-success pull-right' name='simpan'>Simpan</button>";
										echo "<div></div><!-- /.box-body-->
									</div></div><!-- /.box box-solid-->";
									$no++;
							}
						}
					echo "</div>";
					$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
					$getkeputusan=$conn->query($sqlgetkeputusan);
					$getk=$getkeputusan->fetch_assoc();
					echo "<div class='box-footer'>
					<div class='col-md-12'><label class='text-yellow'>
									Umpan Balik untuk Asesi : 
								</label><br>
								<textarea name='umpan_balik' id='umpan_balik' class='form-control' placeholder='isikan umpan balik untuk asesi' disabled>$getk[umpan_balik]</textarea><br>
					</div>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='form-fr-ia-01.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Form Hasil</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Selesai & Simpan Jawaban</button>
					</div>
				  </div>
				</form>			
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		</div>
		<!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Bagian Input Ceklis Observasi FORM-FR.IA.01 Asesor v2023
elseif ($_GET['module']=='form-fr-ia-01-2023'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input Formulir FR.IA.01
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Ceklis Observasi di Tempat Kerja atau Tempat Kerja Simulasi</li>
		  </ol>
		</section>";
		function uploadFoto($file){
			// Ekstensi yang diperbolehkan
			$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

			// Folder tujuan
			$destination = "../foto_asesi/";

			if ($file['error'] !== 0) {
				return null;
			}

			// Informasi file
			$filename   = $file['name'];
			$file_tmp   = $file['tmp_name'];
			$file_size  = $file['size'];
			$file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 1. Validasi ekstensi
			if (!in_array($file_ext, $allowed_ext)) {
				echo "Jenis file ini tidak diperbolehkan.";
				return null;
			}

			// 2. Batas ukuran maksimal (8MB)
			$max_size = 8 * 1024 * 1024;
			if ($file_size > $max_size) {
				echo "Ukuran file terlalu besar (maksimal 8MB).";
				return null;
			}

			// 3. Validasi sesuai tipenya
			$is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
			$is_pdf   = ($file_ext === 'pdf');

			// === Validasi GAMBAR ===
			if ($is_image) {
				$img = @getimagesize($file_tmp);
				if ($img === false) {
					echo "File gambar tidak valid atau rusak.";
					return null;
				}

				// Validasi MIME gambar
				$allowed_mime_img = ['image/jpeg','image/png','image/gif'];
				if (!in_array($img['mime'], $allowed_mime_img)) {
					echo "Tipe gambar tidak valid.";
					return null;
				}
			}

			// === Validasi PDF ===
			if ($is_pdf) {
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime  = finfo_file($finfo, $file_tmp);
				finfo_close($finfo);

				if ($mime !== 'application/pdf') {
					echo "File PDF palsu atau rusak.";
					return null;
				}

				// Tambahan keamanan: cek signature PDF %PDF-
				$fp = fopen($file_tmp, 'r');
				$header = fread($fp, 5);
				fclose($fp);

				if ($header !== "%PDF-") {
					echo "File PDF tidak valid.";
					return null;
				}
			}

			// 4. Buat nama file baru aman & unik
			$alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

			// 5. Upload file
			if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
				echo "Gagal meng-upload file.";
				return null;
			}

			return $alamatfile;
		}
		if( isset( $_REQUEST['simpan'] ))
		{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Penilaian Asesor berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Penilaian Asesmen untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Penilaian Asesor berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Penilaian Asesmen untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				  <!-- form start -->
					<div class='box-body'>
						<h2>FR.IA.01 CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI (versi 2023)</h2>
						<h2 class='text-green'>Nama Asesi : $rowAgen[nama] ($rowAgen[no_ktp])</h2>
						<form role='form' method='POST' enctype='multipart/form-data'>
						<p><b>Panduan Bagi Asesor</b></p>
						<p>
							<ol>
								<li>Lengkapi nama unit kompetensi, elemen, dan kriteria unjuk kerja sesuai kolom dalam tabel.</li>
								<li>Istilah standar industri atau tempat kerja.</li>
								<li>Beri tanda centang <input type='checkbox' checked> pada kolom <b>Ya</b> jika Anda yakin asesi dapat melakukan/ mendemonstrasikan tugas sesuai KUK, atau centang <input type='checkbox' checked> pada kolom <b>Tidak</b> bila sebaliknya.</li>
								<li>Penilaian Lanjut diisi bila hasil belum dapat disimpulkan, untuk itu gunakan metode lain sehingga keputusan dapat dibuat.</li>
								<li>Isilah kolom KUK sesuai dengan Unit Kompetensi/ SKKNI.</li>
							</ol>
						</p>";
						$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$jd[id_skemakkni]' ORDER BY `id` ASC";
						$getunit=$conn->query($sqlgetunit);
						$nokk=1;
						while ($gtu=$getunit->fetch_assoc()){
							$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
							$unitkelker=$conn->query($sqlunitkelker);
							$jumkelker=$unitkelker->num_rows;
							$jumkolomkelker=$jumkelker+1;
							$noel=1;
							echo "<hr><div style='overflow-x:auto;'>
							<table id='example9' class='table table-bordered table-striped'>
							<tbody><tr><th rowspan='".$jumkolomkelker."' class='align-middle text-center'>Kelompok Pekerjaan $gtu[judul_pekerjaan]
							<input type='hidden' name='kelompokpekerjaan_$gtu[id]' value='$gtu[id]'></td><th>No.</th><th>Kode Unit</th><th>Judul Unit</th></tr>";
							$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
							$getkelkerja=$conn->query($sqlgetkelkerja);
							while ($gelx=$getkelkerja->fetch_assoc()){
								$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
								$getunitnya=$conn->query($sqlgetunitnya);
								$gunt=$getunitnya->fetch_assoc();
								echo "<tr><td>$noel</td><td>$gunt[kode_unit]</td><td>$gunt[judul]</td></tr>";
								$noel++;
							}
							echo "</tbody>
							</table>";
							// tampil unit dan elemen
							$sqlgetkelkerja2="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
							$getkelkerja2=$conn->query($sqlgetkelkerja2);
							while ($gelx2=$getkelkerja2->fetch_assoc()){
								$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id`='$gelx2[id_unitkompetensi]'";
								$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
								$no=1;
								while ($unk=$getunitkompetensi->fetch_assoc()){
									echo "<table id='example9' class='table table-bordered table-striped'>
									<thead><tr><td rowspan='2'>Unit Kompetensi ...</td><td>Kode Unit</td><td>$unk[kode_unit]</td></tr>
									<tr><td>Judul Unit</td><td>$unk[judul]</td></tr></thead></table>";
									echo "<table id='example9' class='table table-bordered table-striped'>
									<thead><tr><td rowspan='2'>No.</td><td rowspan='2'>Elemen</td><td rowspan='2'>Kriteria Unjuk Kerja</td><td rowspan='2'>Standar Industri atau Tempat Kerja</td><td colspan='2'>Pencapaian</td><td rowspan='2'>Penilaian Lanjut</td></tr>
									<tr><td>Ya</td><td>Tidak</td></tr></thead>
									<tbody>";
									$no2=1;
									$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
									$getelemen=$conn->query($sqlgetelemen);
									while ($el=$getelemen->fetch_assoc()){
										$no3=1;
										// kuk
										$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
										$getkriteria=$conn->query($sqlgetkriteria);
										$jumkriteria=$getkriteria->num_rows;
										while($kr=$getkriteria->fetch_assoc()){
											$sqlcekjawaban0="SELECT * FROM `asesmen_ia01asesi` WHERE `id_asesi`='$_GET[ida]' AND `id_skemakkni`='$sk[id]' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_elemen`='$el[id]' AND `id_kriteria`='$kr[id]' AND `id_jadwal`='$_GET[idj]'";
											$cekjawaban0=$conn->query($sqlcekjawaban0);
											$jjw0=$cekjawaban0->fetch_assoc();
											if ($no3===1){
												echo "<tr><td rowspan='".$jumkriteria."'>$no2</td><td rowspan='".$jumkriteria."'>$el[elemen_kompetensi]</td>";
												$kriteriatampil=str_replace("Anda",$rowAgen['nama'],$kr['kriteria']);
												$kriteriatampil2=str_replace("Apakah ","",$kriteriatampil);
												$kriteriatampil3=str_replace("?","",$kriteriatampil2);
												echo "<td>".$no2.".".$no3.". ".$kriteriatampil3."</td>
												<td rowspan='".$jumkriteria."'><textarea name='standar_$el[id]' id='bukti$el[id]' rows='".($jumkriteria*2)."' class='form-control' placeholder='isikan standar industri atau tempat kerja' disabled>$jjw0[standar]</textarea>
												</td><td><label>";
												echo "<input type='radio' class='minimal' name='pencapaian_$kr[id]' id='options1c$kr[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
												echo " Ya&nbsp;&nbsp;&nbsp;
												</label></td><td>
												<label>";
												echo "<input type='radio' class='minimal' name='pencapaian_$kr[id]' id='options2c1$kr[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo" disabled>";
												echo " Tidak&nbsp;&nbsp;&nbsp;
												</label></td>
												<td><textarea name='penilaian_lanjut_$kr[id]' id='penilaian_lanjut_$kr[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea></td></tr>";	
											}else{
												$kriteriatampil=str_replace("Anda",$rowAgen['nama'],$kr['kriteria']);
												$kriteriatampil2=str_replace("Apakah ","",$kriteriatampil);
												$kriteriatampil3=str_replace("?","",$kriteriatampil2);
												echo "<tr><td>".$no2.".".$no3.". ".$kriteriatampil3."</td>
												<td><label>";
												echo "<input type='radio' class='minimal' name='pencapaian_$kr[id]' id='options1c$kr[id]' value='K'";if ($jjw0['pencapaian']=="K"){echo "checked";} echo" disabled>";
												echo " Ya&nbsp;&nbsp;&nbsp;
												</label></td><td>
												<label>";
												echo "<input type='radio' class='minimal' name='pencapaian_$kr[id]' id='options2c1$kr[id]' value='BK'";if ($jjw0['pencapaian']=="BK"){echo "checked";} echo" disabled>";
												echo " Tidak&nbsp;&nbsp;&nbsp;
												</label></td>
												<td><textarea name='penilaian_lanjut_$kr[id]' id='penilaian_lanjut_$kr[id]' class='form-control' placeholder='isikan penilaian lanjut alasan kenapa belum kompeten (bila belum kompeten)' disabled>$jjw0[penilaian_lanjut]</textarea></td></tr>";
											}
											$no3++;
										}	
										$no2++;
									}
									echo "</tbody>
									</table>";
									$no++;
								}
								//echo "</div>";
							}
							$sqlgetkeputusan="SELECT * FROM `asesmen_ia01` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]' AND `id_kelompokpekerjaan`='$gtu[id]'";
							$getkeputusan=$conn->query($sqlgetkeputusan);
							$getk=$getkeputusan->fetch_assoc();
							echo "<div class='box-footer'>
								<div class='col-md-12'>
									<label class='text-yellow'>
										Umpan Balik untuk Asesi : 
									</label><br>
									<textarea name='umpanbalik$gtu[id]' id='umpanbalik$gtu[id]' class='form-control' placeholder='isikan umpan balik untuk asesi' disabled>$getk[umpan_balik]</textarea><br>
									<button type='submit' class='btn btn-success pull-right' name='simpan'>Simpan</button><hr>
								</div>
							</div>";
							//=================================
						}
						$sqlgetkeputusanasr="SELECT * FROM `asesmen_ia01asesor` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
						$getkeputusanasr=$conn->query($sqlgetkeputusanasr);
						$jjwr=$getkeputusanasr->fetch_assoc();

						echo "<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='2'>Rekomendasi:</td><td><input type='radio' name='rekomendasi' id='rekomendasi1' value='K' ";if ($jjwr['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan <b>KOMPETEN</b></td></td></tr>
						<tr><td><input type='radio' name='rekomendasi' id='rekomendasi2' value='BK' ";if ($jjwr['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan <b>BELUM KOMPETEN</b> pada:<br>
						<label>Kelompok Pekerjaan</label><input type='text' name='kelompokbkrekom' class='form-control'";if (!empty($jjwr['kelompokbkrekom'])){echo " value='".$jjwr['kelompokbkrekom']."'";} echo " disabled/><br>
						<label>Unit</label><input type='text' name='unitbkrekom' class='form-control'";if (!empty($jjwr['unitbkrekom'])){echo " value='".$jjwr['unitbkrekom']."'";} echo " disabled/><br>
						<label>Elemen</label><input type='text' name='elemenbkrekom' class='form-control'";if (!empty($jjwr['elemenbkrekom'])){echo " value='".$jjwr['elemenbkrekom']."'";} echo " disabled/><br>
						<label>KUK</label><input type='text' name='kukbkrekom' class='form-control'";if (!empty($jjwr['kukbkrekom'])){echo " value='".$jjwr['kukbkrekom']."'";} echo " disabled/><br></td></tr>
						</table>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$rowAgen[nama]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
					// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
					$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
					$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
					$jumspesimenttd=$cekspesimentandatangan->num_rows;
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";
					//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='col-md-4 col-sm-12 col-xs-12'>
							<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<a href='../asesor/form-fr-ia-01-2023.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary form-control'>Unduh Form Hasil</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
							<button type='submit' class='btn btn-success form-control' name='simpan'>Selesai & Simpan Jawaban</button>
					</div>
				  </div>
				</form>			
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.IA.03
elseif ($_GET['module']=='form-ia-03'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqlgetasesordata="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
	$getasesordata=$conn->query($sqlgetasesordata);
	$asr=$getasesordata->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.IA.03
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.IA.03</li>
		  </ol>
		</section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				// input tanggapan pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
						$posttanggapan='tanggapan'.$gpp2['id'];
						$sqlcekjawaban2="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
						$cekjawaban2=$conn->query($sqlcekjawaban2);
						$jjw2=$cekjawaban2->fetch_assoc();
						$jumia02jwb=$cekjawaban2->num_rows;
						if($jumia02jwb>0){
							$sqlinputak01="UPDATE `asesmen_ia03` SET `tanggapan`='".$_POST[$posttanggapan]."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						}else{
							$posttanggapan='tanggapan'.$gpp2['id'];
							$postrekomendasi='rekomendasi'.$gpp2['id'];
							if (empty($_POST[$posttanggapan])){
								$posttanggapanx="";
							}else{
								$posttanggapanx=$_POST[$posttanggapan];
							}
							if (empty($_POST[$postrekomendasi])){
								$postrekomendasix="";
							}else{
								$postrekomendasix=$_POST[$postrekomendasi];
							}
							$sqlinputak01="INSERT INTO `asesmen_ia03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `tanggapan`, `rekomendasi`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','$posttanggapanx','$postrekomendasix')";
							$conn->query($sqlinputak01);
						}
						//}
					}
				}
				$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia03`='$_POST[umpan_balik_ia03]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tanggapan Pertanyaan Pendukung Observasi oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Tanggapan Pertanyaan Pendukung Observasi untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				// input tanggapan pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
						$posttanggapan='tanggapan'.$gpp2['id'];
						$sqlcekjawaban2="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
						$cekjawaban2=$conn->query($sqlcekjawaban2);
						$jjw2=$cekjawaban2->fetch_assoc();
						$jumia02jwb=$cekjawaban2->num_rows;
						if($jumia02jwb>0){
							$sqlinputak01="UPDATE `asesmen_ia03` SET `tanggapan`='".$_POST[$posttanggapan]."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						}else{
							$posttanggapan='tanggapan'.$gpp2['id'];
							$postrekomendasi='rekomendasi'.$gpp2['id'];
							if (empty($_POST[$posttanggapan])){
								$posttanggapanx="";
							}else{
								$posttanggapanx=$_POST[$posttanggapan];
							}
							if (empty($_POST[$postrekomendasi])){
								$postrekomendasix="";
							}else{
								$postrekomendasix=$_POST[$postrekomendasi];
							}
							$sqlinputak01="INSERT INTO `asesmen_ia03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `tanggapan`, `rekomendasi`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','$posttanggapanx','$postrekomendasix')";
							$conn->query($sqlinputak01);
						}
						//}
					}
				}
				$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia03`='$_POST[umpan_balik_ia03]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tanggapan Pertanyaan Pendukung Observasi oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Tanggapan Pertanyaan Pendukung Observasi untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				// input tanggapan pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
						$posttanggapan='tanggapan'.$gpp2['id'];
						$sqlcekjawaban2="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
						$cekjawaban2=$conn->query($sqlcekjawaban2);
						$jjw2=$cekjawaban2->fetch_assoc();
						$jumia02jwb=$cekjawaban2->num_rows;
						if($jumia02jwb>0){
							$sqlinputak01="UPDATE `asesmen_ia03` SET `tanggapan`='".$_POST[$posttanggapan]."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						}else{
							$posttanggapan='tanggapan'.$gpp2['id'];
							$postrekomendasi='rekomendasi'.$gpp2['id'];
							if (empty($_POST[$posttanggapan])){
								$posttanggapanx="";
							}else{
								$posttanggapanx=$_POST[$posttanggapan];
							}
							if (empty($_POST[$postrekomendasi])){
								$postrekomendasix="";
							}else{
								$postrekomendasix=$_POST[$postrekomendasi];
							}
							$sqlinputak01="INSERT INTO `asesmen_ia03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `tanggapan`, `rekomendasi`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','$posttanggapanx','$postrekomendasix')";
							$conn->query($sqlinputak01);
						}
						//}
					}
				}
				$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia03`='$_POST[umpan_balik_ia03]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tanggapan Pertanyaan Pendukung Observasi oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Tanggapan Pertanyaan Pendukung Observasi untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				// input tanggapan pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
						$posttanggapan='tanggapan'.$gpp2['id'];
						$sqlcekjawaban2="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
						$cekjawaban2=$conn->query($sqlcekjawaban2);
						$jjw2=$cekjawaban2->fetch_assoc();
						$jumia02jwb=$cekjawaban2->num_rows;
						if($jumia02jwb>0){
							$sqlinputak01="UPDATE `asesmen_ia03` SET `tanggapan`='".$_POST[$posttanggapan]."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						}else{
							$posttanggapan='tanggapan'.$gpp2['id'];
							$postrekomendasi='rekomendasi'.$gpp2['id'];
							if (empty($_POST[$posttanggapan])){
								$posttanggapanx="";
							}else{
								$posttanggapanx=$_POST[$posttanggapan];
							}
							if (empty($_POST[$postrekomendasi])){
								$postrekomendasix="";
							}else{
								$postrekomendasix=$_POST[$postrekomendasi];
							}
							$sqlinputak01="INSERT INTO `asesmen_ia03`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `tanggapan`, `rekomendasi`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','$posttanggapanx','$postrekomendasix')";
							$conn->query($sqlinputak01);
						}
						//}
					}
				}
				$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia03`='$_POST[umpan_balik_ia03]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tanggapan Pertanyaan Pendukung Observasi oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan untuk <b>Tanggapan Pertanyaan Pendukung Observasi untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
			}
		}
	}
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	$tgl_sekarang=date("Y-m-d");
	if ($tgl_sekarang>=$jd['tgl_asesmen']){
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				  <!-- form start -->
					<div class='box-body'>
						<h2>FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI</h2>
						<form role='form' method='POST' enctype='multipart/form-data'>
						<table id='example9' class='table table-bordered table-striped'>
							<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
							<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
							<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
							<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
							<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$_SESSION[namalengkap]</td></tr>
							<tr><td width='25%'>Tanggal</td><td colspan='2'>$tanggalasesmen</td></tr>
						</table>
						<table id='example9' class='table table-bordered table-striped'>
							<tr><th>PANDUAN BAGI ASESOR</th></tr>
							<tr><td><ul>
							<li>Formulir ini diisi pada saat asesor akan melakukan asesmen dengan metode observasi demonstrasi</li>
							<li>Pertanyaan dibuat dengan tujuan untuk menggali, dapat berisi pertanyaan yang berkaitan dengan dimensi kompetensi, batasan variabel dan aspek kritis.</li>
							<li>Tanggapan asesi dapat ditulis pada kolom tanggapan, atau dapat langsung mengisi respon dengan ya atau tidak</li>
							</ul></td></tr>
						</table>";
						echo "<h2>Passing Grade : <b>$sk[skormin_ia03]</b></h2>";
						echo "<table id='example9' class='table table-bordered table-striped'>";
						$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
						$jumunitnya0=$getunitkompetensi->num_rows;
						$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
						$noku=1;
						//while unitkompetensi ==================================================================
						while ($unk=$getunitkompetensi->fetch_assoc()){
							if ($noku===1){
								echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
								echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
							}else{
								echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
								echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
							}
							$noku++;
						}
						//end while unitkompetensi =============================================
						echo "</table>
						<table id='example9' class='table table-bordered table-striped'>
						<thead><tr><th colspan='2'>Pertanyaan</th><th>Rekomendasi</th></tr></thead>
						<tbody>";
						// pertanyaan pendukung observasi
						$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
						$nopp=1;
						while ($unkb=$getunitkompetensib->fetch_assoc()){
							$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
							$getpertanyaan=$conn->query($sqlgetpertanyaan);
							while ($gpp=$getpertanyaan->fetch_assoc()){
								if (!empty($gpp['pertanyaan'])){
									$sqlcekjawaban="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp[id]'";
									$cekjawaban=$conn->query($sqlcekjawaban);
									$jjw=$cekjawaban->fetch_assoc();
									echo "<tr><td>$nopp.</td><td>".$gpp['pertanyaan']."</td><td rowspan='2'>
									<input type='radio' name='rekomendasi$gpp[id]' id='rekomendasi$gpp[id]1' value='K' ";if ($jjw['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Kompeten<br>
									<input type='radio' name='rekomendasi$gpp[id]' id='rekomendasi$gpp[id]2' value='BK' ";if ($jjw['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Belum Kompeten</td></tr>
									<tr><td colspan='2'>Tanggapan:<br>
									<textarea class='form-control' name='tanggapan$gpp[id]'>";if (!empty($jjw['tanggapan'])){echo $jjw['tanggapan'];}else{echo "";} echo "</textarea>
									</td></tr>";
									$nopp++;
								}
							}
						}
						echo "</tbody></table>";
						$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
						$getkeputusan=$conn->query($sqlgetkeputusan);
						$getk=$getkeputusan->fetch_assoc();
						echo "<div class='col-md-12'>
						<label><b>Umpan Balik Asesi :</b></label><br />
						<textarea class='form-control' name='umpan_balik_ia03'>";
						if (!empty($getk['umpan_balik_ia03'])){echo $getk['umpan_balik_ia03'];}else{echo "";}
						echo "</textarea>
						</div>";
						// cek tandatangan digital
						$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
						$iddokumen=md5($url);
						$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
						$cektandatangan=$conn->query($sqlcektandatangan);
						$jumttd=$cektandatangan->num_rows;
						$ttdx=$cektandatangan->fetch_assoc();
						if ($jumttd>0){
							echo "<div class='col-md-12'>
										<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
										<br/>
										<img src='$ttdx[file]' width='400px'/>
										<br/>
								  </div>";
						}
						//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
						// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
						$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
						$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
						$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
						$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
						$jumspesimenttd=$cekspesimentandatangan->num_rows;
						$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
						echo "<div class='col-md-12'>
							<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
							<br/><img src='$spesimenttdx[file]' width='400px'/>
							<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
							<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
						</div>";
						//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
						echo "<div class='col-md-12'>
							<label class='' for=''>Tanda Tangan:</label>
							<br/>
							<div id='sig' ></div>
							<br/>
							<button id='clear'>Hapus Tanda Tangan</button>
							<textarea id='signature64' name='signed' style='display: none'></textarea>
						</div>
						<script type='text/javascript'>
							var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
							$('#clear').click(function(e) {
								e.preventDefault();
								sig.signature('clear');
								$('#signature64').val('');
							});
						</script></div>";
						echo "<div class='box-footer bg-black'>
							<div class='col-md-6 col-sm-12 col-xs-12'>
									<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
							</div>
							<div class='col-md-6 col-sm-12 col-xs-12'>
									<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
							</div>
						</div>
					</form>			
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
	}else{
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				<h2><font color='red'>Maaf, formulir ini belum bisa Anda akses sebelum tanggal Asesmen</font></h2>
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
	}
}
// Bagian Daftar Instruksi Terstruktur FORM FR IA 04 A Versi 2023 ==========================================================================================================
elseif ($_GET['module']=='fr-ia-04a'){
	$id_asesi=addslashes($_SESSION['namauser']);
	$id_jadwal=addslashes($_GET['idj']);
	$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getasesmen=$conn->query($sqlgetasesmen);
	$gasm=$getasesmen->fetch_assoc();
	$id_asesmen=$gasm['id'];
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
	$asesi=$conn->query($sqlasesi);
	$as=$asesi->fetch_assoc();
	$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
	$jadwal=$conn->query($sqljadwal);
	$jdq=$jadwal->fetch_assoc();
	$tgl_asesmen=tgl_indo($jdq['tgl_asesmen']);
	// simpan jawaban
	if( isset( $_REQUEST['simpan'] )){
		function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
		$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
			if(isset($_POST['spesimenttd'])){
				$filespesimen=$_POST['spesimenx'];
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.04A. DIT - DAFTAR INSTRUKSI TERSTRUKTUR (PENJELASAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA*)','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
				$conn->query($sqlinputdigisign);
			}
		}else{
			$image_parts = explode(";base64,", $_POST['signed']); 
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
			$file = $image_base64['path'] . $image_base64['filename'];
			file_put_contents($file, $image_base64);
			$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$iddokumen=md5($url);
			$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
			$alamatip=$_SERVER['REMOTE_ADDR'];
			$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.04A. DIT - DAFTAR INSTRUKSI TERSTRUKTUR (PENJELASAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA*)','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
			$conn->query($sqlinputdigisign);
		}
		echo "<div class='alert alert-success alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-check'></i> Daftar Instruksi Terstruktur oleh Asesor berhasil disimpan</h4>
		Terimakasih, Anda telah melakukan persetujuan <b>Daftar Instruksi Terstruktur, dan tanda tangan telah ditambahkan</b></div>";

	}
	echo "<!-- Content Header (Page header) -->
	<section class='content-header'>
		<h1>
		Daftar Instruksi Terstruktur
		<small>Skema</small>
		</h1>
		<ol class='breadcrumb'>
		<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
		<li class='active'>Daftar Instruksi Terstruktur (DIT)</li>
		</ol>
	</section>
	<!-- Main content -->
	<section class='content'>
		<div class='row'>
		<div class='col-xs-12'>
			<div class='box'>
			<div class='box-header'>
				<h3 class='box-title'>FR.IA.04A. DIT - DAFTAR INSTRUKSI TERSTRUKTUR (PENJELASAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA*)</h3>
			</div>
			<!-- /.box-header -->
			<div class='box-body'>
			<form name='frm' method='POST' role='form' enctype='multipart/form-data'>";
			$sqlgetskemanya="SELECT * FROM `skema_kkni` WHERE `id`='$gasm[id_skemakkni]'";
			$getskemanya=$conn->query($sqlgetskemanya);
			$gskx=$getskemanya->fetch_assoc();
			echo "<table id='example9' class='table table-bordered table-striped'>
			<input type='hidden' name='id_skema' value='$gasm[id_skemakkni]'/>
			<thead><tr><th rowspan='2'><b>Skema Sertifikasi</b></th><th><b>Judul Skema</b></th><th>$gskx[judul]</th></tr>
			<tr><th><b>Nomor</b></th><th>$gskx[kode_skema]</th></tr>
			<tr><th colspan='2'><b>TUK</b></th><th>Sewaktu/Tempat Kerja/Mandiri**</th></tr>";
			$noasr=1;
			$asesortampil='';
			$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
			while ($gas=$getasesor->fetch_assoc()){
				$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
				$asesor=$conn->query($sqlasesor);
				$asr0=$asesor->fetch_assoc();
				if (!empty($asr0['gelar_depan'])){
					if (!empty($asr0['gelar_blk'])){
						$namaasesor=$asr0['gelar_depan']." ".$asr0['nama'].", ".$asr0['gelar_blk'];
					}else{
						$namaasesor=$asr0['gelar_depan']." ".$asr0['nama'];
					}
				}else{
					if (!empty($asr0['gelar_blk'])){
						$namaasesor=$asr0['nama'].", ".$asr0['gelar_blk'];
					}else{
						$namaasesor=$asr0['nama'];
					}
				}
				$noregasesor=$asr0['no_induk'];
				$namaasesor=$noasr.'. '.$namaasesor;
				$noregasesor=$noasr.'. '.$noregasesor;
				if($noasr<2){
					$asesortampil=$namaasesor;
				}else{
					$asesortampil=$asesortampil."<br/>".$namaasesor;
				}
				$noasr++;
			}
			echo "<tr><th colspan='2'><b>Nama Asesor</b></th><th>$asesortampil</th></tr>
			<tr><th colspan='2'><b>Nama Asesi</b></th><th>$as[nama]</th></tr>
			<tr><th colspan='2'><b>Tanggal</b></th><th>$tgl_asesmen</th></tr>
			</thead>
			</table>
			<div style='overflow-x:auto;'>
			<table id='example9' class='table table-bordered table-striped'>
				<thead><tr bgcolor='#D8D8D8'><th><b>PANDUAN BAGI ASESOR</b></th></tr></thead>
				<tbody><tr bgcolor='#D8D8D8'><th><ul>
					<li>Tentukan proyek singkat atau kegiatan terstruktur lainnya yang harus dipersiapkan dan dipresentasikan oleh asesi.</li>
					<li>Proyek singkat atau kegiatan terstruktur lainnya dibuat untuk keseluruhan unit kompetensi dalam Skema Sertifikasi atau untuk masing-masing kelompok pekerjaan.</li>
					<li>Kumpulkan hasil proyek singkat atau kegiatan terstruktur lainnya sesuai dengan hasil keluaran yang telah ditetapkan.</li>
				</ul></th></tr></tbody>
			</table>
			</div>";
				$sqlgetkelker="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$gasm[id_skemakkni]' ORDER BY `id` ASC";
				$getkelker=$conn->query($sqlgetkelker);
				$jumkelkerx=$getkelker->num_rows;
				if($jumkelkerx>0){
					$nokk=1;
					while ($gtu=$getkelker->fetch_assoc()){
						$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
						$unitkelker=$conn->query($sqlunitkelker);
						$jumkelker=$unitkelker->num_rows;
						$jumkolomkelker=$jumkelker+1;
						$noel=1;
						echo "<hr><div style='overflow-x:auto;'>
						<table id='example9' class='table table-bordered table-striped'>
						<tbody><tr><th rowspan='".$jumkolomkelker."' class='align-middle text-center'>Kelompok Pekerjaan $gtu[judul_pekerjaan]
						<input type='hidden' name='kelompokpekerjaan_$gtu[id]' value='$gtu[id]'></td><th>No.</th><th>Kode Unit</th><th>Judul Unit</th></tr>";
						$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
						$getkelkerja=$conn->query($sqlgetkelkerja);
						while ($gelx=$getkelkerja->fetch_assoc()){
							$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
							$getunitnya=$conn->query($sqlgetunitnya);
							$gunt=$getunitnya->fetch_assoc();
							echo "<tr><td>$noel</td><td>$gunt[kode_unit]</td><td>$gunt[judul]</td></tr>";
							$noel++;
						}
						echo "</tbody>
						</table>";
						// Get Datanya
						$sqlgetia04skema="SELECT * FROM `skema_DIT` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
						$getia04skema=$conn->query($sqlgetia04skema);
						$jumia04=$getia04skema->num_rows;
						if($jumia04>0){
							$gia04=$getia04skema->fetch_assoc();
							echo "<div style='overflow-x:auto;'>
							<table id='example9' class='table table-bordered table-striped'>
							<tbody><tr><td rowspan='4' class='align-top text-left' width='25%'><b>Hal yang harus disiapkan atau dilakukan atau dihasilkan untuk suatu proyek singkat/ kegiatan terstruktur</b></td><td><b><em>SITUATION (S)</em></b>:<p>$gia04[situation]</p></td></tr>
							<tr><td><b><em>TASK (T)</em></b>: <p>$gia04[task]</p></td></tr>
							<tr><td><b><em>ACTION (A)</em></b>: <p>$gia04[action]</p></td></tr>
							<tr><td><b><em>RESULT (R)</em></b>: <p>$gia04[result]</p></td></tr>
							<tr><td class='align-top text-left'><b>Hal yang perlu didemonstrasikan/ dipresentasikan</b></td><td><p>$gia04[demonstration]</p></td></tr>";
							echo"</tbody><tbody>";	
						}else{
							echo "<div style='overflow-x:auto;'>
							<table id='example9' class='table table-bordered table-striped'>
							<tbody><tr><td rowspan='4' class='align-top text-left' width='25%'><b>Hal yang harus disiapkan atau dilakukan atau dihasilkan untuk suatu proyek singkat/ kegiatan terstruktur</b></td><td><b><em>SITUATION (S)</em></b>:<p>[ belum diinput ]</p></td></tr>
							<tr><td><b><em>TASK (T)</em></b>: <p>[ belum diinput ]</p></td></tr>
							<tr><td><b><em>ACTION (A)</em></b>: <p>[ belum diinput ]</p></td></tr>
							<tr><td><b><em>RESULT (R)</em></b>: <p>[ belum diinput ]</p></td></tr>
							<tr><td class='align-top text-left'><b>Hal yang perlu didemonstrasikan/ dipresentasikan</b></td><td><p>[ belum diinput ]</p></td></tr>";
							echo"</tbody><tbody>";
						}
						echo "</tbody></table>
						</div>";
						$nokk++;
					}
					$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
					$getkeputusan=$conn->query($sqlgetkeputusan);
					$getk=$getkeputusan->fetch_assoc();
					echo "<div class='box-footer'>
						<div class='col-md-12'>
							<label class='text-yellow'>
								Umpan Balik untuk Asesi : 
							</label><br>
							<textarea name='umpanbalik' id='umpanbalik' class='form-control' placeholder='isikan umpan balik untuk asesi' disabled>$getk[umpan_balik_ia04a]</textarea>
						</div>
					</div>";
				}else{
					echo "<font color='red'><b>Maaf, kelompok Pekerjaan belum diinput, silahkan input kelompok pekerjaan di menu skema kompetensi</b></font>";
				}
				// cek tandatangan digital
				$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
				$cektandatangan=$conn->query($sqlcektandatangan);
				$jumttd=$cektandatangan->num_rows;
				$ttdx=$cektandatangan->fetch_assoc();
				if ($jumttd>0){
					echo "<div class='col-md-12'>
								<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
								<br/>
								<img src='../$ttdx[file]' width='400px'/>
								<br/>
							</div>";
				}
				//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
				// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 02
				$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el";
				$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$_SESSION[namalengkap]' AND `url_ditandatangani` LIKE '$urltandatangan%' ORDER BY `id` DESC";
				$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
				$jumspesimenttd=$cekspesimentandatangan->num_rows;
				if($jumspesimenttd>0){
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";	
				}
				//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
				echo "<div class='col-md-12'>
					<label class='' for=''>Tanda Tangan:</label>
					<br/>
					<div id='sig' ></div>
					<br/>
					<button id='clear'>Hapus Tanda Tangan</button>
					<textarea id='signature64' name='signed' style='display: none'></textarea>
				</div>
				<script type='text/javascript'>
					var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
					$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$('#signature64').val('');
					});
				</script></div>";
				
				echo "<div class='box-footer'>
						<div class='col-md-4 col-sm-12 col-xs-12'>
					<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
				</div>
				<div class='col-md-4 col-sm-12 col-xs-12'>
					<a href='../asesor/form-fr-ia-04a-2023.php?ida=$id_asesi&idj=$id_jadwal' class='btn btn-primary form-control'>Unduh Form IA.04.A</a>
				</div>
				<div class='col-md-4 col-sm-12 col-xs-12'>
					<input type='submit' class='btn btn-success form-control' name='simpan' value='Simpan'/>
				</div>
			</div>
			</form>
		</div>
		</div>
	</section>";
}
// Bagian Daftar Instruksi Terstruktur FORM FR IA 04 B Versi 2023 ==========================================================================================================
elseif ($_GET['module']=='fr-ia-04b'){
	$id_asesi=addslashes($_SESSION['namauser']);
	$id_jadwal=addslashes($_GET['idj']);
	$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getasesmen=$conn->query($sqlgetasesmen);
	$gasm=$getasesmen->fetch_assoc();
	$id_asesmen=$gasm['id'];
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$gasm[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
	$asesi=$conn->query($sqlasesi);
	$as=$asesi->fetch_assoc();
	$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
	$jadwal=$conn->query($sqljadwal);
	$jdq=$jadwal->fetch_assoc();
	$tgl_asesmen=tgl_indo($jdq['tgl_asesmen']);
	// simpan data
	if( isset( $_REQUEST['simpan'] )){
		function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
		$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
			if(isset($_POST['spesimenttd'])){
				$filespesimen=$_POST['spesimenx'];
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.04B. PENILAIAN PROYEK SINGKAT ATAU KEGIATAN TERSTRUKTUR LAINNYA','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
				$conn->query($sqlinputdigisign);
			}
			$sqlgetunit2="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$gasm[id_skemakkni]' ORDER BY `id` ASC";
			$getunit2=$conn->query($sqlgetunit2);
			$nokkp=1;
			$id_skemakkni=$_POST['id_skema'];
			while ($gtu2a=$getunit2->fetch_assoc()){
				$post_kelompokpekerjaan="kelompokpekerjaan_".$gtu2a['id'];
				$POSTkelompokpekerjaan=$_POST[$post_kelompokpekerjaan];
				$post_pertanyaan="pertanyaan_".$gtu2a['id'];
				$POSTpertanyaan=addslashes($_POST[$post_pertanyaan]);
				$post_tanggapan="tanggapan_".$gtu2a['id'];
				$POSTtanggapan=addslashes($_POST[$post_tanggapan]);
				$post_kesesuaian="kesesuaian_".$gtu2a['id'];
				$POSTkesesuaian=addslashes($_POST[$post_kesesuaian]);
				$post_penilaian="penilaian_".$gtu2a['id'];
				$POSTpenilaian=addslashes($_POST[$post_penilaian]);
				$sqlgetmapa12="SELECT * FROM `asesmen_ia04b` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen' AND `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$POSTkelompokpekerjaan' ORDER BY `id` ASC";
				$getmapa12=$conn->query($sqlgetmapa12);
				$gtmapa12=$getmapa12->fetch_assoc();
				$jumgtmapa12=$getmapa12->num_rows;
				if ($jumgtmapa12>0){
					$sqlskemamapa1="UPDATE `asesmen_ia04b` SET
						`tanggapan`='$POSTtanggapan'
						WHERE `id`='$gtmapa12[id]'";
					$conn->query($sqlskemamapa1);
				}else{
					//$sqlskemamapa1="INSERT INTO `asesmen_ia04b`(`id_asesi`, `id_asesmen`, `id_skemakkni`, `id_kelompokpekerjaan`, `pertanyaan`, `tanggapan`, `kesesuaian`, `penilaian`) VALUES ('$id_asesi','$id_asesmen','$id_skemakkni', '$POSTkelompokpekerjaan', '$POSTpertanyaan','$POSTtanggapan','$POSTkesesuaian','$POSTpenilaian')";
					//$conn->query($sqlskemamapa1);
				}
			}
		}else{
			$image_parts = explode(";base64,", $_POST['signed']); 
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
			$file = $image_base64['path'] . $image_base64['filename'];
			file_put_contents($file, $image_base64);
			$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$iddokumen=md5($url);
			$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
			$alamatip=$_SERVER['REMOTE_ADDR'];
			$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.04B. PENILAIAN PROYEK SINGKAT ATAU KEGIATAN TERSTRUKTUR LAINNYA','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
			$conn->query($sqlinputdigisign);
			$sqlgetunit2="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$gasm[id_skemakkni]' ORDER BY `id` ASC";
			$getunit2=$conn->query($sqlgetunit2);
			$nokkp=1;
			$id_skemakkni=$_POST['id_skema'];
			while ($gtu2a=$getunit2->fetch_assoc()){
				$post_kelompokpekerjaan="kelompokpekerjaan_".$gtu2a['id'];
				$POSTkelompokpekerjaan=$_POST[$post_kelompokpekerjaan];
				$post_pertanyaan="pertanyaan_".$gtu2a['id'];
				$POSTpertanyaan=addslashes($_POST[$post_pertanyaan]);
				$post_tanggapan="tanggapan_".$gtu2a['id'];
				$POSTtanggapan=addslashes($_POST[$post_tanggapan]);
				$post_kesesuaian="kesesuaian_".$gtu2a['id'];
				$POSTkesesuaian=addslashes($_POST[$post_kesesuaian]);
				$post_penilaian="penilaian_".$gtu2a['id'];
				$POSTpenilaian=addslashes($_POST[$post_penilaian]);
				$sqlgetmapa12="SELECT * FROM `asesmen_ia04b` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen' AND `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$POSTkelompokpekerjaan' ORDER BY `id` ASC";
				$getmapa12=$conn->query($sqlgetmapa12);
				$gtmapa12=$getmapa12->fetch_assoc();
				$jumgtmapa12=$getmapa12->num_rows;
				if ($jumgtmapa12>0){
					$sqlskemamapa1="UPDATE `asesmen_ia04b` SET
						`tanggapan`='$POSTtanggapan'
						WHERE `id`='$gtmapa12[id]'";
					$conn->query($sqlskemamapa1);
				}else{
					//$sqlskemamapa1="INSERT INTO `asesmen_ia04b`(`id_asesi`, `id_asesmen`, `id_skemakkni`, `id_kelompokpekerjaan`, `pertanyaan`, `tanggapan`, `kesesuaian`, `penilaian`) VALUES ('$id_asesi','$id_asesmen','$id_skemakkni', '$POSTkelompokpekerjaan', '$POSTpertanyaan','$POSTtanggapan','$POSTkesesuaian','$POSTpenilaian')";
					//$conn->query($sqlskemamapa1);
				}
			}
		}
		echo "<div class='alert alert-success alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-check'></i> Tanggapan Pertanyaan Daftar Instruksi Terstruktur oleh Asesor berhasil disimpan</h4>
		Terimakasih, Anda telah melakukan persetujuan <b>Tanggapan Pertanyaan Daftar Instruksi Terstruktur untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";

	}
	echo "<!-- Content Header (Page header) -->
	<section class='content-header'>
		<h1>
		Penilaian Daftar Instruksi Terstruktur
		<small>Skema</small>
		</h1>
		<ol class='breadcrumb'>
		<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
		<li class='active'>Soal Daftar Instruksi Terstruktur (DIT)</li>
		</ol>
	</section>";
	// cek triger asesor
	$sqlgettrigersoal="SELECT `id` FROM `asesi_aksessoal` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `jenis_soal`='FR.IA.04B' AND `status`='1'";
	$gettrigersoal=$conn->query($sqlgettrigersoal);
	$jumtriger=$gettrigersoal->num_rows;
	if ($jumtriger>0){
		echo "<!-- Main content -->
		<section class='content'>
			<div class='row'>
			<div class='col-xs-12'>
				<div class='box'>
				<div class='box-header'>
					<h3 class='box-title'>FR.IA.04B. PENILAIAN PROYEK SINGKAT ATAU KEGIATAN TERSTRUKTUR LAINNYA</h3>
				</div>
				<!-- /.box-header -->
				<div class='box-body'>
				<form name='frm' method='POST' role='form' enctype='multipart/form-data'>";
				$sqlgetskemanya="SELECT * FROM `skema_kkni` WHERE `id`='$gasm[id_skemakkni]'";
				$getskemanya=$conn->query($sqlgetskemanya);
				$gskx=$getskemanya->fetch_assoc();
				echo "<table id='example9' class='table table-bordered table-striped'>
				<input type='hidden' name='id_skema' value='$gasm[id_skemakkni]'/>
				<thead><tr><th rowspan='2'><b>Skema Sertifikasi</b></th><th><b>Judul Skema</b></th><th>$gskx[judul]</th></tr>
				<tr><th><b>Nomor</b></th><th>$gskx[kode_skema]</th></tr>
				<tr><th colspan='2'><b>TUK</b></th><th>Sewaktu/Tempat Kerja/Mandiri**</th></tr>";
				$noasr=1;
				$asesortampil='';
				$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
				while ($gas=$getasesor->fetch_assoc()){
					$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
					$asesor=$conn->query($sqlasesor);
					$asr0=$asesor->fetch_assoc();
					if (!empty($asr0['gelar_depan'])){
						if (!empty($asr0['gelar_blk'])){
							$namaasesor=$asr0['gelar_depan']." ".$asr0['nama'].", ".$asr0['gelar_blk'];
						}else{
							$namaasesor=$asr0['gelar_depan']." ".$asr0['nama'];
						}
					}else{
						if (!empty($asr0['gelar_blk'])){
							$namaasesor=$asr0['nama'].", ".$asr0['gelar_blk'];
						}else{
							$namaasesor=$asr0['nama'];
						}
					}
					$noregasesor=$asr0['no_induk'];
					$namaasesor=$noasr.'. '.$namaasesor;
					$noregasesor=$noasr.'. '.$noregasesor;
					if($noasr<2){
						$asesortampil=$namaasesor;
					}else{
						$asesortampil=$asesortampil."<br/>".$namaasesor;
					}
					$noasr++;
				}
				echo "<tr><th colspan='2'><b>Nama Asesor</b></th><th>$asesortampil</th></tr>
				<tr><th colspan='2'><b>Nama Asesi</b></th><th>$as[nama]</th></tr>
				<tr><th colspan='2'><b>Tanggal</b></th><th>$tgl_asesmen</th></tr>
				</thead>
				</table>";
					$sqlgetkelker="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$gasm[id_skemakkni]' ORDER BY `id` ASC";
					$getkelker=$conn->query($sqlgetkelker);
					$jumkelkerx=$getkelker->num_rows;
					if($jumkelkerx>0){
						$nokk=1;
						while ($gtu=$getkelker->fetch_assoc()){
							$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
							$unitkelker=$conn->query($sqlunitkelker);
							$jumkelker=$unitkelker->num_rows;
							$jumkolomkelker=$jumkelker+1;
							$noel=1;
							echo "<hr><div style='overflow-x:auto;'>
							<table id='example9' class='table table-bordered table-striped'>
							<tbody><tr><th rowspan='".$jumkolomkelker."' class='align-middle text-center'>Kelompok Pekerjaan $gtu[judul_pekerjaan]
							<input type='hidden' name='kelompokpekerjaan_$gtu[id]' value='$gtu[id]'></td><th>No.</th><th>Kode Unit</th><th>Judul Unit</th></tr>";
							$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
							$getkelkerja=$conn->query($sqlgetkelkerja);
							while ($gelx=$getkelkerja->fetch_assoc()){
								$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
								$getunitnya=$conn->query($sqlgetunitnya);
								$gunt=$getunitnya->fetch_assoc();
								echo "<tr><td>$noel</td><td>$gunt[kode_unit]</td><td>$gunt[judul]</td></tr>";
								$noel++;
							}
							echo "</tbody>
							</table></div>
							<div style='overflow-x:auto;'>
							<table id='example9' class='table table-bordered table-striped'>
								<thead><tr bgcolor='#D8D8D8'><th><b>PANDUAN BAGI ASESOR</b></th></tr></thead>
								<tbody><tr bgcolor='#D8D8D8'><th><ul>
									<li>Lakukan penilaian pencapaian hasil proyek singkat atau kegiatan terstruktur lainnya melalui presentasi.</li>
									<li>Penilaian dilakukan sesuai dengan <b>IA.04A DIT - Daftar Instruksi Terstruktur (Penjelasan Proyek Singkat/ Kegiatan Terstruktur Lainnya).</b></li>
									<li>Pertanyaan disampaikan oleh asesor pada saat asesi melakukan presentasi proyek singkat/ kegiatan terstruktur lainnya.</li>
									<li>Pertanyaaan dapat dikembangkan oleh asesor berdasarkan dokumen presentasi dan atau hasil presentasi.</li>
									<li>Pertanyaan yang disampaikan untuk pemenuhan pencapaian 5 dimensi kompetensi.</li>
									<li>Isilah kolom lingkup penyajian proyek atau kegiatan terstruktur lainnya sesuai sektor/ sub-sektor/ profesi.</li>
									<li>Berikan keputusan pencapaian berdasarkan kesimpulan jawaban asesi.</li>
								</ul></th></tr></tbody>
							</table></div>";
			
							// Get Datanya
							$sqlgetia04skema="SELECT * FROM `skema_DIT` WHERE `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
							$getia04skema=$conn->query($sqlgetia04skema);
							$jumia04=$getia04skema->num_rows;
							if($jumia04>0){
								echo "<div style='overflow-x:auto;'>
								<table id='example9' class='table table-bordered table-striped'>
								<tbody>";
								echo "<tr><th colspan='4' rowspan='2'>Aspek Penilaian</th><th colspan='2'>Pencapaian</th></tr>";
								echo "<tr><th>Ya</th><th>Tidak</th></tr>";
								echo "<tr><th colspan='2' class='align-top text-left' width='25%'><b>Lingkup Penyajian proyek atau kegiatan terstruktur lainnya</b></th><th><b>Daftar Pertanyaan</b></th><th>Kesesuaian dengan standar kompetensi kerja (unit/elemen/KUK)</th><th></th><th></th></tr>";
								while($gia04=$getia04skema->fetch_assoc()){
									echo "<tr><td>$nokk</td><td class='align-top text-left'>$gia04[demonstration]</td><td>Pertanyaan :<br/>";
									$sqlgetia04bskema="SELECT * FROM `skema_DITpertanyaan` WHERE `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
									$getia04bskema=$conn->query($sqlgetia04bskema);
									$gia04b=$getia04bskema->fetch_assoc();
									$sqlgetia04b="SELECT * FROM `asesmen_ia04b` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen' AND `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
									$getia04b=$conn->query($sqlgetia04b);
									$ia04b=$getia04b->fetch_assoc();
									$jumia04b=$getia04b->num_rows;
									if($jumia04b>0){
										echo "<p>$ia04b[pertanyaan]</p>
										<br/>Tanggapan :<br/><textarea name='tanggapan_$gtu[id]' class='form-control'>$ia04b[tanggapan]</textarea></td>
										<td><p>$ia04b[kesesuaian]</p></td>
										<td><input type='radio' name='penilaian_$gtu[id]' id='penilaian_$gtu[id]1' value='K' required='required'";if ($ia04b['penilaian']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;K</td>
										<td><input type='radio' name='penilaian_$gtu[id]' id='penilaian_$gtu[id]2' value='BK' required='required'";if ($ia04b['penilaian']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;BK</td></tr>";
		
									}else{
										echo "<p>$gia04b[pertanyaan]</p>
										<br/>Tanggapan :<br/><textarea name='tanggapan_$gtu[id]' class='form-control'>$gia04b[tanggapan]</textarea></td>
										<td><p>$gia04b[kesesuaian]</p></td>
										<td><input type='radio' name='penilaian_$gtu[id]' id='penilaian_$gtu[id]1' value='K' required='required'";if ($gia04b['penilaian']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;K</td>
										<td><input type='radio' name='penilaian_$gtu[id]' id='penilaian_$gtu[id]2' value='BK' required='required'";if ($gia04b['penilaian']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;BK</td></tr>";
		
									}
								}
								echo"</tbody></table></div>";	
							}
							$nokk++;
						}
					}else{
						echo "<font color='red'><b>Maaf, kelompok Pekerjaan belum diinput, silahkan input kelompok pekerjaan di menu skema kompetensi</b></font>";
					}
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
								</div>";
					}
					//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
					// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 02
					$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el";
					$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$_SESSION[namalengkap]' AND `url_ditandatangani` LIKE '$urltandatangan%' ORDER BY `id` DESC";
					$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
					$jumspesimenttd=$cekspesimentandatangan->num_rows;
					if($jumspesimenttd>0){
						$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
						echo "<div class='col-md-12'>
							<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
							<br/><img src='$spesimenttdx[file]' width='400px'/>
							<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
							<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
						</div>";	
					}
					//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
				echo "<div class='box-footer'>
						<div class='col-md-4 col-sm-12 col-xs-12'>
						<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
						<a href='../asesor/form-fr-ia-04b-2023.php?ida=$gasm[id_asesi]&idj=$gasm[id_jadwal]' class='btn btn-primary form-control'>Unduh Form IA.04.B</a>
					</div>
					<div class='col-md-4 col-sm-12 col-xs-12'>
						<input type='submit' class='btn btn-success form-control' name='simpan' value='Simpan'/>
					</div>
				</div>
				</form>
			</div>
			</div>
		</section>";
	}else{
		echo "<!-- Main content -->
		<section class='content'>
			<div class='row'>
			<div class='col-xs-12'>
				<div class='box'>
				<div class='box-body'><!-- /.start box-body main-->
					<h2 class='text-red'>Maaf penilaian Daftar Instruksi Terstruktur (DIT) ini belum bisa Anda akses, silahkan hubungi Asesor Anda untuk membuka laman ini</h2>
				</div>
				<!-- /.end box-body main-->
				</div>
				<!-- /.box -->
			</div>
			<!-- /.col -->
			</div>
			<!-- /.row -->
		</section>
		<!-- /.content -->";
	}
}
// Bagian Soal Tertulis Pilihan Ganda FORM-IA-05
elseif ($_GET['module']=='form-ia-05'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	if(isset($sk['skormin_ia05'])){
		$skonminimalia05=$sk['skormin_ia05'];
	}else{
		$skonminimalia05=70;
	}
	// cek triger asesor
	$sqlgettrigersoal="SELECT `id`,`id_paketsoal` FROM `asesi_aksessoal` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `jenis_soal`='FR.IA.05' AND `status`='1'";
	$gettrigersoal=$conn->query($sqlgettrigersoal);
	$jumtriger=$gettrigersoal->num_rows;
	if($jumtriger>0){
		$pktslx=$gettrigersoal->fetch_assoc();
	}
	// cek apakah ada paket soal
	$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$jd[id_skemakkni]'";
	$cekpaketsoal=$conn->query($sqlcekpaketsoal);
	$jumpaketsoal=$cekpaketsoal->num_rows;
	if($jumpaketsoal>0){
		// ===================================== kondisi terdapat paket soal =======================================================
		if (!empty($pktslx['id_paketsoal'])){
			switch($pktslx['id_paketsoal']){
				case "R":
					$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id_skemakkni`='$jd[id_skemakkni]' ORDER BY RAND() LIMIT 1";
					$cekpaketsoal=$conn->query($sqlcekpaketsoal);
					$pkts=$cekpaketsoal->fetch_assoc();
					$id_paketsoal=$pkts['id'];
				break;
				default:
					$id_paketsoal=$pktslx['id_paketsoal'];
				break;
			}

		}
		if(isset($_REQUEST['simpandata'])){
			// cek jumlah percobaan (attempt) menjawab soal
			// proses input data jawaban
			$sqlgetsoal="SELECT * FROM `skema_soalpg` RIGHT JOIN `skema_pertanyaantulispg` ON `skema_soalpg`.`id_soal`=`skema_pertanyaantulispg`.`id` WHERE `skema_soalpg`.`id_paketsoal`='$id_paketsoal' ORDER BY `skema_soalpg`.`id_soal` ASC";
			$getsoal=$conn->query($sqlgetsoal);
			$no=1;
			while ($unk0=$getsoal->fetch_assoc()){
				$varpertanyaan=$unk0['id'];
				$varjawaban="optionsRadios".$unk0['id'];
				if (isset($_POST[$varjawaban])){
					if ($_POST[$varjawaban]==$unk0['kunci_jawaban']){
						$skorjawaban=1;
					}else{
						$skorjawaban=0;
					}
				}else{
					$skorjawaban=0;
				}
				// cek jawaban
				$sqlcekjawaban0="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$unk0[id]' AND `percobaan`='$id_paketsoal'";
				$cekjawaban0=$conn->query($sqlcekjawaban0);
				$cjwb0=$cekjawaban0->fetch_assoc();
				$jcjwb0=$cekjawaban0->num_rows;
				if ($jcjwb0>0){
					if (isset($_POST[$varjawaban])){
						$sqljawabania05="UPDATE `asesmen_ia05` SET `jawaban`='$_POST[$varjawaban]',`skor`='$skorjawaban' WHERE `id`='$cjwb0[id]'";
					}else{
						$sqljawabania05="UPDATE `asesmen_ia05` SET `skor`='$skorjawaban' WHERE `id`='$cjwb0[id]'";
					}
					$conn->query($sqljawabania05);
				}else{
					if (isset($_POST[$varjawaban])){
						$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `percobaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk0[id_unitkompetensi]','$unk0[no_urut]','$varpertanyaan', '$id_paketsoal', '$_POST[$varjawaban]','$skorjawaban')";
					}else{
						$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `percobaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk0[id_unitkompetensi]','$unk0[no_urut]','$varpertanyaan', '$id_paketsoal', NULL,'$skorjawaban')";
					}
					$conn->query($sqljawabania05);
				}
			}
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Tes Tulis Pilihan Ganda untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA','$rowAgen[nama]','$image_base64[path]','$alamatip')";
					$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Tes Tulis Pilihan Ganda untuk Skema $sk[judul].</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
			}
		}
		echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Tes Tertulis Pilihan Ganda (FR.IA.05)
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Tes Tertulis Pilihan Ganda</li>
		  </ol>
		</section>";
		// cek jumlah percobaan (attempt) menjawab soal
		// koreksi IA 05
		$sqlgetia05="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' ORDER BY `id` ASC";
		$getia05=$conn->query($sqlgetia05);
		while($ia05=$getia05->fetch_assoc()){
			$sqlceksoal="SELECT `id`,`kunci_jawaban` FROM `skema_pertanyaantulispg` WHERE `id`='$ia05[id_pertanyaan]'";
			$ceksoal=$conn->query($sqlceksoal);
			$jwb=$ceksoal->fetch_assoc();
			if($ia05['jawaban']==$jwb['kunci_jawaban']){
				$sqlbenerinskor="UPDATE `asesmen_ia05` SET `skor`=1 WHERE `id`='$ia05[id]'";
				$conn->query($sqlbenerinskor);
			}else{
				if ($ia05['skor']==1){
					$sqlbenerinskor="UPDATE `asesmen_ia05` SET `skor`=0 WHERE `id`='$ia05[id]'";
					$conn->query($sqlbenerinskor);
				} 
			}
		}
		//------------------------------------
		if ($jumtriger>0){
			$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
			$cekpaketsoal=$conn->query($sqlcekpaketsoal);
			$pkts=$cekpaketsoal->fetch_assoc();

			echo "<!-- Main content -->
			<section class='content'>
			  <div class='row'>
				<div class='col-xs-12'>
				  <div class='box'>
					<div class='box-body'><!-- /.start box-body main-->
					  <!-- form start -->
					  <form role='form' method='POST' enctype='multipart/form-data'>
						<div class='box-body box-success'>
						<h2>Petunjuk Soal Tes Tertulis Pilihan Ganda</h2>
						<p>
							<ol>
								<li>Asesor memberikan penjelasan tentang proses tes lisan kepada peserta</li>
								<li>Asesor memberikan pertanyaan kepada peserta sesuai DPL yang telah disiapkan</li>
								<li>Peserta menjawab sesuai dengan pertanyaan dari asesor</li>
								<li>Asesor mencatat secara ringkas dan akurat jawaban peserta</li>
								<li>Asesor menilai jawaban peserta sesuai dengan kunci jawaban</li>
								<li>Asesor menentukan hasil tes lisan kompeten atau belum kompeten</li>
							</ol>
						</p>";
						echo "<h1>Kode Soal (Paket Soal) : <b>$pkts[kode_paketsoal] ($pkts[judul_paketsoal])</b></h1>";
						echo "<h2>Passing Grade untuk uji ini adalah: <b>$sk[skormin_ia05]</b></h2>";
	
						// ambil soal dari paket soal
						$sqlgetsoal="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id_soal` ASC, `no_urut` ASC";
						$getsoal=$conn->query($sqlgetsoal);
						$no=1;
						// hitung skor
						//$percobaanjawab2min=$percobaanjawab2-1;
						$sqlgetskor="SELECT SUM(`skor`) AS `skortotal` FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `percobaan`='$id_paketsoal'";
						$getskor=$conn->query($sqlgetskor);
						$gskor=$getskor->fetch_assoc();
						$jumsoal=$getsoal->num_rows;
						$gradenya=($gskor['skortotal']/$jumsoal)*100;
						//if ($jcobajwb2>0 && $gradenya>69.99){
						if ($gradenya >= $skonminimalia05){
							echo "<div class='alert alert-success alert-dismissible'>
							<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
							<h4><i class='icon fa fa-check'></i> TERIMAKASIH ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b></h4>";
							//echo "<h3>Skor Anda : <b>$gradenya</b></h3>";
							echo "</div>";
						}else{
							if($gradenya>0){
								if ($gradenya<$sk['skormin_ia05']){
									echo "<div class='alert alert-warning alert-dismissible'>
									<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
									<h4><i class='icon fa fa-check'></i>ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b> SEBELUMNYA</h4>";
									//echo "<h3>Skor Anda Sebelumnya : <b>$gradenya</b> (Belum memenuhi Passing Grade)</h3>";
									//echo "<h3>Skor Anda Sebelumnya <b>Belum memenuhi Passing Grade</b></h3>";
									//echo "<h2>Silahkan kerjakan ulang, untuk dapat memenuhi passing grade!.</h2>";
									echo "</div>";
								}else{
									echo "<div class='alert alert-success alert-dismissible'>
									<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
									<h4><i class='icon fa fa-check'></i>ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b> SEBELUMNYA</h4>";
									//echo "<h3>Skor Anda Sebelumnya : <b>$gradenya</b></h3>";
									echo "</div>";
								}
							}
							echo "<h2>Soal</h2>";
							echo "<ol>";
							$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
							$getsoal2ps=$conn->query($sqlgetsoal2ps);
							while ($unkps=$getsoal2ps->fetch_assoc()){
								$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
								$getsoal2=$conn->query($sqlgetsoal2);
								$unk=$getsoal2->fetch_assoc();
								// create bank soal di asesi
								// cek jawaban
								$sqlcekjawaban="SELECT `id`,`id_asesi`,`jawaban` FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$unk[id]' ORDER BY `id` DESC";
								$cekjawaban=$conn->query($sqlcekjawaban);
								$cjwb=$cekjawaban->fetch_assoc();
								$jcjwb=$cekjawaban->num_rows;
								echo "<div class='box-body'><li>";
								if (!empty($unk['fotosoal1'])){
									echo "<img src='../foto_soal/$unk[fotosoal1]' width='100%'/><br/>";
								}
								echo "$unk[pertanyaan]";
								if(!empty($unk['fotosoal2'])){
									echo "<br/><img src='../foto_soal/$unk[fotosoal2]' width='100%'/>";
								}
								echo "</li><ul>
								<div class='form-group'>";
								if ($jcjwb>0){
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options1$unk[id]' value='a'";if ($cjwb['jawaban']=='a'){echo " checked";} echo ">
										 $unk[pilihan_a]</div>";
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options2$unk[id]' value='b'";if ($cjwb['jawaban']=='b'){echo " checked";} echo ">
										 $unk[pilihan_b]</div>";
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options3$unk[id]' value='c'";if ($cjwb['jawaban']=='c'){echo " checked";} echo ">
										 $unk[pilihan_c]</div>";
									if (!empty($unk['pilihan_d'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options4$unk[id]' value='d'";if ($cjwb['jawaban']=='d'){echo " checked";} echo ">
											 $unk[pilihan_d]</div>";
									}
									if (!empty($unk['pilihan_e'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options5$unk[id]' value='e'";if ($cjwb['jawaban']=='e'){echo " checked";} echo ">
											 $unk[pilihan_e]</div>";
									}
								}else{
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options1$unk[id]' value='a'>
										 $unk[pilihan_a]</div>
									<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options2$unk[id]' value='b'>
										 $unk[pilihan_b]</div>
									<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options3$unk[id]' value='c'>
										 $unk[pilihan_c]</div>";
									if (!empty($unk['pilihan_d'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options4$unk[id]' value='d'>
											 $unk[pilihan_d]</div>";
									}
									if (!empty($unk['pilihan_e'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options5$unk[id]' value='e'>
											 $unk[pilihan_e]</div>";
									}
								}
								echo "</div></ul>
								</div><!-- /.end box-body soal-->
								<br>";
							}
							echo "</ol>";
							echo "<div class='box-footer'>";
							// cek tandatangan digital
							$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
							$iddokumen=md5($url);
							$sqlcektandatangan="SELECT `id_dokumen`,`file` FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
							$cektandatangan=$conn->query($sqlcektandatangan);
							$jumttd=$cektandatangan->num_rows;
							$ttdx=$cektandatangan->fetch_assoc();
							if ($jumttd>0){
								echo "<div class='col-md-12'>
											<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
											<br/>
											<img src='$ttdx[file]' width='400px'/>
											<br/>
									  </div>";
							}
							//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
							// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
							$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
							$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
							$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
							$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
							$jumspesimenttd=$cekspesimentandatangan->num_rows;
							$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
							echo "<div class='col-md-12'>
								<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
								<br/><img src='$spesimenttdx[file]' width='400px'/>
								<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
								<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
							</div>";
							//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
							echo "<div class='col-md-12'>
								<label class='' for=''>Tanda Tangan:</label>
								<br/>
								<div id='sig' ></div>
								<br/>
								<button id='clear'>Hapus Tanda Tangan</button>
								<textarea id='signature64' name='signed' style='display: none'></textarea>
							</div>
							<script type='text/javascript'>
								var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
								$('#clear').click(function(e) {
									e.preventDefault();
									sig.signature('clear');
									$('#signature64').val('');
								});
							</script>";
							echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
									<a class='btn btn-default' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
								</div>
								<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
									<!--<a href='admin/form-apl-02.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary'>Unduh Form Jawaban</a>-->
									<button type='submit' class='btn btn-success' name='simpandata'>Selesai dan Simpan Jawaban</button>
								</div>
							</div><!-- /.box-footer -->
							</form>";
						}		
					echo "</div>
					<!-- /.end box-body main-->
					</div>
				  <!-- /.box -->
				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</section>
			<!-- /.content -->";
		}else{
			echo "<!-- Main content -->
			<section class='content'>
			  <div class='row'>
				<div class='col-xs-12'>
				  <div class='box'>
					<div class='box-body'><!-- /.start box-body main-->
						<h2 class='text-red'>Maaf Soal ini belum bisa Anda akses, silahkan hubungi Asesor Anda untuk membuka soal ini</h2>
					</div>
					<!-- /.end box-body main-->
				  </div>
				  <!-- /.box -->
				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</section>
			<!-- /.content -->";
		}
		// akhir kondisi terdapat paket soal
	}else{
		// kondisi tidak ada paket soal
		if(isset($_REQUEST['simpandata'])){
			// cek jumlah percobaan (attempt) menjawab soal
			// proses input data jawaban
			$sqlgetsoal="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
			$getsoal=$conn->query($sqlgetsoal);
			$no=1;
			while ($unk0=$getsoal->fetch_assoc()){
				$varpertanyaan=$unk0['id'];
				$varjawaban="optionsRadios".$unk0['id'];
				if (isset($_POST[$varjawaban])){
					if ($_POST[$varjawaban]<>$unk0['kunci_jawaban']){
						$skorjawaban=0;
					}else{
						$skorjawaban=1;
					}
				}else{
					$skorjawaban=0;
				}
				// cek jawaban
				//$sqlcekjawaban0="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$unk[id]' AND `percobaan`='$percobaanjawab'";
				$sqlcekjawaban0="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$unk0[id]'";
				$cekjawaban0=$conn->query($sqlcekjawaban0);
				$cjwb0=$cekjawaban0->fetch_assoc();
				$jcjwb0=$cekjawaban0->num_rows;
				if ($jcjwb0>0){
					if (isset($_POST[$varjawaban])){
						$sqljawabania05="UPDATE `asesmen_ia05` SET `jawaban`='$_POST[$varjawaban]',`skor`='$skorjawaban' WHERE `id`='$cjwb0[id]'";
					}else{
						$sqljawabania05="UPDATE `asesmen_ia05` SET `skor`='$skorjawaban' WHERE `id`='$cjwb0[id]'";
					}
					$conn->query($sqljawabania05);
				}else{
					if (isset($_POST[$varjawaban])){
						//$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `percobaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk[id_unitkompetensi]','$unk[no_urut]','$varpertanyaan','$percobaanjawab','$_POST[$varjawaban]','$skorjawaban')";
						$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk0[id_unitkompetensi]','$unk0[no_urut]','$varpertanyaan','$_POST[$varjawaban]','$skorjawaban')";
					}else{
						//$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `percobaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk[id_unitkompetensi]','$unk[no_urut]','$varpertanyaan','$percobaanjawab',NULL,'$skorjawaban')";
						$sqljawabania05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`, `jawaban`, `skor`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk0[id_unitkompetensi]','$unk0[no_urut]','$varpertanyaan',NULL,'$skorjawaban')";
					}
					$conn->query($sqljawabania05);
				}
			}
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Tes Tulis Pilihan Ganda untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA','$rowAgen[nama]','$image_base64[path]','$alamatip')";
					$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan <b>Tes Tulis Pilihan Ganda untuk Skema $sk[judul].</b><br><b>Tanda Tangan Sukses Diupload</b></div>";
			}
		}
		echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Tes Tertulis Pilihan Ganda (FR.IA.05)
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>Tes Tertulis Pilihan Ganda</li>
		  </ol>
		</section>";
		// cek jumlah percobaan (attempt) menjawab soal
		// cek triger asesor
		$sqlgettrigersoal="SELECT `id` FROM `asesi_aksessoal` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `jenis_soal`='FR.IA.05' AND `status`='1'";
		$gettrigersoal=$conn->query($sqlgettrigersoal);
		$jumtriger=$gettrigersoal->num_rows;
		// koreksi IA 05
		$sqlgetia05="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' ORDER BY `id` ASC";
		$getia05=$conn->query($sqlgetia05);
		while($ia05=$getia05->fetch_assoc()){
			$sqlceksoal="SELECT `id`,`kunci_jawaban` FROM `skema_pertanyaantulispg` WHERE `id`='$ia05[id_pertanyaan]'";
			$ceksoal=$conn->query($sqlceksoal);
			$jwb=$ceksoal->fetch_assoc();
			if($ia05['jawaban']==$jwb['kunci_jawaban']){
				//echo "<font color='green'>Jawaban : <b>$ia05[jawaban]</b> | kunci jawaban : <b>$jwb[kunci_jawaban]</b> | cocok dan benar</font> | Skor : $ia05[skor]<br/>";
			}else{
				if ($ia05['skor']==1){
					$sqlbenerinskor="UPDATE `asesmen_ia05` SET `skor`=0 WHERE `id`='$ia05[id]'";
					$conn->query($sqlbenerinskor);
				} 
			}
		}
		//------------------------------------
		if ($jumtriger>0){
			echo "<!-- Main content -->
			<section class='content'>
			  <div class='row'>
				<div class='col-xs-12'>
				  <div class='box'>
					<div class='box-body'><!-- /.start box-body main-->
					  <!-- form start -->
					  <form role='form' method='POST' enctype='multipart/form-data'>
						<div class='box-body box-success'>
						<h2>Petunjuk Soal Tes Tertulis Pilihan Ganda</h2>
						<p>
							<ol>
								<li>Asesor memberikan penjelasan tentang proses tes lisan kepada peserta</li>
								<li>Asesor memberikan pertanyaan kepada peserta sesuai DPL yang telah disiapkan</li>
								<li>Peserta menjawab sesuai dengan pertanyaan dari asesor</li>
								<li>Asesor mencatat secara ringkas dan akurat jawaban peserta</li>
								<li>Asesor menilai jawaban peserta sesuai dengan kunci jawaban</li>
								<li>Asesor menentukan hasil tes lisan kompeten atau belum kompeten</li>
							</ol>
						</p>";
						echo "<h2>Passing Grade : <b>$sk[skormin_ia05]</b></h2>";
						// ambil 20 soal acak dari bank soal
						if ($pupr>0){
							$sqlgetsoal="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
						}else{
							$sqlgetsoal="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
						}
						$getsoal=$conn->query($sqlgetsoal);
						$no=1;
						// hitung skor
						$sqlgetskor="SELECT SUM(`skor`) AS `skortotal` FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
						$getskor=$conn->query($sqlgetskor);
						$gskor=$getskor->fetch_assoc();
						$jumsoal=$getsoal->num_rows;
						$gradenya=($gskor['skortotal']/$jumsoal)*100;
						if ($gradenya >= $skonminimalia05){
							echo "<div class='alert alert-success alert-dismissible'>
							<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
							<h4><i class='icon fa fa-check'></i> TERIMAKASIH ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b></h4>";
							//echo "<h3>Skor Anda : <b>$gradenya</b></h3>";
							echo "</div>";
						}else{
							if($gradenya>0){
								if ($gradenya<$sk['skormin_ia05']){
									echo "<div class='alert alert-warning alert-dismissible'>
									<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
									<h4><i class='icon fa fa-check'></i>ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b> SEBELUMNYA</h4>";
									//echo "<h3>Skor Anda Sebelumnya : <b>$gradenya</b> (Belum memenuhi Passing Grade)</h3>";
									//echo "<h2>Silahkan kerjakan ulang, untuk dapat memenuhi passing grade!.</h2>";
									echo "</div>";
								}else{
									echo "<div class='alert alert-success alert-dismissible'>
									<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
									<h4><i class='icon fa fa-check'></i>ANDA TELAH MENGERJAKAN SOAL <b>PILIHAN GANDA</b> SEBELUMNYA</h4>";
									//echo "<h3>Skor Anda Sebelumnya : <b>$gradenya</b></h3>";
									echo "</div>";
								}
							}
							echo "<h2>Soal</h2>";
							echo "<ol>";
							$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
							$getsoal2=$conn->query($sqlgetsoal2);
							while ($unk=$getsoal->fetch_assoc()){
								// create bank soal di asesi
								//$sqlbanksoalia05="INSERT INTO `asesmen_ia05`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `no_urut`, `id_pertanyaan`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unk[id_unitkompetensi]','$unk[no_urut]','$unk[id]')";
								//$conn->query($sqlbanksoalia05);
								// cek jawaban
								$sqlcekjawaban="SELECT `id`,`id_asesi`,`jawaban` FROM `asesmen_ia05` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$unk[id]' ORDER BY `id` DESC";
								$cekjawaban=$conn->query($sqlcekjawaban);
								$cjwb=$cekjawaban->fetch_assoc();
								$jcjwb=$cekjawaban->num_rows;
								echo "<div class='box-body'><li>";
								if (!empty($unk['fotosoal1'])){
									echo "<img src='../foto_soal/$unk[fotosoal1]' width='100%'/><br/>";
								}
								echo "$unk[pertanyaan]";
								if(!empty($unk['fotosoal2'])){
									echo "<br/><img src='../foto_soal/$unk[fotosoal2]' width='100%'/>";
								}
								echo "</li><ul>
								<div class='form-group'>";
								if ($jcjwb>0){
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options1$unk[id]' value='a'";if ($cjwb['jawaban']=='a'){echo " checked";} echo ">
										 $unk[pilihan_a]</div>";
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options2$unk[id]' value='b'";if ($cjwb['jawaban']=='b'){echo " checked";} echo ">
										 $unk[pilihan_b]</div>";
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options3$unk[id]' value='c'";if ($cjwb['jawaban']=='c'){echo " checked";} echo ">
										 $unk[pilihan_c]</div>";
									if (!empty($unk['pilihan_d'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options4$unk[id]' value='d'";if ($cjwb['jawaban']=='d'){echo " checked";} echo ">
											 $unk[pilihan_d]</div>";
									}
									if (!empty($unk['pilihan_e'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options5$unk[id]' value='e'";if ($cjwb['jawaban']=='e'){echo " checked";} echo ">
											 $unk[pilihan_e]</div>";
									}
								}else{
									echo "<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options1$unk[id]' value='a'>
										 $unk[pilihan_a]</div>
									<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options2$unk[id]' value='b'>
										 $unk[pilihan_b]</div>
									<div class='radio'>
										<input type='radio' name='optionsRadios$unk[id]' id='options3$unk[id]' value='c'>
										 $unk[pilihan_c]</div>";
									if (!empty($unk['pilihan_d'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options4$unk[id]' value='d'>
											 $unk[pilihan_d]</div>";
									}
									if (!empty($unk['pilihan_e'])){
										echo "<div class='radio'>
											<input type='radio' name='optionsRadios$unk[id]' id='options5$unk[id]' value='e'>
											 $unk[pilihan_e]</div>";
									}
								}
								echo "</div></ul>
								</div><!-- /.end box-body soal-->
								<br>";
							}
							echo "</ol>";
							echo "<div class='box-footer'>";
							// cek tandatangan digital
							$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
							$iddokumen=md5($url);
							$sqlcektandatangan="SELECT `id_dokumen`,`file` FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' ORDER BY `id` DESC";
							$cektandatangan=$conn->query($sqlcektandatangan);
							$jumttd=$cektandatangan->num_rows;
							$ttdx=$cektandatangan->fetch_assoc();
							if ($jumttd>0){
								echo "<div class='col-md-12'>
											<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
											<br/>
											<img src='$ttdx[file]' width='400px'/>
											<br/>
									  </div>";
							}
							//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
							// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
							$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
							$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
							$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
							$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
							$jumspesimenttd=$cekspesimentandatangan->num_rows;
							$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
							echo "<div class='col-md-12'>
								<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
								<br/><img src='$spesimenttdx[file]' width='400px'/>
								<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
								<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
							</div>";
							//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
							echo "<div class='col-md-12'>
								<label class='' for=''>Tanda Tangan:</label>
								<br/>
								<div id='sig' ></div>
								<br/>
								<button id='clear'>Hapus Tanda Tangan</button>
								<textarea id='signature64' name='signed' style='display: none'></textarea>
							</div>
							<script type='text/javascript'>
								var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
								$('#clear').click(function(e) {
									e.preventDefault();
									sig.signature('clear');
									$('#signature64').val('');
								});
							</script>";
							echo "<div align='left' class='col-md-6 col-sm-6 col-xs-6'>
									<a class='btn btn-default' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
								</div>
								<div align='right' class='col-md-6 col-sm-6 col-xs-6'>
									<!--<a href='admin/form-apl-02.php?ida=$_SESSION[namauser]&idj=$_GET[idj]' class='btn btn-primary'>Unduh Form Jawaban</a>-->
									<button type='submit' class='btn btn-success' name='simpandata'>Selesai dan Simpan Jawaban</button>
								</div>
							</div><!-- /.box-footer -->
							</form>";
						}		
					echo "</div>
					<!-- /.end box-body main-->
					</div>
				  <!-- /.box -->
				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</section>
			<!-- /.content -->";
		}else{
			echo "<!-- Main content -->
			<section class='content'>
			  <div class='row'>
				<div class='col-xs-12'>
				  <div class='box'>
					<div class='box-body'><!-- /.start box-body main-->
						<h2 class='text-red'>Maaf Soal ini belum bisa Anda akses, silahkan hubungi Asesor Anda untuk membuka soal ini</h2>
					</div>
					<!-- /.end box-body main-->
				  </div>
				  <!-- /.box -->
				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</section>
			<!-- /.content -->";
		}
		// akhir kondisi tidak ada paket soal
	}
	// akhir cek paket soal
}
// Bagian Input Hasil Asesmen FORM-FR.IA.06
elseif ($_GET['module']=='form-ia-06'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	?>
	<script type="text/javascript">
		function save(){
			var query = $('#formId').serialize();
			var url = "saveia06.php";
			$.post(url, query, function (response) {
			//alert ('Pilihan berhasil tersimpan');
			});
		}
	</script>
	<?php
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.IA.06
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.IA.06</li>
		  </ol>
		</section>";
	if( isset( $_REQUEST['simpan'] ))
	{
		$sqlcekgetak01="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}	
				// input jawaban pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
							$postjawaban='jawaban'.$gpp2['id'];
							$sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$cekjawaban2=$conn->query($sqlcekjawaban2);
							$jjw2=$cekjawaban2->fetch_assoc();
							$POSTpostjawaban=addslashes($_POST[$postjawaban]);
							$sqlinputak01="UPDATE `asesmen_ia06` SET `jawaban`='$POSTpostjawaban' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						//}
					}
				}
				//$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia06`='$_POST[umpan_balik_ia06]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				//$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban Pertanyaan Tertulis Esai oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Jawaban Pertanyaan Tertulis Esai untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				// input jawaban pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
							$postjawaban='jawaban'.$gpp2['id'];
							$sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$cekjawaban2=$conn->query($sqlcekjawaban2);
							$jjw2=$cekjawaban2->fetch_assoc();
							$POSTpostjawaban=addslashes($_POST[$postjawaban]);
							$sqlinputak01="UPDATE `asesmen_ia06` SET `jawaban`='".$POSTpostjawaban."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$conn->query($sqlinputak01);
						//}
					}
				}
				//$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia06`='$_POST[umpan_balik_ia06]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				//$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban Pertanyaan Tertulis Esai oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Jawaban Pertanyaan Tertulis Esai untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				// input jawaban pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
							$postjawaban='jawaban'.$gpp2['id'];
							$sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$cekjawaban2=$conn->query($sqlcekjawaban2);
							$jjw2=$cekjawaban2->fetch_assoc();
							if (isset($_POST[$postjawaban])){
								$postjawabannya=addslashes($_POST[$postjawaban]);
							}else{
								$postjawabannya="";
							}
							$sqlinputak01="INSERT INTO `asesmen_ia06`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `jawaban`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','".$postjawabannya."')";
							$conn->query($sqlinputak01);
						//}
					}
				}
				//$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia06`='$_POST[umpan_balik_ia06]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				//$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban Pertanyaan Tertulis Esai oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan input <b>Jawaban Pertanyaan Tertulis Esai untuk Skema $sk[judul].</b></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				// input jawaban pendukung observasi
				$sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
				$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
				while ($unkb2=$getunitkompetensib2->fetch_assoc()){
					$sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
					$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
					while ($gpp2=$getpertanyaan2->fetch_assoc()){
						//if (!empty($gpp2['pertanyaan'])){
							$postjawaban='jawaban'.$gpp2['id'];
							$sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp2[id]'";
							$cekjawaban2=$conn->query($sqlcekjawaban2);
							$jjw2=$cekjawaban2->fetch_assoc();
							if (isset($_POST[$postjawaban])){
								$postjawabannya=addslashes($_POST[$postjawaban]);
							}else{
								$postjawabannya="";
							}
							$sqlinputak01="INSERT INTO `asesmen_ia06`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `jawaban`) VALUES ('$_SESSION[namauser]','$sk[id]','$_GET[idj]','$unkb2[id]','$gpp2[id]','".$postjawabannya."')";
							$conn->query($sqlinputak01);
						//}
					}
				}
				//$sqlinputak01b="UPDATE `asesi_asesmen` SET `umpan_balik_ia06`='$_POST[umpan_balik_ia06]' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
				//$conn->query($sqlinputak01b);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Jawaban Pertanyaan Tertulis Esai oleh Asesi berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan untuk <b>Jawaban Pertanyaan Tertulis Esai untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b></div>";
			}
		}
	}
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	// cek triger asesor
	$sqlgettrigersoal="SELECT * FROM `asesi_aksessoal` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' AND `id_jadwal`='$_GET[idj]' AND `jenis_soal`='FR.IA.06' AND `status`='1'";
	$gettrigersoal=$conn->query($sqlgettrigersoal);
	$jumtriger=$gettrigersoal->num_rows;
	if ($jumtriger>0){
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'>
				  <!-- form start -->
					<div class='box-body'>
						<h2>FR.IA.06. PERTANYAAN TERTULIS ESAI</h2>
						<form role='form' method='POST' enctype='multipart/form-data'>
						<table id='example9' class='table table-bordered table-striped'>
							<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
							<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
							<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
							<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
							<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$_SESSION[namalengkap]</td></tr>
							<tr><td width='25%'>Tanggal</td><td colspan='2'>$tanggalasesmen</td></tr>
						</table>";
						echo "<h2>Passing Grade : <b>$sk[skormin_ia06]</b></h2>";
						echo "<table id='example9' class='table table-bordered table-striped'>";
						$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
						$jumunitnya0=$getunitkompetensi->num_rows;
						$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
						$noku=1;
						//while unitkompetensi ==================================================================
						while ($unk=$getunitkompetensi->fetch_assoc()){
							if ($noku===1){
								echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
								echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
							}else{
								echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
								echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
							}
							$noku++;
						}
						//end while unitkompetensi =============================================
						echo "</table>
						<table id='example9' class='table table-bordered table-striped'>
						<thead><tr><th colspan='2'>Pertanyaan</th><th>Rekomendasi</th></tr></thead>
						<tbody>";
						// pertanyaan essai
						$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
						$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
						$nopp=1;
						while ($unkb=$getunitkompetensib->fetch_assoc()){
							$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
							$getpertanyaan=$conn->query($sqlgetpertanyaan);
							while ($gpp=$getpertanyaan->fetch_assoc()){
								if (!empty($gpp['pertanyaan'])){
									$sqlcekjawaban="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp[id]'";
									$cekjawaban=$conn->query($sqlcekjawaban);
									$jjw=$cekjawaban->fetch_assoc();
									echo "<tr><td>$nopp.</td><td>".$gpp['pertanyaan']."</td><td rowspan='2'>
									<input type='radio' name='rekomendasi".$gpp['id']."' id='rekomendasi".$gpp['id']."1' value='K' ";if ($jjw['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Kompeten<br>
									<input type='radio' name='rekomendasi".$gpp['id']."' id='rekomendasi".$gpp['id']."2' value='BK' ";if ($jjw['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Belum Kompeten</td></tr>
									<tr><td colspan='2'>Jawaban:<br>
									<textarea class='form-control' id='editor' rows='10' cols='80' name='jawaban$gpp[id]'>";if (!empty($jjw['jawaban'])){echo $jjw['jawaban'];}else{echo "";} echo "</textarea>
									<button type='submit' class='btn btn-success pull-right' name='simpan'>Simpan</button></td></tr>";
									$nopp++;
								}
							}
						}
						echo "</tbody></table>";
						// cek tandatangan digital
						$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
						$iddokumen=md5($url);
						$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
						$cektandatangan=$conn->query($sqlcektandatangan);
						$jumttd=$cektandatangan->num_rows;
						$ttdx=$cektandatangan->fetch_assoc();
						if ($jumttd>0){
							echo "<div class='col-md-12'>
										<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
										<br/>
										<img src='$ttdx[file]' width='400px'/>
										<br/>
								  </div>";
						}
						//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
						// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
						$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
						$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
						$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
						$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
						$jumspesimenttd=$cekspesimentandatangan->num_rows;
						$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
						echo "<div class='col-md-12'>
							<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
							<br/><img src='$spesimenttdx[file]' width='400px'/>
							<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
							<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
						</div>";
						//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
						echo "<div class='col-md-12'>
							<label class='' for=''>Tanda Tangan:</label>
							<br/>
							<div id='sig' ></div>
							<br/>
							<button id='clear'>Hapus Tanda Tangan</button>
							<textarea id='signature64' name='signed' style='display: none'></textarea>
						</div>
						<script type='text/javascript'>
							var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
							$('#clear').click(function(e) {
								e.preventDefault();
								sig.signature('clear');
								$('#signature64').val('');
							});
						</script></div>";
						echo "<div class='box-footer bg-black'>
							<div class='col-md-6 col-sm-12 col-xs-12'>
									<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
							</div>
							<div class='col-md-6 col-sm-12 col-xs-12'>
									<button type='submit' class='btn btn-success form-control' name='simpan'>Selesai & Simpan Jawaban</button>
							</div>
						</div>
					</form>			
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
	}else{
		echo "<!-- Main content -->
		<section class='content'>
		  <div class='row'>
			<div class='col-xs-12'>
			  <div class='box'>
				<div class='box-body'><!-- /.start box-body main-->
					<h2 class='text-red'>Maaf Soal ini belum bisa Anda akses, silahkan hubungi Asesor Anda untuk membuka soal ini</h2>
				</div>
				<!-- /.end box-body main-->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->
		</section>
		<!-- /.content -->";
	}
}
// Bagian Input Hasil Asesmen FORM-FR.IA.07
elseif ($_GET['module']=='form-ia-07'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_GET[ida]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.IA.07
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.IA.07</li>
		  </ol>
		</section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ia07` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		//if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.07. PERTANYAAN LISAN','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan atas Formulir Pertanyaan Lisan tidak berhasil disimpan</h4>
				Maaf, Anda belum melakukan tanda tangan persetujuan atas <b>Jawaban Pertanyaan Lisan untuk Skema $sk[judul].</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.07. PERTANYAAN LISAN','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan atas Keputusan/ Penilaian atas Jawaban Pertanyaan Lisan berhasil disimpan</h4>
				Terimakasih, Anda telah melakukan persetujuan atas <b>Jawaban Pertanyaan Lisan untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		//}
	}
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	echo "<!-- Main content -->
	<section class='content'>
	  <div class='row'>
		<div class='col-xs-12'>
		  <div class='box'>
			<div class='box-body'>
			  <!-- form start -->
				<div class='box-body'>
					<h2>FR.IA.07. PERTANYAAN LISAN</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
						<tr><td width='25%'>Tanggal</td><td colspan='2'>$tanggalasesmen</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><th>PANDUAN BAGI ASESOR</th></tr>
						<tr><td><ul>
						<li>Pertanyaan lisan merupakan jenis bukti tambahan untuk mendukung bukti-bukti yang sudah ada.</li>
						<li>Buatlah pertanyaan lisan yang dapat mencakupi penguatan informasi berdasarkan KUK, batasan variabel, pengetahuan dan ketrampilan esensial, sikap dan aspek kritis.</li>
						<li>Perkiraan jawaban dapat dibuat pada lembar lain.</li>
						<li>Tanggapan/penilaian dapat diisi dengan centang (v) pada kolom K (kompeten) atau BK (belum kompeten). Dibutuhkan jastifikasi profesional asesor untuk memutuskan hal ini.</li>
						</ul></td></tr>
					</table>";
					echo "<h2>Passing Grade : <b>$sk[skormin_ia07]</b></h2>";
					echo "<table id='example9' class='table table-bordered table-striped'>";
					$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
					$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
					$jumunitnya0=$getunitkompetensi->num_rows;
					$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
					$noku=1;
					//while unitkompetensi ==================================================================
					while ($unk=$getunitkompetensi->fetch_assoc()){
						if ($noku===1){
							echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}else{
							echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}
						$noku++;
					}
					//end while unitkompetensi =============================================
					echo "</table>
					<table id='example9' class='table table-bordered table-striped'>";
						echo "<tr><td><b>Instruksi:</b></td><td>
						<ol>
							<li>Ajukan pertanyaan kepada Asesi dari daftar terlampir untuk mengonfirmasi pengetahuan, sebagaimana diperlukan.</li>
							<li>Tempatkan centang di kotak untuk mencerminkan prestasi Asesi (Kompeten 'K' atau Belum Kompeten 'BK').</li>
							<li>Tulis jawaban Asesi secara singkat di tempat yang disediakan untuk setiap pertanyaan.</li>
						</ol></td></tr>";
					echo "</table>
					<table id='example9' class='table table-bordered table-striped'>
					<thead><tr><th>Pertanyaan</th><th>Rekomendasi</th></tr></thead>
					<tbody>";
					// pertanyaan pendukung observasi
					$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
					$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
					$nopp=1;
					while ($unkb=$getunitkompetensib->fetch_assoc()){
						$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanlisan` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
						$getpertanyaan=$conn->query($sqlgetpertanyaan);
						while ($gpp=$getpertanyaan->fetch_assoc()){
							if (!empty($gpp['pertanyaan'])){
								$sqlcekjawaban="SELECT * FROM `asesmen_ia07` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp[id]'";
								$cekjawaban=$conn->query($sqlcekjawaban);
								$jjw=$cekjawaban->fetch_assoc();
								echo "<tr><td><b>Pertanyaan:</b><br/>".$gpp['pertanyaan']."</td><td rowspan='3'>
								<input type='radio' name='rekomendasi$gpp[id]' id='rekomendasi$gpp[id]1' value='K' ";if ($jjw['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Kompeten<br>
								<input type='radio' name='rekomendasi$gpp[id]' id='rekomendasi$gpp[id]2' value='BK' ";if ($jjw['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Belum Kompeten</td></tr>
								<tr><td><b>Jawaban:</b><br/>
								<textarea class='form-control' name='jawaban$gpp[id]' disabled>";if (!empty($jjw['jawaban'])){echo $jjw['jawaban'];}else{echo "";} echo "</textarea>
								</td></tr>";
								$nopp++;
							}
						}
					}
					echo "</tbody></table>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
					// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
					$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
					$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
					$jumspesimenttd=$cekspesimentandatangan->num_rows;
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";
					//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='box-footer bg-black'>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
						</div>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
						</div>
					</div>
				</form>			
			</div>
			<!-- /.box-body -->
		  </div>
		  <!-- /.box -->
		</div>
		<!-- /.col -->
	  </div>
	  <!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.IA.08
elseif ($_GET['module']=='form-ia-08'){
	$_GETida=addslashes($_GET['ida']);
	$_GETidj=addslashes($_GET['idj']);
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_GET[ida]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.IA.08
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.IA.08</li>
		  </ol>
		</section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ia08` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.08. CEKLIS VERIFIKASI PORTOFOLIO','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Keputusan/ Penilaian CEKLIS VERIFIKASI PORTOFOLIO oleh Asesi berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan Persetujuan<b>CEKLIS VERIFIKASI PORTOFOLIO untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.08. CEKLIS VERIFIKASI PORTOFOLIO','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Keputusan/ Penilaian CEKLIS VERIFIKASI PORTOFOLIO oleh Asesi berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan Persetujuan<b>CEKLIS VERIFIKASI PORTOFOLIO untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.08. CEKLIS VERIFIKASI PORTOFOLIO','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Keputusan/ Penilaian CEKLIS VERIFIKASI PORTOFOLIO oleh Asesi berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan Persetujuan<b>CEKLIS VERIFIKASI PORTOFOLIO untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.08. CEKLIS VERIFIKASI PORTOFOLIO','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Keputusan/ Penilaian CEKLIS VERIFIKASI PORTOFOLIO oleh Asesi berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan Persetujuan<b>CEKLIS VERIFIKASI PORTOFOLIO untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}
	}
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	echo "<!-- Main content -->
	<section class='content'>
	  <div class='row'>
		<div class='col-xs-12'>
		  <div class='box'>
			<div class='box-body'>
			  <!-- form start -->
				<div class='box-body'>
					<h2>FR.IA.08. CEKLIS VERIFIKASI PORTOFOLIO</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
						<tr><td width='25%'>Tanggal</td><td colspan='2'>$tanggalasesmen</td></tr>
					</table>
					<table id='example9' class='table table-bordered table-striped'>";
					echo "<tr><td align='left'><b>PANDUAN BAGI ASESOR</b></td></tr>
					<tr><td align='left'><ul>
					<li>Isilah tabel ini sesuai dengan informasi sesuai pertanyaan/pernyataan dalam tabel dibawah ini.</li>
					<li>Beri tanda centang (&#10003;) pada hasil penilaian portfolio berdasarkan aturan bukti.</li>
					</ul></td></tr>";
					echo "</table>";
					echo "<h2>Passing Grade : <b>$sk[skormin_ia08]</b></h2>";
					echo "<table id='example9' class='table table-bordered table-striped'>";
					$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
					$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
					$jumunitnya0=$getunitkompetensi->num_rows;
					$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
					$noku=1;
					//while unitkompetensi ==================================================================
					while ($unk=$getunitkompetensi->fetch_assoc()){
						if ($noku===1){
							echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}else{
							echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}
						$noku++;
					}
					//end while unitkompetensi =============================================
					echo "</table>
					<table id='example9' class='table table-bordered table-striped'>
					<thead>
					<tr><th rowspan='3' colspan='2' align='center' valign='middle'>Dokumen Portfolio</th><th colspan='8'>Aturan Bukti</th></tr>
					<tr><th colspan='2' align='center' valign='middle'>Valid</th><th colspan='2' align='center' valign='middle'>Asli</th><th colspan='2' align='center' valign='middle'>Terkini</th><th colspan='2' align='center' valign='middle'>Memadai</th></tr>
					<tr><th align='center' valign='middle'>Ya</th><th align='center' valign='middle'>Tidak</th><th align='center' valign='middle'>Ya</th><th align='center' valign='middle'>Tidak</th><th align='center' valign='middle'>Ya</th><th align='center' valign='middle'>Tidak</th><th align='center' valign='middle'>Ya</th><th align='center' valign='middle'>Tidak</th></tr>
					</thead>
					<tbody>";
					// dokumen portfolio
					$sqlgetunitkompetensib="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_GET[ida]' AND `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
					$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
					$nopp=1;
					while ($unkb=$getunitkompetensib->fetch_assoc()){
						$sqlcekjawaban="SELECT * FROM `asesmen_ia08` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]' AND `id_portfolio`='$unkb[id]'";
						$cekjawaban=$conn->query($sqlcekjawaban);
						$jjw=$cekjawaban->fetch_assoc();
						echo "<tr><td>$nopp</td><td>".$unkb['jenis_portfolio']."<br>".$unkb['nama_doc']."<br>".$unkb['peran_portfolio']."<br>Tanggal Dokumen: ".tgl_indo($unkb['tgl_doc'])."<br><a href='";if (substr($unkb['file'],0,4)=='http'){echo $unkb['file'];} else{echo "../foto_portfolio/".$unkb['file'];} echo "' target='_blank' class='btn btn-primary btn-xs'>Lihat Dokumen</a></td>";
						switch ($unkb['V']){
							case "1":
								echo "<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_1' value='1' onclick='save()' checked>&nbsp;</td>
								<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
							case "0":
								echo "<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_2' value='0' onclick='save()' checked>&nbsp;</td>";
							break;
							default:
								echo "<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='V".$unkb['id']."' id='V".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
						}
						switch ($unkb['A']){
							case "1":
								echo "<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_1' value='1' onclick='save()' checked>&nbsp;</td>
								<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
							case "0":
								echo "<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_2' value='0' onclick='save()' checked>&nbsp;</td>";
							break;
							default:
								echo "<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='A".$unkb['id']."' id='A".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
						}
						switch ($unkb['T']){
							case "1":
								echo "<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_1' value='1' onclick='save()' checked>&nbsp;</td>
								<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
							case "0":
								echo "<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_2' value='0' onclick='save()' checked>&nbsp;</td>";
							break;
							default:
								echo "<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='T".$unkb['id']."' id='T".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
						}
						switch ($unkb['M']){
							case "1":
								echo "<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_1' value='1' onclick='save()' checked>&nbsp;</td>
								<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
							case "0":
								echo "<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_2' value='0' onclick='save()' checked>&nbsp;</td>";
							break;
							default:
								echo "<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_1' value='1' onclick='save()'>&nbsp;</td>
								<td><input disabled type='radio' name='M".$unkb['id']."' id='M".$unkb['id']."_2' value='0' onclick='save()'>&nbsp;</td>";
							break;
						}
						$nopp++;
					}
					echo "</tbody></table>";
					echo "<table id='example9' class='table table-bordered table-striped'>
					<thead>
					<tr><th colspan='3' align='left' valign='middle'>Sebagai tindak lanjut dari hasil verifikasi bukti, substansi materi di bawah ini (no elemen yg di cek list) harus diklarifikasi selama wawancara:</th></tr>
					<tr><th>Cek List</th><th>No. Elemen</th><th>Materi/substansi Wawancara (KUK)</th></tr></thead>
					<tbody>";
					$sqlgetunitkompetensib2="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_GETida' AND `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
					$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
					$nopp2=1;
					while ($unkb2=$getunitkompetensib2->fetch_assoc()){
						$sqlcekjawabanx="SELECT * FROM `asesmen_ia08` WHERE `id_asesi`='$_GETida' AND `id_jadwal`='$_GETidj' AND `id_portfolio`='$unkb2[id]' ORDER BY `id` ASC";
						$cekjawabanx=$conn->query($sqlcekjawabanx);
						while($jjwx=$cekjawabanx->fetch_assoc()){
							if(!empty($jjwx['id_unitkompetensi'])){
								$sqlgetpertanyaanwawancara="SELECT * FROM `unit_kompetensi` WHERE `id`='$jjwx[id_unitkompetensi]'";
								$getpertanyaanwawancara=$conn->query($sqlgetpertanyaanwawancara);
								$nount=1;
								echo "<tr><td>$nopp2</td><td><input type='hidden' name='idia08_".$jjwx['id']."' value='$jjwx[id]'/><select disabled name='elemen_".$jjwx['id']."' id='elemen_".$jjwx['id']."' class='form-control'>";
								echo "<option>-- pilih unit/elemen --</option>";
								while ($getel=$getpertanyaanwawancara->fetch_assoc()){
									echo "<option value='$getel[id]'"; if ($jjwx['id_elemen']==$getel['id']){echo " selected";}else{echo "";} echo "><b>".$nount.". $getel[kode_unit] - $getel[judul]</b></option>";
									$sqlgetpertanyaanwawancara2="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$getel[id]'";
									$getpertanyaanwawancara2=$conn->query($sqlgetpertanyaanwawancara2);
									$nountel=1;
									while ($getel2=$getpertanyaanwawancara2->fetch_assoc()){
										echo "<option value='".$getel2['id']."'"; if ($jjwx['id_elemen']==$getel2['id']){echo " selected";}else{echo "";} echo ">--".$nount.".".$nountel.". $getel2[elemen_kompetensi]</option>";
										$nountel++;
									}
									$nount++;
								}
							}else{
								$sqlgetpertanyaanwawancara="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
								$getpertanyaanwawancara=$conn->query($sqlgetpertanyaanwawancara);
								$nount=1;
								echo "<tr><td>$nopp2</td><td><input type='hidden' name='idia08_".$jjwx['id']."' value='$jjwx[id]'/><select disabled name='elemen_".$jjwx['id']."' id='elemen_".$jjwx['id']."' class='form-control'>";
								echo "<option>-- pilih unit/elemen --</option>";
								while ($getel=$getpertanyaanwawancara->fetch_assoc()){
									echo "<option value='$getel[id]'"; if ($jjwx['id_elemen']==$getel['id']){echo " selected";}else{echo "";} echo "><b>".$nount.". $getel[kode_unit] - $getel[judul]</b></option>";
									$sqlgetpertanyaanwawancara2="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$getel[id]'";
									$getpertanyaanwawancara2=$conn->query($sqlgetpertanyaanwawancara2);
									$nountel=1;
									while ($getel2=$getpertanyaanwawancara2->fetch_assoc()){
										echo "<option value='".$getel2['id']."'"; if ($jjwx['id_elemen']=="".$getel2['id']){echo " selected";}else{echo "";} echo ">--".$nount.".".$nountel.". $getel2[elemen_kompetensi]</option>";
										$nountel++;
									}
									$nount++;
								}
							}
							echo "</select></td><td><textarea disabled name='pertanyaan_".$jjwx['id']."' id='pertanyaan_".$jjwx['id']."' class='form-control'>"; if (!empty($jjwx['pertanyaan'])){echo $jjwx['pertanyaan'];}else{echo "";} echo "</textarea>";
							//$hapusia08x='hapusia08_'.$jjwx['id'];
							//$iddelia08='iddelia08_'.$jjwx['id'];

							if( isset( $_REQUEST[$hapusia08x] ))
							{
								$sqlcekgetak01h="SELECT * FROM `asesmen_ia08` WHERE `id`='".$_POST[$iddelia08]."'";
								$cekgetak01h=$conn->query($sqlcekgetak01h);
								$cekak01h=$cekgetak01h->num_rows;
								if ($cekak01h>0){
									$sqlhapusia08="DELETE FROM `asesmen_ia08` WHERE `id`='".$_POST[$iddelia08]."'";
									$conn->query($sqlhapusia08);
									echo "<script>alert('Pertanyaan berhasil dihapus'); window.location = '?module=form-fr-ia-08&ida=".$_GETida."&idj=".$_GETidj."'</script>";
								}
							}						
							//echo "<input type='hidden' name='iddelia08_".$jjwx['id']."' value='".$jjwx['id']."'><button type='submit' name='hapusia08_".$jjwx['id']."' onclick='return confirmation()' class='btn btn-danger btn-xs pull-left'>Hapus</button></td></tr>";
						}
						$nopp2++;
					}
					echo "</tbody></table>";
					$sqlcekjawabanr="SELECT * FROM `asesmen_ia08asesor` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
					$cekjawabanr=$conn->query($sqlcekjawabanr);
					$jjwr=$cekjawabanr->fetch_assoc();
					echo "<table id='example9' class='table table-bordered table-striped'>
					<tr><td colspan='2'>Bukti tambahan diperlukan pada unit / elemen kompetensi sebagai berikut:<br>
					<textarea name='buktitambahan' class='form-control' disabled>";if (!empty($jjwr['buktitambahan'])){echo $jjwr['buktitambahan'];} echo "</textarea><br>
					Contoh :<br>
					<textarea name='contohbukti' class='form-control' disabled>";if (!empty($jjwr['contohbukti'])){echo $jjwr['contohbukti'];} echo "</textarea></td>
					</tr>
					<tr><td rowspan='2'>Rekomendasi Asesor</td><td><input type='radio' name='rekomendasi' id='rekomendasi1' value='K' ";if ($jjwr['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan <b>KOMPETEN</b></td></td></tr>
					<tr><td><input type='radio' name='rekomendasi' id='rekomendasi2' value='BK' ";if ($jjwr['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan uji demonstrasi pada:<br>
					<label>Unit</label><input type='text' name='unitbkrekom' class='form-control'";if (!empty($jjwr['unitbkrekom'])){echo " value='".$jjwr['unitbkrekom']."'";} echo " disabled><br>
					<label>Elemen</label><input type='text' name='elemenbkrekom' class='form-control'";if (!empty($jjwr['elemenbkrekom'])){echo " value='".$jjwr['elemenbkrekom']."'";} echo " disabled><br>
					<label>KUK</label><input type='text' name='kukbkrekom' class='form-control'";if (!empty($jjwr['kukbkrekom'])){echo " value='".$jjwr['kukbkrekom']."'";} echo " disabled><br></td></tr>
					</table>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
					// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
					$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
					$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
					$jumspesimenttd=$cekspesimentandatangan->num_rows;
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";
					//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='box-footer bg-black'>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
						</div>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Persetujuan</button>
						</div>
					</div>
				</form>			
			</div>
			<!-- /.box-body -->
		  </div>
		  <!-- /.box -->
		</div>
		<!-- /.col -->
	  </div>
	  <!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Bagian Input Hasil Asesmen FORM-FR.IA.09
elseif ($_GET['module']=='form-ia-09'){
	$sqllogin="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_SESSION[namauser]'";
	$login=$conn->query($sqllogin);
	$ketemu=$login->num_rows;
	$rowAgen=$login->fetch_assoc();
	$sqlgetjadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GET[idj]'";
	$getjadwal=$conn->query($sqlgetjadwal);
	$jd=$getjadwal->fetch_assoc();
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$jd[id_skemakkni]'";
	$getskema=$conn->query($sqlgetskema);
	$sk=$getskema->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jd[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tq=$tuk->fetch_assoc();
	$sqltukjenis="SELECT `jenis_tuk` FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$tukjenis=$conn->query($sqltukjenis);
	$tukjen=$tukjenis->fetch_assoc();
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GET[idj]'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$noasr++;
	}
	echo "<!-- Content Header (Page header) -->
		<section class='content-header'>
		  <h1>
		  Input FR.IA.09
			<small>Skema $sk[judul]</small>
		  </h1>
		  <ol class='breadcrumb'>
			<li><a href='media.php?module=home'><i class='fa fa-dashboard'></i> Home</a></li>
			<li class='active'>FR.IA.09</li>
		  </ol>
		</section>";
	if( isset( $_REQUEST['simpan'] ))
	{				
		$sqlcekgetak01="SELECT * FROM `asesmen_ia09` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]'";
		$cekgetak01=$conn->query($sqlcekgetak01);
		$cekak01=$cekgetak01->num_rows;
		$tglsekarang=date("Y-m-d");
		if ($cekak01>0){
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.09. PERTANYAAN WAWANCARA','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tandatangan Asesi berhasil disimpan</h4>
				Maaf, tanda tangan Anda pada formulir <b>PERTANYAAN WAWANCARA untuk Skema $sk[judul] berhasil disimpan.</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.09. PERTANYAAN WAWANCARA','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda untuk formulir PERTANYAAN WAWANCARA berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan persetujuan formulir <b>PERTANYAAN WAWANCARA untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}else{
			function saveBase64ImageSecure($base64String, $folderPath) {
    // Cek format base64 valid
    if (strpos($base64String, ';base64,') === false) {
        return ['status' => false, 'error' => 'Format base64 tidak valid'];
    }

    // Pisahkan metadata dan data
    list($meta, $data) = explode(';base64,', $base64String);
    $data = base64_decode($data);

    if ($data === false) {
        return ['status' => false, 'error' => 'Gagal decode base64'];
    }

    // Validasi MIME type dari konten
$imageInfo = getimagesizefromstring($data);
$mime = $imageInfo['mime'] ?? '';

    // Daftar tipe yang diperbolehkan
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime, $allowedTypes)) {
        return ['status' => false, 'error' => 'Tipe file tidak diizinkan: ' . $mime];
    }

    // Buat nama file dan path penyimpanan
    $ext = $allowedTypes[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $filepath = rtrim($folderPath, '/') . '/' . $filename;

    // Buat folder jika belum ada
    if (!is_dir($folderPath)) {
        if (!mkdir($folderPath, 0755, true)) {
            return ['status' => false, 'error' => 'Gagal membuat direktori penyimpanan'];
        }
    }

    // Simpan file
    if (file_put_contents($filepath, $data) === false) {
        return ['status' => false, 'error' => 'Gagal menyimpan file'];
    }

    return ['status' => true, 'filename' => $filename, 'path' => $filepath];
}
			$folderPath = "../foto_tandatangan/";
if(empty($_POST['signed'])){
				if(isset($_POST['spesimenttd'])){
					$filespesimen=$_POST['spesimenx'];
					$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
					$alamatip=$_SERVER['REMOTE_ADDR'];
					$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.09. PERTANYAAN WAWANCARA','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
					$conn->query($sqlinputdigisign);	
				}
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Tandatangan Asesi berhasil disimpan</h4>
				Maaf, tanda tangan Anda pada formulir <b>PERTANYAAN WAWANCARA untuk Skema $sk[judul] berhasil disimpan.</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}else{
				$image_parts = explode(";base64,", $_POST['signed']); 
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = saveBase64ImageSecure($_POST['signed'], $folderPath);
				$file = $image_base64['path'] . $image_base64['filename'];
				file_put_contents($file, $image_base64);
				$url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$iddokumen=md5($url);
				$escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
				$alamatip=$_SERVER['REMOTE_ADDR'];
				$sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.09. PERTANYAAN WAWANCARA','$_SESSION[namalengkap]','$image_base64[path]','$alamatip')";
				$conn->query($sqlinputdigisign);
				echo "<div class='alert alert-success alert-dismissible'>
				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
				<h4><i class='icon fa fa-check'></i> Persetujuan Anda untuk formulir PERTANYAAN WAWANCARA berhasil disimpan dan ditandatangani</h4>
				Terimakasih, Anda telah melakukan persetujuan formulir <b>PERTANYAAN WAWANCARA untuk Skema $sk[judul], dan tanda tangan telah ditambahkan</b><br>
				<a class='btn btn-default form-control' href='?module=jadwal&idj=$_GET[idj]'>Kembali</a></div>";
			}
		}
	}
	$tanggalasesmen=tgl_indo($jd['tgl_asesmen']);
	echo "<!-- Main content -->
	<section class='content'>
	  <div class='row'>
		<div class='col-xs-12'>
		  <div class='box'>
			<div class='box-body'>
			  <!-- form start -->
				<div class='box-body'>
					<h2>FR.IA.09. PERTANYAAN WAWANCARA</h2>
					<form role='form' method='POST' enctype='multipart/form-data'>
					<table id='example9' class='table table-bordered table-striped'>
						<tr><td rowspan='2' width='25%'>Skema Sertifikasi (KKNI/Okupasi/Klaster)</td><td>Judul :</td><td>$sk[judul]</td></tr>
						<tr><td width='25%'>Nomor :</td><td>$sk[kode_skema]</td></tr>
						<tr><td width='25%'>TUK</td><td colspan='2'>$tukjen[jenis_tuk]</td></tr>
						<tr><td width='25%'>Nama Asesor</td><td colspan='2'>$namaasesor</td></tr>
						<tr><td width='25%'>Nama Asesi</td><td colspan='2'>$rowAgen[nama]</td></tr>
						<tr><td width='25%'>Tanggal</td><td colspan='2'>$tanggalasesmen</td></tr>
					</table>";
					echo "<h2>Passing Grade : <b>$sk[skormin_ia09]</b></h2>";
					echo "<table id='example9' class='table table-bordered table-striped'>";
					$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
					$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
					$jumunitnya0=$getunitkompetensi->num_rows;
					$jumunitnya=$jumunitnya0*2;//kode dan judul unit adalah 2 baris
					$noku=1;
					//while unitkompetensi ==================================================================
					while ($unk=$getunitkompetensi->fetch_assoc()){
						if ($noku===1){
							echo "<tr><td rowspan='".$jumunitnya."' valign='middle'>Unit Kompetensi</td><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}else{
							echo "<tr><td>Kode Unit</td><td>".$unk['kode_unit']."</td></tr>";
							echo "<tr><td>Judul Unit</td><td>".$unk['judul']."</td></tr>";
						}
						$noku++;
					}
					//end while unitkompetensi =============================================
					echo "</table>
					<h3>Setiap pertanyaan harus terkait dengan Elemen</h3>
					<h4>Tuliskan bukti-bukti yang terdapat pada Ceklis Verifikasi Portofolio yang memerlukan wawancara</h4>
					<table id='example9' class='table table-bordered table-striped'>
					<thead>
					<tr><th>No.</th><th>Bukti-Bukti Kompetensi</th></tr>
					</thead>
					<tbody>";
					// dokumen portfolio
					$sqlgetunitkompetensib="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' OR `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
					$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
					$nopp=1;
					while ($unkb=$getunitkompetensib->fetch_assoc()){
						echo "<tr><td>$nopp</td><td>".$unkb['jenis_portfolio']."<br>".$unkb['nama_doc']."<br>".$unkb['peran_portfolio']."<br>Tanggal Dokumen: ".tgl_indo($unkb['tgl_doc'])."<br><a href='";if (substr($unkb['file'],0,4)=='http'){echo $unkb['file'];}else{echo "../foto_portfolio/".$unkb['file'];} echo "' target='_blank' class='btn btn-primary btn-xs'>Lihat Dokumen</a></td>
						</tr>";
						$nopp++;
					}
					echo "</tbody></table>";
					echo "<table id='example9' class='table table-bordered table-striped'>
					<thead>
					<tr><th colspan='2' rowspan='2' align='center' valign='middle'>Daftar Pertanyaan Wawancara</th><th rowspan='2'>Kesimpulan Jawaban Asesi</th><th colspan='2'>Rekomendasi</th></tr>
					<tr><th>K</th><th>BK</th></tr></thead>
					<tbody>";
					$sqlgetunitkompetensib2="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' OR `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
					$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
					$nopp2=1;
					while ($unkb2=$getunitkompetensib2->fetch_assoc()){
						$sqlcekjawaban="SELECT * FROM `asesmen_ia08` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_portfolio`='$unkb2[id]'";
						$cekjawaban=$conn->query($sqlcekjawaban);
						while($jjw=$cekjawaban->fetch_assoc()){
							$sqlcekjawabanx="SELECT * FROM `asesmen_ia09` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$_GET[idj]' AND `id_portfolio`='$unkb2[id]' AND `id_ceklisportfolio`='$jjw[id]'";
							$cekjawabanx=$conn->query($sqlcekjawabanx);
							$jumia09=$cekjawabanx->num_rows;
							if ($jumia09){
								$jjwx=$cekjawabanx->fetch_assoc();
								echo "<tr><td>$nopp2</td><td>Sesuai dengan bukti : $nopp2<br>$jjw[pertanyaan]</td><td><textarea name='jawaban_".$jjw['id']."' id='jawaban_".$jjw['id']."' class='form-control' disabled>"; if (!empty($jjwx['jawaban'])){echo $jjwx['jawaban'];}else{echo "";} echo "</textarea></td>
								<td><input type='radio' name='rekomendasibukti_".$jjw['id']."' id='rekomendasibukti".$jjw['id']."_1' value='K' ";if ($jjwx['rekomendasi']=='K'){echo " checked";}else{echo "";} echo " disabled>&nbsp;</td>
								<td><input type='radio' name='rekomendasibukti_".$jjw['id']."' id='rekomendasibukti".$jjw['id']."_2' value='BK' ";if ($jjwx['rekomendasi']=='BK'){echo " checked";}else{echo "";} echo " disabled>&nbsp;</td>
								</tr>";
							}else{
								echo "<tr><td>$nopp2</td><td>Sesuai dengan bukti : $nopp2<br>$jjw[pertanyaan]</td><td><textarea name='jawaban_".$jjw['id']."' id='jawaban_".$jjw['id']."' class='form-control' disabled></textarea></td>
								<td><input type='radio' name='rekomendasibukti_".$jjw['id']."' id='rekomendasibukti".$jjw['id']."_1' value='K' disabled>&nbsp;</td>
								<td><input type='radio' name='rekomendasibukti_".$jjw['id']."' id='rekomendasibukti".$jjw['id']."_2' value='BK' disabled>&nbsp;</td>
								</tr>";
							}
							$nopp2++;
						}
					}
					echo "</tbody></table>";
					// cek tandatangan digital
					$url = "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
					$iddokumen=md5($url);
					$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$_SESSION[namalengkap]' ORDER BY `id` DESC";
					$cektandatangan=$conn->query($sqlcektandatangan);
					$jumttd=$cektandatangan->num_rows;
					$ttdx=$cektandatangan->fetch_assoc();
					if ($jumttd>0){
						echo "<div class='col-md-12'>
									<label class='' for=''>Persetujuan/ Tanda Tangan yang telah Anda berikan:</label>
									<br/>
									<img src='../$ttdx[file]' width='400px'/>
									<br/>
							  </div>";
					}
					//----------------- awal gunakan spesimen dan tidak perlu tandatangan ------------
					// cek apakah sudah ada spesimen tandatangan sebelumnya pada APL 01
					$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$sk['id']."&amp;ida=".$rowAgen['no_pendaftaran'];
					$sqlcekspesimentandatangan="SELECT `id`,`file` FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$rowAgen[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
					$cekspesimentandatangan=$conn->query($sqlcekspesimentandatangan);
					$jumspesimenttd=$cekspesimentandatangan->num_rows;
					$spesimenttdx=$cekspesimentandatangan->fetch_assoc();
					echo "<div class='col-md-12'>
						<label class='' for=''>Spesimen Tanda Tangan yang telah Anda berikan sebelumnya:</label>
						<br/><img src='$spesimenttdx[file]' width='400px'/>
						<input type='hidden' name='spesimenx' value='$spesimenttdx[file]'/>
						<br/><input type='checkbox' id='spesimenttd' name='spesimenttd' value='1'>&nbsp;<label>Gunakan spesimen tandatangan saya yang telah tersedia.</label><br/>(Dengan memberikan tanda centang pada pilihan ini, maka Anda tidak perlu melakukan tandatangan pada <em>Signature Pad</em>)
					</div>";
					//----------------- akhir gunakan spesimen dan tidak perlu tandatangan ------------
					echo "<div class='col-md-12'>
						<label class='' for=''>Tanda Tangan:</label>
						<br/>
						<div id='sig' ></div>
						<br/>
						<button id='clear'>Hapus Tanda Tangan</button>
						<textarea id='signature64' name='signed' style='display: none'></textarea>
					</div>
					<script type='text/javascript'>
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
							e.preventDefault();
							sig.signature('clear');
							$('#signature64').val('');
						});
					</script></div>";
					echo "<div class='box-footer bg-black'>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<a class='btn btn-default form-control' id=reset-validate-form href='?module=jadwal&idj=$_GET[idj]'>Kembali</a>
						</div>
						<div class='col-md-6 col-sm-12 col-xs-12'>
								<button type='submit' class='btn btn-success form-control' name='simpan'>Simpan Jawaban</button>
						</div>
					</div>
				</form>			
			</div>
			<!-- /.box-body -->
		  </div>
		  <!-- /.box -->
		</div>
		<!-- /.col -->
	  </div>
	  <!-- /.row -->
	</section>
	<!-- /.content -->";
}
// Apabila modul tidak ditemukan
else{
  echo "<p><b>MODUL BELUM ADA ATAU BELUM LENGKAP</b></p>";
}
?>