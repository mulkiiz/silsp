<?php
session_start();
require_once "../config/koneksi.php";
$sqlcekparametersjj="SELECT * FROM `parameter` WHERE `shortcode`='SJJ' AND `aktif`='Y'";
$cekparametersjj=$conn->query($sqlcekparametersjj);
$cprmsjj=$cekparametersjj->num_rows;
$POSTid_skemakkni=addslashes($_POST['id_skemakkni']);
$POSTid_asesi=addslashes($_POST['id_asesi']);
$POSTid_asesmen=addslashes($_POST['id_asesmen']);
$POSTid_jadwal=addslashes($_POST['id_jadwal']);
$POSTid_komite=addslashes($_POST['id_komite']);
$POSTjumlahterisi=addslashes($_POST['jumlahterisi']);

// ===== GUARD IMPARSIALITAS (BNSP/ISO 17024) =====
// Pemutus (anggota komite) tidak boleh menjadi asesor yang mengases kandidat ini.
$gkom = $conn->query("SELECT `no_ktp`,`nama` FROM `komite` WHERE `id`='$POSTid_komite'");
if ($gkom && ($komrow = $gkom->fetch_assoc())) {
	$komktp  = trim((string)$komrow['no_ktp']);
	$komnama = trim((string)$komrow['nama']);
	$gas = $conn->query("SELECT a.`no_ktp`,a.`nama` FROM `jadwal_asesor` ja JOIN `asesor` a ON a.`id`=ja.`id_asesor` WHERE ja.`id_jadwal`='$POSTid_jadwal'");
	if ($gas) {
		while ($asr = $gas->fetch_assoc()) {
			$asktp  = trim((string)$asr['no_ktp']);
			$asnama = trim((string)$asr['nama']);
			$sama = ($komktp !== '' && $asktp !== '' && $komktp === $asktp)
			        || ($komnama !== '' && strcasecmp($komnama, $asnama) === 0);
			if ($sama) {
				echo "<script>alert('KEPUTUSAN DITOLAK (imparsialitas BNSP): Anda tercatat sebagai Asesor yang mengases kandidat ini. Keputusan sertifikasi harus diambil oleh anggota komite lain yang tidak terlibat asesmen kandidat.'); window.location='media.php?module=pesertaasesmen&idj=$POSTid_jadwal';</script>";
				exit;
			}
		}
	}
}
// ===== akhir guard imparsialitas =====

if($cprmsjj > 0){
	$jumisimuk=0;
	$sqlcekapl02="SELECT `id` FROM `asesi_apl02` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' OR `id_asesi`='$POSTid_asesi' AND `id_asesmen`='$POSTid_asesmen'";
	$cekapl02=$conn->query($sqlcekapl02);
	$jumisiapl02=$cekapl02->num_rows;
	if($jumisiapl02 > 0){
		$jumisimuk++;
	}
	$sqlcekak01="SELECT `id` FROM `asesmen_ak01` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekak01=$conn->query($sqlcekak01);
	$jumisiak01=$cekak01->num_rows;
	if($jumisiak01 > 0){
		$jumisimuk++;
	}
	$sqlcekak02="SELECT `id` FROM `asesmen_ak02` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekak02=$conn->query($sqlcekak02);
	$jumisiak02=$cekak02->num_rows;
	if($jumisiak02 > 0){
		$jumisimuk++;
	}
	$sqlcekak03="SELECT `id` FROM `asesmen_ak03` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekak03=$conn->query($sqlcekak03);
	$jumisiak03=$cekak03->num_rows;
	if($jumisiak03 > 0){
		$jumisimuk++;
	}
	$sqlcekak07="SELECT `id` FROM `asesmen_ak07` WHERE `id_asesi`='$POSTid_asesi' AND `id_asesmen`='$POSTid_asesmen'";
	$cekak07=$conn->query($sqlcekak07);
	$jumisiak07=$cekak07->num_rows;
	if($jumisiak07 > 0){
		$jumisimuk++;
	}

	$sqlcekia01="SELECT `id` FROM `asesmen_ia01` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia01=$conn->query($sqlcekia01);
	$jumisiia01=$cekia01->num_rows;
	if($jumisiia01 > 0){
		$jumisimuk++;
	}
	$sqlcekia03="SELECT `id` FROM `asesmen_ia03` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia03=$conn->query($sqlcekia03);
	$jumisiia03=$cekia03->num_rows;
	if($jumisiia03 > 0){
		$jumisimuk++;
	}
	$sqlcekia04a="SELECT `id` FROM `asesmen_ia04a` WHERE `id_asesi`='$POSTid_asesi' AND `id_asesmen`='$POSTid_asesmen'";
	$cekia04a=$conn->query($sqlcekia04a);
	$jumisiia04a=$cekia04a->num_rows;
	if($jumisiia04a > 0){
		$jumisimuk++;
	}
	$sqlcekia04b="SELECT `id` FROM `asesmen_ia04b` WHERE `id_asesi`='$POSTid_asesi' AND `id_asesmen`='$POSTid_asesmen'";
	$cekia04b=$conn->query($sqlcekia04b);
	$jumisiia04b=$cekia04b->num_rows;
	if($jumisiia04b > 0){
		$jumisimuk++;
	}
	$sqlcekia05="SELECT `id` FROM `asesmen_ia05` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia05=$conn->query($sqlcekia05);
	$jumisiia05=$cekia05->num_rows;
	if($jumisiia05 > 0){
		$jumisimuk++;
	}
	$sqlcekia06="SELECT `id` FROM `asesmen_ia06` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia06=$conn->query($sqlcekia06);
	$jumisiia06=$cekia06->num_rows;
	if($jumisiia06 > 0){
		$jumisimuk++;
	}
	$sqlcekia07="SELECT `id` FROM `asesmen_ia07` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia07=$conn->query($sqlcekia07);
	$jumisiia07=$cekia07->num_rows;
	if($jumisiia07 > 0){
		$jumisimuk++;
	}
	$sqlcekia08="SELECT `id` FROM `asesmen_ia08` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia08=$conn->query($sqlcekia08);
	$jumisiia08=$cekia08->num_rows;
	if($jumisiia08 > 0){
		$jumisimuk++;
	}
	$sqlcekia09="SELECT `id` FROM `asesmen_ia09` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal'";
	$cekia09=$conn->query($sqlcekia09);
	$jumisiia09=$cekia09->num_rows;
	if($jumisiia09 > 0){
		$jumisimuk++;
	}
	$sqlcekia10="SELECT `id` FROM `asesmen_ia10` WHERE `id_asesi`='$POSTid_asesi' AND `id_asesmen`='$POSTid_asesmen'";
	$cekia10=$conn->query($sqlcekia10);
	$jumisiia10=$cekia10->num_rows;
	if($jumisiia10 > 0){
		$jumisimuk++;
	}

	$sqljumlahtervalidasi="SELECT `id` FROM `komite_validasimuk` WHERE `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
	$jumlahtervalidasi=$conn->query($sqljumlahtervalidasi);
	$jumtervaldasi=$jumlahtervalidasi->num_rows;

	if($jumisimuk <> $jumtervaldasi){
		if($jumisiapl02 > 0){$ketapl02="Sudah Terisi";}else{$ketapl02="Belum Terisi";}
		if($jumisiak01 > 0){$ketak01="Sudah Terisi";}else{$ketak01="Belum Terisi";}
		if($jumisiak02 > 0){$ketak02="Sudah Terisi";}else{$ketak02="Belum Terisi";}
		if($jumisiak03 > 0){$ketak03="Sudah Terisi";}else{$ketak03="Belum Terisi";}
		if($jumisiak07 > 0){$ketak07="Sudah Terisi";}else{$ketak07="Belum Terisi";}
		if($jumisiia01 > 0){$ketia01="Sudah Terisi";}else{$ketia01="Belum Terisi";}
		if($jumisiia03 > 0){$ketia03="Sudah Terisi";}else{$ketia03="Belum Terisi";}
		if($jumisiia04a > 0){$ketia04a="Sudah Terisi";}else{$ketia04a="Belum Terisi";}
		if($jumisiia04b > 0){$ketia04b="Sudah Terisi";}else{$ketia04b="Belum Terisi";}
		if($jumisiia05 > 0){$ketia05="Sudah Terisi";}else{$ketia05="Belum Terisi";}
		if($jumisiia06 > 0){$ketia06="Sudah Terisi";}else{$ketia06="Belum Terisi";}
		if($jumisiia07 > 0){$ketia07="Sudah Terisi";}else{$ketia07="Belum Terisi";}
		if($jumisiia08 > 0){$ketia08="Sudah Terisi";}else{$ketia08="Belum Terisi";}
		if($jumisiia09 > 0){$ketia09="Sudah Terisi";}else{$ketia09="Belum Terisi";}
		if($jumisiia10 > 0){$ketia10="Sudah Terisi";}else{$ketia10="Belum Terisi";}
		$cekisianform="APL02: $ketapl02, AK01: $ketak01, AK02: $ketak02, AK03: $ketak03, AK07: $ketak07, IA01: $ketia01, IA03: $ketia03, IA04a: $ketia04a, IA04b: $ketia04b, IA05: $ketia05, IA06: $ketia06, IA07: $ketia07, IA08: $ketia08, IA09: $ketia09, IA10: $ketia10";
		echo "<script>alert('Keputusan belum dapat diproses, karena validasi Anda terhadap MUK Asesi belum lengkap, Formulir terisi $jumisimuk, Formulir Tervalidasi $jumtervaldasi, Data Formulir Terisi : $cekisianform. Silahkan hubungi Asesor untuk melengkapi formulir yang belum terisi.'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
	}else{
		// bersihkan data yang tidak normal
		$sqlclearkomt="DELETE FROM `komite_keputusan` WHERE `id_komite`=''";
		$conn->query($sqlclearkomt);
		// cek akses asesi ke soal
		$sqlgetaksessoal="SELECT `id` FROM `komite_keputusan` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
		$getaksessoal=$conn->query($sqlgetaksessoal);
		$gaso=$getaksessoal->fetch_assoc();
		$jgaso=$getaksessoal->num_rows;

		$bukaakses='keputusanK';
		if (isset($_REQUEST[$bukaakses])){
			if ($jgaso > 0){
				$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='K' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
				$conn->query($sqlupdateakses);
			}else{
				$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'K')";
				$conn->query($sqlinsertdata);
			}
			echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan KOMPETEN'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
		}
		$tutupakses='keputusanBK';
		if (isset($_REQUEST[$tutupakses])){
			if ($jgaso > 0){
				$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='BK' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
				$conn->query($sqlupdateakses);
			}else{
				$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'BK')";
				$conn->query($sqlinsertdata);
			}
			echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan BELUM KOMPETEN'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
		}
		$tindaklanjutakses='keputusanTL';
		if (isset($_REQUEST[$tindaklanjutakses])){
			if ($jgaso > 0){
				$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='TL' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
				$conn->query($sqlupdateakses);
			}else{
				$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'TL')";
				$conn->query($sqlinsertdata);
			}
			echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan BELUM KOMPETEN dan UJI ULANG/ TINDAK LANJUT'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
		}
		$resetakses='keputusanP';
		if (isset($_REQUEST[$resetakses])){
			if ($jgaso > 0){
				$sqlupdateakses="DELETE FROM `komite_keputusan` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
				$conn->query($sqlupdateakses);
			}else{
				$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'P')";
				$conn->query($sqlinsertdata);
			}
			echo "<script>alert('Anda melakukan pengaturan ulang (reset) keputusan asesmen terhadap asesi : ($_POST[nama_asesi])'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
		}

	}
}else{
	// bersihkan data yang tidak normal
	$sqlclearkomt="DELETE FROM `komite_keputusan` WHERE `id_komite`=''";
	$conn->query($sqlclearkomt);
	$sqlgetaksessoal="SELECT `id` FROM `komite_keputusan` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
	$getaksessoal=$conn->query($sqlgetaksessoal);
	$gaso=$getaksessoal->fetch_assoc();
	$jgaso=$getaksessoal->num_rows;

	$bukaakses='keputusanK';
	if (isset($_REQUEST[$bukaakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='K' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'K')";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan KOMPETEN'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
	}
	$tutupakses='keputusanBK';
	if (isset($_REQUEST[$tutupakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='BK' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'BK')";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan BELUM KOMPETEN'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
	}
	$tindaklanjutakses='keputusanTL';
	if (isset($_REQUEST[$tindaklanjutakses])){
		if ($jgaso > 0){
			$sqlupdateakses="UPDATE `komite_keputusan` SET `keputusan`='TL' WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'TL')";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda memutuskan bahwa asesi : ($_POST[nama_asesi]) Anda nyatakan BELUM KOMPETEN dan UJI ULANG/ TINDAK LANJUT'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
	}
	$resetakses='keputusanP';
	if (isset($_REQUEST[$resetakses])){
		if ($jgaso > 0){
			$sqlupdateakses="DELETE FROM `komite_keputusan` WHERE `id_skemakkni`='$POSTid_skemakkni' AND `id_asesi`='$POSTid_asesi' AND `id_jadwal`='$POSTid_jadwal' AND `id_komite`='$POSTid_komite'";
			$conn->query($sqlupdateakses);
		}else{
			$sqlinsertdata="INSERT INTO `komite_keputusan`(`id_skemakkni`, `id_asesi`, `id_jadwal`, `id_komite`, `keputusan`) VALUES ('$POSTid_skemakkni', '$POSTid_asesi', '$POSTid_jadwal', '$POSTid_komite', 'P')";
			$conn->query($sqlinsertdata);
		}
		echo "<script>alert('Anda melakukan pengaturan ulang (reset) keputusan asesmen terhadap asesi : ($_POST[nama_asesi])'); window.location = 'media.php?module=pesertaasesmen&idj=$POSTid_jadwal'</script>";
	}

}
?>