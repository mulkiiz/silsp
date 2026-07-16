<?php
	require_once "../config/koneksi.php";
	include "../config/library.php";
	include "../config/fungsi_indotgl.php";
	include "../classes/class.phpmailer.php";

	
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

	function uploadDocCert($filecert){
	//$file_max_weight = 20000000; //Ukuran maksimal yg dibolehkan( 20 Mb)
	$ok_ext = array('jpg','png','gif','jpeg','JPG','PNG','GIF','JPEG','pdf','PDF'); // ekstensi yang diijinkan
	$destination = "../foto_surat/"; // tempat buat upload
	$filename = explode(".", $filecert['name']); 
	$file_name = $filecert['name'];
	$file_name_no_ext = isset($filename[0]) ? $filename[0] : null;
	$file_extension = $filename[count($filename)-1];
	$file_weight = $filecert['size'];
	$file_type = $filecert['type'];

	// Jika tidak ada error
	if( $filecert['error'] == 0 ){					
		$dateNow = date_create();
		$time_stamp = date_format($dateNow, 'U');
			if(in_array($file_extension, $ok_ext)):
				//if( $file_weight <= $file_max_weight ):
					$fileNewName = $time_stamp.md5( $file_name_no_ext[0].microtime() ).".".$file_extension;
					$namafilesertifikat=$fileNewName;
					if( move_uploaded_file($filecert['tmp_name'], $destination.$fileNewName) ):
						//echo" File uploaded !";
					else:
						//echo "can't upload file.";
					endif;
				//else:
					//echo "File too heavy.";
				//endif;
			else:
				echo "File type is not supported.";
			endif;
			}	
		return $namafilesertifikat;
	}

	$post0=$_POST['idpost'];
	$post1="no_serisertifikat".$post0;
	$post2="no_lisensi".$post0;
	$post3="masa_berlaku".$post0;
	$post4="file".$post0;
	$filecert = $_FILES[$post4];

	$namafilesertifikat= uploadDocCert($filecert);
	
	if ($pupr>0){
		// authorisasi sistem BNSP
		$sqlgetatoken2="SELECT * FROM `user_bnsp`";
		$gettoken2=$conn->query($sqlgetatoken2);
		$tokenx=$gettoken2->fetch_assoc();
		$tokenuserx=$tokenx['username'];
		$tokenkeyx=$tokenx['password'];

		$curl = curl_init();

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
		$thedata=$datanya["data"]["token"];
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
		$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$jdw[id_skemakkni]'";
		$skema=$conn->query($sqlskema);
		$sq=$skema->fetch_assoc();

		// mendapatkan data jabatan kerja

		$curl = curl_init();

		curl_setopt_array($curl, [
		  CURLOPT_URL => "https://konstruksi.bnsp.go.id/api/v1/master/jabatan",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => [
			"x-authorization: ".$thedata
		  ],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);
		//echo "$response";
		/* if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		} */
		$datanya=json_decode($response, true);
		 
		/*Dynamically generating rows & columns*/
		for($i = 0; $i < sizeof($datanya["data"]); $i++)
		{
			if (trim($datanya["data"][$i]["kode"])==trim($sq['kode_skema'])){
				$klasifikasi_id=$datanya["data"][$i]["id_klas"];
				$subklasifikasi_id=$datanya["data"][$i]["id_sub_klas"];
				$jabker_id=$datanya["data"][$i]["data_id_jabatan_kerja"];
			}
		}
		/*Printing temp variable which holds table*/

		//if (empty($tt['id_tuk_bnsp'])){
		//	echo "<script>alert('Maaf TUK Belum sesuai dengan data Sistem BNSP, silahkan cek di laman TUK'); window.location='media.php?module=jadwalasesmen';</script>";
		//}else{
			// get skema LSP

			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => "https://konstruksi.bnsp.go.id/api/v1/skema/all?klasifikasi_id=".$klasifikasi_id."&subklasifikasi_id=".$subklasifikasi_id,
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
			/* if ($err) {
			  echo "cURL Error #:" . $err;
			} else {
			  echo $response;
			} */
			$datanya3=json_decode($response3, true);
			 
			/*Dynamically generating rows & columns*/
			for($i = 0; $i < sizeof($datanya3["data"]); $i++)
			{
				if (trim($datanya3["data"][$i]["kode_lpjk"])==trim($sq['kode_skema'])){
					$jabker_id=$datanya3["data"][$i]["id"];
				}
			}
			
			$jabkerint=(int)$jabker_id;
			//$tuk_id=(int)$tt['id_tuk_bnsp'];

		//}

		
		$jadwal_id=$jdw['id_jadwalbnsp'];
		$nik_peserta=$as['no_ktp'];
		$nomor_blanko=$certx['no_blangko'];
		$skema_id=$jabkerint;
		

		/* $datas=array(
			'nik_peserta' => $nik_peserta,
			'nomor_blanko' => $nomor_sertifikat,
			'nomor_reg' => $nomor_reg,
			'nomor_reg_lpjk' => $nomor_reg_lpjk,
			'link_sertifikat' => $link_sertifikat,
			'tgl_srtf' => $tgl_srtf,
			'tgl_srtf_end' => $tgl_srtf_end
		);
		$payload=json_encode($datas, true); */

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://konstruksi.bnsp.go.id/api/v1/jadwal/peserta/cabut',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS => array(
			'nik_peserta' => $nik_peserta,
			'nomor_blanko' => $nomor_blanko,
			'skema_id' => $skema_id
		  ),
		  CURLOPT_HTTPHEADER => array(
			'x-authorization: '.$thedata.''
		  ),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		//echo "$response";

		// pencatatan final di LPJK
		
		/* $sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
		$gettoken=$conn->query($sqlgetatoken);
		$tokenx=$gettoken->fetch_assoc();
		$tokennya=$tokenx['token'];
		if ($dtasm['fresh_graduate']=='Y'){
			$urlnyalpjk="https://siki.pu.go.id/siki-api/v1/izin-final-skk-fg/".$as['no_pendaftaran'];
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
				"link_e_sertifikat":"'.$link_sertifikat.'"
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
		$sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
		$gettoken=$conn->query($sqlgetatoken);
		$tokenx=$gettoken->fetch_assoc();
		$tokennya=$tokenx['token'];
		//Kirim Email ke Asesi-----------------------------------
			$email=$as['email'];
			$namanya=$as['nama'];
			$no_hp=$as['nohp'];
			// Kirim email dalam format HTML ke Pendaftar
				$pesan ="Sertifikat Anda DICABUT<br /><br />  
						ID Asesi: $as[no_pendaftaran] <br />
						Nama: $namanya <br />
						Nomor Handphone: $as[nohp] <br />
						Nomor Blangko Sertifikat: $nomor_blangko<br />
						<br /><br />Bersama ini Sertifikat Anda telah dinyatakan DICABUT. Silahkan cek di dashboard Anda.<br /><br />";
					$subjek="Maaf, SKK Anda dinyatakan Dicabut oleh LSP";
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
			//mail($email,$subjek,$pesan,$dari);
			//SMS Pendaftar
				$isisms="Yth. $namanya Sertifikat Kompetensi Anda telah dinyatakan Dicabut, lihat info di laman https://perizinan.pu.go.id/portal";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
				}
		//-----------------------------------------------------
		if (isset($dtasm['id_asesi'])){
			if ($pupr>0){
				// kirim status ke siki.pu.go.id ======================================
				if ($dtasm['fresh_graduate']=='Y'){
					$urlnyaxxx='https://siki.pu.go.id/siki-api/v1/permohonan-skk-fg/'.$dtasm['id_asesi'];
				}elseif($dtasm['balai']=='Y'){
					$urlnyaxxx='https://siki.pu.go.id/siki-api/v1/permohonan-skk-balai/'.$dtasm['id_asesi'];
				}else{
					$urlnyaxxx='https://siki.pu.go.id/siki-api/v1/permohonan-skk/'.$dtasm['id_asesi'];
				}
				$curlxxx = curl_init();
				curl_setopt_array($curlxxx, array(
				  CURLOPT_URL => $urlnyaxxx,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS => array('kd_status' => '91','keterangan' => 'Pencabutan'),
				  CURLOPT_HTTPHEADER => array(
						'token: '.$tokennya
					),
				));
				$responsexxx = curl_exec($curlxxx);
				curl_close($curlxxx);
				// =================================================================
		// log hit siki PUPR ================================================
		$urlpage =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
$sqllioghitsiki="INSERT INTO `loghitsikipupr`(`url`, `entitas`,`page`) VALUES ('$urlnyaxxx','admin','$urlpage')";
		$conn->query($sqllioghitsiki);
		//===============================================================================
				//echo "<script>alert('Sertifikat dinyatakan dicabut');location.href = 'media.php?module=cariasesi'</script>";
				echo "<script>alert('Pencabutan Sertifikat BNSP : ".$response.", LPJK : ".$responsexxx.", silahkan cek di laman Sisfo BNSP dan Portal Perizinan'); window.location='media.php?module=cariasesi';</script>";
			}
		}else{
			echo "<script>alert('Maaf ID Izin tersebut Tidak Ditemukan');</script>";
		}
		$sqlupdatecert2="UPDATE `sertifikat` SET `status`='Pencabutan', `file_docpencabutan`='$namafilesertifikat' WHERE `no_sertifikat`='$_POST[$post2]'";
		$conn->query($sqlupdatecert2);
	}else{
		$sqlupdatecert2="UPDATE `sertifikat` SET `status`='Pencabutan' WHERE `no_sertifikat`='$_POST[$post2]'";
		$conn->query($sqlupdatecert2);
		echo "<script>alert('Pencabutan Sertifikat Berhasil'); window.location='media.php?module=cariasesi';</script>";
	}							
?>