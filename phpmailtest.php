<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "classes/class.phpmailer.php";
require_once "config/koneksi.php";
$sqlgetidentitas="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
$getidentitas=$conn->query($sqlgetidentitas);
$lsp=$getidentitas->fetch_assoc();
$namalsp=$lsp['nama'];
// identital
$sqlgetindentitasnya="SELECT * FROM `identitas` ORDER BY `id` ASC LIMIT 1";
$getidentitasx=$conn->query($sqlgetindentitasnya);
$iden=$getidentitasx->fetch_assoc();
$urldomain=$iden['url_domain'];
date_default_timezone_set("Asia/Jakarta");
$mail = new PHPMailer; 
$mail->IsSMTP();
//$mail->SMTPSecure = 'ssl'; 
$mail->SMTPSecure = $_POST['protokol']; 
$mail->Host = $_POST['host']; //host masing2 provider email
$mail->SMTPDebug = 2;
//$mail->Port = 465;
$mail->Port = $_POST['port'];
$mail->SMTPAuth = true;
$mail->Username = $_POST['username']; //user email
$mail->Password = $_POST['password']; //password email 
//Set who the message is to be sent from
$mail->setFrom("$_POST[username]","Sistem Informasi LSP ".$namalsp);
//Set an alternative reply-to address
$mail->addReplyTo("$_POST[username]","Pengembang Aplikasi Sistem Informasi LSP ".$namalsp);
$mail->Subject = "Testing Email Sistem Informasi LSP $namalsp Berhasil"; //subyek email
$mail->AddAddress($_POST['tujuan'],$_POST['nama']);  //tujuan email
$mail->MsgHTML("Bila email ini diterima, maka Sistem Informasi LSP $namalsp telah berhasil mengirim email dengan pengaturan atau konfigurasi SMTP yang dilakukan. Testing dikirim dari URL $urldomain");
if($mail->Send()) echo "Message has been sent";
else echo "Failed to sending message";
echo "<br><br><a href='admin/media.php?module=smtp'>Kembali</a>";
//mail($email,$subjek,$pesan,$dari);
//echo $pesan; 
?>