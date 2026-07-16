<?php
ini_set('display_errors',1); 
error_reporting(E_ALL);
session_start();
include "../config/koneksi.php";
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

$sqlidentitas2="SELECT * FROM `lsp`";
$identitas2=$conn->query($sqlidentitas2);
$iden2=$identitas2->fetch_assoc();
$_GETida=addslashes($_GET['ida']);
$_GETidj=addslashes($_GET['idj']);
echo "<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <meta http-equiv='X-UA-Compatible' content='IE=edge'>
  <title>$iden[nama_lsp] | Kelengkapan Lampiran Dokumen Penugasan Komite Teknis</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
  <!-- Bootstrap 3.3.6 -->
  <link rel='stylesheet' href='../bootstrap/css/bootstrap.min.css'>
  <!-- Font Awesome -->
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>
  <!-- Ionicons -->
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>
  <!-- Theme style -->
  <link rel='stylesheet' href='../dist/css/AdminLTE.min.css'>
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel='stylesheet' href='../dist/css/skins/_all-skins.min.css'>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>
  <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
  <![endif]-->
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class='hold-transition skin-blue layout-top-nav'>
<div class='wrapper'>
  <!-- Full Width Column -->
  <div class='content-wrapper'>
    <div class='container'>
      <!-- Content Header (Page header) -->
      <section class='content-header'>
        <h1>
          $iden[nama_lsp]
          <small>Cek Kelengkapan Lampiran Penugasan Komite Teknis ke SIKI LPJK</small>
        </h1>
      </section>

      <!-- Main content -->
      <section class='content'>
        <div class='callout callout-success'>
          <h4>ID Izin Asesi : <b>$_GET[ida]</b> - ID Jadwal: <b>$_GET[idj]</b></h4>
        </div>
        <div class='box box-default'>
          <div class='box-header with-border'>";
	// kontenya di sini
	echo "<h3>ID Izin Asesi : <b>$_GET[ida]</b> - ID Jadwal: <b>$_GET[idj]</b></h3>";
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$urldomain=$iden['url_domain'];
	// get data dari BNSP
	$sqlgetatoken="SELECT * FROM `user_bnsp` WHERE `token` IS NOT NULL";
	$gettoken=$conn->query($sqlgetatoken);
	$tokenxjum=$gettoken->num_rows;
	$sqlgetatoken2="SELECT * FROM `user_bnsp`";
	$gettoken2=$conn->query($sqlgetatoken2);
	$tokenx=$gettoken2->fetch_assoc();
	$tokenuserx=$tokenx['username'];
	$tokenkeyx=$tokenx['password'];
	$sqljadwaltuk="SELECT * FROM `jadwal_asesmen` WHERE `id`='$_GETidj'";
	$jadwaltuk=$conn->query($sqljadwaltuk);
	$jdw=$jadwaltuk->fetch_assoc();
	$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$jdw[id_skemakkni]'";
	$skema=$conn->query($sqlskema);
	$sq=$skema->fetch_assoc();
	$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jdw[tempat_asesmen]'";
	$tuk=$conn->query($sqltuk);
	$tt=$tuk->fetch_assoc();
	// Ambil data Portal PUPR
	$sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
	$gettoken=$conn->query($sqlgetatoken);
	$tokenx=$gettoken->fetch_assoc();
	$tokennya=$tokenx['token'];
	$sqlgetasesipeserta="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$jdw[id]' AND `id_asesi`='$_GETida'";
	$getasesipeserta=$conn->query($sqlgetasesipeserta);
	while ($pnas=$getasesipeserta->fetch_assoc()){
		$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GETidj' ORDER BY `id` DESC LIMIT 1");
		$gas=$getasesor->fetch_assoc();
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		$pesantampil="";

		// Pencatatan Penugasan Komite Teknis
		$sqlasesituk="SELECT * FROM `jadwal_komite` RIGHT JOIN `komite` ON `jadwal_komite`.`id_komite`=`komite`.`id` WHERE `jadwal_komite`.`id_jadwal`='$_GETidj' ORDER BY `jadwal_komite`.`id_komite` ASC";
		$asesituk=$conn->query($sqlasesituk);
		$noastuk=1;
		$nama_komite_teknisx="";
		while ($astuk=$asesituk->fetch_assoc()){
			// cek apakah komite adalah asesor
			$sqlgetasesor="SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$_GETidj' ORDER BY `id` ASC";
			$getasesor=$conn->query($sqlgetasesor);
			while($gasx=$getasesor->fetch_assoc()){
				$sqlceknamaasesor="SELECT * FROM `asesor` WHERE `id`='$gasx[id_asesor]'";
				$ceknamaasesor=$conn->query($sqlceknamaasesor);
				$asrx=$ceknamaasesor->fetch_assoc();
				if ($asrx['no_ktp']!=$astuk['no_ktp']){
					$makaasesor=0;
				}else{
					$makaasesor=1;
				}
			}
			if ($makaasesor==0){
				//$sqlasesor="SELECT * FROM `komite` WHERE `id`='$astuk[id]'";
				//$asesor=$conn->query($sqlasesor);
				//$asr=$asesor->fetch_assoc();
				if (!empty($astuk['gelar_depan'])){
					if (!empty($astuk['gelar_blk'])){
						$namaasesor=$astuk['gelar_depan']." ".$astuk['nama'].", ".$astuk['gelar_blk'];
					}else{
						$namaasesor=$astuk['gelar_depan']." ".$astuk['nama'];
					}
				}else{
					if (!empty($astuk['gelar_blk'])){
						$namaasesor=$astuk['nama'].", ".$astuk['gelar_blk'];
					}else{
						$namaasesor=$astuk['nama'];
					}
				}
				if ($noastuk==1 && $noastuk>0){
					$nama_komite_teknisx=$namaasesor;
					$jabatan_komite_teknisx=$astuk['jabatan_komite'];
				}else{
					$nama_komite_teknisx=$nama_komite_teknisx.",".$namaasesor;
					$jabatan_komite_teknisx=$jabatan_komite_teknisx.",".$astuk['jabatan_komite'];
				}
				$noastuk++;
			}
			
		}
		//echo $nama_komite_teknisx."<br>";
		//echo $jabatan_komite_teknisx."<br>";
		$nama_komite_teknis=$nama_komite_teknisx;
		$jabatan_komite_teknis=$jabatan_komite_teknisx;
		// get rekomendasi
		$sqlgethasilasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$pnas[id_asesi]' AND `id_jadwal`='$_GETidj'";
		$gethasilasesmen=$conn->query($sqlgethasilasesmen);
		$hslasm=$gethasilasesmen->fetch_assoc();
		$rekomendasi=$hslasm['status_asesmen'];
		if ($rekomendasi=='BK'){
			$catatan=$hslasm['umpan_balik'];
		}else{
			$catatan='';
		}

		$hasil_penetapan=$rekomendasi;
		$catatanx=$catatan;
		$tgl_surat_tugas=$jdw['tgl_surattugaskomtek'];
		$no_surat_tugas=$jdw['no_surattugaskomtek'];
		$tglsuratkomite=date('Y-m-d', strtotime('+1 days', strtotime($jdw['tgl_asesmen'])));
		$tgl_penetapan=$tglsuratkomite;
		$url_surat_tugas='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_surattugaskomtek'];
		$url_ba_penetapan='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_bakomite'];
		$url_absensi_tim_komtek='https://'.$iden['url_domain'].'/file_presensikomtek/'.$jdw['file_presensikomtek'];
		// get komtek
		$sqlgetkomite0="SELECT DISTINCT `id_komite` FROM `komite_keputusan` WHERE `id_jadwal`='$jdw[id]' ORDER BY `id_komite` ASC LIMIT 3";
		$getkomite0=$conn->query($sqlgetkomite0);
		$nkmt=1;
		while ($gkmt0=$getkomite0->fetch_assoc()){
			$sqlgetkomite="SELECT * FROM `komite` WHERE `id`='$gkmt0[id_komite]'";
			$getkomite=$conn->query($sqlgetkomite);
			$gkmt=$getkomite->fetch_assoc();
			//$write->rowStyle('min-height:15');
			//$write->easyCell($nkmt.'.', 'align:L;');
			if (!empty($gkmt['gelar_depan'])){
				if (!empty($gkmt['gelar_blk'])){
					$namaasesorkomite=$gkmt['gelar_depan']." ".$gkmt['nama'].", ".$gkmt['gelar_blk'];
				}else{
					$namaasesorkomite=$gkmt['gelar_depan']." ".$gkmt['nama'];
				}
			}else{
				if (!empty($gkmt['gelar_blk'])){
					$namaasesorkomite=$gkmt['nama'].", ".$gkmt['gelar_blk'];
				}else{
					$namaasesorkomite=$gkmt['nama'];
				}
			}
			switch ($nkmt){
				case 1:
					$met_komtek_1=$gkmt['no_induk'];
				break;
				case 2:
					$met_komtek_2=$gkmt['no_induk'];
				break;
				case 3:
					$met_komtek_3=$gkmt['no_induk'];
				break;
			}
			$nkmt++;
		}


		/* echo $hasil_penetapan."<br>";
		echo $catatanx."<br>";
		echo $tgl_surat_tugas."<br>";
		echo $no_surat_tugas."<br>";
		echo $tglsuratkomite."<br>";
		echo $tgl_penetapan."<br>";
		echo $url_surat_tugas."<br>";
		echo $url_ba_penetapan."<br>---"; */

		$curlkomtek = curl_init();
		$jsonDatakomtek = array(
			'nama_komite_teknis' => $nama_komite_teknis,
			'jabatan_komite_teknis' => $jabatan_komite_teknis,
			'hasil_penetapan' => $hasil_penetapan,
			'catatan' => $catatanx,
			'tgl_surat_tugas' => $tgl_surat_tugas,
			'no_surat_tugas' => $no_surat_tugas,
			'tgl_penetapan' => $tgl_penetapan,
			'url_surat_tugas' => $url_surat_tugas,
			'url_ba_penetapan' => $url_ba_penetapan,
			// item baru
			'met_komtek_1' => $met_komtek_1,
			'met_komtek_2' => $met_komtek_2,
			'met_komtek_3' => $met_komtek_3,
			'url_absensi_tim_komtek' => $url_absensi_tim_komtek
			
		);
		echo "<table id='example1' class='table table-bordered table-striped'>";
		echo "<tr><td>nama_komite_teknis</td><td>$nama_komite_teknis
		</td></tr>";
		echo "<tr><td>jabatan_komite_teknis</td><td>$jabatan_komite_teknis
		</td></tr>";
		echo "<tr><td>hasil_penetapan</td><td>$hasil_penetapan
		</td></tr>";
		echo "<tr><td>catatan</td><td>$catatan";
		echo "</td></tr>";
		echo "<tr><td>tgl_surat_tugas</td><td>$tgl_surat_tugas
		</td></tr>";
		echo "<tr><td>no_surat_tugas</td><td>$no_surat_tugas
		</td></tr>";
		echo "<tr><td>tgl_penetapan</td><td>$tgl_penetapan
		</td></tr>";
		echo "<tr><td>url_surat_tugas</td><td>"; if(!empty($url_surat_tugas)){echo "$url_surat_tugas &nbsp;&nbsp;<a href='$url_surat_tugas' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
		echo "</td></tr>";
		echo "<tr><td>url_ba_penetapan</td><td>"; if(!empty($url_ba_penetapan)){echo "$url_ba_penetapan &nbsp;&nbsp;<a href='$url_ba_penetapan' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
		echo "</td></tr>";
		echo "<tr><td>met_komtek_1</td><td>$met_komtek_1
		</td></tr>";
		echo "<tr><td>met_komtek_2</td><td>$met_komtek_2
		</td></tr>";
		echo "<tr><td>met_komtek_3</td><td>$met_komtek_3
		</td></tr>";
		echo "<tr><td>url_absensi_tim_komtek</td><td>"; if(!empty($url_absensi_tim_komtek)){echo "$url_absensi_tim_komtek &nbsp;&nbsp;<a href='$url_absensi_tim_komtek' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
		echo "</td></tr>";
		//================================================================================================================
		echo "</table>";
	}
	echo "<div class='alert alert-warning alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-check'></i> PERHATIAN !</h4>
		Pastikan dokumen surat tugas atau dokumen berita acara, presensi telah memiliki URL yang benar dan dapat dibuka. Jika terdapat dokumen yang tidak sesuai silahkan unggah kembali melalui laman jadwal.</div>";
	echo "<a href='media.php?module=pesertaasesmen&idj=$_GETidj' class='btn btn-success btn-xs'>Kembali</a>";
	echo "<a href='posttgskomteksiki.php?ida=$_GETida&idj=$_GETidj' class='btn btn-success btn-xs pull-right'>Kirim Penugasan Komtek ke SIKI LPJK</a>";
		  echo "</div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class='main-footer'>
    <div class='container'>
    </div>
    <!-- /.container -->
  </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery 2.2.3 -->
<script src='../plugins/jQuery/jquery-2.2.3.min.js'></script>
<!-- Bootstrap 3.3.6 -->
<script src='../bootstrap/js/bootstrap.min.js'></script>
<!-- SlimScroll -->
<script src='../plugins/slimScroll/jquery.slimscroll.min.js'></script>
<!-- FastClick -->
<script src='../plugins/fastclick/fastclick.js'></script>
<!-- AdminLTE App -->
<script src='../dist/js/app.min.js'></script>
<!-- AdminLTE for demo purposes -->
<script src='../dist/js/demo.js'></script>
</body>
</html>";
?>