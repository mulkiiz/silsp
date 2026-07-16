<?php
session_start();
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
include "../config/fungsi_combobox.php";
include "../config/class_paging.php";
//include "../config/fungsi_rupiah.php";
include "../classes/class.phpmailer.php";
$id_paket=addslashes($_POST['id_paketsoal']);
$id_soal=addslashes($_POST['id_soal']);
$id_skema=addslashes($_POST['id_skema']);
$ceka=$conn->query("SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paket' AND `id_soal`='$id_soal'");
$jumceka=$ceka->num_rows;
if ($jumceka==0){
	$conn->query("INSERT INTO `skema_soalpg`(`id_paketsoal`, `id_soal`) VALUES ('$id_paket', '$id_soal')");
	header("location:media.php?module=paketsoalkonten&iduk=$id_paket&skema=$id_skema");
}
?>