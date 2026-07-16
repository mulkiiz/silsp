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

	$institutionCode = "J104408"; // institusi untuk demo aplikasi
	//$institutionCode = "1234567";
	$brivaNo = "77777";
	//$brivaNo = "0";

	//$custCode = "20231204228";
	//$custCode = "0";

  $now=date('Y-m-d');
  $no2=date('H:i');
	$payload = "";

	$path = "/v1/briva/report_time/".$institutionCode."/".$brivaNo."/".$now."/".$no2."/".$now."/".$no2;

	$verb = "GET";

	$base64sign = BRIVAgenerateSignature($path, $verb, $token, $timestamp, $payload, $secret);

	$request_headers = array(

		'Authorization: Bearer '.$token,

		'BRI-Timestamp: '.$timestamp,

		'BRI-Signature: '.$base64sign

	);

	$urlGet = "https://sandbox.partner.api.bri.co.id/v1/briva/report_time/".$institutionCode."/".$brivaNo."/".$now."/".$no2."/".$now."/".$no2;

	$chGet = curl_init();

	

	curl_setopt($chGet, CURLOPT_URL, $urlGet);

	curl_setopt($chGet, CURLOPT_HTTPHEADER, $request_headers);

	//curl_setopt($chPost, CURLOPT_CUSTOMREQUEST, "GET");

	//curl_setopt($chPost, CURLOPT_POSTFIELDS, $payload);

	curl_setopt($chGet, CURLINFO_HEADER_OUT, true);

	curl_setopt($chGet, CURLOPT_RETURNTRANSFER, true);



	$resultGet = curl_exec($chGet);

	$httpCodeGet = curl_getinfo($chGet, CURLINFO_HTTP_CODE);

	curl_close($chGet);



	//echo "Response Post: ".$resultPost;

	//echo "post: ".$institutionCode;

	$json = json_decode($resultGet, true);

	//==============================================================================


  echo"<!DOCTYPE html>

  <html>

  <head>

    <meta charset='utf-8'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge'>

    <title>Laporan Tagihan BRIVA Invoice Pendaftaran Uji Kompetensi $namaweb</title>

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

          Laporan Tagihan Invoice Pendaftaran Uji Kompetensi

          <small>Nomor BRIVA: $custCode</small>

        </h1>

        <ol class='breadcrumb'>

          <li><a href='index.php'><i class='fa fa-dashboard'></i> Home</a></li>

          <li class='active'>Cek Status Pembayaran</li>

        </ol>

      </section>

  

      <div class='pad margin no-print'>

        <div class='callout callout-success' style='margin-bottom: 0!important;'>

          <h4><i class='fa fa-check-square-o'></i> Cek Status Pembayaran Berhasil</h4>

          Nomor BRI Virtual Account : <h4>$custCode</h4>

      Catat Data Pesanan Anda atau cetak bukti dengan tombol Cetak pada bagian bawah laman.

    <br/>Response : $resultGet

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

          <div class='col-xs-12'>";
          // tampilkan tabel status
				/*Initializing temp variable to design table dynamically*/
				$temp = "<div style='overflow-x:auto;'><table id='example1' class='table table-bordered table-striped'>";
				/*Defining table Column headers depending upon JSON records*/
				$temp .= "<thead><tr><th>No. Briva</th>";
				$temp .= "<th>Cust. Code</th>";
				$temp .= "<th>Nama</th>";
				$temp .= "<th>Keterangan</th>";
 				$temp .= "<th>Nominal</th>";
				$temp .= "<th>Tgl. Pembayaran</th>";
				$temp .= "<th>ID Teller</th>";
				$temp .= "<th>No. Rekening</th>";
				$temp .= "<th>AKSI</th>";
				$temp .= "</tr></thead><tbody>";
				/*Dynamically generating rows & columns*/
          for($i = 0; $i < sizeof($json["data"]); $i++)
          {
            $temp .= "<tr>";
            $temp .= "<td>" . $json["data"][$i]["brivaNo"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["custCode"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["nama"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["keterangan"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["amount"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["paymentDate"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["tellerid"] . "</td>";
            $temp .= "<td>" . $json["data"][$i]["no_rek"] . "</td>";
            $temp .= "<td><a href='#' class='btn btn-xs btn-success'>Lihat</a></td>";
            $temp .= "</tr>";
          }
          $temp .= "</table>";
                  echo $temp;
                  echo "<a href='javascript:window.print()' class='btn btn-default'><i class='fa fa-print'></i> Cetak</a>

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

