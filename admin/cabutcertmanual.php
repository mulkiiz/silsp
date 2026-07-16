<?php
	require_once "../config/koneksi.php";
	include "../config/library.php";
	include "../config/fungsi_indotgl.php";
	include "../classes/class.phpmailer.php";

	
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$urldomain=$iden['url_domain'];
	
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
			'nik_peserta' => 6402062911790004,
			'nomor_blanko' => F7063916,
			'skema_id' => 63060
		  ),
		  CURLOPT_HTTPHEADER => array(
			'x-authorization: '.$thedata.''
		  ),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		echo $response;
			
?>