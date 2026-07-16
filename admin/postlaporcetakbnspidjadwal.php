<?php
ini_set('display_errors',1); 
error_reporting(E_ALL);

session_start();
require_once "../config/koneksi.php";
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, untuk masuk <b>Halaman Administrator</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div> <a href='index.php'><img src='../images/lock.png'  height=176 width=143></a>
    </div>";
	echo "<input type=button class=simplebtn value='LOGIN DI SINI' onclick=location.href='index.php'></a></center>";
}else{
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
  // authorisasi sistem BNSP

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

  // konfimasi jadwal dulu =========================================
  // jadwal ID 
  $jadwal_id=addslashes($_POST['idjdbnsp']);
  $datas0=array(
    'jadwal_id' => $jadwal_id
  );
  $payload0=json_encode($datas0, true);

  $curl0 = curl_init();

  curl_setopt_array($curl0, array(
    CURLOPT_URL => 'https://konstruksi.bnsp.go.id/api/v1/jadwal/cetak',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $payload0,
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json',
      'x-authorization: '.$thedata
    ),
  ));

  $response50 = curl_exec($curl0);
  $err0 = curl_error($curl0);

  curl_close($curl0);

  if ($err0) {
    echo "cURL Error #:" . $err0;
  } else {
    echo "<br />".$response50;
  }

  // =============================================================================
}

?>