<?php
//error_reporting(E_ALL);
session_start();
include "../config/koneksi.php";
// untuk semua skema
$sqlgetskema="SELECT `id` FROM `skema_kkni` WHERE `aktif`='Y' ORDER BY `id` ASC";
$getskema=$conn->query($sqlgetskema);
while ($skid=$getskema->fetch_assoc()){
	$id_skemakkni=$skid['id'];
	$sqlgetunit2="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$id_skemakkni' ORDER BY `id` ASC";
	$getunit2=$conn->query($sqlgetunit2);
	$nokkp=1;
	$id_skemakkni=$_POST['id_skema'];
	while ($gtu2a=$getunit2->fetch_assoc()){
		$sqlgetkatmuk2="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu2a[id]' ORDER BY `id` ASC";
		$getkatmuk2=$conn->query($sqlgetkatmuk2);
		$noel2a=1;
		while ($gmuk2=$getkatmuk2->fetch_assoc()){
			$sqlgetmapa12="SELECT * FROM `skema_mapa1b23` WHERE `id_skemakkni`='$id_skemakkni' AND `profil_kandidat`='$_POST[profil_kandidat]' AND `id_kelompokpekerjaan`='$gtu2a[id]' AND `id_unitkompetensi`='$gmuk2[id_unitkompetensi]' ORDER BY `id` ASC";
			$getmapa12=$conn->query($sqlgetmapa12);
			$gtmapa12=$getmapa12->fetch_assoc();
			$jumgtmapa12=$getmapa12->num_rows;
			$profilkandidat=$_POST['profil_kandidat'];
			$id_unitkompetensi=$gmuk2['id_unitkompetensi'];
			$varketbukti="bukti_".$gtu2a['id'].$gmuk2['id'];
			$ket_bukti=$_POST[$varketbukti];
			$varbuktiL="L_".$gtu2a['id'].$gmuk2['id'];
			if (isset($_POST[$varbuktiL])){
				$bukti_L=$_POST[$varbuktiL];
			}else{
				$bukti_L="";
			}
			$varbuktiTL="TL_".$gtu2a['id'].$gmuk2['id'];
			if (isset($_POST[$varbuktiTL])){
				$bukti_TL=$_POST[$varbuktiTL];
			}else{
				$bukti_TL="";
			}
			$varbuktiT="T_".$gtu2a['id'].$gmuk2['id'];
			if (isset($_POST[$varbuktiT])){
				$bukti_T=$_POST[$varbuktiT];
			}else{
				$bukti_T="";
			}	
			$varmetode1="met1_".$gtu2a['id'].$gmuk2['id'];
			$metode1=$_POST[$varmetode1];
			$varmetode2="met2_".$gtu2a['id'].$gmuk2['id'];
			$metode2=$_POST[$varmetode2];
			$varmetode3="met3_".$gtu2a['id'].$gmuk2['id'];
			$metode3=$_POST[$varmetode3];
			$varmetode4="met4_".$gtu2a['id'].$gmuk2['id'];
			$metode4=$_POST[$varmetode4];
			$varmetode5="met5_".$gtu2a['id'].$gmuk2['id'];
			$metode5=$_POST[$varmetode5];
			$varmetode6="met6_".$gtu2a['id'].$gmuk2['id'];
			$metode6=$_POST[$varmetode6];
			$postkelompokpekerjaan="kelompokpekerjaan_".$gtu2a['id'];
			$id_kelompokpekerjaan=$_POST[$postkelompokpekerjaan];
			if ($jumgtmapa12>0){
				$sqlskemamapa1="UPDATE `skema_mapa1b23` SET
				`id_skemakkni`='$id_skemakkni', 
				`profil_kandidat`='$profilkandidat', 
				`id_kelompokpekerjaan`='$id_kelompokpekerjaan', 
				`id_unitkompetensi`='$id_unitkompetensi', 
				`ket_bukti`='$ket_bukti', 
				`bukti_L`='$bukti_L', 
				`bukti_TL`='$bukti_TL', 
				`bukti_T`='$bukti_T', 
				`metode1`='$metode1', 
				`metode2`='$metode2', 
				`metode3`='$metode3', 
				`metode4`='$metode4', 
				`metode5`='$metode5', 
				`metode6`='$metode6'
				WHERE `id`='$gtmapa12[id]'";
				$conn->query($sqlskemamapa1);
			}else{
				$sqlskemamapa1="INSERT INTO `skema_mapa1b23`(`id_skemakkni`, `profil_kandidat`, `id_kelompokpekerjaan`, `id_unitkompetensi`, `ket_bukti`, `bukti_L`, `bukti_TL`, `bukti_T`, `metode1`, `metode2`, `metode3`, `metode4`, `metode5`, `metode6`) VALUES ('$id_skemakkni', '$profilkandidat', '$id_kelompokpekerjaan', '$id_unitkompetensi', '$ket_bukti', '$bukti_L', '$bukti_TL', '$bukti_T', '$metode1', '$metode2', '$metode3', '$metode4', '$metode5', '$metode6')";
				$conn->query($sqlskemamapa1);
			}
			$noel2a++;
		}
		$nokkp++;
	}
	echo "<p>Template MAPA 01 Bagian 2 untuk Skema dengan ID $id_skemakkni berhasil dibuat silahkan cek di masing-masing skema</p><br/>";
}
//echo "<a href='?module=mapa1b-2023-all&kand=$profilkandidat' class='btn btn-default'>Kembali</a>";
echo "<script>alert('Duplikasi Bagian 2 MAPA-01 Telah Tersimpan/Terupdate'); window.location = 'media.php?module=mapa1c-2023-all&kand=$_POST[profil_kandidat]&idsk=$id_skemakkni'</script>";

?>