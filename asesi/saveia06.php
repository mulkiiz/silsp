<?php
session_start();
require_once "../config/koneksi.php";
$id_jadwal=addslashes($_POST['id_jadwal']);
$sqlcekgetak01="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal'";
$cekgetak01=$conn->query($sqlcekgetak01);
$cekak01=$cekgetak01->num_rows;
$tglsekarang=date("Y-m-d");
if ($cekak01>0){
  $folderPath = "../foto_tandatangan/";
  if(empty($_POST['signed'])){
    if(isset($_POST['spesimenttd'])){
      $filespesimen=$_POST['spesimenx'];
      $url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
      $iddokumen=md5($url);
      $escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
      $alamatip=$_SERVER['REMOTE_ADDR'];
      $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
      $conn->query($sqlinputdigisign);	
    }	
    // input jawaban pendukung observasi
    $sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
    $getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
    while ($unkb2=$getunitkompetensib2->fetch_assoc()){
      $sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
      $getpertanyaan2=$conn->query($sqlgetpertanyaan2);
      while ($gpp2=$getpertanyaan2->fetch_assoc()){
        //if (!empty($gpp2['pertanyaan'])){
          $postjawaban='jawaban'.$gpp2['id'];
          $sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $cekjawaban2=$conn->query($sqlcekjawaban2);
          $jjw2=$cekjawaban2->fetch_assoc();
          $POSTpostjawaban=addslashes($_POST[$postjawaban]);
          $sqlinputak01="UPDATE `asesmen_ia06` SET `jawaban`='$POSTpostjawaban' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $conn->query($sqlinputak01);
        //}
      }
    }
  }else{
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
    $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$file','$alamatip')";
    $conn->query($sqlinputdigisign);
    // input jawaban pendukung observasi
    $sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
    $getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
    while ($unkb2=$getunitkompetensib2->fetch_assoc()){
      $sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
      $getpertanyaan2=$conn->query($sqlgetpertanyaan2);
      while ($gpp2=$getpertanyaan2->fetch_assoc()){
        //if (!empty($gpp2['pertanyaan'])){
          $postjawaban='jawaban'.$gpp2['id'];
          $sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $cekjawaban2=$conn->query($sqlcekjawaban2);
          $jjw2=$cekjawaban2->fetch_assoc();
          $POSTpostjawaban=addslashes($_POST[$postjawaban]);
          $sqlinputak01="UPDATE `asesmen_ia06` SET `jawaban`='".$POSTpostjawaban."' WHERE `id_asesi`='$_SESSION[namauser]' AND `id_skemakkni`='$jd[id_skemakkni]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $conn->query($sqlinputak01);
        //}
      }
    }
  }
}else{
  $folderPath = "../foto_tandatangan/";
  if(empty($_POST['signed'])){
    if(isset($_POST['spesimenttd'])){
      $filespesimen=$_POST['spesimenx'];
      $url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
      $iddokumen=md5($url);
      $escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
      $alamatip=$_SERVER['REMOTE_ADDR'];
      $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$filespesimen','$alamatip')";
      $conn->query($sqlinputdigisign);	
    }
    // input jawaban pendukung observasi
    $sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
    $getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
    while ($unkb2=$getunitkompetensib2->fetch_assoc()){
      $sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
      $getpertanyaan2=$conn->query($sqlgetpertanyaan2);
      while ($gpp2=$getpertanyaan2->fetch_assoc()){
        //if (!empty($gpp2['pertanyaan'])){
          $postjawaban='jawaban'.$gpp2['id'];
          $sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $cekjawaban2=$conn->query($sqlcekjawaban2);
          $jjw2=$cekjawaban2->fetch_assoc();
          if (isset($_POST[$postjawaban])){
            $postjawabannya=addslashes($_POST[$postjawaban]);
          }else{
            $postjawabannya="";
          }
          $sqlinputak01="INSERT INTO `asesmen_ia06`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `jawaban`) VALUES ('$_SESSION[namauser]','$sk[id]','$id_jadwal','$unkb2[id]','$gpp2[id]','".$postjawabannya."')";
          $conn->query($sqlinputak01);
        //}
      }
    }
  }else{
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
    $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','FR.IA.06. PERTANYAAN TERTULIS ESAI','$_SESSION[namalengkap]','$file','$alamatip')";
    $conn->query($sqlinputdigisign);
    // input jawaban pendukung observasi
    $sqlgetunitkompetensib2="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sk[id]'";
    $getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
    while ($unkb2=$getunitkompetensib2->fetch_assoc()){
      $sqlgetpertanyaan2="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb2[id]' ORDER BY `id` ASC";
      $getpertanyaan2=$conn->query($sqlgetpertanyaan2);
      while ($gpp2=$getpertanyaan2->fetch_assoc()){
        //if (!empty($gpp2['pertanyaan'])){
          $postjawaban='jawaban'.$gpp2['id'];
          $sqlcekjawaban2="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$_SESSION[namauser]' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp2[id]'";
          $cekjawaban2=$conn->query($sqlcekjawaban2);
          $jjw2=$cekjawaban2->fetch_assoc();
          if (isset($_POST[$postjawaban])){
            $postjawabannya=addslashes($_POST[$postjawaban]);
          }else{
            $postjawabannya="";
          }
          $sqlinputak01="INSERT INTO `asesmen_ia06`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `id_unitkompetensi`, `id_pertanyaan`, `jawaban`) VALUES ('$_SESSION[namauser]','$sk[id]','$id_jadwal','$unkb2[id]','$gpp2[id]','".$postjawabannya."')";
          $conn->query($sqlinputak01);
        //}
      }
    }
  }
}
?>