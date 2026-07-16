<?php
 
ini_set('display_errors',0);
require_once "koneksi.php";
 
$jenjang = addslashes($_GET['jenjang']);
$sqlgetjenjang = "SELECT * FROM `skema_kkni` WHERE `jenjang`='$jenjang' ORDER BY `jenjang` ASC, `kode_skema` ASC";
$getdatajenjang = $conn->query($sqlgetjenjang);
echo "<option value=''>-- Pilih Skema/ Jabatan Kerja --</option>";
while($jnj=$getdatajenjang->fetch_assoc()){
echo "<option value='$jnj[id]'>$jnj[judul]</option>";
}
?>