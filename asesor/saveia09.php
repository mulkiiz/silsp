<?php
session_start();
require_once "../config/koneksi.php";
// input jawaban ceklist portfolio
$sqlgetpertanyaan2="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' OR `id_asesi`='$_POST[id_asesi]' AND `id_skemakkni`='$_POST[id_skemakkni]' ORDER BY `id` ASC";
$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
while ($gpp2=$getpertanyaan2->fetch_assoc()){
  $sqlcekjawaban2a="SELECT * FROM `asesmen_ia08` WHERE `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `id_portfolio`='$gpp2[id]' ORDER BY `id` ASC";
  $cekjawaban2a=$conn->query($sqlcekjawaban2a);
  while($jjw2a=$cekjawaban2a->fetch_assoc()){
    $postidceklisportfolio='id_ceklisportfolio'.$gpp2['id'].$jjw2a['id'];
    $postjawaban='jawaban_'.$gpp2['id'].$jjw2a['id'];
    $postrekomendasibukti='rekomendasibukti_'.$gpp2['id'].$jjw2a['id'];
    $sqlcekjawaban2="SELECT * FROM `asesmen_ia09` WHERE `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `id_portfolio`='$gpp2[id]' AND `id_ceklisportfolio`='".$_POST[$postidceklisportfolio]."'";
    $cekjawaban2=$conn->query($sqlcekjawaban2);
    $jjw2=$cekjawaban2->fetch_assoc();
    if (isset($_POST[$postjawaban])){
      $POSTpostjawaban=$_POST[$postjawaban];
    }else{
      $POSTpostjawaban="";
    }
    if (isset($_POST[$postrekomendasibukti])){
      $POSTpostrekomendasibukti=$_POST[$postrekomendasibukti];
    }else{
      $POSTpostrekomendasibukti="";
    }
    if (isset($_POST[$postidceklisportfolio])){
      $POSTpostceklisportfolio=$_POST[$postidceklisportfolio];
    }else{
      $POSTpostceklisportfolio="";
    }
    $jumia09x=$cekjawaban2->num_rows;
    if($jumia09x>0){
      $sqlinputak01="UPDATE `asesmen_ia09` SET `jawaban`='$POSTpostjawaban', `rekomendasi`='$POSTpostrekomendasibukti' WHERE `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `id_portfolio`='$gpp2[id]' AND `id_ceklisportfolio`='$POSTpostceklisportfolio'";
    }else{
      $sqlinputak01="INSERT INTO `asesmen_ia09`(`id_asesi`, `id_jadwal`, `id_portfolio`, `id_ceklisportfolio`, `jawaban`, `rekomendasi`) VALUES ('$_POST[id_asesi]','$_POST[id_jadwal]','$gpp2[id]','$POSTpostceklisportfolio','$POSTpostjawaban','$POSTpostrekomendasibukti')";
    }
    $conn->query($sqlinputak01);
  }
}
$folderPath = "../foto_tandatangan/";
if(!empty($_POST['signed'])){
  $image_parts = explode(";base64,", $_POST['signed']); 
  $image_type_aux = explode("image/", $image_parts[0]);
  $image_type = $image_type_aux[1];
  $image_base64 = base64_decode($image_parts[1]);
  $file = $folderPath . uniqid() . '.'.$image_type;
  file_put_contents($file, $image_base64);
  $url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
  $iddokumen=md5($url);
  $escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
  $alamatip=$_SERVER['REMOTE_ADDR'];
  $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.09. PERTANYAAN WAWANCARA','$_SESSION[namalengkap]','$file','$alamatip')";
  $conn->query($sqlinputdigisign);
}
?>