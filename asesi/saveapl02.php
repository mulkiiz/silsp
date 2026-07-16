<?php
session_start();
require_once "../config/koneksi.php";
$sqlgetskema="SELECT `id`,`kode_skema`,`judul` FROM `skema_kkni` WHERE `id`='$_POST[id_skemakkni]'";
$getskema=$conn->query($sqlgetskema);
$sk=$getskema->fetch_assoc();
$sqlgetasesmen="SELECT `id`,`id_asesi`,`id_skemakkni`,`status_asesmen` FROM `asesi_asesmen` WHERE `id`='$_POST[id_asesmen]'";
$getasesmen=$conn->query($sqlgetasesmen);
$gasm=$getasesmen->fetch_assoc();
$sqlgetunitkompetensi2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]' ORDER BY `id` ASC";
$getunitkompetensi2=$conn->query($sqlgetunitkompetensi2);
while ($unk2=$getunitkompetensi2->fetch_assoc()){
  $sqlcekukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sk[id]' AND `id_asesi`='$_SESSION[namauser]' AND `id_unitkompetensi`='$unk2[id]'";
  $cekukom=$conn->query($sqlcekukom);
  $ukom=$cekukom->num_rows;
  if ($ukom>0){
    $sqlgetelemen2="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk2[id]' ORDER BY `id` ASC";
    $getelemen2=$conn->query($sqlgetelemen2);
    while ($el2=$getelemen2->fetch_assoc()){
      $id_jawaban='optionsRadios'.$el2['id'];
      $keterangan_bukti='bukti'.$el2['id'];
      $sqlcekjawaban="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
      $cekjawaban=$conn->query($sqlcekjawaban);
      $jjw=$cekjawaban->num_rows;
      $postjawaban=$_POST[$id_jawaban];
      $postketeranganbukti=addslashes($_POST[$keterangan_bukti]);
      if ($jjw>0){
        if (isset($_POST[$id_jawaban])){
          $sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`='$_POST[$id_jawaban]',`keterangan_bukti`='$postketeranganbukti' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
          $conn->query($sqlinputjawaban);
        }else{
          $sqlinputjawaban="UPDATE `asesi_apl02` SET `jawaban`=NULL WHERE `id_asesi`='$_SESSION[namauser]' AND `id_elemen`='$el2[id]' AND `id_skemakkni`='$sk[id]' AND `id_asesmen`='$gasm[id]'";
          $conn->query($sqlinputjawaban);
        }
      }else{
        if (isset($_POST[$id_jawaban])){
          $sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_asesmen`, `jawaban`,`keterangan_bukti`) VALUES ('$_SESSION[namauser]','$el2[id]','$sk[id]','$gasm[id]','$postjawaban','$postketeranganbukti')";
          $conn->query($sqlinputjawaban);
        }else{
          $sqlinputjawaban="INSERT INTO `asesi_apl02`(`id_asesi`, `id_elemen`, `id_skemakkni`, `id_asesmen`, `jawaban`) VALUES ('$_SESSION[namauser]','$el2[id]','$sk[id]','$gasm[id]',NULL)";
          $conn->query($sqlinputjawaban);
        }
      }
    }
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
  $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.APL.02. ASESMEN MANDIRI','$rowAgen[nama]','$file','$alamatip')";
  $conn->query($sqlinputdigisign);
}
?>