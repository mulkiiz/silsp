<?php
session_start();
require_once "../config/koneksi.php";

$POSTid_skemakkni=addslashes($_POST['id_skemakkni']);
$POSTid_asesi=addslashes($_POST['id_asesi']);
$POSTid_jadwal=addslashes($_POST['id_jadwal']);
$POSTid_komite=addslashes($_POST['id_komite']);
$no_keputusan=addslashes($_POST['no_keputusan']);
$keputusan=addslashes($_POST['keputusan']);
//$POSTjumlahterisi=addslashes($_POST['jumlahterisi']);

$sqljumlahtervalidasi="SELECT `id` FROM `komite_validasimuk` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
$jumlahtervalidasi=$conn->query($sqljumlahtervalidasi);
$jumtervaldasi=$jumlahtervalidasi->num_rows;

/* if($POSTjumlahterisi <> $jumtervaldasi){
	echo "<script>alert('Keputusan belum dapat diproses, karena validasi Anda terhadap MUK Asesi belum lengkap'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";

}else{
 */	// bersihkan data yang tidak normal
	$sqlclearkomt="DELETE FROM `komite_keputusanak04` WHERE `id_komite`=''";
	$conn->query($sqlclearkomt);

	// cek akses asesi ke soal
	$sqlgetaksessoal="SELECT `id` FROM `komite_keputusanak04` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
	$getaksessoal=$conn->query($sqlgetaksessoal);
	$gaso=$getaksessoal->fetch_assoc();
	$jgaso=$getaksessoal->num_rows;

	$bukaakses='keputusanSLS';
	if (isset($_REQUEST[$bukaakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusanak04` SET `keputusan`='Disetujui' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusanak04`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'Disetujui')";
			$conn->query($sqlinsertdata);
		}
		$sqlupdateasesmenak04="UPDATE `asesmen_ak04` SET `no_keputusan`='$no_keputusan', `keputusan`='$keputusan' WHERE `id_asesi`='$POSTid_asesi' AND `id_skemakkni`='$POSTid_skemakkni' AND `id_jadwal`='$POSTid_jadwal'";
		$conn->query($sqlupdateasesmenak04);
		echo "<script>alert('Anda memutuskan bahwa banding asesi : ($_POST[nama_asesi]) Anda nyatakan DISETUJUI'); window.location = 'media.php?module=bandingasesmen'</script>";
	}
	$tutupakses='keputusanR';
	if (isset($_REQUEST[$tutupakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusanak04` SET `keputusan`='Ditolak' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusanak04`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'Ditolak')";
			$conn->query($sqlinsertdata);
		}
		$sqlupdateasesmenak04="UPDATE `asesmen_ak04` SET `no_keputusan`='$no_keputusan', `keputusan`='$keputusan' WHERE `id_asesi`='$POSTid_asesi' AND `id_skemakkni`='$POSTid_skemakkni' AND `id_jadwal`='$POSTid_jadwal'";
		$conn->query($sqlupdateasesmenak04);
		echo "<script>alert('Anda memutuskan bahwa banding asesi : ($_POST[nama_asesi]) Anda nyatakan DITOLAK'); window.location = 'media.php?module=bandingasesmen'</script>";
	}
	$tindaklanjutakses='keputusanTL';
	if (isset($_REQUEST[$tindaklanjutakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusanak04` SET `keputusan`='Pending' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusanak04`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'Pending')";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan BELUM KOMPETEN dan UJI ULANG/ TINDAK LANJUT'); window.location = 'media.php?module=bandingasesmen'</script>";
	}
	$resetakses='keputusanRST';
	if (isset($_REQUEST[$resetakses])){
		if ($jgaso > 0){
			$sqlupdateakses="DELETE FROM `komite_keputusanak04` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusanak04`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', NULL)";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda melakukan pengaturan ulang (reset) keputusan banding asesmen terhadap asesi : ($_POST[nama_asesi])'); window.location = 'media.php?module=bandingasesmen'</script>";
	}

//}
	
?>