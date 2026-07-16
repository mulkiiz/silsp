<?php
session_start();
require_once "../config/koneksi.php";
include "../classes/class.phpmailer.php";

	function uploadFoto($file){
		//$file_max_weight = 20097152; //Ukuran maksimal yg dibolehkan(2Mb)
		$ok_ext = array('jpg','png','gif','jpeg','JPG','PNG','GIF','JPEG','pdf','PDF'); // ekstensi yang diijinkan
		$destination = "../foto_pernyataancert/"; // tempat buat upload
		$filename = explode(".", $file['name']); 
		$file_name = $file['name'];
		$file_name_no_ext = isset($filename[0]) ? $filename[0] : null;
		$file_extension = $filename[count($filename)-1];
		$file_weight = $file['size'];
		$file_type = $file['type'];
		// Jika tidak ada error
		if( $file['error'] == 0 ){					
			$dateNow = date_create();
			$time_stamp = date_format($dateNow, 'U');
				if( in_array($file_extension, $ok_ext)):
					//if( $file_weight <= $file_max_weight ):
						$fileNewName = $time_stamp.md5( $file_name_no_ext[0].microtime() ).".".$file_extension;
						$alamatfile=$fileNewName;
						if( move_uploaded_file($file['tmp_name'], $destination.$fileNewName) ):
							//echo" File uploaded !";
						else:
							//echo "can't upload file.";
						endif;
					//else:
						//echo "File too heavy.";
					//endif;
				else:
					//echo "File type is not supported.";
				endif;
				}	
		return $alamatfile;
		}
// cek akses asesi
$sqlgetaksessoal="SELECT * FROM `asesi_asesmen` RIGHT JOIN `asesi` ON `asesi`.`no_pendaftaran`=`asesi_asesmen`.`id_asesi` WHERE `asesi_asesmen`.`id`='$_POST[id_asesmen]'";
$getaksessoal=$conn->query($sqlgetaksessoal);
$gaso=$getaksessoal->fetch_assoc();
$jgaso=$getaksessoal->num_rows;
$fotobuktiasesmen='uploadpernyataancert'.$_POST['id_asesmen'];
		$file = $_FILES['file'];
		if(empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name']))
		{
			$alamatfile=$gaso['file_pernyataancert'];
		}else {
			if(!empty($gaso['file_pernyataancert'])){
				unlink('../foto_pernyataancert/'.$gaso['file_pernyataancert']);
			}
			$alamatfile = uploadFoto($file);
		}

if (isset($_REQUEST[$fotobuktiasesmen])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesi_asesmen` SET `file_pernyataancert`='$alamatfile' WHERE `id`='$_POST[id_asesmen]'";
		$conn->query($sqlupdateakses);
	}
	// notifikasi Admin 
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$urldomain=$iden['url_domain'];
	$sqlgetlsp="SELECT * FROM `lsp`";
	$getlsp=$conn->query($sqlgetlsp);
	$lsp=$getlsp->fetch_assoc();
	$sqlgetadminuser="SELECT * FROM `users` WHERE `level`='admin' AND `email` IS NOT NULL ORDER BY `username` ASC";
	$getadminuser=$conn->query($sqlgetadminuser);
	while ($gadm=$getadminuser->fetch_assoc()){
		// kirim notifikasi ke admin
		$urlpernyataan="https://".$urldomain."/foto_pernyataancert/".$alamatfile;
		$pesan3 = "Yth. Admin $iden[nama_lsp], kami sampaikan bahwa Asesi telah mengunggah pernyataan pemegang sertifikat di $iden[nama_lsp], dengan data sebagai berikut:<br /><br />  
			Nama	: $gaso[nama] <br>
			ID Asesi : $gaso[id_asesi] <br />
			Nomor Blangko : $gaso[no_serisertifikat] <br />
			Nomor Sertifikat : $gaso[no_lisensi] <br />
			File Pernyataan : $urlpernyataan <br />
		<br /><br />Dokumen pernyataan pemegang sertifikat telah diunggah oleh asesi, silahkan periksa di dahsboard admin LSP di https://".$urldomain."/admin";
		$subjek3="Dokumen pernyataan pemegang sertifikat nomor blangko $gaso[no_serisertifikat] telah diunggah oleh Asesi an. $gaso[nama] (ID Asesi: $gaso[id_asesi]) di Sistem $iden[nama_lsp]";
		$dari = "From: noreply@".$urldomain."\r\n";
		$dari .= "Content-type: text/html\r\n";
		$email3=$gadm['email'];
		$nama3=$gadm['nama_lengkap'];
		// Kirim email ke anggota
		date_default_timezone_set("Asia/Jakarta");
		$mail3 = new PHPMailer; 
		$mail3->IsSMTP();
		$mail3->SMTPSecure = $gsmtp['protokol']; 
		$mail3->Host = $gsmtp['host']; //host masing2 provider email
		$mail3->SMTPDebug = 0;
		$mail3->Port = $gsmtp['port'];
		$mail3->SMTPAuth = true;
		$mail3->Username = $gsmtp['username']; //user email
		$mail3->Password = $gsmtp['password']; //password email 
		//Set who the message is to be sent from
		$mail3->setFrom("$gsmtp[username]",$iden['nama_lsp']);
		//Set an alternative reply-to address
		$mail3->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
		$mail3->Subject = $subjek3; //subyek email
		$mail3->AddAddress($email3,$nama3);  //tujuan email
		$mail3->MsgHTML($pesan3);
		if ($mail3->Send()){
		echo "";
		}else{
		echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
		}
		//Notifikasi Whatsapp ke admin
		$isisms="Yth. ".$nama3.", Asesi an. ".$gaso['nama']." (".$gaso['id_asesi']."), telah mengunggah dokumen pernyataan pemegang sertifikat No ".$gaso['no_lisensi']." di https://".$urldomain."/asesi. Silahkan periksa di laman https://".$urldomain."/admin";
		if (strlen($lsp['wa'])>8){
			$sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$lsp[wa]','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
			$outbox=$conn->query($sqloutbox);
		}
	}
	echo "<script>alert('Anda telah mengunggah scan/ pindaian pernyataan pemegang sertifikat'); window.location = 'media.php?module=asesmen'</script>";
}

?>