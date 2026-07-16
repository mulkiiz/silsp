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

	

	// Create BRI Virtual Account



	$tgl_skr=date("Ymd");

	$today=date("Y-m-d");

	$tambah=date('Y-m-d', strtotime('+6 days', strtotime($today)));

	$exp= date("H:i:s");

	$keteranganpesanan="Tagihan No. $gennopendaf an. $_POST[namapemesan]";



	//$institutionCode = $_POST['institutionCode'];

	$brivaNo = "77777"; // Briva No untuk demo
	//$brivaNo = "";
	$custCode = $gennopendaf; // Custommer Code Toko untuk demo
	//$custCode = "";
	$nama = $_POST['nama'];
	//$nama = "";
	$amount = "Rp. ".$nominalpesanan;
	//$amount ="";
	$keterangan = "Biaya Sertifikasi ".$gennopendaf;

	$expiredDate = $tambah." ".$exp;

	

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
	//$institutionCode = "";
	$brivaNo = $brivaNo;

	//$custCode = "123456789115";

	

	$datas = array(

		'institutionCode' => $institutionCode,

		'brivaNo' => $brivaNo,

		'custCode' => $custCode,

		'nama' => $nama,

		'amount' => $amount,

		'keterangan' => $keterangan,

		'expiredDate' => $expiredDate

	);

	$payload = json_encode($datas, true);

	$path = "/v1/briva";

	$verb = "POST";

	$base64sign = BRIVAgenerateSignature($path, $verb, $token, $timestamp, $payload, $secret);

	$request_headers = array(

		'Content-Type: application/json',

		'Authorization: Bearer '.$token,

		'BRI-Timestamp: '.$timestamp,

		'BRI-Signature: '.$base64sign

	);

	$urlPost = "https://sandbox.partner.api.bri.co.id/v1/briva";

	$chPost = curl_init();

	

	curl_setopt($chPost, CURLOPT_URL, $urlPost);

	curl_setopt($chPost, CURLOPT_HTTPHEADER, $request_headers);

	curl_setopt($chPost, CURLOPT_CUSTOMREQUEST, "POST");

	curl_setopt($chPost, CURLOPT_POSTFIELDS, $payload);

	curl_setopt($chPost, CURLINFO_HEADER_OUT, true);

	curl_setopt($chPost, CURLOPT_RETURNTRANSFER, true);



	$resultPost = curl_exec($chPost);

	$httpCodePost = curl_getinfo($chPost, CURLINFO_HTTP_CODE);

	curl_close($chPost);



	//echo "Response Post: ".$resultPost;

	//echo "post: ".$institutionCode;

	$json = json_decode($resultPost, true);

	//==============================================================================



    // Kirim email dalam format HTML ke Pendaftar

    $pesan="Terimakasih telah melakukan pemesanan di $namaweb<br /><br />kepada:<br />Nama: $namanya <br />Nomor Handphone Penjual: $no_hp <br /><br />";

    $subjek="Terimakasih telah melakukan Pemesanan di $namaweb";

    $dari = "From: $emailweb\r\n";

    $dari .= "Content-type: text/html\r\n";

    // Kirim email ke member

    mail($email,$subjek,$pesan,$dari);

    

    //SMS Pemesan

    $isisms="Yth. $_POST[namapemesan] Pemesanan Anda berhasil, Nomor Pesanan Anda adalah $gennopendaf";

    if (strlen($_POST['nohp'])>8){

        $conn->query("INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`) VALUES ('$_POST[nohp]','$isisms','Default_No_Compression')");

    }

    // Tampilkan bukti pendaftaran==============

    $tgl_daftar=date("d-m-Y");

    echo"<!DOCTYPE html>

    <html>

    <head>

      <meta charset='utf-8'>

      <meta http-equiv='X-UA-Compatible' content='IE=edge'>

      <title>Invoice Pendaftaran Uji Kompetensi $namaweb</title>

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

            Invoice Pendaftaran Uji Kompetensi

            <small>Nomor Tagihan: $gennopendaf</small>

          </h1>

          <ol class='breadcrumb'>

            <li><a href='index.php'><i class='fa fa-dashboard'></i> Home</a></li>

            <li class='active'>Bukti Pendaftaran dan Tagihan</li>

          </ol>

        </section>

    

        <div class='pad margin no-print'>

          <div class='callout callout-success' style='margin-bottom: 0!important;'>

            <h4><i class='fa fa-check-square-o'></i> Pendaftaran Berhasil</h4>

            Nomor Tagihan Anda : <h4>$gennopendaf</h4>

			Nomor BRI Virtual Account : <h4>$gennopendaf</h4>

			Nominal yang harus dibayar : <h4>$nominalpesanan</h4>

			Nama Pemesan : <h4>$_POST[namapemesan]</h4>

			No. Telepon/HP : <h4>$_POST[nohp]</h4>

			Nama LSP : <h4>$idw[nama_lsp]</h4>

    		Catat Data Pesanan Anda atau cetak bukti dengan tombol Cetak pada bagian bawah laman.

			<br/>Response BRIVA : $resultPost

          </div>

        </div>

    

        <!-- Main content -->

        <section class='invoice'>

          <!-- title row -->

          <div class='row'>

            <div class='col-xs-12'>

              <h2 class='page-header'>

                <i class='fa fa-globe'></i> $namaweb

                <small class='pull-right'>Tanggal : $tgl_daftar</small>

              </h2>

            </div>

            <!-- /.col -->

          </div>

          <!-- info row -->

          <div class='row invoice-info'>

            <div class='col-sm-12 invoice-col'>

              	Data Invoice<br>

              	Nomor Tagihan Anda : <b>$gennopendaf</b><br>

				Nama Asesi : <b>$_POST[nama]</b><br>

				No. Telepon/HP : <b>$_POST[nohp]</b><br>

				Nama LSP : <b>$idw[nama_lsp]</b><br>

				No. Telp. : <b>$idw2[telepon]</b>

            </div>

          </div>

          <!-- /.row -->";

            if ($idw['biaya_member']!='0'){

          echo"<div class='row'>

            <!-- accepted payments column -->

            <div class='col-xs-6'>

              <p class='lead'>Pembayaran Biaya Pemesanan:</p>";

			  $sqlgetbank="SELECT * FROM `bank`";

			  $banknya=$conn->query($sqlgetbank);

              while ($rek=$banknya->fetch_assoc()){

                    echo"<img src='images/$rek[logo]' alt='$rek[bank]' height='20px'><br>Rekening $rek[bank] No. $rek[norek]<br>an. $rek[atasnama]";

              }

    

    

            echo"</div>

            <!-- /.col -->

            <div class='col-xs-6'>

              <!--<p class='lead'>Pembayaran hingga 2/22/2014</p>-->

    

              <div class='table-responsive'>

                <table class='table'>

                  <tr>

                    <th style='width:50%'>Biaya Pemesanan:</th>

                    <td>$idw[biaya_member]</td>

                  </tr>

                 </table>

              </div>

            </div>

            <div class='col-xs-12'>

    		  <p class='text-muted well well-sm no-shadow' style='margin-top: 10px;'>

                Lakukan pembayaran melalui teller/loket pembayaran bank yang tertera di atas. Tuliskan berita <strong>Pendaftaran $namanya Username $gennopendaf</strong>

              </p>

    		</div>

            <!-- /.col -->

          </div>

          <!-- /.row -->";

            }

          echo"<!-- this row will not appear when printing -->

          <div class='row no-print'>

            <div class='col-xs-12'>

                <!--<form action='pendaftaran-print.php' method='post'>

                <input type='hidden' name='nopendaf' value='$gennopendaf'>

                <input type='hidden' name='namanya' value='$namanya'>

                <input type='hidden' name='no_hp' value='$no_hp'>

                <input type='hidden' name='email' value='$email'>

                <input type='hidden' name='tgl_daftar' value='$tgl_daftar'>



                <input type='submit' class='btn btn-default' value='Cetak'>

                </form>-->



                    <a href='javascript:window.print()' class='btn btn-default'><i class='fa fa-print'></i> Cetak</a>

					<a href='index.php' target='_blank' class='btn btn-default'><i class='fa fa-shopping-cart'></i> Kembali ke $namaweb</a>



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

//}else{

 //   echo "<script>alert('Maaf Anda Belum Memilih Propinsi dan Kota/Kabupaten'); window.location = 'index.php'</script>";



//}

?>

