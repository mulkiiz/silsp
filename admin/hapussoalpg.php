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
$idhapussoal=addslashes($_POST['idhapussoal']);
$id_skema=addslashes($_POST['id_skema']);
$ceka=$conn->query("SELECT * FROM `skema_soalpg` WHERE `id`='$idhapussoal'");
$jumceka=$ceka->num_rows;
if ($jumceka>0){
	$conn->query("DELETE FROM `skema_soalpg` WHERE `id`='$idhapussoal'");
	header("location:media.php?module=paketsoalkonten&iduk=$id_paket&skema=$id_skema");
}
?>