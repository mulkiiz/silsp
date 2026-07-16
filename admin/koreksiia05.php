<?php
include "../config/koneksi.php";
$sqlgetia05="SELECT * FROM `asesmen_ia05` ORDER BY `id` ASC";
$getia05=$conn->query($sqlgetia05);
while($ia05=$getia05->fetch_assoc()){
    $sqlceksoal="SELECT `id`,`kunci_jawaban` FROM `skema_pertanyaantulispg` WHERE `id`='$ia05[id_pertanyaan]'";
    $ceksoal=$conn->query($sqlceksoal);
    $jwb=$ceksoal->fetch_assoc();
    if($ia05['jawaban']==$jwb['kunci_jawaban']){
        echo "<font color='green'>Jawaban : <b>$ia05[jawaban]</b> | kunci jawaban : <b>$jwb[kunci_jawaban]</b> | cocok dan benar</font> | Skor : $ia05[skor]<br/>";
    }else{
        echo "<font color='red'>Jawaban : <b>$ia05[jawaban]</b> | kunci jawaban : <b>$jwb[kunci_jawaban]</b> | tidak sesuai</font> | Skor : $ia05[skor]";
        if ($ia05['skor']==1){
            echo "(SKOR SALAH)";
            $sqlbenerinskor="UPDATE `asesmen_ia05` SET `skor`=0 WHERE `id`='$ia05[id]'";
            $conn->query($sqlbenerinskor);
            echo " <b>SKOR DIUPATE</b>";
        } echo "<br/>";
    }
}
?>