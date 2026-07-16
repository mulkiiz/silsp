<?php
session_start();
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
include "../config/fungsi_combobox.php";
include "../config/class_paging.php";
//include "../config/fungsi_rupiah.php";
include "../classes/class.phpmailer.php";

$idadel=$_POST['idadel'];
$idjdel=$_POST['idjdel'];
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];

$ceka=$conn->query("SELECT * FROM `jadwal_komite` WHERE `id_jadwal`='$idjdel' AND `id_komite`='$idadel'");
$jumceka=$ceka->num_rows;
if ($jumceka!=0){
	// SMS komite
	$sqlgethpkomite="SELECT * FROM `komite` WHERE `id`='$idadel'";
	$gethpkomite=$conn->query($sqlgethpkomite);
	$hpasr=$gethpkomite->fetch_assoc();
	$email=$hpasr['email'];
	$namanya=$hpasr['nama'];
	$no_hp=$hpasr['nohp'];

	$isismsasr="Yth. ".$hpasr['nama'].", Tugas komite teknis pada ".$_POST['tgl_asesmendel']." DIBATALKAN, info lengkap lihat di https://".$urldomain."/komite";
	if (strlen($hpasr['no_hp'])>8){
		$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$hpasr[no_hp]','$isismsasr','Default_No_Compression','MyPhone1','MyPhone1')";
		$outbox=$conn->query($sqloutbox);
	}
	// Email komite
	$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$_POST[skemakknidel]'";
	$getskema=$conn->query($sqlgetskema);
	$gs=$getskema->fetch_assoc();

	$sqltuk2="SELECT * FROM `tuk` WHERE `id`='$_POST[tukdel]'";
	$tuk2=$conn->query($sqltuk2);
	$tt2=$tuk2->fetch_assoc();
	$tempatasesmen=$tt2['nama']." ".$tt2['alamat'];
	$tglasesmen=$_POST['tgl_asesmendel'];
	$pukulasesmen=$_POST['jam_asesmendel'];
	// Kirim email dalam format HTML ke Pendaftar
		$pesan ="Yth. $namanya, penjadwalan Anda sebagai komite teknis pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
				Tanggal: $tglasesmen <br />
				Waktu: Pukul $pukulasesmen <br />
				Tempat: $tempatasesmen <br />
				Skema: $gs[kode_skema] - $gs[judul]<br />
				<br />DINYATAKAN DIBATALKAN<br />Untuk info selengkapnya silahkan lihat jadwal asesmen di laman Dashboard Anda di https://$urldomain/komite.<br /><br />";
		
			$subjek="Penjadwalan Anda sebagai komite teknis pada Asesmen pada $tglasesmen DINYATAKAN DIBATALKAN";
			$dari = "From: noreply@".$urldomain."\r\n";
			$dari .= "Content-type: text/html\r\n";
    // Kirim email ke member
	$sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
	$getsmtp=$conn->query($sqlgetsmtp);
	$gsmtp=$getsmtp->fetch_assoc();
	// data identitas web
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	// data LSP
	$sqlgetdtlsp="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
	$getdtlsp=$conn->query($sqlgetdtlsp);
	$dtlsp=$getdtlsp->fetch_assoc();
	
	$conn->query("DELETE FROM `jadwal_komite` WHERE `id_jadwal`='$idjdel' AND `id_komite`='$idadel'");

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
	// kirim notifikasi ke Ketua LSP
	if(!empty($dtlsp['email_direktur'])){
		// Kirim email dalam format HTML ke Pendaftar
		$emaildirektur=$dtlsp['email_direktur'];
		$namadirekturnya=$dtlsp['direktur'];
		$pesandirektur ="Yth. $namadirekturnya, $dtlsp[nama_jabatanpimpinan] LSP $iden[nama_lsp], bersama ini diberitahukan bahwa penjadwalan komite teknis a.n. $namanya pada Asesmen Skema $gs[kode_skema] - $gs[judul]<br /><br />  
				Tanggal: $tglasesmen <br />
				Waktu: Pukul $pukulasesmen <br />
				Tempat: $tempatasesmen <br />
				Skema: $gs[kode_skema] - $gs[judul]<br />
				<br />DINYATAKAN DIBATALKAN<br />Untuk info selengkapnya silahkan lihat jadwal asesmen di laman Dashboard Administrator di https://$urldomain/admin.<br /><br />";
		
			$subjek="Pemberitahuan : Penjadwalan komite teknis an. $namanya pada Asesmen pada $tglasesmen DINYATAKAN DIBATALKAN";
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
		$mail->Subject = $subjek; //subyek email
		$mail->AddAddress($emaildirektur,$namadirekturnya);  //tujuan email
		$mail->MsgHTML($pesandirektur);
	
	}
	if ($mail->Send()){
	    header("location:media.php?module=jadwalkomite&idj=".$_POST['idjdel']);
	}else{
		echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
	}


    	//mail($email,$subjek,$pesan,$dari);

	//header("location:media.php?module=jadwalkomite&idj=".$_POST['idjdel']);
}
?>