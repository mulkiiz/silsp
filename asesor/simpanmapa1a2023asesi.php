<?php
//error_reporting(E_ALL);
session_start();
include "../config/koneksi.php";
					$id_skemakkni=addslashes($_POST['id_skema']);
					$id_asesmen=addslashes($_POST['id_asesmen']);
					$profilkandidat=addslashes($_POST['profil_kandidat']);
					$pendekatan=addslashes($_POST['kandidat']);
					//$pendekatan_ket=$_POST['kandidatket1'];
					$tujuan=addslashes($_POST['tujuanasesmen']);
					$tujuanket=addslashes($_POST['tujuanket']);
					$konteks_a=addslashes($_POST['lingkungan']);
					$konteks_b=addslashes($_POST['peluang']);
					if (isset($_POST['hubungan1'])){
						$konteks_c1=addslashes($_POST['hubungan1']);
					}else{
						$konteks_c1="";
					}
					if (isset($_POST['hubungan2'])){
						$konteks_c2=addslashes($_POST['hubungan2']);
					}else{
						$konteks_c2="";
					}
					if (isset($_POST['hubungan3'])){
						$konteks_c3=addslashes($_POST['hubungan3']);
					}else{
						$konteks_c3="";
					}
					if (isset($_POST['hubungan1-1'])){
						$konteks_c11=addslashes($_POST['hubungan1-1']);
					}else{
						$konteks_c11="";
					}
					if (isset($_POST['hubungan2-1'])){
						$konteks_c21=addslashes($_POST['hubungan2-1']);
					}else{
						$konteks_c21="";
					}
					if (isset($_POST['kegiatan_pembelajaran'])){
						$konteks_c31=addslashes($_POST['kegiatan_pembelajaran']);
					}else{
						$konteks_c31="";
					}
					$konteks_d=addslashes($_POST['siapa']);
					if (isset($_POST['konfirmasi1'])){
						$konfirmasi1=addslashes($_POST['konfirmasi1']);
					}else{
						$konfirmasi1="";
					}
					if (isset($_POST['konfirmasi2'])){
						$konfirmasi2=addslashes($_POST['konfirmasi2']);
					}else{
						$konfirmasi2="";
					}
					if (isset($_POST['konfirmasi3'])){
						$konfirmasi3=addslashes($_POST['konfirmasi3']);
					}else{
						$konfirmasi3="";
					}
					if (isset($_POST['konfirmasi4'])){
						$konfirmasi4=addslashes($_POST['konfirmasi4']);
					}else{
						$konfirmasi4="";
					}
					//$konfirmasi4_ket=$_POST['konfirmasiket'];
					if (isset($_POST['tolokukur1'])){
						$toluk1=addslashes($_POST['tolokukur1']);
					}else{
						$toluk1="";
					}
					$toluk1_ket=addslashes($_POST['tolokukur1ket']);
					if (isset($_POST['tolokukur2'])){
						$toluk2=addslashes($_POST['tolokukur2']);
					}else{
						$toluk2="";
					}
					$toluk2_ket=addslashes($_POST['tolokukur2ket']);
					if (isset($_POST['tolokukur3'])){
						$toluk3=addslashes($_POST['tolokukur3']);
					}else{
						$toluk3="";
					}
					$toluk3_ket=addslashes($_POST['tolokukur3ket']);
					if (isset($_POST['tolokukur4'])){
						$toluk4=addslashes($_POST['tolokukur4']);
					}else{
						$toluk4="";
					}
					$toluk4_ket=addslashes($_POST['tolokukur4ket']);
					if (isset($_POST['tolokukur5'])){
						$toluk5=addslashes($_POST['tolokukur5']);
					}else{
						$toluk5="";
					}
					$toluk5_ket=addslashes($_POST['tolokukur5ket']);

					$sqlgetmapa12="SELECT * FROM `asesmen_mapa1a23` WHERE `id_skemakkni`='$_POST[id_skema]' AND `id_asesmen`='$id_asesmen' AND `profil_kandidat`='$profilkandidat' ORDER BY `id` ASC";
					$getmapa12=$conn->query($sqlgetmapa12);
					$gtmapa12=$getmapa12->fetch_assoc();
					$jumgtmapa12=$getmapa12->num_rows;

					if ($jumgtmapa12>0){
						$sqlskemamapa1="UPDATE `asesmen_mapa1a23` SET
							`id_skemakkni`='$id_skemakkni', 
							`pendekatan`='$pendekatan', 
							`tujuan`='$tujuan', 
							`tujuanket`='$tujuanket', 
							`konteks_a`='$konteks_a', 
							`konteks_b`='$konteks_b', 
							`konteks_c1`='$konteks_c1', 
							`konteks_c1-1`='$konteks_c11', 
							`konteks_c2`='$konteks_c2', 
							`konteks_c2-1`='$konteks_c21', 
							`konteks_c3`='$konteks_c3', 
							`kegiatan_pembelajaran`='$konteks_c31', 
							`konteks_d`='$konteks_d', 
							`konfirmasi1`='$konfirmasi1', 
							`konfirmasi2`='$konfirmasi2', 
							`konfirmasi3`='$konfirmasi3', 
							`konfirmasi4`='$konfirmasi4', 
							`toluk1`='$toluk1', 
							`toluk1_ket`='$toluk1_ket', 
							`toluk2`='$toluk2', 
							`toluk2_ket`='$toluk2_ket', 
							`toluk3`='$toluk3', 
							`toluk3_ket`='$toluk3_ket', 
							`toluk4`='$toluk4', 
							`toluk4_ket`='$toluk4_ket', 
							`toluk5`='$toluk5', 
							`toluk5_ket`='$toluk5_ket' 
							WHERE `id_skemakkni`='$id_skemakkni' AND `id_asesmen`='$id_asesmen' AND `profil_kandidat`='$profilkandidat'";
						$conn->query($sqlskemamapa1);
					}else{
						$sqlskemamapa1="INSERT INTO `asesmen_mapa1a23`(`id_skemakkni`, `id_asesmen`, `profil_kandidat`, `pendekatan`, `tujuan`, `tujuanket`, `konteks_a`, `konteks_b`, `konteks_c1`, `konteks_c1-1`, `konteks_c2`, `konteks_c2-1`, `konteks_c3`, `kegiatan_pembelajaran`, `konteks_d`, `konfirmasi1`, `konfirmasi2`, `konfirmasi3`, `konfirmasi4`, `toluk1`, `toluk1_ket`, `toluk2`, `toluk2_ket`, `toluk3`, `toluk3_ket`, `toluk4`, `toluk4_ket`, `toluk5`, `toluk5_ket`) VALUES ('$id_skemakkni', '$id_asesmen', '$profilkandidat', '$pendekatan', '$tujuan', '$tujuanket', '$konteks_a', '$konteks_b', '$konteks_c1', '$konteks_c11', '$konteks_c2', '$konteks_c21', '$konteks_c3', '$konteks_c31', '$konteks_d', '$konfirmasi1', '$konfirmasi2', '$konfirmasi3', '$konfirmasi4', '$toluk1', '$toluk1_ket', '$toluk2', '$toluk2_ket', '$toluk3', '$toluk3_ket', '$toluk4', '$toluk4_ket', '$toluk5', '$toluk5_ket')";
						$conn->query($sqlskemamapa1);
					}
		$sqlgetskemanya="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskemanya=$conn->query($sqlgetskemanya);
		$gskx=$getskemanya->fetch_assoc();
		if ($gskx['apl02']=='elemen'){
  			echo "<script>alert('Bagian 1 MAPA-01 Telah Tersimpan/Terupdate'); window.location = 'media.php?module=mapa1b-2023&kand=$profilkandidat&idsk=$id_skemakkni&idas=$id_asesmen'</script>";
		}else{
  			echo "<script>alert('Bagian 1 MAPA-01 Telah Tersimpan/Terupdate'); window.location = 'media.php?module=mapa1b-2023&kand=$profilkandidat&idsk=$id_skemakkni&idas=$id_asesmen'</script>";
		}
?>