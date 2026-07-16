<?php
 
ini_set('display_errors',0);
require_once "koneksi.php";
 
$idunit = addslashes($_GET['unitkomwawancara']);
echo "<select name='elemenwawancara' id='elemenwawancara' class='form-control'>";
echo "<option>-- pilih elemen --</option>";
$sqlgetpertanyaanwawancara2="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$idunit'";
$getpertanyaanwawancara2=$conn->query($sqlgetpertanyaanwawancara2);
$nountel=1;
while ($getel2=$getpertanyaanwawancara2->fetch_assoc()){
    echo "<option value='".$getel2['id']."'>Elemen ".$nountel.". $getel2[elemen_kompetensi]</option>";
    $nountel++;
}
echo "</select><br/>";
?>