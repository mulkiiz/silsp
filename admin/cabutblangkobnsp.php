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
		$id_skemaasesi=addslashes($_POST['skema']);
		$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemaasesi'";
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
		
		//$jadwal_id=$jdw['id_jadwalbnsp'];
		$nik_peserta=addslashes($_POST['no_ktp']);
		$nomor_blanko=addslashes($_POST['no_blangko']);
		$skema_id=$jabkerint;
		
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
		echo "<script>alert('Pencabutan Blangko Sertifikat BNSP ".$response."'); window.location='media.php?module=cabutblangkobnsp';</script>";

	}else{
		echo "<script>alert('Tidak diperkenankan Pencabutan Sertifikat untuk LSP Non Konstruksi.'); window.location='media.php?module=cabutblangkobnsp';</script>";
	}							
?>