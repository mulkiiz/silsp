<?php
session_start();
require_once "../config/koneksi.php";
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];

$id_asesi=addslashes($_POST['id_asesi']);
$id_jadwal=addslashes($_POST['id_jadwal']);
$muk=addslashes($_POST['muk']);
$id_komite=addslashes($_POST['id_komite']);
$sqlcekmukkomtek="SELECT `id` FROM `komite_validasimuk` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_komite`='$id_komite' AND `muk`='$muk'";
$cekmukkomtek=$conn->query($sqlcekmukkomtek);
$jjwmuk=$cekmukkomtek->num_rows;
if ($jjwmuk == 0 && !empty($muk)){
  $sqlinputlogcekmuk="INSERT INTO `komite_validasimuk`(`id_asesi`, `id_jadwal`, `id_komite`, `muk`) VALUES ('$id_asesi','$id_jadwal','$id_komite','$muk')";
  $conn->query($sqlinputlogcekmuk);
}
?>