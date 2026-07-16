<?php
$id_asesi=addslashes($_GET['ida']);
$id_jadwal=addslashes($_GET['idj']);
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, untuk masuk <b>Halaman Administrator</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div> <a href='index.php'><img src='../images/lock.png'  height=176 width=143></a>
    </div>";
	echo "<input type=button class=simplebtn value='LOGIN DI SINI' onclick=location.href='index.php'></a></center>";
}else{
	include "../config/koneksi.php";
	//ini_set('display_errors',1); 
	//error_reporting(E_ALL);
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
			//}else{
			//	$idasesorbertugas=$METasesor;
			//}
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
			//echo "$response";
			/*Fetching JSON file content using php file_get_contents method*/
			/* $data = json_decode($response, true);
			// log hit siki PUPR ================================================
			$urlpage =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
			$sqllioghitsiki="INSERT INTO `loghitsikipupr`(`url`, `entitas`,`page`) VALUES ('$urlnya','admin','$urlpage')";
			$conn->query($sqllioghitsiki);
			//===============================================================================

			/*Initializing temp variable to design table dynamically*/
			//$temp = "<div style='overflow-x:auto;'><table id='example2' class='table table-bordered table-striped'>";
			//$temp .= "<thead><tr><th>NO.</th><th>ID TUK</th><th>ID LSP</th><th>KODE TUK</th><th>JENIS TUK</th><th>NAMA</th><th>ALAMAT</th><tr></thead><tbody>";
			/*Dynamically generating rows & columns*/
			//$nourut=1;
			/* for($i = 0; $i < sizeof($data["data"]); $i++)
			{
				//echo $data["data"][$i]["id_lsp"]."---";
				//echo $iden['id_lsppupr']."<br/>";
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
			}
			$kode_tuk=$kode_tukx;
			$nama_tuk=$nama_tukx; */
			$kode_tuk=$tt['kode_tuk'];
			$nama_tuk=$tt['nama'];
			// get tanggal asesmen
			/* $sqljadwaltukx="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
			$jadwaltukx=$conn->query($sqljadwaltukx);
			$jdwx=$jadwaltukx->fetch_assoc(); */
			
			$tgl_uji=$hslasm['tgl_asesmen'];
			$tgl_selesai_uji=$jdw['tgl_asesmen_akhir'];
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
			if(empty($jdw['file_surattugas'])){
				echo "<script>alert('File Surat Tugas Asesor belum diunggah'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
			}elseif(empty($jdw['file_skkeputusan'])){
				echo "<script>alert('File SK Keputusan Asesmen belum diunggah'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
			}elseif(empty($pnas['file_apl01'])){
				echo "<script>alert('File APL 01 Asesi belum diunggah'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
			}elseif(empty($pnas['file_apl02'])){
				echo "<script>alert('File APL 02 Asesi belum diunggah'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
			}elseif(empty($pnas['foto_buktiasesmen'])){
				echo "<script>alert('File Dokumentasi Foto Asesmen belum diunggah'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
			}else{
				$metode_uji=$metodeujinya;
				// get pelaksanaan uji dari jadwal asesmen
				$penyelenggaraan_uji=$jdw['pelaksanaan_uji'];
				// get URL surat tugas asesor
				$url_surat_tugas='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_surattugas'];
				// get URL surat keputusan asesmen
				$url_surat_rekomendasi_akhir='https://'.$iden['url_domain'].'/foto_surat/'.$jdw['file_skkeputusan'];;
				// get URL APL 01
				$url_apl01='https://'.$iden['url_domain'].'/file_apl01/'.$pnas['file_apl01'];
				// get URL APL 02
				$url_apl02='https://'.$iden['url_domain'].'/file_apl02/'.$pnas['file_apl02'];
				// get URL Foto Bukti Asesmen
				$url_bukti_asesmen='https://'.$iden['url_domain'].'/foto_buktiasesmen/'.$pnas['foto_buktiasesmen'];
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
				$url_surat_verifikasi_tuk='https://'.$iden['url_domain'].'/file_vertuk/'.$jdwx['file_vertuk'];
				$tgl_kegiatan_pra_asesmen=$jdwx['tgl_pra_asesmen'];
				$url_absensi_kegiatan_pra_asesmen='https://'.$iden['url_domain'].'/file_presensipra/'.$jdwx['file_presensipra'];
				$url_absensi_kegiatan_asesmen='https://'.$iden['url_domain'].'/file_presensi/'.$jdwx['file_presensi'];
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

				$curlxa = curl_init();
				$jsonDataa = array(
					'id_asesor' => $id_asesor1,
					'id_asesor_2' => $id_asesor2,
					'rekomendasi' => $rekomendasi,
					'catatan' => $catatan,
					'tgl_surat_tugas' => $tgl_surat_tugas,
					'no_surat_tugas' => $no_surat_tugas,
					'kode_tuk' => $kode_tuk,
					'nama_tuk' => $nama_tuk,
					'tgl_uji' => $tgl_uji,
					'tgl_selesai_uji' => $tgl_selesai_uji,
					'metode_uji' => $metode_uji,
					'uji_praktek_atau_observasi_lapangan' => $uji_praktek_atau_observasi_lapangan,
					'uji_tulis' => $uji_tulis,
					'uji_lisan' => $uji_lisan,
					'wawancara' => $wawancara,
					'penyelenggaraan_uji' => $penyelenggaraan_uji,
					'url_surat_tugas' => $url_surat_tugas,
					'url_surat_rekomendasi_akhir' => $url_surat_rekomendasi_akhir,
					'url_apl01' => $url_apl01,
					'url_apl02' => $url_apl02,
					'url_dokumentasi_asesmen' => $url_bukti_asesmen,
					'url_form_uji_tulis' => $url_form_uji_tulis,
					'tgl_pelaksaaan_form_uji_tulis' => $tgl_pelaksaaan_form_uji_tulis,
					'url_form_uji_lisan' => $url_form_uji_lisan,
					'tgl_pelaksaaan_form_uji_lisan' => $tgl_pelaksaaan_form_uji_lisan,
					'url_form_wawancara' => $url_form_wawancara,
					'tgl_pelaksaaan_form_wawancara' => $tgl_pelaksaaan_form_wawancara,
					'tgl_verifikasi_apl01' => $tgl_verifikasi_apl01,
					'tgl_verifikasi_apl02' => $tgl_verifikasi_apl02,
					'tgl_dokumentasi' => $tgl_dokumentasi,
					'url_form_uji_praktek_atau_observasi_lapangan' => $url_form_uji_praktek_atau_observasi_lapangan,
					'tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan' => $tgl_pelaksaaan_form_uji_praktek_atau_observasi_lapangan,
					// item baru 2025
					'nama_admin_lsp' => $nama_admin_lsp,
					'tgl_periksa_admin_lsp' => $tgl_periksa_admin_lsp,
					'url_surat_verifikasi_tuk' => $url_surat_verifikasi_tuk,
					'tgl_kegiatan_pra_asesmen' => $tgl_kegiatan_pra_asesmen,
					'url_absensi_kegiatan_pra_asesmen' => $url_absensi_kegiatan_pra_asesmen,
					'url_absensi_kegiatan_asesmen' => $url_absensi_kegiatan_asesmen,
					'url_mapa01' => $url_mapa01,
					'url_mapa02' => $url_mapa02,
					'url_ak01' => $url_ak01,
					'url_ak02' => $url_ak02,
					'url_ak03' => $url_ak03,
					'url_ak04' => $url_ak04,
					'url_ak05' => $url_ak05,
					'url_ak07' => $url_ak07,
					'url_ia01' => $url_ia01,
					'url_ia02' => $url_ia02,
					'url_ia03' => $url_ia03,
					'url_ia04a' => $url_ia04a,
					'url_ia04b' => $url_ia04b,
					'url_ia05' => $url_ia05,
					'url_ia06' => $url_ia06,
					'url_ia07' => $url_ia07,
					'url_ia08' => $url_ia08,
					'url_ia09' => $url_ia09,
					'url_ia10' => $url_ia10
				);
				$jsonDataEncodeda = json_encode($jsonDataa);
				//echo $jsonDataEncodeda;
				$urlpencatatanskkpupra="https://siki.pu.go.id/siki-api/v2/asesor-lsp-penugasan/".$pnas['id_asesi'];
				curl_setopt_array($curlxa, array(
				CURLOPT_URL => $urlpencatatanskkpupra,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $jsonDataEncodeda,
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'token: '.$tokennya
				),
				));
				$responselpjka = curl_exec($curlxa);
				curl_close($curlxa);
				//echo $responselpjka;
				$deca = json_decode($responselpjka, true);
				// log hit siki PUPR ================================================
				$urlpage =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
				$sqllioghitsiki="INSERT INTO `loghitsikipupr`(`url`, `entitas`,`page`) VALUES ('$urlpencatatanskkpupra','admin','$urlpage')";
				$conn->query($sqllioghitsiki);
				//===============================================================================
				//if ($deca["status"]=='errors'){
				//	echo "<script>alert('".$deca["message"]."'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
				//}else{
				echo "<script>alert('".$responselpjka."'); window.location='media.php?module=pesertaasesmen&idj=$id_jadwal';</script>";
				//}
			}
		//echo $jsonDataEncodeda;
		//echo $responselpjka;
		//================================================================================================================
	}
}
?>