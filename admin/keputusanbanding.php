<?php
session_start();
include "../config/koneksi.php";
	
// cek akses asesi ke soal
$sqlgetaksessoal="SELECT * FROM `asesmen_ak04` WHERE `id`='$_POST[id_banding]'";
$getaksessoal=$conn->query($sqlgetaksessoal);
$gaso=$getaksessoal->fetch_assoc();
$jgaso=$getaksessoal->num_rows;
$keputusan='keputusanSLS';
if (isset($_REQUEST[$keputusan])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesmen_ak04` SET `status`='Selesai'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda mengubah status banding : Anda nyatakan SELESAI'); window.location = 'media.php?module=bandingasesmen'</script>";
}
$keputusan2='keputusanTL';
if (isset($_REQUEST[$keputusan2])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesmen_ak04` SET `status`='Tindak Lanjut'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda mengubah status banding : Anda nyatakan Ditindak Lanjuti'); window.location = 'media.php?module=bandingasesmen'</script>";
}
$keputusan3='keputusanR';
if (isset($_REQUEST[$keputusan3])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesmen_ak04` SET `status`='Ditolak'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda mengubah status banding : Anda nyatakan Ditolak'); window.location = 'media.php?module=bandingasesmen'</script>";
}
$keputusan4='keputusanRST';
if (isset($_REQUEST[$keputusan4])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesmen_ak04` SET `status`='Masuk'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda mengubah status banding : Anda nyatakan mulai ulang'); window.location = 'media.php?module=bandingasesmen'</script>";
}
$keputusan5='keputusanPK';
if (isset($_REQUEST[$keputusan5])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesmen_ak04` SET `status`='Pleno Komite'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda mengubah status banding : Anda nyatakan dalam Pleno Komite'); window.location = 'media.php?module=bandingasesmen'</script>";
}

?>