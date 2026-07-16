<?php
session_start();
include "../config/koneksi.php";
// input jawaban ceklist portfolio
$id_jadwal=addslashes($_POST['id_jadwal']);
$id_skemakkni=addslashes($_POST['id_skemakkni']);
$id_asesi=addslashes($_POST['id_asesi']);
$sqlgetpertanyaan2="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$id_skemakkni' ORDER BY `id` ASC";
$getpertanyaan2=$conn->query($sqlgetpertanyaan2);
while ($gpp2=$getpertanyaan2->fetch_assoc()){
  $postjawabanV='V'.$gpp2['id'];
  $postjawabanA='A'.$gpp2['id'];
  $postjawabanT='T'.$gpp2['id'];
  $postjawabanM='M'.$gpp2['id'];
  $postjawabanVx=$_POST[$postjawabanV];
  $postjawabanAx=$_POST[$postjawabanA];
  $postjawabanTx=$_POST[$postjawabanT];
  $postjawabanMx=$_POST[$postjawabanM];

  /* if (empty($_POST[$postjawabanV])){
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal' WHERE `id`='$gpp2[id]'";
  }else{
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal', `V`='$postjawabanVx', `A`='$postjawabanAx', `T`='$postjawabanTx', `M`='$postjawabanMx' WHERE `id`='$gpp2[id]'";
  }
  if (empty($_POST[$postjawabanA])){
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal' WHERE `id`='$gpp2[id]'";
  }else{
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal', `V`='$postjawabanVx', `A`='$postjawabanAx', `T`='$postjawabanTx', `M`='$postjawabanMx' WHERE `id`='$gpp2[id]'";
  }
  if (empty($_POST[$postjawabanT])){
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal' WHERE `id`='$gpp2[id]'";
  }else{
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal', `V`='$postjawabanVx', `A`='$postjawabanAx', `T`='$postjawabanTx', `M`='$postjawabanMx' WHERE `id`='$gpp2[id]'";
  }
  if (empty($_POST[$postjawabanM])){
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal' WHERE `id`='$gpp2[id]'";
  }else{ */
    $sqlupdateVATM="UPDATE `asesi_portfolio` SET `id_jadwal`='$id_jadwal', `V`='$postjawabanVx', `A`='$postjawabanAx', `T`='$postjawabanTx', `M`='$postjawabanMx' WHERE `id`='$gpp2[id]'";
  //}
  $conn->query($sqlupdateVATM);
  //echo "$sqlupdateVATM";
}
  //----------------------------------
?>