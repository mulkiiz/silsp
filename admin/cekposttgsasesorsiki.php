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
$id_asesi=addslashes($_GET['ida']);
$id_jadwal=addslashes($_GET['idj']);

echo "<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <meta http-equiv='X-UA-Compatible' content='IE=edge'>
  <title>$iden[nama_lsp] | Kelengkapan Lampiran Dokumen</title>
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
          <small>Cek Kelengkapan Lampiran Penugasan Asesor ke SIKI LPJK</small>
        </h1>
      </section>

      <!-- Main content -->
      <section class='content'>
        <div class='callout callout-success'>
          <h4>ID Izin Asesi : <b>$id_asesi</b> - ID Jadwal: <b>$id_jadwal</b></h4>
        </div>
        <div class='box box-default'>
          <div class='box-header with-border'>";
	// kontenya di sini
	echo "<h3>ID Izin Asesi : <b>$id_asesi</b> - ID Jadwal: <b>$id_jadwal</b></h3>";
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
	$sqljadwaltuk="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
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
	$sqlgetasesipeserta="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$jdw[id]' AND `id_asesi`='$id_asesi'";
	$getasesipeserta=$conn->query($sqlgetasesipeserta);
	while ($pnas=$getasesipeserta->fetch_assoc()){
		$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal' ORDER BY `id` DESC LIMIT 1");
		$gas=$getasesor->fetch_assoc();
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		$pesantampil="";
		// Penugasan Asesor SKK
		// mendapatkan asesor penguji
		$sqlgetasesorpenguji="SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal' ORDER BY `id` ASC";
		$getasesorpenguji=$conn->query($sqlgetasesorpenguji);
		$id_asesor1="";
		$id_asesor2="";
		$asesorke=1;
		// awal penugasan asesor
		while($aspj=$getasesorpenguji->fetch_assoc()){
			//mendapatkan MET Asesor
			$sqlgetmetasesor="SELECT * FROM `asesor` WHERE `id`='$aspj[id_asesor]'";
			$getmetasesor=$conn->query($sqlgetmetasesor);
			$aspn=$getmetasesor->fetch_assoc();
			$jumasrtgs=$getmetasesor->num_rows;
			$METasesor=trim($aspn['no_induk']);
			//if ($jumasrtgs>1){
			if ($asesorke<2){
				$id_asesor1=$METasesor;
			}else{
				$id_asesor2=$METasesor;
			}
			$asesorke++;
		}// akhir penugasan asesor
		echo "<table id='example1' class='table table-bordered table-striped'>";

		// get rekomendasi
		$sqlgethasilasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$pnas[id_asesi]' AND `id_jadwal`='$id_jadwal'";
		$gethasilasesmen=$conn->query($sqlgethasilasesmen);
		$hslasm=$gethasilasesmen->fetch_assoc();
		$rekomendasi=$hslasm['status_asesmen'];
		if ($rekomendasi=='BK'){
			$catatan=$hslasm['umpan_balik'];
		}else{
			$catatan='';
		}
		$tgl_surat_tugas=$jdw['tgl_asesmen'];
		$no_surat_tugas=$jdw['no_surattugas'];
		// get data TUK dari master TUK SIKI
		$sqlgetkodetuk="SELECT * FROM `tuk` WHERE `id`='$jdw[tempat_asesmen]'";
		$getkodetuk=$conn->query($sqlgetkodetuk);
		$gtukx=$getkodetuk->fetch_assoc();
		//===============================================================================
		/* $curl = curl_init();
		$urlnya="https://siki.pu.go.id/siki-api/v2/tuk";
		curl_setopt_array($curl, array(
			CURLOPT_URL => $urlnya,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json',
			'token: '.$tokennya
			),
		));
		$response = curl_exec($curl);
		curl_close($curl); */
		//echo $response;
		/*Fetching JSON file content using php file_get_contents method*/
		//$data = json_decode($response, true);
		/*Initializing temp variable to design table dynamically*/
		//$temp = "<div style='overflow-x:auto;'><table id='example2' class='table table-bordered table-striped'>";
		//$temp .= "<thead><tr><th>NO.</th><th>ID TUK</th><th>ID LSP</th><th>KODE TUK</th><th>JENIS TUK</th><th>NAMA</th><th>ALAMAT</th><tr></thead><tbody>";
		/*Dynamically generating rows & columns*/
		//$nourut=1;
		//if(!empty($data["data"])){
			/* for($i = 0; $i < sizeof($data["data"]); $i++)
			{
				//echo $data["data"][$i]["id_lsp"]."---";
				//echo $iden['id_lsppupr']."</td></tr>";
				if ($data["data"][$i]["id_lsp"]==$iden['id_lsppupr']){
					//echo $data["data"][$i]["kode_tuk"]."---";
					//echo $gtukx['kode_tuk']."<br>";
					if (trim($data["data"][$i]["kode_tuk"])==trim($gtukx['kode_tuk'])){
						//echo $data["data"][$i]["id"];
						$kode_tukx=$data["data"][$i]["kode_tuk"];
						$nama_tukx=$data["data"][$i]["nama_tuk"];
					}
				}
				//$nourut++;
			} */
			//$kode_tuk=$kode_tukx;
			//$nama_tuk=$nama_tukx;
			$kode_tuk=$tt['kode_tuk'];
			$nama_tuk=$tt['nama'];

			// get tanggal asesmen
			$sqljadwaltukx="SELECT * FROM `jadwal_asesmen` WHERE `id`='$hslasm[id_jadwal]'";
			$jadwaltukx=$conn->query($sqljadwaltukx);
			$jdwx=$jadwaltukx->fetch_assoc();
			$tgl_uji=$hslasm['tgl_asesmen'];
			$tgl_selesai_uji=$jdwx['tgl_asesmen_akhir'];
			//=====================================================================================================================
			// get metode uji dari AK 01
			$sqlgetmetodeuji="SELECT * FROM `asesmen_ak01` WHERE `id_asesi`='$pnas[id_asesi]' AND `id_jadwal`='$id_jadwal'";
			$getmetodeuji=$conn->query($sqlgetmetodeuji);
			$gmuj=$getmetodeuji->fetch_assoc();
			if ($gmuj['VP']=="1"){
				$metodeujinya="portofolio";
				if($gmuj['DPT']=="1"){
					$uji_tulis=1;
				}else{
					$uji_tulis=0;
				}
				if($gmuj['CL']=="1"){
					$uji_praktek_atau_observasi_lapangan=1;
				}else{
					$uji_praktek_atau_observasi_lapangan=0;
				}
				if($gmuj['DPL']=="1"){
					$uji_lisan=1;
				}else{
					$uji_lisan=0;
				}
				$wawancara=1;
				
			}else{
				$metodeujinya="observasi";
				$uji_praktek_atau_observasi_lapangan=1;
				if($gmuj['DPT']=="1"){
					$uji_tulis=1;
				}else{
					$uji_tulis=0;
				}			
				if($gmuj['DPL']=="1"){
					$uji_lisan=1;
				}else{
					$uji_lisan=0;
				}
				$wawancara=0;
			}
			$metode_uji=$metodeujinya;
			// get pelaksanaan uji dari jadwal asesmen
			$penyelenggaraan_uji=$jdw['pelaksanaan_uji'];
			// get URL surat tugas asesor
			if(!empty($jdw['file_surattugas'])){
				$url_surat_tugas='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_surattugas'];
			}else{
				$url_surat_tugas='';
			}
			// get URL surat keputusan asesmen
			if(!empty($jdw['file_skkeputusan'])){
				$url_surat_rekomendasi_akhir='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_skkeputusan'];
			}else{
				$url_surat_rekomendasi_akhir='';
			}
			// get URL APL 01
			if (!empty($pnas['file_apl01'])){
				$url_apl01='https://'.$iden['url_domain'].'/file_apl01/'.$pnas['file_apl01'];
			}else{
				$url_apl01='';
			}
			// get URL APL 02
			if (!empty($pnas['file_apl02'])){
				$url_apl02='https://'.$iden['url_domain'].'/file_apl02/'.$pnas['file_apl02'];
			}else{
				$url_apl02='';
			}
			// get URL Foto Bukti Asesmen
			if (!empty($pnas['foto_buktiasesmen'])){
				$url_bukti_asesmen='https://'.$iden['url_domain'].'/foto_buktiasesmen/'.$pnas['foto_buktiasesmen'];
			}else{
				$url_bukti_asesmen='';
			}
			// get URL uji tulis FR IA 05 dan IA 06
			if (!empty($pnas['file_ujitulis'])){
				$url_form_uji_tulis='https://'.$iden['url_domain'].'/file_ujitulis/'.$pnas['file_ujitulis'];
				// get tanggal uji tulis
				$tgl_pelaksaaan_form_uji_tulis=$tgl_selesai_uji;
			}else{
				$url_form_uji_tulis='';
				$tgl_pelaksaaan_form_uji_tulis='';
			}
			// get URL uji lisan FR IA 07
			if (!empty($pnas['file_IA07'])){
				$url_form_uji_lisan='https://'.$iden['url_domain'].'/file_IA07/'.$pnas['file_IA07'];
				// get tanggal uji lisan
				$tgl_pelaksaaan_form_uji_lisan=$tgl_selesai_uji;
			}else{
				$url_form_uji_lisan='';
				$tgl_pelaksaaan_form_uji_lisan='';
			}
			// get URL form wawancara FR IA 09
			if (!empty($pnas['file_IA09'])){
				$url_form_wawancara='https://'.$iden['url_domain'].'/file_IA09/'.$pnas['file_IA09'];
				// get tanggal wawancara
				$tgl_pelaksaaan_form_wawancara=$tgl_selesai_uji;
			}else{
				$url_form_wawancara='';
				$tgl_pelaksaaan_form_wawancara='';
			}
			// get tanggal APL 01 dan APL 02
			$tgl_verifikasi_apl01=$hslasm['tgl_validasiadmin'];
			$tgl_verifikasi_apl02=$hslasm['tgl_validasiapl02'];
			// get tanggal dokumentasi
			$tgl_dokumentasi=$tgl_selesai_uji;
			//nget URL form uji praktek atau observasi
			if (!empty($pnas['file_ujipraktek'])){
				$url_form_uji_praktek_atau_observasi_lapangan='https://'.$iden['url_domain'].'/file_ujipraktek/'.$pnas['file_ujipraktek'];
				$tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan=$tgl_selesai_uji;
			}else{
				$url_form_uji_praktek_atau_observasi_lapangan='';
				$tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan='';
			}
			// get nama admin
			$sqlgetadmin="SELECT `nama_lengkap` FROM `users` WHERE `username`='$hslasm[id_admin]'";
			$getadmin=$conn->query($sqlgetadmin);
			$admx=$getadmin->fetch_assoc();
			$nama_admin_lsp=$admx['nama_lengkap'];
			$tgl_periksa_admin_lsp=$hslasm['tgl_validasiadmin'];
			if(!empty($jdwx['file_vertuk'])){
				$url_surat_verifikasi_tuk='https://'.$iden['url_domain'].'/file_vertuk/'.$jdwx['file_vertuk'];
			}else{
				$url_surat_verifikasi_tuk='';
			}
			$tgl_kegiatan_pra_asesmen=$jdwx['tgl_pra_asesmen'];
			if(!empty($jdwx['file_presensipra'])){
				$url_absensi_kegiatan_pra_asesmen='https://'.$iden['url_domain'].'/file_presensipra/'.$jdwx['file_presensipra'];
			}else{
				$url_absensi_kegiatan_pra_asesmen='';
			}
			if(!empty($jdwx['file_presensi'])){
				$url_absensi_kegiatan_asesmen='https://'.$iden['url_domain'].'/file_presensi/'.$jdwx['file_presensi'];
			}else{
				$url_absensi_kegiatan_asesmen='';
			}
			if(!empty($pnas['file_MAPA01'])){
				$url_mapa01='https://'.$iden['url_domain'].'/file_MAPA01/'.$pnas['file_MAPA01'];
			}else{
				$url_mapa01='';
			}
			if(!empty($pnas['file_MAPA02'])){
				$url_mapa02='https://'.$iden['url_domain'].'/file_MAPA02/'.$pnas['file_MAPA02'];
			}else{
				$url_mapa02='';
			}
			if(!empty($pnas['file_AK01'])){
				$url_ak01='https://'.$iden['url_domain'].'/file_AK01/'.$pnas['file_AK01'];
			}else{
				$url_ak01='';
			}
			if(!empty($pnas['file_AK02'])){
				$url_ak02='https://'.$iden['url_domain'].'/file_AK02/'.$pnas['file_AK02'];
			}else{
				$url_ak02='';
			}
			if(!empty($pnas['file_AK03'])){
				$url_ak03='https://'.$iden['url_domain'].'/file_AK03/'.$pnas['file_AK03'];
			}else{
				$url_ak03='';
			}
			if(!empty($pnas['file_AK04'])){
				$url_ak04='https://'.$iden['url_domain'].'/file_AK04/'.$pnas['file_AK04'];
			}else{
				$url_ak04='';
			}
			if(!empty($pnas['file_AK05'])){
				$url_ak05='https://'.$iden['url_domain'].'/file_AK05/'.$pnas['file_AK05'];
			}else{
				$url_ak05='';
			}
			if(!empty($pnas['file_AK07'])){
				$url_ak07='https://'.$iden['url_domain'].'/file_AK07/'.$pnas['file_AK07'];
			}else{
				$url_ak07='';
			}
			if(!empty($pnas['file_IA01'])){
				$url_ia01='https://'.$iden['url_domain'].'/file_IA01/'.$pnas['file_IA01'];
			}else{
				$url_ia01='';
			}
			if(!empty($pnas['file_IA02'])){
				$url_ia02='https://'.$iden['url_domain'].'/file_IA02/'.$pnas['file_IA02'];
			}else{
				$url_ia02='';
			}
			if(!empty($pnas['file_IA03'])){
				$url_ia03='https://'.$iden['url_domain'].'/file_IA03/'.$pnas['file_IA03'];
			}else{
				$url_ia03='';
			}
			if(!empty($pnas['file_IA04A'])){
				$url_ia04a='https://'.$iden['url_domain'].'/file_IA04A/'.$pnas['file_IA04A'];
			}else{
				$url_ia04a='';
			}
			if(!empty($pnas['file_IA04B'])){
				$url_ia04b='https://'.$iden['url_domain'].'/file_IA04B/'.$pnas['file_IA04B'];
			}else{
				$url_ia04b='';
			}
			if(!empty($pnas['file_IA05'])){
				$url_ia05='https://'.$iden['url_domain'].'/file_IA05/'.$pnas['file_IA05'];
			}else{
				$url_ia05='';
			}
			if(!empty($pnas['file_IA06'])){
				$url_ia06='https://'.$iden['url_domain'].'/file_IA06/'.$pnas['file_IA06'];
			}else{
				$url_ia06='';
			}
			if(!empty($pnas['file_IA07'])){
				$url_ia07='https://'.$iden['url_domain'].'/file_IA07/'.$pnas['file_IA07'];
			}else{
				$url_ia07='';
			}
			if(!empty($pnas['file_IA08'])){
				$url_ia08='https://'.$iden['url_domain'].'/file_IA08/'.$pnas['file_IA08'];
			}else{
				$url_ia08='';
			}
			if(!empty($pnas['file_IA09'])){
				$url_ia09='https://'.$iden['url_domain'].'/file_IA09/'.$pnas['file_IA09'];
			}else{
				$url_ia09='';
			}
			if(!empty($pnas['file_IA10'])){
				$url_ia10='https://'.$iden['url_domain'].'/file_IA10/'.$pnas['file_IA10'];
			}else{
				$url_ia10='';
			}
			echo "<tr><td>id_asesor</td><td>$id_asesor1
			</td></tr>";
			echo "<tr><td>id_asesor_2</td><td>$id_asesor2
			</td></tr>";
			echo "<tr><td>rekomendasi</td><td>$rekomendasi
			</td></tr>";
			echo "<tr><td>catatan</td><td>$catatan";
			echo "</td></tr>";
			echo "<tr><td>tgl_surat_tugas</td><td>$tgl_surat_tugas
			</td></tr>";
			echo "<tr><td>no_surat_tugas</td><td>$no_surat_tugas
			</td></tr>";
			echo "<tr><td>kode_tuk</td><td>$kode_tuk
			</td></tr>";
			echo "<tr><td>nama_tuk</td><td>$nama_tuk";
			echo "</td></tr>";
			echo "<tr><td>tgl_uji</td><td>$tgl_uji";
			echo "</td></tr>";
			echo "<tr><td>tgl_selesai_uji</td><td>$tgl_selesai_uji
			</td></tr>";
			echo "<tr><td>metode_uji</td><td>$metode_uji
			</td></tr>";
			echo "<tr><td>uji_praktek_atau_observasi_lapangan</td><td>$uji_praktek_atau_observasi_lapangan
			</td></tr>";
			echo "<tr><td>uji_tulis</td><td>$uji_tulis
			</td></tr>";
			echo "<tr><td>uji_lisan</td><td>$uji_lisan
			</td></tr>";
			echo "<tr><td>wawancara</td><td>$wawancara
			</td></tr>";
			echo "<tr><td>penyelenggaraan_uji</td><td>$penyelenggaraan_uji";
			echo "</td></tr>";
			echo "<tr><td>url_surat_tugas</td><td>"; if(!empty($url_surat_tugas)){echo "$url_surat_tugas &nbsp;&nbsp;<a href='$url_surat_tugas' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_surat_rekomendasi_akhir</td><td>"; if(!empty($url_surat_rekomendasi_akhir)){echo "$url_surat_rekomendasi_akhir &nbsp;&nbsp;<a href='$url_surat_rekomendasi_akhir' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_apl01</td><td>"; if(!empty($url_apl01)){echo "$url_apl01 &nbsp;&nbsp;<a href='$url_apl01' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_apl02</td><td>"; if(!empty($url_apl02)){echo "$url_apl02 &nbsp;&nbsp;<a href='$url_apl02' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_dokumentasi_asesmen</td><td>"; if(!empty($url_bukti_asesmen)){echo "$url_bukti_asesmen &nbsp;&nbsp;<a href='$url_bukti_asesmen' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_form_uji_tulis</td><td>"; if(!empty($url_form_uji_tulis)){echo "$url_form_uji_tulis &nbsp;&nbsp;<a href='$url_form_uji_tulis' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>tgl_pelaksaaan_form_uji_tulis</td><td>$tgl_pelaksaaan_form_uji_tulis";
			echo "</td></tr>";
			echo "<tr><td>url_form_uji_lisan</td><td>"; if(!empty($url_form_uji_lisan)){echo "$url_form_uji_lisan &nbsp;&nbsp;<a href='$url_form_uji_lisan' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>tgl_pelaksaaan_form_uji_lisan</td><td>$tgl_pelaksaaan_form_uji_lisan";
			echo "</td></tr>";
			echo "<tr><td>url_form_wawancara</td><td>"; if(!empty($url_form_wawancara)){echo "$url_form_wawancara &nbsp;&nbsp;<a href='$url_form_wawancara' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>tgl_pelaksaaan_form_wawancara</td><td>$tgl_pelaksaaan_form_wawancara";
			echo "</td></tr>";
			echo "<tr><td>tgl_verifikasi_apl01</td><td>$tgl_verifikasi_apl01";
			echo "</td></tr>";
			echo "<tr><td>tgl_verifikasi_apl02</td><td>$tgl_verifikasi_apl02";
			echo "</td></tr>";
			echo "<tr><td>tgl_dokumentasi</td><td>$tgl_dokumentasi";
			echo "</td></tr>";
			echo "<tr><td>url_form_uji_praktek_atau_observasi_lapangan</td><td>"; if(!empty($url_form_uji_praktek_atau_observasi_lapangan)){echo "$url_form_uji_praktek_atau_observasi_lapangan &nbsp;&nbsp;<a href='$url_form_uji_praktek_atau_observasi_lapangan' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan</td><td>$tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan
			</td></tr>";
			echo "<tr><td>nama_admin_lsp</td><td>$nama_admin_lsp";
			echo "</td></tr>";
			echo "<tr><td>tgl_periksa_admin_lsp</td><td>$tgl_periksa_admin_lsp";
			echo "</td></tr>";
			echo "<tr><td>url_surat_verifikasi_tuk</td><td>"; if(!empty($url_surat_verifikasi_tuk)){echo "$url_surat_verifikasi_tuk &nbsp;&nbsp;<a href='$url_surat_verifikasi_tuk' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>tgl_kegiatan_pra_asesmen</td><td>$tgl_kegiatan_pra_asesmen";
			echo "</td></tr>";
			echo "<tr><td>url_absensi_kegiatan_pra_asesmen</td><td>"; if(!empty($url_absensi_kegiatan_pra_asesmen)){echo "$url_absensi_kegiatan_pra_asesmen &nbsp;&nbsp;<a href='$url_absensi_kegiatan_pra_asesmen' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_absensi_kegiatan_asesmen</td><td>"; if(!empty($url_absensi_kegiatan_asesmen)){echo "$url_absensi_kegiatan_asesmen &nbsp;&nbsp;<a href='$url_absensi_kegiatan_asesmen' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_mapa01</td><td>"; if(!empty($url_mapa01)){echo "$url_mapa01 &nbsp;&nbsp;<a href='$url_mapa01' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_mapa02</td><td>"; if(!empty($url_mapa02)){echo "$url_mapa02 &nbsp;&nbsp;<a href='$url_mapa02' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak01</td><td>"; if(!empty($url_ak01)){echo "$url_ak01 &nbsp;&nbsp;<a href='$url_ak01' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak02</td><td>"; if(!empty($url_ak02)){echo "$url_ak02 &nbsp;&nbsp;<a href='$url_ak02' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak03</td><td>"; if(!empty($url_ak03)){echo "$url_ak03 &nbsp;&nbsp;<a href='$url_ak03' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak04</td><td>"; if(!empty($url_ak04)){echo "$url_ak04 &nbsp;&nbsp;<a href='$url_ak04' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak05</td><td>"; if(!empty($url_ak05)){echo "$url_ak05 &nbsp;&nbsp;<a href='$url_ak05' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ak07</td><td>"; if(!empty($url_ak07)){echo "$url_ak07 &nbsp;&nbsp;<a href='$url_ak07' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia01</td><td>"; if(!empty($url_ia01)){echo "$url_ia01 &nbsp;&nbsp;<a href='$url_ia01' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia02</td><td>"; if(!empty($url_ia02)){echo "$url_ia02 &nbsp;&nbsp;<a href='$url_ia02' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia03</td><td>"; if(!empty($url_ia03)){echo "$url_ia03 &nbsp;&nbsp;<a href='$url_ia03' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia04a</td><td>"; if(!empty($url_ia04a)){echo "$url_ia04a &nbsp;&nbsp;<a href='$url_ia04a' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia04b</td><td>"; if(!empty($url_ia04b)){echo "$url_ia04b &nbsp;&nbsp;<a href='$url_ia04b' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia05</td><td>"; if(!empty($url_ia05)){echo "$url_ia05 &nbsp;&nbsp;<a href='$url_ia05' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia06</td><td>"; if(!empty($url_ia06)){echo "$url_ia06 &nbsp;&nbsp;<a href='$url_ia06' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia07</td><td>"; if(!empty($url_ia07)){echo "$url_ia07 &nbsp;&nbsp;<a href='$url_ia07' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia08</td><td>"; if(!empty($url_ia08)){echo "$url_ia08 &nbsp;&nbsp;<a href='$url_ia08' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia09</td><td>"; if(!empty($url_ia09)){echo "$url_ia09 &nbsp;&nbsp;<a href='$url_ia09' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			echo "<tr><td>url_ia10</td><td>"; if(!empty($url_ia10)){echo "$url_ia10 &nbsp;&nbsp;<a href='$url_ia10' class='btn btn-success btn-xs' target='_blank'>Lihat</a>";}
			echo "</td></tr>";
			//================================================================================================================
			echo "</table>";

		/* }else{
			echo "Data Tempat Uji Kompetensi (TUK) tidak ditemukan di SIKI LPJK";
		} */
	}
	echo "<div class='alert alert-warning alert-dismissible'>
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
		<h4><i class='icon fa fa-check'></i> PERHATIAN !</h4>
		Pastikan dokumen rekaman MUK atau dokumen berita acara, presensi, (formulir atau lampiran) telah memiliki URL yang benar dan dapat dibuka. Jika terdapat dokumen yang tidak sesuai silahkan unggah kembali melalui laman jadwal.</div>";
	echo "<a href='media.php?module=pesertaasesmen&idj=$id_jadwal' class='btn btn-success btn-xs'>Kembali</a>";
	echo "<a href='posttgsasesorsiki.php?ida=$id_asesi&idj=$id_jadwal' class='btn btn-success btn-xs pull-right'>Kirim Penugasan Asesor ke SIKI LPJK</a>";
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