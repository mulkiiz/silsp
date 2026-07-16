<?php
session_start();
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
include "../config/fungsi_combobox.php";
include "../config/class_paging.php";
//include "../config/fungsi_rupiah.php";
include "../classes/class.phpmailer.php";

$ida=$_POST['ida'];
$idj=$_POST['idj'];
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];
$ceka=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$idj' AND `id_asesor`='$ida'");
$jumceka=$ceka->num_rows;
if ($jumceka==0){
	$conn->query("INSERT INTO `jadwal_asesor`(`id_jadwal`, `id_asesor`) VALUES ('$idj', '$ida')");
	// SMS Asesor
	$sqlgethpasesor="SELECT * FROM `asesor` WHERE `id`='$ida'";
	$gethpasesor=$conn->query($sqlgethpasesor);
	$hpasr=$gethpasesor->fetch_assoc();
	$email=$hpasr['email'];
	$namanya=$hpasr['nama'];
	$no_hp=$hpasr['no_hp'];
	$isismsasr="Yth. ".$hpasr['nama'].", Anda dijadwalkan untuk Tugas Asesor pada ".$_POST['tgl_asesmen']." sd. selesai, info lengkap lihat di http://".$urldomain."/asesor";
	if (strlen($hpasr['no_hp'])>8){
		$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$hpasr[no_hp]','$isismsasr','Default_No_Compression','MyPhone1','MyPhone1')";
		$outbox=$conn->query($sqloutbox);
	}
	if(!empty($email)){

		// Email Asesor
		$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_POST[skemakkni]'";
		$getskema=$conn->query($sqlgetskema);
		$gs=$getskema->fetch_assoc();

		$sqltuk2="SELECT * FROM `tuk` WHERE `id`='$_POST[tuk]'";
		$tuk2=$conn->query($sqltuk2);
		$tt2=$tuk2->fetch_assoc();
		$tempatasesmen=$tt2['nama']." ".$tt2['alamat'];
		$tglasesmen=$_POST['tgl_asesmen'];
		$pukulasesmen=$_POST['jam_asesmen'];
		// Kirim email dalam format HTML ke Pendaftar
			$pesan ="Yth. $namanya, Anda dijadwalkan sebagai Asesor pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
					Tanggal: $tglasesmen sd. selesai<br />
					Waktu: Pukul $pukulasesmen <br />
					Tempat: $tempatasesmen <br />
				Skema: $gs[kode_skema] - $gs[judul]<br />
					<br /><br />Untuk info selengkapnya silahkan lihat jadwal asesmen di laman Dashboard Anda di https://$urldomain/asesor.<br /><br />";
			
				$subjek="Anda dijadwal sebagai Asesor pada Asesmen pada $tglasesmen";
				$dari = "From: noreply@".$urldomain."\r\n";
				$dari .= "Content-type: text/html\r\n";
		// Kirim email ke member
		$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
		$getsmtp=$conn->query($sqlgetsmtp);
		$gsmtp=$getsmtp->fetch_assoc();

		$sqlidentitas="SELECT * FROM `identitas`";
		$identitas=$conn->query($sqlidentitas);
		$iden=$identitas->fetch_assoc();
		// data LSP
		$sqlgetdtlsp="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
		$getdtlsp=$conn->query($sqlgetdtlsp);
		$dtlsp=$getdtlsp->fetch_assoc();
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
			header("location:media.php?module=jadwalasesor&idj=".$_POST['idj']);
		}else{
			echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
		}
	}else{
		echo "<script>alert('Notifikasi Email Gagal Terkirim, Email penerima tidak valid/tidak tersedia'); window.location = 'media.php?module=jadwalasesor&idj=$_POST[idj]'</script>";
	}

	// kirim notifikasi ke Ketua LSP
	if(!empty($dtlsp['email_direktur'])){
		// Kirim email dalam format HTML ke Pendaftar
		$emaildirektur=$dtlsp['email_direktur'];
		$namadirekturnya=$dtlsp['direktur'];
		$pesandirektur ="Yth. $namadirekturnya, $dtlsp[nama_jabatanpimpinan] LSP $iden[nama_lsp], bersama ini diberitahukan bahwa telah dijadwalkan Asesor an. $namanya pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
		Tanggal: $tglasesmen sd. selesai<br />
		Waktu: Pukul $pukulasesmen <br />
		Tempat: $tempatasesmen <br />
		Skema: $gs[kode_skema] - $gs[judul]<br />
			<br /><br />Untuk info selengkapnya silahkan lihat jadwal asesmen di laman Dashboard Administrator di https://$urldomain/admin.<br /><br />";

		$subjekdirektur="Pemberitahuan : Telah dijadwal sebagai Asesor an. $namanya pada Asesmen pada $tglasesmen";
		$dari = "From: noreply@".$urldomain."\r\n";
		$dari .= "Content-type: text/html\r\n";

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
		$mail->Subject = $subjekdirektur; //subyek email
		$mail->AddAddress($emaildirektur,$namadirekturnya);  //tujuan email
		$mail->MsgHTML($pesandirektur);
		if ($mail->Send()){
			header("location:media.php?module=jadwalasesor&idj=".$_POST['idj']);
		}else{
			echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
		}
	}else{
		echo "<script>alert('Notifikasi Email Gagal Terkirim, Email penerima tidak valid/tidak tersedia'); window.location = 'media.php?module=jadwalasesor&idj=$_POST[idj]'</script>";
	}
    //mail($email,$subjek,$pesan,$dari);

	//header("location:media.php?module=jadwalasesor&idj=".$_POST['idj']);
}
?>