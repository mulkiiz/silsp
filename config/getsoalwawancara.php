<?php
 
ini_set('display_errors',0);
require_once "koneksi.php";
 
$idunit = addslashes($_GET['elemenwawancara']);
$sqlgetpertanyaanwawancara2="SELECT * FROM `elemen_kompetensi` WHERE `id`='$idunit'";
$getpertanyaanwawancara2=$conn->query($sqlgetpertanyaanwawancara2);
$idu=$getpertanyaanwawancara2->fetch_assoc();
// get unitnya
$sqlget = "SELECT * FROM `skema_pertanyaanwawancara` WHERE `id_unitkompetensi`='$idu[id_unitkompetensi]' ORDER BY `id` ASC";
$getdata = $conn->query($sqlget);
while($k=$getdata->fetch_assoc()){
    echo "<input type='radio' name='soalwawancara' id='soalwawancara_$k[id]' value='$k[pertanyaan]'>$k[pertanyaan]<br/>";
}
?>