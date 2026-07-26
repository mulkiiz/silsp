<?php
//error_reporting(E_ALL);
session_start();
require_once "../config/koneksi.php";
include "../classes/class.phpmailer.php";
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];
// untuk semua skema
$sqlgetskema="SELECT `id` FROM `skema_kkni` WHERE `aktif`='Y' ORDER BY `id` ASC";
$getskema=$conn->query($sqlgetskema);
while ($skid=$getskema->fetch_assoc()){
	$id_skemakkni=$skid['id'];
	$profilkandidat=$_POST['profil_kandidat'];
	$modkon1a=$_POST['31a'];
	$modkon1a_ket=$_POST['31a_ket'];
	$modkon1b=$_POST['31b'];
	$modkon1b_ket=$_POST['31b_ket'];
	$modkon2=$_POST['32'];
	$modkon2_ket=$_POST['32_ket'];
	$modkon3=$_POST['33'];
	$modkon3_ket=$_POST['33_ket'];
	$modkon4=$_POST['34'];
	$modkon4_ket=$_POST['34_ket'];
	if (isset($_POST['konf1'])){
		$konfirm1=$_POST['konf1'];
	}else{
		$konfirm1="";
	}
	$konfirm1_ket=$_POST['nama_konf1'];
	if (isset($_POST['konf2'])){
		$konfirm2=$_POST['konf2'];
	}else{
		$konfirm2="";
	}
	$konfirm2_ket=$_POST['nama_konf2'];
	if (isset($_POST['konf3'])){
		$konfirm3=$_POST['konf3'];
	}else{
		$konfirm3="";
	}
	$konfirm3_ket=$_POST['nama_konf3'];
	if (isset($_POST['konf4'])){
		$konfirm4=$_POST['konf4'];
	}else{
		$konfirm4="";
	}
	$konfirm4_ket=$_POST['nama_konf4'];
	$sqlgetmapa12="SELECT * FROM `skema_mapa1a23` WHERE `id_skemakkni`='$id_skemakkni' AND `profil_kandidat`='$profilkandidat' ORDER BY `id` ASC";
	$getmapa12=$conn->query($sqlgetmapa12);
	$gtmapa12=$getmapa12->fetch_assoc();
	$jumgtmapa12=$getmapa12->num_rows;

	if ($jumgtmapa12>0){
		$sqlskemamapa1="UPDATE `skema_mapa1a23` SET
		`modkon1a`='$modkon1a', 
		`modkon1a_ket`='$modkon1a_ket', 
		`modkon1b`='$modkon1b', 
		`modkon1b_ket`='$modkon1b_ket', 
		`modkon2`='$modkon2', 
		`modkon2_ket`='$modkon2_ket', 
		`modkon3`='$modkon3', 
		`modkon3_ket`='$modkon3_ket', 
		`modkon4`='$modkon4', 
		`modkon4_ket`='$modkon4_ket', 
		`konfirm1`='$konfirm1', 
		`konfirm1_ket`='$konfirm1_ket', 
		`konfirm2`='$konfirm2', 
		`konfirm2_ket`='$konfirm2_ket', 
		`konfirm3`='$konfirm3', 
		`konfirm3_ket`='$konfirm3_ket', 
		`konfirm4`='$konfirm4', 
		`konfirm4_ket`='$konfirm4_ket' 
		WHERE `id_skemakkni`='$id_skemakkni' AND `profil_kandidat`='$profilkandidat'";
		$conn->query($sqlskemamapa1);
	}else{
		$sqlskemamapa1="INSERT INTO `skema_mapa1a23`(`id_skemakkni`, `profil_kandidat`, `modkon1a`, `modkon1a_ket`, `modkon1b`, `modkon1b_ket`, `modkon2`, `modkon2_ket`, `modkon3`, `modkon3_ket`, `modkon4`, `modkon4_ket`, `konfirm1`, `konfirm1_ket`, `konfirm2`, `konfirm2_ket`, `konfirm3`, `konfirm3_ket`, `konfirm4`, `konfirm4_ket`) VALUES ('$id_skemakkni', '$profilkandidat', '$modkon1a', '$modkon1a_ket', '$modkon1b', '$modkon1b_ket', '$modkon2', '$modkon2_ket', '$modkon3', '$modkon3_ket', '$modkon4', '$modkon4_ket', '$konfirm1', '$konfirm1_ket', '$konfirm2', '$konfirm2_ket', '$konfirm3', '$konfirm3_ket', '$konfirm4', '$konfirm4_ket')";
		$conn->query($sqlskemamapa1);
	}
	// persetujuan manajer sertifikasi
	$sqlgetlsp="SELECT * FROM `lsp`";
	$getlsp=$conn->query($sqlgetlsp);
	$lsp=$getlsp->fetch_assoc();
	$namamanajernya=$lsp['manajer_sertifikasi'];
	$email_manajersertifikasi=$lsp['email_manajersertifikasi'];
	$hp_manajersertifikasi=$lsp['hp_manajersertifikasi'];
	// mendapatkan skema
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();
	//pesetujuan surat online
	$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
	$cekparameter=$conn->query($sqlcekparameter);
	$cprm=$cekparameter->fetch_assoc();
	$ttddirnya=$cprm['aktif'];
	if ($ttddirnya=='Y'){
		$id_persetujuan=date("YmdHis")."99";
		$tgl_pengajuan=date('Y-m-d');
		//get email dan HP verifikator
		$nomor_doc=$_POST['no_surattugasasesor'];
		$nama_doc="Surat Konfirmasi MAPA 01 kepada ".$lsp['manajer_sertifikasi'];
		$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
		$genkodever=rand(100000,999999);
		$pass1v=md5($genkodever);
		$pass2v=substr($pass1v,-6);
		$kode_verifikasi=$pass2v;
		$entitas="Konfirmasi Manajer Sertifikasi MAPA 01";
		// input data persetujuan_dokumen
		$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namamanajernya', '$email_manajersertifikasi', '$hp_manajersertifikasi', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
		$conn->query($sqlinputpersetujuan);
		// kirim notifikasi ke Manajer Sertifikasi MAPA
		$pesan ="Yth. Bapak/Ibu ".$lsp['manajer_sertifikasi'].", Anda mendapatkan konfirmasi Penyusunan MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
		mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
						Nomor Permohonan : $id_persetujuan <br />
						Tanggal Permohonan : $tgl_pengajuan <br />
						Nomor Dokumen : $nomor_doc <br />
						Nama Dokumen : $nama_doc <br />
				<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
		$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
		$dari = "From: noreply@".$urldomain."\r\n";
		$dari .= "Content-type: text/html\r\n";
		// Kirim email ke penerima permohonan persetujuan dokumen
		$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
		$getsmtp=$conn->query($sqlgetsmtp);
		$gsmtp=$getsmtp->fetch_assoc();

		date_default_timezone_set("Asia/Jakarta");
		$mail = new PHPMailer; 
		$mail->IsSMTP();
		$mail->SMTPSecure = $gsmtp['protokol']; 
		$mail->Host = $gsmtp['host']; //host masing2 provider email
		$mail->SMTPDebug = 0;
		$mail->Port = $gsmtp['port'];
		$mail->SMTPAuth = true;
		$mail->Username = $gsmtp['username']; //user email
		$mail->Password = $gsmtp['password']; //password email 
		//Set who the message is to be sent from
		$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
		//Set an alternative reply-to address
		$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
		$mail->Subject = $subjek; //subyek email
		$mail->AddAddress($email_manajersertifikasi,$lsp['manajer_sertifikasi']);  //tujuan email
		$mail->MsgHTML($pesan);
		if ($mail->Send()){
			echo "";
		}else{
			echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
		}
		//Notifikasi Whatsapp
		$isisms="Yth. $namamanajernya, Manajer Sertifikasi LSP, Mohon melakukan persetujuan/penandatanganan dokumen MAPA 01 secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
		if (strlen($hp_manajersertifikasi)>8){
			$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$hp_manajersertifikasi','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
			$outbox=$conn->query($sqloutbox);
		}
	}
	//--------------------------------------------------------------------

	// Penyusun dan Validator
	// Bila dikosongkan: hapus penugasan agar form cetak MAPA-01 kosong (diisi manual)
	if ($_POST['penyusun1']==''){
		$conn->query("DELETE FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-1'");
	}else{
	$sqlgetpenyusun="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-1'";
	$getpenyusun=$conn->query($sqlgetpenyusun);
	$jumpenyusun=$getpenyusun->num_rows;
	if($jumpenyusun>0){
		$sqlpenyusun="UPDATE `asesor_mapa1` SET `id_asesor`='$_POST[penyusun1]' WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-1'";
		$conn->query($sqlpenyusun);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['penyusun1']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."00";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Penyusun MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Penyusun Pertama MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Penyusun MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Penyusun MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}else{
		$sqlpenyusun="INSERT INTO `asesor_mapa1`(`id_asesor`, `id_skemakkni`, `sebagai`) VALUES ('$_POST[penyusun1]','$id_skemakkni','Penyusun-1')";
		$conn->query($sqlpenyusun);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['penyusun1']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."00";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Penyusun MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Penyusun Pertama MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Penyusun MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Penyusun MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------	
	}
	}
	// Bila dikosongkan: hapus penugasan agar form cetak MAPA-01 kosong (diisi manual)
	if ($_POST['penyusun2']==''){
		$conn->query("DELETE FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-2'");
	}else{
	$sqlgetpenyusun2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-2'";
	$getpenyusun2=$conn->query($sqlgetpenyusun2);
	$jumpenyusun2=$getpenyusun2->num_rows;
	if($jumpenyusun2>0){
		$sqlpenyusun2="UPDATE `asesor_mapa1` SET `id_asesor`='$_POST[penyusun2]' WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Penyusun-2'";
		$conn->query($sqlpenyusun2);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['penyusun2']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."01";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Penyusun MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Penyusun Kedua MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Penyusun MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Penyusun MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}else{
		$sqlpenyusun2="INSERT INTO `asesor_mapa1`(`id_asesor`, `id_skemakkni`, `sebagai`) VALUES ('$_POST[penyusun2]','$id_skemakkni','Penyusun-2')";
		$conn->query($sqlpenyusun2);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['penyusun2']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."01";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Penyusun MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Penyusun Kedua MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Penyusun MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Penyusun MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}
	}
	// Validator 1 MAPA 01
	// Bila dikosongkan: hapus penugasan agar form cetak MAPA-01 kosong (diisi manual)
	if ($_POST['validator1']==''){
		$conn->query("DELETE FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-1'");
	}else{
	$sqlgetpenyusunval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-1'";
	$getpenyusunval=$conn->query($sqlgetpenyusunval);
	$jumpenyusunval=$getpenyusunval->num_rows;
	if($jumpenyusunval>0){
		$sqlpenyusunval="UPDATE `asesor_mapa1` SET `id_asesor`='$_POST[validator1]' WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-1'";
		$conn->query($sqlpenyusunval);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['validator1']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."10";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Validator MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Validator Pertama MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Validator MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Validator MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}else{
		$sqlpenyusunval="INSERT INTO `asesor_mapa1`(`id_asesor`, `id_skemakkni`, `sebagai`) VALUES ('$_POST[validator1]','$id_skemakkni','Validator-1')";
		$conn->query($sqlpenyusunval);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['validator1']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."10";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Validator MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Validator Pertama MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Validator MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Validator MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}
	}
	// Bila dikosongkan: hapus penugasan agar form cetak MAPA-01 kosong (diisi manual)
	if ($_POST['validator2']==''){
		$conn->query("DELETE FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-2'");
	}else{
	$sqlgetpenyusunval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-2'";
	$getpenyusunval2=$conn->query($sqlgetpenyusunval2);
	$jumpenyusunval2=$getpenyusunval2->num_rows;
	if($jumpenyusunval2>0){
		$sqlpenyusunval2="UPDATE `asesor_mapa1` SET `id_asesor`='$_POST[validator2]' WHERE `id_skemakkni`='$id_skemakkni' AND `sebagai`='Validator-2'";
		$conn->query($sqlpenyusunval2);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['validator2']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."11";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Validator MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Validator Kedua MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Validator MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Validator MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}else{
		$sqlpenyusunval2="INSERT INTO `asesor_mapa1`(`id_asesor`, `id_skemakkni`, `sebagai`) VALUES ('$_POST[validator2]','$id_skemakkni','Validator-2')";
		$conn->query($sqlpenyusunval2);
		// SMS Asesor ========================================================
		$ida=addslashes($_POST['validator2']);
		$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
		$gethpasesor=$conn->query($sqlgethpasesor);
		$hpasr=$gethpasesor->fetch_assoc();
		$email=$hpasr['email'];
		$namanya=$hpasr['nama'];
		$no_hp=$hpasr['no_hp'];
		// mendapatkan skema
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();
		//pesetujuan surat online
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDMAPA'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		$ttddirnya=$cprm['aktif'];
		$sqlgetlsp="SELECT * FROM `lsp`";
		$getlsp=$conn->query($sqlgetlsp);
		$lsp=$getlsp->fetch_assoc();
		if ($ttddirnya=='Y'){
			$id_persetujuan=date("YmdHis")."11";
			$tgl_pengajuan=date('Y-m-d');
			//get email dan HP verifikator
			$nomor_doc=$_POST['no_surattugasasesor'];
			$nama_doc="Surat Tugas Validator MAPA 01 kepada ".$namanya;
			$url_dokumen="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$profilkandidat."&idsk=".$_POST['id_skema'];
			$genkodever=rand(100000,999999);
			$pass1v=md5($genkodever);
			$pass2v=substr($pass1v,-6);
			$kode_verifikasi=$pass2v;
			$entitas="Validator Kedua MAPA 01";
			// input data persetujuan_dokumen
			$sqlinputpersetujuan="INSERT INTO `persetujuan_dokumen`(`id_persetujuan`, `nomor_doc`, `nama_doc`, `penandatangan`, `email_penandatangan`, `hp_penandatangan`, `tanggal`, `kode_verifikasi`, `entitas`, `url_dokumen`) VALUES ('$id_persetujuan', '$nomor_doc', '$nama_doc', '$namanya', '$email', '$no_hp', '$tgl_pengajuan', '$kode_verifikasi', '$entitas','$url_dokumen')";
			$conn->query($sqlinputpersetujuan);
			// kirim notifikasi ke Validator MAPA
			$pesan ="Yth. Bapak/Ibu ".$namanya.", Anda mendapatkan tugas sebagai Validator MAPA 01 pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />
			mohon berkenan menandatangani dokumen di Sistem $iden[nama_lsp]<br /><br />  
							Nomor Permohonan : $id_persetujuan <br />
							Tanggal Permohonan : $tgl_pengajuan <br />
							Nomor Dokumen : $nomor_doc <br />
							Nama Dokumen : $nama_doc <br />
					<br /><br />Silahkan lakukan persetujuan/ tandatangan secara digital melalui link ".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.", dan masukkan kode verifikasi : $kode_verifikasi pada laman persetujuan.";
			$subjek="Permohonan persetujuan $nama_doc No. $nomor_doc di Sistem $iden[nama_lsp]";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
			// Kirim email ke penerima permohonan persetujuan dokumen
			$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
			$getsmtp=$conn->query($sqlgetsmtp);
			$gsmtp=$getsmtp->fetch_assoc();

			date_default_timezone_set("Asia/Jakarta");
			$mail = new PHPMailer; 
			$mail->IsSMTP();
			$mail->SMTPSecure = $gsmtp['protokol']; 
			$mail->Host = $gsmtp['host']; //host masing2 provider email
			$mail->SMTPDebug = 0;
			$mail->Port = $gsmtp['port'];
			$mail->SMTPAuth = true;
			$mail->Username = $gsmtp['username']; //user email
			$mail->Password = $gsmtp['password']; //password email 
			//Set who the message is to be sent from
			$mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
			//Set an alternative reply-to address
			$mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
			$mail->Subject = $subjek; //subyek email
			$mail->AddAddress($email,$namanya);  //tujuan email
			$mail->MsgHTML($pesan);
			if ($mail->Send()){
				echo "";
			}else{
				echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
			}
			//Notifikasi Whatsapp
			$isisms="Yth. $namanya, Anda mendapatkan tugas sebagai Validator MAPA 01. Mohon melakukan persetujuan/penandatanganan dokumen secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_persetujuan.". Kode Verifikasi : $kode_verifikasi";
			if (strlen($no_hp)>8){
				$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$no_hp','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
				$outbox=$conn->query($sqloutbox);
			}
		}
		//--------------------------------------------------------------------
	}				
	}
	//echo "<script>alert('Bagian 3 MAPA-01 Telah Tersimpan/Terupdate'); window.location = 'media.php?module=skema'</script>";
}
echo "<script>alert('Duplikasi Bagian 3 MAPA-01 Telah Tersimpan/Terupdate'); window.location = 'media.php?module=skema'</script>";
?>