<?php
	require_once "../config/koneksi.php";
	require_once "../config/library.php";
	require_once "../config/fungsi_indotgl.php";
	
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$urldomain=$iden['url_domain'];
	
	// cek apakah LSP Kontruksi
	$sqlakunpupr="SELECT * FROM `user_pupr`";
	$akunpupr=$conn->query($sqlakunpupr);
	$pupr=$akunpupr->num_rows;

	ini_set('post_max_size', '20M');
	ini_set('upload_max_filesize', '20M');

	//cek apakah sudah pernah upload
	$sqlcekfilecert="SELECT * FROM `asesi_asesmen` WHERE `id`='$_POST[idpost]'";
	$cekfilecert=$conn->query($sqlcekfilecert);
	$fcertx=$cekfilecert->fetch_assoc();
	
	function uploadDocCert($filecert){
		// Ekstensi yang diperbolehkan
		$allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

		// Folder tujuan
		$destination = "../foto_asesicert/";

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
		$namafilesertifikat = time() . "_" . md5(uniqid()) . "." . $file_ext;

		// 5. Upload file
		if (!move_uploaded_file($file_tmp, $destination . $namafilesertifikat)) {
			echo "Gagal meng-upload file.";
			return null;
		}

		return $namafilesertifikat;
	}

	$post0=addslashes($_POST['idpost']);
	$post1="no_serisertifikat".$post0;
	$post2="no_lisensi".$post0;
	$post3="masa_berlaku".$post0;
	$post4="file".$post0;
	$filecert = $_FILES[$post4];

	$namafilesertifikat= uploadDocCert($filecert);

	$sqlupdatecert="UPDATE `asesi_asesmen` SET `no_serisertifikat`='$_POST[$post1]',`no_lisensi`='$_POST[$post2]',`masa_berlaku`='$_POST[$post3]',`foto_sertifikat`='$namafilesertifikat' WHERE `id`='$post0'";
	$conn->query($sqlupdatecert);
	
	if ($pupr>0){
		// authorisasi sistem BNSP
		$sqlgetatoken2="SELECT * FROM `user_bnsp`";
		$gettoken2=$conn->query($sqlgetatoken2);
		$tokenx=$gettoken2->fetch_assoc();
		$tokenuserx=$tokenx['username'];
		$tokenkeyx=$tokenx['password'];
		//if(!empty($namafilesertifikat)){
			/* $curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://konstruksi.bnsp.go.id/api/v1/auth',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_HTTPHEADER => array(
				'x-bnsp-user: '.$tokenuserx.'',
				'x-bnsp-key: '.$tokenkeyx.'',
				'Content-Type: application/json',
				'Content-Length: 0',
				'Connection: keep-alive',
				'Accept-Encoding: gzip, deflate',
				'User-Agent: PostmanRuntime/7.29.0'
			  ),
			));
	
			$response = curl_exec($curl);
			$err = curl_error($curl);
	
			curl_close($curl);
	
			//echo "$response";
	
			$datanya=json_decode($response, true);
			$thepesan=$datanya["message"];
			$thedata=$datanya["data"]["token"]; */
			//======================================================
			$getdataasesmen="SELECT * FROM `asesi_asesmen` WHERE `id`='$post0'";
			$dataasesmen=$conn->query($getdataasesmen);
			$dtasm=$dataasesmen->fetch_assoc();
			$sqljadwaltuk="SELECT * FROM `jadwal_asesmen` WHERE `id`='$dtasm[id_jadwal]'";
			$jadwaltuk=$conn->query($sqljadwaltuk);
			$jdw=$jadwaltuk->fetch_assoc();
			$sqlgetasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$dtasm[id_asesi]'";
			$getasesi=$conn->query($sqlgetasesi);
			$as=$getasesi->fetch_assoc();
			$sqlceksertifikat="SELECT * FROM `sertifikat` WHERE `id_asesi`='$dtasm[id_asesi]' AND `id_jadwal`='$dtasm[id_jadwal]'";
			$ceksertifikat=$conn->query($sqlceksertifikat);
			$certx=$ceksertifikat->fetch_assoc();
	
			// get skema LSP
			$sqlgetskemanya="SELECT * FROM `skema_kkni` WHERE `id`='$dtasm[id_skemakkni]'";
			$getskemanya=$conn->query($sqlgetskemanya);
			$skmnya=$getskemanya->fetch_assoc();
			$kode_lpjk=$skmnya['kode_skema'];
			/* $curl = curl_init();
	
			curl_setopt_array($curl, array(
			  CURLOPT_URL => "https://konstruksi.bnsp.go.id/api/v1/skema?kode_lpjk=".$kode_lpjk,
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => "",
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 30,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => "GET",
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'Content-Length: 0',
				'Connection: keep-alive',
				'Accept-Encoding: gzip, deflate',
				'User-Agent: PostmanRuntime/7.29.0',
				'x-authorization: '.$thedata
			  ),
			));
	
			$response3 = curl_exec($curl);
			$err = curl_error($curl);
	
			curl_close($curl);
			//echo "<br />".$response3;
			$datanya3=json_decode($response3, true);
			 
			$jabker_id=$datanya3["data"]["id"];
			$jabkerint=(int)$jabker_id;
	
			$jadwal_id=$jdw['id_jadwalbnsp'];
			$nik_peserta=$as['no_ktp'];
			$nomor_sertifikat=$certx['no_sertifikat'];
			$nomor_reg=$certx['no_register'];
			$nomor_reg_lpjk=$certx['no_registrasisertifikat'];
			$link_sertifikat="https://".$urldomain."/foto_asesicert/".$dtasm['foto_sertifikat'];
			$tgl_srtf=$certx['tgl_terbit'];
			$tgl_srtf_end=$certx['masa_berlaku'];
			$url_surat_pernyataan_pemegang_sertifikat="https://".$urldomain."/foto_pernyataancert/".$dtasm['file_pernyataancert'];
	
			$datas=array(
				'jadwal_id' => $jadwal_id,
				'nik_peserta' => $nik_peserta,
				'nomor_sertifikat' => $nomor_sertifikat,
				'nomor_reg' => $nomor_reg,
				'nomor_reg_lpjk' => $nomor_reg_lpjk,
				'link_sertifikat' => $link_sertifikat,
				'tgl_srtf' => $tgl_srtf,
				'tgl_srtf_end' => $tgl_srtf_end
			);
			$payload=json_encode($datas, true);
	
			$curl = curl_init();
	
			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://konstruksi.bnsp.go.id/api/v1/jadwal/peserta/sertifikat',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS => array(
				'jadwal_id' => $jadwal_id,
				'nik_peserta' => $nik_peserta,
				'skema_id' => $jabkerint,
				'nomor_sertifikat' => $nomor_sertifikat,
				'nomor_reg' => $nomor_reg,
				'nomor_reg_lpjk' => $nomor_reg_lpjk,
				'link_sertifikat' => $link_sertifikat,
				'tgl_srtf' => $tgl_srtf,
				'tgl_srtf_end' => $tgl_srtf_end
			  ),
			  CURLOPT_HTTPHEADER => array(
				'x-authorization: '.$thedata.''
			  ),
			));
	
			$response = curl_exec($curl);
	
			curl_close($curl);
			//echo "$response";
	
			// pencatatan final di LPJK
			
			$sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
			$gettoken=$conn->query($sqlgetatoken);
			$tokenx=$gettoken->fetch_assoc();
			$tokennya=$tokenx['token'];
			if ($dtasm['fresh_graduate']=='Y'){
				$urlnyalpjk="https://siki.pu.go.id/siki-api/v1/izin-final-skk-fg/".$as['no_pendaftaran'];
			}elseif($dtasm['balai']=='Y'){
				$urlnyalpjk="https://siki.pu.go.id/siki-api/v1/izin-final-skk-balai/".$as['no_pendaftaran'];
			}else{
				$urlnyalpjk="https://siki.pu.go.id/siki-api/v1/izin-final-skk/".$as['no_pendaftaran'];
			}
			$curl2 = curl_init();
	
			curl_setopt_array($curl2, array(
			  CURLOPT_URL => $urlnyalpjk,
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"file_lampiran":{
					"link_e_sertifikat":"'.$link_sertifikat.'",
					"url_surat_pernyataan_pemegang_sertifikat":"'.$url_surat_pernyataan_pemegang_sertifikat.'"
			
				}
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'token: '.$tokennya
			  ),
			));
	
			$response2 = curl_exec($curl2);
	
			curl_close($curl2); */
			//echo "$response2";
			$sqlupdatecert2="UPDATE `sertifikat` SET `no_blangko`='$_POST[$post1]' WHERE `no_sertifikat`='$_POST[$post2]'";
			$conn->query($sqlupdatecert2);
			echo "<script>alert('e-Sertifikat/ Scan Sertifikat berhasil diunggah'); window.location='media.php?module=cariasesi';</script>";	
		//}else{
		//	echo "<script>alert('e-Sertifikat tidak tersedia atau gagal diunggah, silahkan lakukan unggah sertifikat kembali'); window.location='media.php?module=cariasesi';</script>";
		//}
	}else{
		$sqlupdatecert2="UPDATE `sertifikat` SET `no_blangko`='$_POST[$post1]' WHERE `no_sertifikat`='$_POST[$post2]'";
		$conn->query($sqlupdatecert2);
		echo "<script>alert('Ungah Arsip Sertifikat Berhasil'); window.location='media.php?module=cariasesi';</script>";
	}							
?>