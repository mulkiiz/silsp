<?php

include "config/koneksi.php";



$passwordgen=rand(100000,999999);

$password=md5($passwordgen);

//if ($_POST['propinsi']!='' && $_POST['kota']!=''){

    $digitthn=date("Y");

    $digitbln=date("m");

    $digittgl=date("d");

    $digitnohp=substr($_POST['nohp'],-3);

    $gennopendaf=$digitthn.$digitbln.$digittgl.$digitnohp; // 13 digit ketentuan BRIVA

    //$ip = $_SERVER['REMOTE_ADDR']?:($_SERVER['HTTP_X_FORWARDED_FOR']?:$_SERVER['HTTP_CLIENT_IP']);

    $tglpesan=date("Y-m-d");



	// mendapatka nominal pesanan

	$sqlgethargaproduk="SELECT * FROM `biaya_sertifikasi` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `jenis_biaya`='1'";

	$gethargaproduk=$conn->query($sqlgethargaproduk);

	$hrg=$gethargaproduk->fetch_assoc();

	$nominalpesanan=$hrg['nominal'];



	$sqlidentitas="SELECT * FROM `identitas`";

	$getidentitas=$conn->query($sqlidentitas);

	$idw=$getidentitas->fetch_assoc();

	$urlweb=$idw['url_domain'];

	$namaweb=$idw['nama_lsp'];

	$sqlidentitas2="SELECT * FROM `lsp`";

	$getidentitas2=$conn->query($sqlidentitas2);

	$idw2=$getidentitas2->fetch_assoc();
	$emailweb=$idw2['email'];
	

	function BRIVAGenerateToken($client_id, $secret_id){

		$url = "https://sandbox.partner.api.bri.co.id/oauth/client_credential/accesstoken?grant_type=client_credentials";

		$data = "client_id=".$client_id."&client_secret=".$secret_id;

		$ch = curl_init();



		curl_setopt($ch, CURLOPT_URL,$url);

		curl_setopt($ch, CURLOPT_POST, true);

		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST"); //for updating we have to use PUT method.

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_POSTFIELDS,$data);



		$result = curl_exec($ch);

		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

		curl_close($ch);

		//echo $result;

		$json = json_decode($result, true);

		$accesstoken = $json['access_token'];

		

		return $accesstoken;

	}

	

	/* Generate signature */

	function BRIVAgenerateSignature($path, $verb, $token, $timestamp, $payload, $secret) {

		$payloads = "path=$path&verb=$verb&token=Bearer $token&timestamp=$timestamp&body=$payload";

		$signPayload = hash_hmac('sha256', $payloads, $secret, true);

		return base64_encode($signPayload);

	}

	// Variabel dari akun BRIVA ===========================================

	$client_id="SLwZX9HzI9rvV1XGZxvg56pcDtexOTrx"; // BRIVA LSP Universitas Ivet

	$secret_id="e1eBCcZ7eAtQe7qY";

	//=====================================================================

	$secret = $secret_id;

	$timestamp=gmdate("Y-m-d\TH:i:s.000\Z");

	$token=BRIVAgenerateToken($client_id, $secret_id);

  $tgl_skr=date("Ymd");

	$today=date("Y-m-d");

	$tambah=date('Y-m-d', strtotime('+6 days', strtotime($today)));

	$exp= date("H:i:s");

	$keteranganpesanan="Tagihan No. $gennopendaf an. $_POST[namapemesan]";

	$expiredDate = $tambah." ".$exp;

	$institutionCode = "J104408"; // institusi untuk demo aplikasi
	//$institutionCode = "";
	$brivaNo = "77777";
	//$brivaNo = "";

	$custCode = "20231205999";
	//$custCode = "";

  $nama= "DHEGA";

  $amount="1000000";

  $keterangan="TESTING PURPOSE ONLY";

  $datas = array(

		'institutionCode' => $institutionCode,

		'brivaNo' => $brivaNo,

		'custCode' => $custCode,

		'nama' => $nama,

		'amount' => 100000,

		'keterangan' => $keterangan,

		'expiredDate' => $expiredDate

	);

	$payload = json_encode($datas, true);

	$path = "/v1/briva";

	$verb = "PUT";

	$base64sign = BRIVAgenerateSignature($path, $verb, $token, $timestamp, $payload, $secret);

	$request_headers = array(

    'Content-Type: application/json',
    
    'Authorization: Bearer '.$token,

		'BRI-Timestamp: '.$timestamp,

		'BRI-Signature: '.$base64sign
	);

	$urlUpdate = "https://sandbox.partner.api.bri.co.id/v1/briva";

	$chUpdate = curl_init();

	

	curl_setopt($chUpdate, CURLOPT_URL, $urlUpdate);

	curl_setopt($chUpdate, CURLOPT_HTTPHEADER, $request_headers);

	curl_setopt($chUpdate, CURLOPT_CUSTOMREQUEST, "PUT");

	curl_setopt($chUpdate, CURLOPT_POSTFIELDS, $payload);

	curl_setopt($chUpdate, CURLINFO_HEADER_OUT, true);

	curl_setopt($chUpdate, CURLOPT_RETURNTRANSFER, true);



	$resultUpdate = curl_exec($chUpdate);

	$httpCodeUpdate = curl_getinfo($chUpdate, CURLINFO_HTTP_CODE);

	curl_close($chUpdate);

	$json = json_decode($resultUpdate, true);

	//==============================================================================


  echo"<!DOCTYPE html>

  <html>

  <head>

    <meta charset='utf-8'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge'>

    <title>Ubah Status Pembayaran Invoice Pendaftaran Uji Kompetensi $namaweb</title>

    <!-- Tell the browser to be responsive to screen width -->

    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

    <!-- Bootstrap 3.3.6 -->

    <link rel='stylesheet' href='bootstrap/css/bootstrap.min.css'>

    <!-- Font Awesome -->

    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>

    <!-- Ionicons -->

    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>

    <!-- Theme style -->

    <link rel='stylesheet' href='dist/css/AdminLTE.min.css'>

    <!-- AdminLTE Skins. Choose a skin from the css/skins

         folder instead of downloading all of them to reduce the load. -->

    <link rel='stylesheet' href='dist/css/skins/_all-skins.min.css'>

  

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

    <!--[if lt IE 9]>

    <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>

    <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>

    <![endif]-->

  </head>

  <body class='hold-transition skin-blue sidebar-mini'>

  

  

      <!-- Content Header (Page header) -->

      <section class='content-header'>

        <h1>

          Ubah Status Pembayaran Invoice Pendaftaran Uji Kompetensi

          <small>Nomor BRIVA: $custCode</small>

        </h1>

        <ol class='breadcrumb'>

          <li><a href='index.php'><i class='fa fa-dashboard'></i> Home</a></li>

          <li class='active'>Cek Status Pembayaran</li>

        </ol>

      </section>

  

      <div class='pad margin no-print'>

        <div class='callout callout-success' style='margin-bottom: 0!important;'>

          <h4><i class='fa fa-check-square-o'></i> Ubah Status Pembayaran Berhasil</h4>

          Nomor BRI Virtual Account : <h4>$custCode</h4>

      Catat Data Pesanan Anda atau cetak bukti dengan tombol Cetak pada bagian bawah laman.

    <br/>Response : $resultUpdate

        </div>

      </div>

  

      <!-- Main content -->

      <section class='invoice'>

        <!-- title row -->

        <div class='row'>

          <div class='col-xs-12'>

            <h2 class='page-header'>

              <i class='fa fa-globe'></i> $namaweb

            </h2>

          </div>

          <!-- /.col -->

        </div>";


        echo"<!-- this row will not appear when printing -->

        <div class='row no-print'>

          <div class='col-xs-12'>


                  <a href='javascript:window.print()' class='btn btn-default'><i class='fa fa-print'></i> Cetak</a>

        <a href='index.php' target='_blank' class='btn btn-default'><i class='fa fa-mail-reply'></i> Kembali ke $namaweb</a>



            <!--<button type='button' class='btn btn-primary pull-right' style='margin-right: 5px;'>

              <i class='fa fa-download'></i> Unduh PDF

            </button>-->

          </div>

        </div>

      </section>

      <!-- /.content -->

      <div class='clearfix'></div>

  

  

  <!-- jQuery 2.2.3 -->

  <script src='plugins/jQuery/jquery-2.2.3.min.js'></script>

  <!-- Bootstrap 3.3.6 -->

  <script src='bootstrap/js/bootstrap.min.js'></script>

  <!-- FastClick -->

  <script src='plugins/fastclick/fastclick.js'></script>

  <!-- AdminLTE App -->

  <script src='dist/js/app.min.js'></script>

  <!-- AdminLTE for demo purposes -->

  <script src='dist/js/demo.js'></script>

  </body>

  </html>";

?>

