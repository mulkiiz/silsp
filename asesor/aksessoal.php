<?php
session_start();
include "../config/koneksi.php";
	
// cek akses asesi ke soal
$sqlgetaksessoal="SELECT * FROM `asesi_aksessoal` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `jenis_soal`='$_POST[jenis_soal]'";
$getaksessoal=$conn->query($sqlgetaksessoal);
$gaso=$getaksessoal->fetch_assoc();
$jgaso=$getaksessoal->num_rows;
$bukaakses='bukaaksessoal';
if (isset($_REQUEST[$bukaakses])){
	if ($jgaso>0){
		if (isset($_POST['paketsoal'])){
			$sqlupdateakses="UPDATE `asesi_aksessoal` SET `status`='1', `id_paketsoal`='$_POST[paketsoal]' WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `jenis_soal`='$_POST[jenis_soal]'";
		}else{
			$sqlupdateakses="UPDATE `asesi_aksessoal` SET `status`='1' WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `jenis_soal`='$_POST[jenis_soal]'";
		}
		$conn->query($sqlupdateakses);
	}else{
		if (isset($_POST['paketsoal'])){
			$sqlupdateakses="INSERT INTO `asesi_aksessoal`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `jenis_soal`, `status`, `id_paketsoal`) VALUES ('$_POST[id_asesi]','$_POST[id_skemakkni]','$_POST[id_jadwal]','$_POST[jenis_soal]','1','$_POST[paketsoal]')";
		}else{
			$sqlupdateakses="INSERT INTO `asesi_aksessoal`(`id_asesi`, `id_skemakkni`, `id_jadwal`, `jenis_soal`, `status`) VALUES ('$_POST[id_asesi]','$_POST[id_skemakkni]','$_POST[id_jadwal]','$_POST[jenis_soal]','1')";
		}
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Akses Soal untuk Asesi ini ($_POST[nama_asesi]) telah dibuka'); window.location = 'media.php?module=pesertaasesmen&idj=$_POST[id_jadwal]'</script>";
}
$tutupakses='tutupaksessoal';
if (isset($_REQUEST[$tutupakses])){
	$sqlupdateakses="UPDATE `asesi_aksessoal` SET `status`='0' WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]' AND `jenis_soal`='$_POST[jenis_soal]'";
	$conn->query($sqlupdateakses);
	echo "<script>alert('Akses Soal untuk Asesi ini ($_POST[nama_asesi]) telah ditutup'); window.location = 'media.php?module=pesertaasesmen&idj=$_POST[id_jadwal]'</script>";
}
$resetjawaban='resetjawaban';
if (isset($_REQUEST[$resetjawaban])){
	$sqlupdateakses="DELETE FROM `asesmen_ia05` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
	$conn->query($sqlupdateakses);
	$sqlupdateakses2="DELETE FROM `asesi_aksessoal` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
	$conn->query($sqlupdateakses2);
	echo "<script>alert('Jawaban Soal untuk Asesi ini ($_POST[nama_asesi]) telah dihapus/reset'); window.location = 'media.php?module=pesertaasesmen&idj=$_POST[id_jadwal]'</script>";
}

?>