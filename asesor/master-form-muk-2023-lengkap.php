<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
ob_start();
$id_skema=addslashes($_GET['idsk']);
$id_jadwal=addslashes($_GET['idj']);
$id_asesi=addslashes($_GET['ida']);

require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';

//=======================APL 01=========================
$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skema'";
$skema=$conn->query($sqlskema);
$sq=$skema->fetch_assoc();
$skemakkni=$sq['judul'];

$sqllsp="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";
$lsp=$conn->query($sqllsp);
$lq=$lsp->fetch_assoc();
$sqlwil1="SELECT * FROM `data_wilayah` WHERE `id_wil`='$lq[id_wilayah]'";
$wilayah1=$conn->query($sqlwil1);
$wil1=$wilayah1->fetch_assoc();
$sqlwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1[id_induk_wilayah]'";
$wilayah2=$conn->query($sqlwil2);
$wil2=$wilayah2->fetch_assoc();
$sqlwil3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2[id_induk_wilayah]'";
$wilayah3=$conn->query($sqlwil3);
$wil3=$wilayah3->fetch_assoc();

$sqladmin="SELECT * FROM `users` WHERE `username`='$_SESSION[namauser]' AND `blokir`='N'";
$admin=$conn->query($sqladmin);
$adm=$admin->fetch_assoc();



$sqladmin="SELECT * FROM `users` WHERE `username`='$assm[id_admin]' AND `blokir`='N'";
$admin=$conn->query($sqladmin);
$adm=$admin->fetch_assoc();


// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
if(isset($id_jadwal)){
	$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
	//Cetak Barcode
	$getkodeverifikasi=$as['no_pendaftaran'].$jdq['id'].date("Y-m-d")."FORM-APL-01";
	$kodeverifikasi=md5($getkodeverifikasi);
	$kodever=substr($kodeverifikasi,-8);
	$bulanasesmen=substr($jdq['tgl_asesmen'],5,2);
	//$pdf->Code39(10,280,$kodever,1,7);
	// riwayat cetak
	$alamatip=$_SERVER['REMOTE_ADDR']?:($_SERVER['HTTP_X_FORWARDED_FOR']?:$_SERVER['HTTP_CLIENT_IP']);
	$sqllogcetak="INSERT INTO `logcetak`(`kodeverifikasi`, `id_jadwal`, `id_asesi`, `form`, `ip`) VALUES ('$kodever','$jdq[id]','$as[no_pendaftaran]','FORM-APL-01', '$alamatip')";
	$logcetak=$conn->query($sqllogcetak);

	switch ($bulanasesmen){
		default:
			$bulanromawi='';
		break;
		case "01":
			$bulanromawi='I';
		break;
		case "02":
			$bulanromawi='II';
		break;
		case "03":
			$bulanromawi='III';
		break;
		case "04":
			$bulanromawi='IV';
		break;
		case "05":
			$bulanromawi='V';
		break;
		case "06":
			$bulanromawi='VI';
		break;
		case "07":
			$bulanromawi='VII';
		break;
		case "08":
			$bulanromawi='VIII';
		break;
		case "09":
			$bulanromawi='IX';
		break;
		case "10":
			$bulanromawi='X';
		break;
		case "11":
			$bulanromawi='XI';
		break;
		case "12":
			$bulanromawi='XII';
		break;
	}
}else{
	$tampilperiode="";
	//Cetak Barcode
	$getkodeverifikasi=$as['no_pendaftaran'].$assm['id'].date("Y-m-d")."FORM-APL-01";
	$kodeverifikasi=md5($getkodeverifikasi);
	$kodever=substr($kodeverifikasi,-8);
	//$pdf->Code39(10,280,$kodever,1,7);
	$alamatip=$_SERVER['REMOTE_ADDR']?:($_SERVER['HTTP_X_FORWARDED_FOR']?:$_SERVER['HTTP_CLIENT_IP']);
	$sqllogcetak="INSERT INTO `logcetak`(`kodeverifikasi`, `id_jadwal`, `id_asesi`, `form`, `ip`) VALUES ('$kodever','$assm[id]','$as[no_pendaftaran]','FORM-APL-01', '$alamatip')";
	$logcetak=$conn->query($sqllogcetak);

}
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;

$pdf=new exFPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================



$write=new easyTable($pdf, 1, 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('FR-APL-01. PERMOHONAN SERTIFIKASI KOMPETENSI', 'align:L; font-style:B;');
$write->printRow();
$write->easyCell('Bagian 1: Rincian Data Pemohon Sertifikasi', 'align:L; font-style:B;');
$write->printRow();
$write->easyCell('Pada bagian ini, cantumkan data pribadi, data pendidikan formal serta data pekerjaan anda pada saat ini.', 'align:L; font-size:10;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10, 40, 5, 15, 5, 40, 15, 5, 45}', 'width:180; font-family:arial; font-size:10');
$write->easyCell('a.', 'align:L; font-style:B;');
$write->easyCell('Data Pribadi', 'align:L; font-style:B; colspan:8;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Nama Lengkap', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('No. KTP/NIK/Paspor', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Tempat/ Tgl. Lahir', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Jenis Kelamin', 'align:L;');
$write->easyCell(':', 'align:C;');
$jeniskelamin="Laki-laki / Perempuan*";
$write->easyCell(strtoupper($jeniskelamin), 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Kebangsaan', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Alamat Rumah', 'align:L;');
$write->easyCell(':', 'align:C;');
$alamat="";
$alamat2="";
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:C;');
$write->easyCell('', 'align:L; border:B; colspan:4;');
$write->easyCell('Kode Pos : ', 'align:L; border:B; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('No. Telepon/E-Mail', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('Rumah', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->easyCell('Kantor', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:C;');
$write->easyCell('HP', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->easyCell('E-Mail', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Kualifikasi Pendidikan', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->endTable(5);


$write=new easyTable($pdf, '{10, 40, 5, 15, 5, 40, 15, 5, 45}', 'width:180; font-family:arial; font-size:10');
$write->easyCell('b.', 'align:L; font-style:B;');
$write->easyCell('Data Pekerjaan Sekarang', 'align:L; font-style:B; colspan:8;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Nama Institusi/ Perusahaan', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Jabatan', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('Alamat Kantor', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; colspan:6; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('No. Telp/Fax/E-Mail', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('Telp', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->easyCell('Fax', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B;');
$write->printRow();
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:L;');
$write->easyCell('', 'align:C;');
$write->easyCell('E-Mail', 'align:L;');
$write->easyCell(':', 'align:C;');
$write->easyCell('', 'align:L; border:B; colspan:4;');
$write->printRow();
$write->endTable(5);

// Bagian 2

$write=new easyTable($pdf, 1, 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('Bagian 2: Data Sertifikasi', 'align:L; font-style:B;');
$write->printRow();
$write->easyCell('Tuliskan Judul dan Nomor Skema Sertifikasi yang anda ajukan berikut Daftar Unit Kompetensi sesuai kemasan pada skema sertifikasi untuk mendapatkan pengakuan sesuai dengan latar belakang pendidikan, pelatihan serta pengalaman kerja yang anda miliki.', 'align:L; font-size:10;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{40, 15, 5, 10, 110}', 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('Skema Sertifikasi  
(KKNI/Okupasi/Klaster)', 'align:L; font-size:10; rowspan:2; border:LTBR;');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR;');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR;');
$write->easyCell($sq['judul'], 'align:L; font-size:10; colspan:2; border:LTBR;');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR;');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR;');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; colspan:2; border:LTBR;');
$write->printRow();
		$write->easyCell('Tujuan Asesmen', 'align:L; valign:T; font-size:10; colspan:2; rowspan:4; border:LTBR;');
		$write->easyCell(':', 'align:C; font-size:10;; border:LTR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; font-size:10; border:LTB;');
		$write->easyCell('Sertifikasi', 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-size:10; border:LR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; font-size:10; border:LTB;');
		$write->easyCell('Pengakuan Kompetensi Terkini (PKT)', 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-size:10; border:LR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; font-size:10; border:LTB;');
		$write->easyCell('Rekognisi Pembelajaran Lampau (RPL)', 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-size:10; border:LBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; font-size:10; border:LTB;');
		$write->easyCell('Lainnya :', 'align:L; font-size:10; border:TBR;');
		$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

$pdf->AddPage();
$write=new easyTable($pdf, '{10, 35, 95, 40}', 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('Daftar Unit Kompetensi sesuai kemasan:', 'align:L; font-size:10; font-style:B; colspan:4');
$write->printRow();

$write->easyCell('No.', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->easyCell('Kode Unit', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->easyCell('Judul Unit', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->easyCell('Standar
Kompetensi Kerja', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->printRow();
$sqlunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$unitkompetensi=$conn->query($sqlunitkompetensi);
$nounk=1;
while ($unk=$unitkompetensi->fetch_assoc()){
	$sqlcekukom="SELECT * FROM `asesmen_unitkompetensi` WHERE `id_skemakkni`='$sq[id]' AND `id_asesi`='$id_asesi' AND `id_unitkompetensi`='$unk[id]'";
	$cekukom=$conn->query($sqlcekukom);
	$ukom=$cekukom->num_rows;
	if ($ukom>0){
		$nounkt=$nounk.".";
		$getskkninya="SELECT * FROM `skkni` WHERE `id`='$unk[id_skkni]'";
		$skkninya=$conn->query($getskkninya);
		$skkx=$skkninya->fetch_assoc();
		$write->easyCell($nounkt, 'align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($unk['kode_unit'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($unk['judul'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($skkx['no_skkni'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->printRow();
		$nounk++;
	}else{
		$nounkt=$nounk.".";
		$getskkninya="SELECT * FROM `skkni` WHERE `id`='$unk[id_skkni]'";
		$skkninya=$conn->query($getskkninya);
		$skkx=$skkninya->fetch_assoc();
		$write->easyCell($nounkt, 'align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($unk['kode_unit'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($unk['judul'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell($skkx['no_skkni'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->printRow();
		$nounk++;
	}
}
$write->endTable(5);

// Bagian 3
$write=new easyTable($pdf, '{10, 95, 25, 25, 25}', 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('Bagian 3: Bukti Kelengkapan Pemohon', 'align:L; valign:T; font-size:12; font-style:B; colspan:5');
$write->printRow();
$write->easyCell('3.1 Bukti Persyaratan Dasar Pemohon', 'align:L; valign:T; font-size:12; font-style:B; colspan:5');
$write->printRow();
$write->easyCell('No.', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->easyCell('Bukti Persyaratan Dasar', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->easyCell('Ada', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; colspan:2');
$write->easyCell('Tidak Ada', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->printRow();
$write->easyCell('Memenuhi 
Syarat', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->easyCell('Tidak
Memenuhi 
Syarat', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->printRow();
$sqlgetskemapersyaratan="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$sq[id]' AND `jenis_persyaratan`='Dasar' ORDER BY `id` ASC";
$getskemapersyaratan=$conn->query($sqlgetskemapersyaratan);
$nosksy=1;
while ($sksy=$getskemapersyaratan->fetch_assoc()){
	$nosksyt=$nosksy.".";
	$write->easyCell($nosksyt, 'align:C; valign:T; font-size:10; border:LTBR;');
	$write->easyCell($sksy['persyaratan'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
	$write->printRow();
	$nosksy++;
}
$write->easyCell('3.2 Bukti Administratif', 'align:L; valign:T; font-size:12; font-style:B; colspan:5');
$write->printRow();
$write->easyCell('No.', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->easyCell('Bukti Administratif', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->easyCell('Ada', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; colspan:2');
$write->easyCell('Tidak Ada', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF; rowspan:2');
$write->printRow();
$write->easyCell('Memenuhi 
Syarat', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->easyCell('Tidak
Memenuhi 
Syarat', 'align:C; valign:M; font-size:10; font-style:B; border:LTBR; bgcolor:#DFDFDF;');
$write->printRow();
$sqlgetskemapersyaratan="SELECT * FROM `skema_persyaratan` WHERE `id_skemakkni`='$sq[id]' AND `jenis_persyaratan`='Administratif' ORDER BY `id` ASC";
$getskemapersyaratan=$conn->query($sqlgetskemapersyaratan);
$nosksy=1;
while ($sksy=$getskemapersyaratan->fetch_assoc()){
	$nosksyt=$nosksy.".";
	$write->easyCell($nosksyt, 'align:C; valign:T; font-size:10; border:LTBR;');
	$write->easyCell($sksy['persyaratan'], 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:10; border:LTBR;');
	$write->printRow();
	$nosksy++;
}
$write->endTable(5);
// Bagian Rekomendasi
$write=new easyTable($pdf, '{95, 30, 55}', 'width:180;  font-size:12;font-family:arial;');
$write->easyCell('Rekomendasi (diisi oleh LSP):', 'align:L; valign:T; font-size:10; font-style:B; border:LTR;');
$write->easyCell('Pemohon/ Kandidat :', 'align:L; valign:T; font-size:10; font-style:B; border:LTR; colspan:2');
$write->printRow();
$write->easyCell('Berdasarkan ketentuan persyaratan dasar, maka pemohon:', 'align:L; valign:T; font-size:10; border:LR;');
$write->easyCell('Nama', 'align:L; valign:T; font-size:10; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LTBR;');
$write->printRow();
		$write->easyCell('Diterima/ Tidak diterima *)', 'align:L; valign:T; font-size:10; font-style:B; border:LR;');
$write->easyCell('Tanda tangan/
Tanggal', 'align:L; valign:T; font-size:10; border:LTBR; rowspan:4');
// tandatangan asesi
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
	$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LR; rowspan:3');
$write->printRow();
$write->easyCell('sebagai peserta  sertifikasi', 'align:L; valign:T; font-size:10; border:LR;');
$write->printRow();
		$write->easyCell('* coret yang tidak sesuai', 'align:L; valign:T; font-size:10; border:LR;');
$write->printRow();
$write->easyCell('', 'align:L; valign:T; font-size:10; border:LBR;');
$write->easyCell('', 'align:L; valign:B; font-size:10; font-style:B; border:LBR;');
$write->printRow();
$write->easyCell('Catatan:', 'align:L; valign:T; font-size:10; font-style:B; border:LR;');
$write->easyCell('Admin LSP :', 'align:L; valign:T; font-size:10; font-style:B; border:LBR; colspan:2');
$write->printRow();
$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LBR; rowspan:3');
$write->easyCell('Nama', 'align:L; valign:T; font-size:10; border:LBR;');
$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LBR;');
$write->printRow();
//$write->easyCell('No. Reg', 'align:L; valign:T; font-size:10; border:LBR;');
//$write->easyCell($admlsp['no_induk'], 'align:L; valign:T; font-size:10; font-style:B; border:LBR;');
//$write->printRow();
$write->easyCell('Tanda tangan/ 
Tanggal', 'align:L; valign:T; font-size:10; border:LBR; rowspan:2');
// tandatangan admin LSP
	$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LR;');

$write->printRow();
$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LBR;');
$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();

// APL 02

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.APL.02. ASESMEN MANDIRI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Panduan Asesmen Mandiri', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->easyCell('Instruksi:', 'align:L; border:LR; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Baca setiap pertanyaan di kolom sebelah kiri', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Beri tanda centang (V) pada kotak jika Anda yakin dapat melakukan tugas yang dijelaskan', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Isi kolom di sebelah kanan dengan mendaftar bukti yang Anda miliki untuk menunjukkan bahwa Anda melakukan tugas-tugas ini.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
$noku=1;
//while unitkompetensi ==================================================================
while ($unk=$getunitkompetensi->fetch_assoc()){

	$write=new easyTable($pdf, '{30,160}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Unit Kompetensi :', 'align:L; border:LTBR; font-style:B; bgcolor:#DFDFDF;');
	$write->easyCell($unk['kode_unit'].' - '.$unk['judul'], 'align:L; border:TRB; font-style:B; bgcolor:#DFDFDF;');
	$write->printRow();
	$write->endTable(0);
	$write=new easyTable($pdf, '{120,10,10,50}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Dapatkah Saya .......................?', 'align:L; border:LTBR; font-style:B;');
	$write->easyCell('K', 'align:C; border:TRB; font-style:B;');
	$write->easyCell('BK', 'align:C; border:TRB; font-style:B;');
	$write->easyCell('Bukti yang relevan', 'align:C; border:TRB; font-style:B;');
	$write->printRow();
	$write->endTable(0);
	
	//while elemen
	$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
	$getelemen=$conn->query($sqlgetelemen);
	$noel=1;
	while ($el=$getelemen->fetch_assoc()){
		// hitung rowspan berdasarkan KUK elemen
		$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
		$getkriteria=$conn->query($sqlgetkriteria);
		$jumkukelemen0=$getkriteria->num_rows;
		$jumkukelemen=$jumkukelemen0+2;// 2 = judul elemen dan heading kriteria
		$write=new easyTable($pdf, '{10,10,100,10,10,50}', 'width:190; align:L; font-family:arial; font-size:12');
		$elemen=$el['elemen_kompetensi'];
		$write->easyCell($noel.'.', 'align:L; border:LT; font-style:B;');
		$write->easyCell('Elemen :'.$elemen, 'align:L; border:LTR; font-style:B; colspan:2;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
		$catatanbuktinya='';
		$write->easyCell($catatanbuktinya, 'align:L; valign:T; rowspan:'.$jumkukelemen.'; border:TR;');
		$write->printRow();
		//judul kriteria
		$write->easyCell('', 'align:L; border:LR; font-style:B;');
		$write->easyCell('Kriteria Unjuk Kerja :', 'align:L; border:LR; font-style:B; colspan:2; font-size:10');
		$write->easyCell('', 'align:C; border:R;');
		$write->easyCell('', 'align:C; border:R;');
		//$write->easyCell('', 'align:C; border:R;');
		$write->printRow();
		//$write->endTable(0);
		
		//while kriteria ============================

		$nokrit=1;
		while($kr=$getkriteria->fetch_assoc()){
			//$write=new easyTable($pdf, '{10,10,100,10,10,50}', 'width:190; align:L; font-family:arial; font-size:10');
			$write->easyCell('', 'align:C; border:LR;');
			$write->easyCell($noel.'.'.$nokrit.'.', 'align:R; font-size:10');
			$write->easyCell($kr['kriteria'], 'align:L; border:R; font-size:10');
			$write->easyCell('', 'align:C; border:R;');
			$write->easyCell('', 'align:C; border:R;');
			//$write->easyCell('', 'align:C; border:R;');
			$write->printRow();
			//$write->endTable(0);
			$nokrit++;
		}
		$write->endTable(0);
		//end while kriteria =========================
		$noel++;
	}
	//end while elemen ==================================
	//enc while unitkompetensi ============================================
	// garis penutup tabel ============
	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('', 'align:C; border:T;');
	$write->printRow();
	$write->endTable(0);
	//=================================
}

//end while unitkompetensi =============================================
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

// tandatangan asesi dan asesor ============
$write=new easyTable($pdf, '{95,30,65}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi untuk Asesi:', 'align:L; border:LTR;');
$write->easyCell('Asesi:', 'align:L; border:LTR; colspan:2;');
$write->printRow();
$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
$write->easyCell('Nama', 'align:L; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/
Tanggal', 'align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('Ditinjau Oleh Asesor :', 'align:L; border:LTR; colspan:2;');
$write->printRow();
$write->easyCell('Nama :', 'align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg:', 'align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/
Tanggal', 'align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->endTable(0);

$pdf->AliasNbPages();

// MAPA 01
for($kand = 1; $x <= 5; $x++){
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();

	$sqllsp="SELECT * FROM `lsp` ORDER BY `id` ASC LIMIT 1";
	$lsp=$conn->query($sqllsp);
	$lq=$lsp->fetch_assoc();
	$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skema'";
	$skema=$conn->query($sqlskema);
	$sq=$skema->fetch_assoc();
	$skemakkni=$sq['judul'];

	$sqlwil1="SELECT * FROM `data_wilayah` WHERE `id_wil`='$lq[id_wilayah]'";
	$wilayah1=$conn->query($sqlwil1);
	$wil1=$wilayah1->fetch_assoc();
	$sqlwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1[id_induk_wilayah]'";
	$wilayah2=$conn->query($sqlwil2);
	$wil2=$wilayah2->fetch_assoc();
	$sqlwil3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2[id_induk_wilayah]'";
	$wilayah3=$conn->query($sqlwil3);
	$wil3=$wilayah3->fetch_assoc();


	$pdf->AddPage();
	$pdf->SetFont('Arial','',10);
	$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
	$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
	$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
	$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

	// kop LSP ======================================================

	//tampilan Form
	$id_wilayah=trim($wil1['nm_wil']);
	$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
	$namalsp=strtoupper($lq['nama']);
	$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
	$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
	//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
	$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

	$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
	//$pdf->Cell(0, 5, '', '0', 1, 'C');
	$pdf->Ln();
	$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
	$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
	$write->easyCell($namalsp, 'align:C; font-size:14;');
	$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
	$write->printRow();
	$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
	$write->printRow();
	$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
	$write->printRow();
	$write->endTable(5);


	//===============================================================

	$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
	$write->easyCell('FR.MAPA.01 - MERENCANAKAN AKTIVITAS DAN PROSES ASESMEN', 'align:L;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
	$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->endTable(5);
	// kandidat
	$getskemamapa1content="SELECT * FROM `skema_mapa1a23` WHERE `id_skemakkni`='$id_skema' AND `profil_kandidat`='$kand'";
	$skemamapa1content=$conn->query($getskemamapa1content);
	$smapa1=$skemamapa1content->fetch_assoc();
	//================================================================================
	$write=new easyTable($pdf, '{10,30,10,20,10,55,10,45}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('1.', 'align:L; border:LTB; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('Menentukan Pendekatan Asesmen', 'align:L; font-size:10; font-style:B; border:TBR; colspan:7; bgcolor:#C6C6C6;');
	$write->printRow();
	$write->easyCell('1.1.', 'align:L; font-size:10; border:LTR');
	$write->easyCell('Asesi', 'align:L; font-size:10; border:LTR');
	if ($smapa1['pendekatan']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana Kurikulum dan fasilitas praktek mampu telusur terhadap standar kompetensi', 'align:L; font-size:10; border:TR; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	if ($smapa1['pendekatan']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
	}
	$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana kurikulum belum berbasis kompetensi.', 'align:L; font-size:10; border:R; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	if ($smapa1['pendekatan']=="3"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
	}
	$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya mampu telusur dengan standar kompetensi', 'align:L; font-size:10; border:R; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	if ($smapa1['pendekatan']=="4"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
	}
	$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya belum berbasis kompetensi.', 'align:L; font-size:10; border:R; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LBR');
	if ($smapa1['pendekatan']=="5"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LB;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LB;');
	}
	$write->easyCell('Pelatihan / belajar mandiri atau otodidak.', 'align:L; font-size:10; border:RB; colspan:5;');
	$write->printRow();
	// tujuan asesmen
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('Tujuan Asesmen', 'align:L; font-size:10; border:LTR');
	if ($smapa1['tujuan']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}

	$write->easyCell('Sertifikasi', 'align:L; font-size:10; border:TR; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	if ($smapa1['tujuan']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
	}

	$write->easyCell('Pengakuan Kompetensi Terkini (PKT)', 'align:L; font-size:10; border:R; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	if ($smapa1['tujuan']=="4"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
	}

	$write->easyCell('Rekognisi Pembelajaran Lampau', 'align:L; font-size:10; border:R; colspan:5;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:10; border:LR');
	$write->easyCell('', 'align:L; font-size:10; border:LBR');
	if ($smapa1['tujuan']=="5"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LB;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LB;');
	}

	$write->easyCell('Lainnya: '.$smapa1['tujuanket'], 'align:L; font-size:10; border:RB; colspan:5;');
	$write->printRow();

	$write->easyCell('', 'align:L; font-size:10; border:LR; rowspan:8;');
	$write->easyCell('Konteks Asesmen:', 'align:L; font-size:10; border:LTR; rowspan:8;');

	$write->easyCell('Lingkungan', 'align:L; font-size:10; border:LTR; colspan:2;');
	if ($smapa1['konteks_a']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Tempat kerja nyata', 'align:L; valign:M; font-size:10; border:TR;');
	if ($smapa1['konteks_a']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Tempat kerja simulasi', 'align:L; valign:M; font-size:10; border:TR;');
	$write->printRow();
	$write->easyCell('Peluang untuk mengumpulkan bukti dalam sejumlah situasi', 'align:L; font-size:10; border:LTR; colspan:2;');
	if ($smapa1['konteks_b']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Tersedia', 'align:L; valign:M; font-size:10; border:TR;');
	if ($smapa1['konteks_b']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Terbatas', 'align:L; valign:M; font-size:10; border:TR;');
	$write->printRow();
	$write->easyCell('Hubungan antara standar kompetensi dan:', 'align:L; font-size:10; border:LTR; colspan:2; rowspan:3');
	if ($smapa1['konteks_c1']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Bukti untuk mendukung asesmen', 'align:L; valign:M; font-size:10; border:T; colspan:2');
	switch ($smapa1['konteks_c1-1']){
		default:
			$write->easyCell('', 'img:../images/faceicon.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "1":
			$write->easyCell('', 'img:../images/faceicon1.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "2":
			$write->easyCell('', 'img:../images/faceicon2.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "3":
			$write->easyCell('', 'img:../images/faceicon3.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
	}
	$write->printRow();
	if ($smapa1['konteks_c2']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Aktivitas kerja di tempat kerja Asesi:', 'align:L; valign:M; font-size:10; border:T; colspan:2');
	switch ($smapa1['konteks_c2-1']){
		default:
			$write->easyCell('', 'img:../images/faceicon.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "1":
			$write->easyCell('', 'img:../images/faceicon1.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "2":
			$write->easyCell('', 'img:../images/faceicon2.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "3":
			$write->easyCell('', 'img:../images/faceicon3.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
	}
	$write->printRow();
	if ($smapa1['konteks_c3']=="3"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Kegiatan Pembelajaran:', 'align:L; valign:M; font-size:10; border:T; colspan:2');
	switch ($smapa1['konteks_c3-1']){
		default:
			$write->easyCell('', 'img:../images/faceicon.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "1":
			$write->easyCell('', 'img:../images/faceicon1.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "2":
			$write->easyCell('', 'img:../images/faceicon2.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
		case "3":
			$write->easyCell('', 'img:../images/faceicon3.jpg, w20, h4;align:L; valign:M; font-size:10; border:TR;');
		break;
	}
	$write->printRow();
	$write->easyCell('Siapa yang melakukan asesmen', 'align:L; font-size:10; border:LTR; colspan:2; rowspan:3');
	if ($smapa1['konteks_d']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Lembaga Sertifikasi', 'align:L; valign:M; font-size:10; border:TR; colspan:3');
	$write->printRow();
	if ($smapa1['konteks_d']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Organisasi Pelatihan', 'align:L; valign:M; font-size:10; border:TR; colspan:3');
	$write->printRow();
	if ($smapa1['konteks_d']=="3"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Asesor Perusahaan', 'align:L; valign:M; font-size:10; border:TR; colspan:3');
	$write->printRow();

	$write->easyCell('', 'align:L; font-size:10; border:LR; rowspan:4;');
	$write->easyCell('Konfirmasi dengan orang yang relevan', 'align:L; font-size:10; border:LTR; rowspan:4;');
	if ($smapa1['konfirmasi1']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Manajer sertifikasi LSP', 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['konfirmasi2']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Master Asesor / Master Trainer / Lead Asesor Kompetensi', 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['konfirmasi3']=="3"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Manajer Pelatihan Lembaga Training terakreditasi / Lembaga Training terdaftar', 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['konfirmasi4']=="4"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Manajer atau supervisor ditempat kerja '.$smapa1['konfirmasi4_ket'], 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();

	$write->easyCell('1.2.', 'align:L; valign:T; font-size:10; border:LTRB; rowspan:5;');
	$write->easyCell('Standar industri atau tempat kerja', 'align:L; valign:T; font-size:10; border:LTRB; rowspan:5;');
	if ($smapa1['toluk1']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Standar Kompetensi: '.$smapa1['toluk1_ket'], 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['toluk2']=="2"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Kriteria asesmen dari kurikulum pelatihan '.$smapa1['toluk2_ket'], 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['toluk3']=="3"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Spesifikasi kinerja suatu perusahaan atau industri: '.$smapa1['toluk3_ket'], 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['toluk4']=="4"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
	}
	$write->easyCell('Spesifikasi Produk: '.$smapa1['toluk4_ket'], 'align:L; valign:M; font-size:10; border:TR; colspan:5');
	$write->printRow();
	if ($smapa1['toluk5']=="5"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TB;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TB;');
	}
	$write->easyCell('Pedoman khusus: '.$smapa1['toluk5_ket'], 'align:L; valign:M; font-size:10; border:TRB; colspan:5');
	$write->printRow();

	$write->endTable(5);
	$pdf->AddPage();
	$write=new easyTable($pdf, '{10,30,10,20,10,55,10,45}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('2.', 'align:L; border:LTB; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('Mempersiapkan Rencana Asesmen', 'align:L; font-size:10; font-style:B; border:TBR; colspan:7; bgcolor:#C6C6C6;');
	$write->printRow();
	$write->endTable(5);

	$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$id_skema' ORDER BY `id` ASC";
	$getunit=$conn->query($sqlgetunit);
	$nokk=1;
	while ($gtu=$getunit->fetch_assoc()){
		$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
		$unitkelker=$conn->query($sqlunitkelker);
		$jumkelker=$unitkelker->num_rows;
		$jumkolomkelker=$jumkelker+1;
		$noel=1;
		$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
		$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
		$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
		$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
		$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
		$write->printRow();
		$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
		$getkelkerja=$conn->query($sqlgetkelkerja);
		while ($gelx=$getkelkerja->fetch_assoc()){
			$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
			$getunitnya=$conn->query($sqlgetunitnya);
			$gunt=$getunitnya->fetch_assoc();
			$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
			$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
			$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
			$write->printRow();
			$noel++;
		}
		$write->endTable(5);
		$sqlgetkelkerja2="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
		$getkelkerja2=$conn->query($sqlgetkelkerja2);
		$write=new easyTable($pdf, '{10, 30, 36, 8, 8, 8, 15, 15, 15, 15, 15, 15}', 'width:190; align:L; font-family:arial; font-size:10');
		$write->easyCell('Unit Kompetensi', 'align:C; valign:M; border:LTBR; font-style:B; rowspan:2; colspan:2');
		$write->easyCell('Bukti-Bukti
		(Kinerja, Produk, Portofolio, dan / atau Hafalan) diidentifikasi berdasarkan Kriteria Unjuk Kerja dan Pendekatan Asesmen', 'align:C; rowspan:2; border:LTBR; font-style:B');
		$write->easyCell('Jenis Bukti', 'align:C; valign:M; colspan:3; border:LTBR; font-style:B');
		$write->easyCell('Metode dan Perangkat Asesmen
		CL (Ceklis Observasi), DIT (Daftar Instruksi Terstruktur), DPL (Daftar Pertanyaan Lisan), DPT (Daftar Pertanyaan Tertulis), VPK (Verifikasi Pihak Ketiga), CVP (Ceklis Verifikasi Portofolio), CRP (Ceklis Reviu Produk), PW (Pertanyaan Wawancara)', 'align:C; valign:M; colspan:6; border:LTBR; font-style:B');
		$write->printRow();
		$write->easyCell('L', 'align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('TL', 'align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('T', 'align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-1b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-2b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-3b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-4b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-5b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->easyCell('', 'img:../images/mapa01-6b.jpg, w10, h35; align:C; valign:M; border:LTBR; font-style:B');
		$write->printRow();

		$noku=1;
		while ($gelx2=$getkelkerja2->fetch_assoc()){
			$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id`='$gelx2[id_unitkompetensi]' ORDER BY `id` ASC";
			$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
			$unk=$getunitkompetensi->fetch_assoc();
			$sqlgetskemamapa1b="SELECT * FROM `skema_mapa1b23` WHERE `id_skemakkni`='$id_skema' AND `profil_kandidat`='$kand' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_unitkompetensi`='$gelx2[id_unitkompetensi]' ORDER BY `id` ASC";
			$getskemamapa1b=$conn->query($sqlgetskemamapa1b);
			$smapa1b=$getskemamapa1b->fetch_assoc();
			$write->easyCell($noku.'.', 'align:C; border:LTBR; font-size:10');
			if (empty($unk['judul'])){
				$write->easyCell($unk['judul'], 'align:L; border:LTBR; font-size:10');
			}else{
				$write->easyCell($unk['judul'], 'align:L; border:LTBR; font-size:10');
			}
			$write->easyCell($smapa1b['ket_bukti'], 'align:L; border:LTBR; font-size:10');
			//
			$write->easyCell($smapa1b['bukti_L'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['bukti_TL'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['bukti_T'], 'align:C; border:LTBR; font-style:B; font-size:10');
			//
			$write->easyCell($smapa1b['metode1'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['metode2'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['metode3'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['metode4'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['metode5'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->easyCell($smapa1b['metode6'], 'align:C; border:LTBR; font-style:B; font-size:10');
			$write->printRow();
			$noku++;
		}
		$write->endTable(5);
	}
	//end bagian 2 =============================================
	$write=new easyTable($pdf, '{10,7,73,100}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('3.', 'align:L; border:LTB; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('Mengidentifikasi Persyaratan Modifikasi dan Kontekstualisasi:', 'align:L; font-size:10; font-style:B; border:TBR; colspan:3; bgcolor:#C6C6C6;');
	$write->printRow();
	$write->easyCell('3.1.', 'align:L; border:LTB; font-size:12;');
	$write->easyCell('a.', 'align:L; border:TB; font-size:12;');
	$write->easyCell('Karakteristik Kandidat:', 'align:L; font-size:12; border:TBR;');
	switch ($smapa1['modkon1a']){
		case "1":
		$write->easyCell('Ada karakteristik khusus Kandidat
	'.$smapa1['modkon1a_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		case "0":
		$write->easyCell('Tidak ada karakteristik khusus Kandidat
	'.$smapa1['modkon1a_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		default:
		$write->easyCell('Ada / tidak ada* karakteristik khusus Kandidat
	Jika Ada, tuliskan', 'align:L; font-size:12; border:TBR;');
		break;
	}
	$write->printRow();
	$write->easyCell('', 'align:L; border:LTB; font-size:12;');
	$write->easyCell('b.', 'align:L; border:TB; font-size:12;');
	$write->easyCell('Kebutuhan kontekstualisasi terkait tempat kerja:', 'align:L; font-size:12; border:TBR;');
	switch ($smapa1['modkon1b']){
		case "1":
		$write->easyCell('Ada kebutuhan kontekstualisasi
	'.$smapa1['modkon1b_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		case "0":
		$write->easyCell('Tidak ada kebutuhan kontekstualisasi
	'.$smapa1['modkon1b_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		default:
		$write->easyCell('Ada / tidak ada* kebutuhan kontekstualisasi
	Jika Ada, tuliskan', 'align:L; font-size:12; border:TBR;');
		break;
	}
	$write->printRow();
	$write->easyCell('3.2.', 'align:L; border:LTB; font-size:12;');
	$write->easyCell('Saran yang diberikan oleh paket pelatihan atau pengembang pelatihan', 'align:L; font-size:12; border:TBR; colspan:2');
	switch ($smapa1['modkon2']){
		case "1":
		$write->easyCell('Ada saran
	'.$smapa1['modkon2_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		case "0":
		$write->easyCell('Tidak ada saran
	'.$smapa1['modkon2_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		default:
		$write->easyCell('Ada / tidak ada* saran
	Jika Ada, tuliskan', 'align:L; font-size:12; border:TBR;');
		break;
	}
	$write->printRow();
	$write->easyCell('3.3.', 'align:L; border:LTB; font-size:12;');
	$write->easyCell('Penyesuaian perangkat asesmen terkait kebutuhan kontekstualisasi', 'align:L; font-size:12; border:TBR; colspan:2');
	switch ($smapa1['modkon3']){
		case "1":
		$write->easyCell('Ada penyesuaian perangkat
	'.$smapa1['modkon3_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		case "0":
		$write->easyCell('Tidak ada penyesuaian perangkat
	'.$smapa1['modkon3_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		default:
		$write->easyCell('Ada / tidak ada* penyesuaian perangkat
	Jika Ada, tuliskan', 'align:L; font-size:12; border:TBR;');
		break;
	}
	$write->printRow();
	$write->easyCell('3.4.', 'align:L; border:LTB; font-size:12;');
	$write->easyCell('Peluang untuk kegiatan asesmen terintegrasi dan mencatat setiap perubahan yang diperlukan untuk alat asesmen', 'align:L; font-size:12; border:TBR; colspan:2');
	switch ($smapa1['modkon4']){
		case "1":
		$write->easyCell('Ada peluang
	'.$smapa1['modkon4_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		case "0":
		$write->easyCell('Tidak ada peluang
	'.$smapa1['modkon4_ket'], 'align:L; font-size:12; border:TBR; font-style:B;');
		break;
		default:
		$write->easyCell('Ada / tidak ada* peluang
	Jika Ada, tuliskan', 'align:L; font-size:12; border:TBR;');
		break;
	}
	$write->printRow();
	$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:8; colspan:4');
	$write->printRow();

	$write->endTable(5);


	$write=new easyTable($pdf, '{10,90,50,50}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Konfirmasi dengan orang yang relevan', 'align:L; font-style:B; colspan:3');
	$write->printRow();
	$write->easyCell('Orang yang Relevan', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6; colspan:2');
	$write->easyCell('Nama', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
	$write->easyCell('Tandatangan dan Tanggal', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	if ($smapa1['konfirm1']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}
	if(isset($smapa1['konfirm1_ket'])){
		$write->easyCell('Manajer sertifikasi LSP', 'align:L; valign:M; font-size:12; border:TBR;');
		$write->easyCell($smapa1['konfirm1_ket'], 'align:L; valign:M; font-size:12; border:TBR;');
	}else{
		$write->easyCell('Manajer sertifikasi LSP', 'align:L; valign:M; font-size:12; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; border:TBR;');
	}
	// tandatangan manajer sertifikasi
	//cek persetujuan dokumen
	$urldokumennyaMSR="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$_GET['kand']."&idsk=".$kand;
	$sqlgetperstjMSR="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Konfirmasi Manajer Sertifikasi MAPA 01' AND `url_dokumen`='$urldokumennyaMSR' ORDER BY `id` DESC LIMIT 1";
	$getperstjMSR=$conn->query($sqlgetperstjMSR);
	$prstjMSR=$getperstjMSR->fetch_assoc();
	//cek tandatangan digital
	$urltandatanganMSR=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjMSR['id_persetujuan'];
	$namadokumenMSR="Surat Konfirmasi MAPA 01 kepada ".$smapa1['konfirm1_ket'];
	$sqlcekttdasesiapl01MSR="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenMSR' AND `penandatangan`='$smapa1[konfirm1_ket]' AND `url_ditandatangani`='$urltandatanganMSR' OR `nama_dokumen`='$namadokumenMSR' AND `penandatangan`='$smapa1[konfirm1_ket]' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01MSR=$conn->query($sqlcekttdasesiapl01MSR);
	$jumttdasesiMSR=$cekttdasesiapl01MSR->num_rows;
	$ttdasMSR=$cekttdasesiapl01MSR->fetch_assoc();
	$tglttdnyaMSR=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesiMSR>0){
		$write->easyCell($tglttdnyaMSR, 'img:../'.$ttdasMSR['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	}
	//$write->easyCell($smapa1['konfirm1_ket'], 'align:C; valign:B; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	if ($smapa1['konfirm2']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}
	$write->easyCell('Master Asesor / Master Trainer / Lead Asesor Kompetensi', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell($smapa1['konfirm2_ket'], 'align:C; valign:B; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	if ($smapa1['konfirm3']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LT;');
	}
	$write->easyCell('Manajer pelatihan Lembaga Training terakreditasi / Lembaga Training terdaftar', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell($smapa1['konfirm3_ket'], 'align:C; valign:B; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	if ($smapa1['konfirm4']=="1"){
		$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:LTB;');
	}else{
		$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:LTB;');
	}
	$write->easyCell('Manajer atau supervisor ditempat kerja'.$smapa1['konfirmasi4_ket'], 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell($smapa1['konfirm4_ket'], 'align:C; valign:B; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->printRow();

	$write->endTable(5);
	// Penyusun dan Validator
	$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
	$write->printRow();
	$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
	$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
	$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$sqlgetpenyusunb="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skema' AND `sebagai`='Penyusun-1'";
	$getpenyusunb=$conn->query($sqlgetpenyusunb);
	$jumpenyusun=$getpenyusunb->num_rows;
	if($jumpenyusun>0){
		$penyb=$getpenyusunb->fetch_assoc();
		$sqlgetasesor="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb[id_asesor]'";
		$getasesor=$conn->query($sqlgetasesor);
		$gas=$getasesor->fetch_assoc();
		$write->easyCell($gas['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell($gas['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		//cek persetujuan dokumen
		$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$kand."&idsk=".$id_skema;
		$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a' ORDER BY `id` DESC LIMIT 1";
		$getperstja=$conn->query($sqlgetperstja);
		$prstja=$getperstja->fetch_assoc();
		//cek tandatangan digital
		$urltandatangana=$iden['url_domain']."/persetujuandokumen.php?id=".$prstja['id_persetujuan'];
		$namadokumena="Surat Tugas Penyusun MAPA 01 kepada ".$gas['nama'];
		$sqlcekttdasesiapl01a="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumena' AND `penandatangan`='$gas[nama]' AND `url_ditandatangani`='$urltandatangana' ORDER BY `id` DESC LIMIT 1";
		$cekttdasesiapl01a=$conn->query($sqlcekttdasesiapl01a);
		$jumttdasesia=$cekttdasesiapl01a->num_rows;
		$ttdasa=$cekttdasesiapl01a->fetch_assoc();
		$tglttdnyaa=tgl_indo($jdq['tgl_pra_asesmen']);
		if($jumttdasesia>0){
			$write->easyCell($tglttdnyaa, 'img:../'.$ttdasa['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas[nama]' ORDER BY `id` DESC LIMIT 1";
			$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
			$jumttdspcp1=$cekttdspesimenp1->num_rows;
			$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
			if($jumttdspcp1>0){
				$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
			}else{
				$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
			}
		}
		$write->printRow();
	}else{
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->printRow();
	}
	$write->rowStyle('min-height:20');
	$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$sqlgetpenyusunb2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skema' AND `sebagai`='Penyusun-2'";
	$getpenyusunb2=$conn->query($sqlgetpenyusunb2);
	$jumpenyusun2=$getpenyusunb2->num_rows;
	if($jumpenyusun2>0){
		$penyb2=$getpenyusunb2->fetch_assoc();
		$sqlgetasesor2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb2[id_asesor]'";
		$getasesor2=$conn->query($sqlgetasesor2);
		$gas2=$getasesor2->fetch_assoc();
		$write->easyCell($gas2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell($gas2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		//cek persetujuan dokumen
		$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$kand."&idsk=".$id_skema;
		$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b' ORDER BY `id` DESC LIMIT 1";
		$getperstjb=$conn->query($sqlgetperstjb);
		$prstjb=$getperstjb->fetch_assoc();
		//cek tandatangan digital
		$urltandatanganb=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjb['id_persetujuan'];
		$namadokumenb="Surat Tugas Penyusun MAPA 01 kepada ".$gas2['nama'];
		$sqlcekttdasesiapl01b="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenb' AND `penandatangan`='$gas2[nama]' AND `url_ditandatangani`='$urltandatanganb' ORDER BY `id` DESC LIMIT 1";
		$cekttdasesiapl01b=$conn->query($sqlcekttdasesiapl01b);
		$jumttdasesib=$cekttdasesiapl01b->num_rows;
		$ttdasb=$cekttdasesiapl01b->fetch_assoc();
		$tglttdnyab=tgl_indo($jdq['tgl_pra_asesmen']);
		if($jumttdasesib>0){
			$write->easyCell($tglttdnyab, 'img:../'.$ttdasb['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$sqlcekttdspesimenp2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas2[nama]' ORDER BY `id` DESC LIMIT 1";
			$cekttdspesimenp2=$conn->query($sqlcekttdspesimenp2);
			$jumttdspcp2=$cekttdspesimenp2->num_rows;
			$ttdspcp2=$cekttdspesimenp2->fetch_assoc();
			if($jumttdspcp2>0){
				$write->easyCell($tglttdnyab, 'img:'.$ttdspcp2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
			}else{
				$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
			}
		}
		$write->printRow();
	}else{
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->printRow();
	}
	$write->rowStyle('min-height:20');
	$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
	$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$sqlgetpenyusunbval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skema' AND `sebagai`='Validator-1'";
	$getpenyusunbval=$conn->query($sqlgetpenyusunbval);
	$jumpenyusunval=$getpenyusunbval->num_rows;
	if($jumpenyusunval>0){
		$penybval=$getpenyusunbval->fetch_assoc();
		$sqlgetasesorval="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval[id_asesor]'";
		$getasesorval=$conn->query($sqlgetasesorval);
		$gasval=$getasesorval->fetch_assoc();
		$write->easyCell($gasval['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell($gasval['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		//cek persetujuan dokumen
		$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$kand."&idsk=".$id_skema;
		$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1' ORDER BY `id` DESC LIMIT 1";
		$getperstj=$conn->query($sqlgetperstj);
		$prstj=$getperstj->fetch_assoc();
		//cek tandatangan digital
		$urltandatangan=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj['id_persetujuan'];
		$namadokumen="Surat Tugas Validator MAPA 01 kepada ".$gasval['nama'];
		$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen' AND `penandatangan`='$gasval[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC LIMIT 1";
		$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
		$jumttdasesi=$cekttdasesiapl01->num_rows;
		$ttdas=$cekttdasesiapl01->fetch_assoc();
		$tglttdnya=tgl_indo($jdq['tgl_pra_asesmen']);
		if($jumttdasesi>0){
			$write->easyCell($tglttdnya, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
			$cekttdspesimen=$conn->query($sqlcekttdspesimen);
			$jumttdspc=$cekttdspesimen->num_rows;
			$ttdspc=$cekttdspesimen->fetch_assoc();
			if($jumttdspc>0){
				$write->easyCell($tglttdnya, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
			}else{
				$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
			}
		}
		$write->printRow();
	}else{
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->printRow();
	}
	$write->rowStyle('min-height:20');
	$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$sqlgetpenyusunbval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$id_skema' AND `sebagai`='Validator-2'";
	$getpenyusunbval2=$conn->query($sqlgetpenyusunbval2);
	$jumpenyusunval2=$getpenyusunbval2->num_rows;
	if($jumpenyusunval2>0){
		$penybval2=$getpenyusunbval2->fetch_assoc();
		$sqlgetasesorval2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval2[id_asesor]'";
		$getasesorval2=$conn->query($sqlgetasesorval2);
		$gasval2=$getasesorval2->fetch_assoc();
		$write->easyCell($gasval2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell($gasval2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		//cek persetujuan dokumen
		$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$kand."&idsk=".$id_skema;
		$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya2' ORDER BY `id` DESC LIMIT 1";
		$getperstj2=$conn->query($sqlgetperstj2);
		$prstj2=$getperstj2->fetch_assoc();
		//cek tandatangan digital
		$urltandatangan2=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj2['id_persetujuan'];
		$namadokumen2="Surat Tugas Validator MAPA 01 kepada ".$gasval2['nama'];
		$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen2' AND `penandatangan`='$gasval2[nama]' AND `url_ditandatangani`='$urltandatangan2' ORDER BY `id` DESC LIMIT 1";
		$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
		$jumttdasesi2=$cekttdasesiapl012->num_rows;
		$ttdas2=$cekttdasesiapl012->fetch_assoc();
		$tglttdnya2=tgl_indo($jdq['tgl_pra_asesmen']);
		if($jumttdasesi2>0){
			$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
			$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
			$jumttdspc2=$cekttdspesimen2->num_rows;
			$ttdspc2=$cekttdspesimen2->fetch_assoc();
			if($jumttdspc2>0){
				$write->easyCell($tglttdnya, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
			}else{
				$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
			}
		}
		$write->printRow();
	}else{
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		$write->printRow();
	}
	$write->endTable(5);

	$pdf->AliasNbPages();
	$kand++;
}
// MAPA 02

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, '{30, 160}', 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.MAPA.02', 'align:L;');
$write->easyCell('PETA INSTRUMEN ASESSMEN HASIL PENDEKATAN ASESMEN DAN PERENCANAAN ASESMEN*', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$id_skema' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);

	$write=new easyTable($pdf, '{10, 130, 10, 10, 10, 10, 10}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('No.', 'align:C; rowspan:2; border:LTBR; font-style:B');
	$write->easyCell('INSTRUMEN ASESMEN', 'align:C; rowspan:2; border:LTBR; font-style:B');
	$write->easyCell('Potensi Asesi**', 'align:C; colspan:5; border:LTBR; font-style:B');
	$write->printRow();
	$write->easyCell('1', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('2', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('3', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('4', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('5', 'align:C; border:LTBR; font-style:B');
	$write->printRow();
	$sqlgetmuk="SELECT * FROM `muk2023` WHERE `aktif`='Y' ORDER BY `id` ASC";
	$getmuk=$conn->query($sqlgetmuk);
	$nomuk=1;
	while ($gmuk=$getmuk->fetch_assoc()){
		//$sqlgetmukx="SELECT * FROM `skema_mapa2` WHERE `id_skema`='$id_skema' AND `id_unitkompetensi`='$unk[id]' AND `id_muk`='$gmuk[id]'";
		$sqlgetmukx="SELECT * FROM `skema_mapa2_23` WHERE `id_skema`='$id_skema' AND `id_muk`='$gmuk[id]' LIMIT 1";
		$getmukx=$conn->query($sqlgetmukx);
		$gtmukx=$getmukx->fetch_assoc();
		if($nomuk<4){
			$write->easyCell($nomuk, 'align:C; border:LTBR; font-size:11;');
			$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
			if ($gtmukx['kandidat1']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat2']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat3']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat4']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat5']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			$write->printRow();
		}elseif($nomuk==4){
			$write->easyCell($nomuk, 'align:C; border:LTBR; font-size:11; rowspan:2;');
			$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
			if ($gtmukx['kandidat1']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat2']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat3']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat4']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat5']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			$write->printRow();	
		}else{
			if($nomuk==5){
				$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
				if ($gtmukx['kandidat1']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat2']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat3']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat4']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat5']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				$write->printRow();	
			}elseif($nomuk>5){
				$write->easyCell($nomuk-1, 'align:C; border:LTBR; font-size:11');
				$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
				if ($gtmukx['kandidat1']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat2']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat3']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat4']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat5']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				$write->printRow();	
			}
		}
		$nomuk++;

	}
	$write->endTable(0);

	$write=new easyTable($pdf, '{5,185}', 'width:190; align:L; font-family:arial; font-size:10');
	$write->easyCell('*) diisi berdasarkan hasil penentuan pendekatan asesmen dan perencanaan asesmen', 'align:L; colspan:2;');
	$write->printRow();
	$write->endTable(5);
}
$write=new easyTable($pdf, '{85, 5,100}', 'width:190; align:L; font-family:arial; font-size:10');
$write->easyCell('Penyusun dan Validator', 'align:L; colspan:3;');
$write->printRow();
$write->easyCell('Nama Penyusun', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg.', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tandatangan dan Tanggal', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();

$write->easyCell('Nama Validator', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg.', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tandatangan dan Tanggal', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; colspan:3; border:LTBR;');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{5,185}', 'width:190; align:L; font-family:arial; font-size:10');
$write->easyCell('**) Keterangan:', 'align:L; colspan:2;');
$write->printRow();
$sqlgetkatkandidat="SELECT * FROM `kategori_kandidat` ORDER BY `kode` ASC";
$getkatkandidat=$conn->query($sqlgetkatkandidat);
$nogkkan=1;
while ($gkkan=$getkatkandidat->fetch_assoc()){
	$write->easyCell($nogkkan.'.', 'align:L;');
	$write->easyCell($gkkan['deskripsi'], 'align:L;');
	$write->printRow();
	$nogkkan++;
}

$write->endTable(0);

$pdf->AliasNbPages();

// FORM IA 01

$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

$sqllsp="SELECT * FROM `lsp` ORDER BY `id` ASC LIMIT 1";
$lsp=$conn->query($sqllsp);
$lq=$lsp->fetch_assoc();
$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skema'";
$skema=$conn->query($sqlskema);
$sq=$skema->fetch_assoc();
$skemakkni=$sq['judul'];

$sqlwil1="SELECT * FROM `data_wilayah` WHERE `id_wil`='$lq[id_wilayah]'";
$wilayah1=$conn->query($sqlwil1);
$wil1=$wilayah1->fetch_assoc();
$sqlwil2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1[id_induk_wilayah]'";
$wilayah2=$conn->query($sqlwil2);
$wil2=$wilayah2->fetch_assoc();
$sqlwil3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2[id_induk_wilayah]'";
$wilayah3=$conn->query($sqlwil3);
$wil3=$wilayah3->fetch_assoc();

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/ Sewaktu/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

// panduan asesor
$write=new easyTable($pdf, '{10, 180}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; colspan:2; border:LTBR');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LT');
$write->easyCell('Lengkapi nama unit kompetensi, elemen, dan kriteria unjuk kerja sesuai kolom dalam tabel.', 'align:L; font-size:10; border:TR');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Isilah standar industri atau tempat kerja', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Beri tanda centang (V) pada kolom YA jika Anda yakin asesi dapat melakukan/ mendemonstrasikan tugas sesuai KUK, atau centang (V) pada kolom Tidak bila sebaliknya.', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Penilaian Lanjut diisi bila hasil belum dapat disimpulkan, untuk itu gunakan metode lain sehingga keputusan dapat dibuat.', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LB');
$write->easyCell('Isilah kolom KUK sesuai dengan Unit Kompetensi/ SKKNI', 'align:L; font-size:10; border:BR');
$write->printRow();

$write->endTable(5);

// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$unkxx=$unitkelker->fetch_assoc();
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	// unit dalam kelompok pekerjaan
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);
	// ceklist
	$sqlgetkelkerja2="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja2=$conn->query($sqlgetkelkerja2);
	while ($gelx2=$getkelkerja2->fetch_assoc()){
		$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id`='$gelx2[id_unitkompetensi]'";
		$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
		$no=1;
		while ($unk=$getunitkompetensi->fetch_assoc()){
			// unit kompetensi
			$write=new easyTable($pdf, '{50,35,5,100}', 'width:190; align:L font-family:arial; font-size:10');
			$sqlgetunitkomp="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$unk[id]'";
			$getunitkomp=$conn->query($sqlgetunitkomp);
			$guni=$getunitkomp->fetch_assoc();
			$write->easyCell('Unit Kompetensi '.$guni['judul'], 'align:L; border:LTBR; rowspan:2;');
			$write->easyCell('Kode Unit', 'align:L; border:TBR;');
			$write->easyCell(':', 'align:L; border:TBR;');
			$write->easyCell($guni['kode_unit'], 'align:L; border:TBR;');
			$write->printRow();
			$write->easyCell('Judul Unit', 'align:L; border:BR;');
			$write->easyCell(':', 'align:L; border:BR;');
			$write->easyCell($guni['judul'], 'align:L; border:BR;');
			$write->printRow();
			$write->endTable(5);

			$write=new easyTable($pdf, '{10, 40, 60, 35, 10, 15, 20}', 'width:190; align:L; font-family:arial; font-size:10');
			$write->easyCell('No.', 'align:C; valign:M; border:LTBR; font-style:B; rowspan:2;');
			$write->easyCell('Elemen', 'align:C; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Kriteria Unjuk Kerja', 'align:C; valign:M; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Standar Industri atau Tempat Kerja', 'align:C; valign:M; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Pencapaian', 'align:C; colspan:2; border:TBR; font-style:B');
			$write->easyCell('Penilaian Lanjut', 'align:C; rowspan:2; border:TBR; font-style:B');
			$write->printRow();
			$write->easyCell('Ya', 'align:C; valign:M; border:TBR; font-style:B');
			$write->easyCell('Tidak', 'align:C; valign:M; border:TBR; font-style:B');
			$write->printRow();
			// elemen ceklis
			$no2=1;
			$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$guni[id]' ORDER BY `id` ASC";
			$getelemen=$conn->query($sqlgetelemen);
			while ($el=$getelemen->fetch_assoc()){
				$no3=1;
				// kuk
				$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
				$getkriteria=$conn->query($sqlgetkriteria);
				$jumkriteria=$getkriteria->num_rows;
				while($kr=$getkriteria->fetch_assoc()){
					/* $sqlcekjawaban0="SELECT * FROM `asesmen_ia01asesi` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$sq[id]' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_elemen`='$el[id]' AND `id_kriteria`='$kr[id]' AND `id_jadwal`='$jdq[id]'";
					$cekjawaban0=$conn->query($sqlcekjawaban0);
					$jjw0=$cekjawaban0->fetch_assoc(); */
					if ($no3===1){
						$write->easyCell($no2, 'align:C; valign:M; border:LTBR; font-style:B; rowspan:'.$jumkriteria.';');
						$write->easyCell($el['elemen_kompetensi'], 'align:L; rowspan:'.$jumkriteria.'; border:TBR; font-style:B');
						$write->easyCell($no2.'.'.$no3.'. '.$kr['kriteria'], 'align:L; valign:M; border:TBR; font-style:B');
						$sqlgettemplateia01="SELECT * FROM `asesmen_ia01template` WHERE `id_skemakkni`='$sq[id]' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_elemen`='$el[id]' AND `id_kriteria`='$kr[id]'";
						$gettemplateia01=$conn->query($sqlgettemplateia01);
						$jumstd=$gettemplateia01->num_rows;
						if($jumstd>0){
							$stdr=$gettemplateia01->fetch_assoc();
							$write->easyCell($stdr['standar'], 'align:L; valign:M; rowspan:'.$jumkriteria.'; border:TBR; font-style:B');
						}else{
							$stdr=$gettemplateia01->fetch_assoc();
							$write->easyCell('', 'align:L; valign:M; rowspan:'.$jumkriteria.'; border:TBR; font-style:B');
						}
						$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
						$write->easyCell('', 'align:L; border:TBR; font-style:B');
						$write->printRow();
					}else{
						$write->easyCell($no2.'.'.$no3.'. '.$kr['kriteria'], 'align:L; valign:M; border:TBR; font-style:B');
						$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
						$write->easyCell('', 'align:L; border:TBR; font-style:B');
						$write->printRow();
					}
					$no3++;
				}	
				$no2++;
			}
			$write->endTable(5);
		}
	}
	// umpan balik tiap kelompok pekerjaan
	/* $sqlgetkeputusan="SELECT * FROM `asesmen_ia01` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_kelompokpekerjaan`='$gtu[id]'";
	$getkeputusan=$conn->query($sqlgetkeputusan);
	$getk=$getkeputusan->fetch_assoc(); */
	$write=new easyTable($pdf, '{190}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Umpan Balik untuk asesi:', 'align:L; font-style:B; border:LTR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('', 'align:L; border:LBR;');
	$write->printRow();
	$write->endTable(5);
}
// rekomendasi asesor
/* $sqlgetkeputusanasr="SELECT * FROM `asesmen_ia01asesor` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusanasr=$conn->query($sqlgetkeputusanasr);
$jjwr=$getkeputusanasr->fetch_assoc(); */
// jumlah asesor
//$jumlahasesor=$getasesor->num_rows;
$write=new easyTable($pdf, '{10,85,40,5,50}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Rekomendasi:', 'align:L; font-style:B; colspan:2; border:LTR;');
$write->easyCell('Asesi', 'align:L; font-style:B; border:LTBR; colspan:3');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:L; rowspan:2;');
$write->easyCell('Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan KOMPETEN', 'align:L; valign:T; border:R; font-size:12; font-style:B; rowspan:2;');
$write->easyCell('Nama', 'align:L; border:LTB; font-size:12; font-style:B; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
//$write->rowStyle('min-height:20');
// tandatangan Asesi LSP
	$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();

// rowspan asesor

	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:LB; rowspan:4;');
$write->easyCell('Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan BELUM KOMPETEN pada:
Kelompok Pekerjaan : 
Unit : 
Elemen : 
KUK : ', 'align:L; valign:T; border:BR; font-size:12; font-style:B; rowspan:4;');
$write->easyCell('Asesor', 'align:L; font-style:B; colspan:3; border:LTBR;');
$write->printRow();

	$write->easyCell('Nama', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	// tandatangan Asesor LSP

	//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
	
		$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();


// FORM IA 02

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.02. TPD - TUGAS PRAKTIK DEMONSTRASI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
if(isset($id_jadwal)){
	$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$sqlgetjenistuk="SELECT * FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$getjenistuk=$conn->query($sqlgetjenistuk);
	$jnstuk=$getjenistuk->fetch_assoc();
	$write->easyCell($jnstuk['jenis_tuk'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$noasr=1;
	$asesortampil='';
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
	while ($gas=$getasesor->fetch_assoc()){
		$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
		$asesor=$conn->query($sqlasesor);
		$asr=$asesor->fetch_assoc();
		if (!empty($asr['gelar_depan'])){
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
			}
		}else{
			if (!empty($asr['gelar_blk'])){
				$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
			}else{
				$namaasesor=$asr['nama'];
			}
		}
		$noregasesor=$asr['no_induk'];
		$namaasesor=$noasr.'. '.$namaasesor;
		$noregasesor=$noasr.'. '.$noregasesor;
		$asesortampil=$asesortampil."
		".$namaasesor;
		$noasr++;
	}
	$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($asesortampil, 'align:L; font-size:10; border:LTBR');
}else{
	$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
if(isset($id_asesi)){
	$write->easyCell($as['nama'], 'align:L; font-size:10; border:LTBR');
}else{
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
if(isset($id_jadwal)){
	$write->easyCell($tgl_cetak, 'align:L; font-size:10; border:LTBR');
}else{
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('* Coret yang tidak perlu', 'align:L; font-size:10; rowspan:3;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('A.', 'align:C; font-style:B;');
$write->easyCell('Petunjuk', 'align:L; colspan:2; font-style:B;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('1.', 'align:R; ');
$write->easyCell('Baca dan pelajari setiap instruksi kerja di bawah ini dengan cermat sebelum melaksanakan praktek', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('2.', 'align:R;');
$write->easyCell('Klarifikasi kepada asesor kompetensi apabila ada hal-hal yang belum jelas', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('3.', 'align:R;');
$write->easyCell('Laksanakan pekerjaan sesuai dengan urutan proses yang sudah ditetapkan', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('4.', 'align:R;');
$write->easyCell('Seluruh proses kerja mengacu kepada SOP/WI yang dipersyaratkan (Jika Ada)', 'align:L;');
$write->printRow();
$write->endTable(5);
//
$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('B.', 'align:C; font-style:B;');
$write->easyCell('Skenario Tugas Praktik Demonstrasi', 'align:L; colspan:2; font-style:B;');
$write->printRow();
$write->endTable(5);
//
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);
	// Get Datanya
	$sqlgetia02skema="SELECT * FROM `skema_ia02` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getia02skema=$conn->query($sqlgetia02skema);
	$jumia02=$getia02skema->num_rows;
	if($jumia02>0){
		$ia02=$getia02skema->fetch_assoc();
		$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Skenario Tugas Praktik Demonstrasi :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data skenarionya
		$write->easyCell('', 'align:C; font-style:B;');
		$skenariox=str_replace("</p><p>","\n",$ia02['skenario']);
        $skenariox2=str_replace("</p>","",$skenariox);
        $skenariox3=str_replace("&hellip;",";",$skenariox2);
        $skenariox4=str_replace("&lsquo;","'",$skenariox3);
        $skenariox5=str_replace("&rsquo;","'",$skenariox4);
        $skenariox6=str_replace("&ldquo;",'"',$skenariox5);
        $skenariox7=str_replace("</li><li>","\n",$skenariox6);
        $skenariox8=str_replace("</li>",'; ',$skenariox7);
        $skenariox9=str_replace("<ol>",'',$skenariox8);
        $skenariox10=str_replace("</ol>",'',$skenariox9);
        $skenariox11=str_replace("&nbsp;",' ',$skenariox10);
        $skenariox12=str_replace("<strong>",'',$skenariox11);
        $skenariox13=str_replace("</strong>",'',$skenariox12);
		$skenariox14=str_replace("<span>",'',$skenariox13);
		$skenariox15=str_replace("</span>",'',$skenariox14);
		$skenariox16=str_replace("<p>",'',$skenariox15);
		$skenariox17=str_replace("<li>",'',$skenariox16);
		$write->easyCell($skenariox17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['skenario']), 'align:L; colspan:2;');
		$write->printRow();
		// data langkah kerja
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Langkah Kerja :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$langkah_kerjax=str_replace("</p><p>","\n",$ia02['langkah_kerja']);
		$langkah_kerjax2=str_replace("</p>","",$langkah_kerjax);
		$langkah_kerjax3=str_replace("&hellip;",";",$langkah_kerjax2);
		$langkah_kerjax4=str_replace("&lsquo;","'",$langkah_kerjax3);
		$langkah_kerjax5=str_replace("&rsquo;","'",$langkah_kerjax4);
		$langkah_kerjax6=str_replace("&ldquo;",'"',$langkah_kerjax5);
		$langkah_kerjax7=str_replace("</li><li>","\n",$langkah_kerjax6);
		$langkah_kerjax8=str_replace("</li>",'; ',$langkah_kerjax7);
		$langkah_kerjax9=str_replace("<ol>",'',$langkah_kerjax8);
		$langkah_kerjax10=str_replace("</ol>",'',$langkah_kerjax9);
		$langkah_kerjax11=str_replace("&nbsp;",' ',$langkah_kerjax10);
		$langkah_kerjax12=str_replace("<strong>",'',$langkah_kerjax11);
		$langkah_kerjax13=str_replace("</strong>",'',$langkah_kerjax12);
		$langkah_kerjax14=str_replace("<span>",'',$langkah_kerjax13);
		$langkah_kerjax15=str_replace("</span>",'',$langkah_kerjax14);
		$langkah_kerjax16=str_replace("<p>",'',$langkah_kerjax15);
		$langkah_kerjax17=str_replace("<li>",'',$langkah_kerjax16);
		$write->easyCell($langkah_kerjax17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['langkah_kerja']), 'align:L; colspan:2;');

		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Perlengkapan dan Peralatan :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data perlengkapannya
		$write->easyCell('', 'align:C; font-style:B;');
		$peralatanx=str_replace("</p><p>","\n",$ia02['peralatan']);
        $peralatanx2=str_replace("</p>","",$peralatanx);
        $peralatanx3=str_replace("&hellip;",";",$peralatanx2);
        $peralatanx4=str_replace("&lsquo;","'",$peralatanx3);
        $peralatanx5=str_replace("&rsquo;","'",$peralatanx4);
        $peralatanx6=str_replace("&ldquo;",'"',$peralatanx5);
        $peralatanx7=str_replace("</li><li>","\n",$peralatanx6);
        $peralatanx8=str_replace("</li>",'; ',$peralatanx7);
        $peralatanx9=str_replace("<ol>",'',$peralatanx8);
        $peralatanx10=str_replace("</ol>",'',$peralatanx9);
        $peralatanx11=str_replace("&nbsp;",' ',$peralatanx10);
        $peralatanx12=str_replace("<strong>",'',$peralatanx11);
        $peralatanx13=str_replace("</strong>",'',$peralatanx12);
        $peralatanx14=str_replace("<span>",'',$peralatanx13);
        $peralatanx15=str_replace("</span>",'',$peralatanx14);
		$peralatanx16=str_replace("<p>",'',$peralatanx15);
		$peralatanx17=str_replace("<li>",'',$peralatanx16);
		$write->easyCell($peralatanx17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['peralatan']), 'align:L; colspan:2;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Waktu :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data waktunya
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell($ia02['waktu'].' menit', 'align:L; colspan:2;');
		$write->printRow();
		$write->endTable(5);
	}else{
		$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Skenario Tugas Praktik Demonstrasi :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data skenarionya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Perlengkapan dan Peralatan :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data perlengkapannya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Waktu :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data waktunya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->endTable(5);
	}
}
// Tandatangan Asesi dan Asesor
$write=new easyTable($pdf, '{60,10, 120}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('ASESI :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
//$write->rowStyle('min-height:20');
// tandatangan Asesi LSP
	$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();
$write->easyCell('ASESOR :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();

	$write->easyCell('Nama', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	// tandatangan Asesor LSP
		$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
$write->endTable(5);
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

// FORM IA 03

	$pdf->AddPage();
	$pdf->SetFont('Arial','',10);
	$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
	$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
	$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
	$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

	// kop LSP ======================================================

	//tampilan Form
	$id_wilayah=trim($wil1['nm_wil']);
	$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
	$namalsp=strtoupper($lq['nama']);
	$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
	$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
	$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
	$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

	$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
	//$pdf->Cell(0, 5, '', '0', 1, 'C');
	$pdf->Ln();
	$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
	$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
	$write->easyCell($namalsp, 'align:C; font-size:14;');
	$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
	$write->printRow();
	$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
	$write->printRow();
	$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
	$write->printRow();
	$write->endTable(5);


	//===============================================================

	$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
	$write->easyCell('FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI', 'align:L;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
	$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');

	$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
	$write->printRow();

	$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
	$write->printRow();
	$write->endTable(0);
	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Formulir ini di isi oleh asesor kompetensi dapat sebelum, pada saat atau setelah melakukan asesmen dengan metode observasi demonstrasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Pertanyaan dibuat dengan tujuan untuk menggali, dapat berisi pertanyaan yang berkaitan dengan dimensi kompetensi, batasan variabel dan aspek kritis yang relevan dengan skenario tugas dan praktik demonstrasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika pertanyaan disampaikan sebelum asesi melakukan praktik demonstrasi, maka pertanyaan dibuat berkaitan dengan aspek K3L, SOP, penggunaan peralatan dan perlengkapan.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika setelah asesi melakukan praktik demonstrasi terdapat item pertanyaan pendukung observasi telah terpenuhi, maka pertanyaan tersebut tidak perlu ditanyakan lagi dan cukup memberi catatan bahwa sudah terpenuhi pada saat tugas praktek demonstrasi pada kolom tanggapan', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika pada saat observasi ada hal yang perlu dikonfirmasi sedangkan di instrumen daftar pertanyaan pendukung observasi tidak ada, maka asesor dapat memberikan pertanyaan dengan syarat pertanyaan harus berkaitan dengan tugas praktek demonstrasi. Jika dilakukan, asesor harus mencatat dalam instrumen pertanyaan pendukung observasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:LB;');
	$write->easyCell('Tanggapan asesi ditulis pada kolom tanggapan.', 'align:L; border:RB;');
	$write->printRow();
	$write->endTable(5);
// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);
	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; rowspan:2; border:LTBR');
	$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; border:LTBR');
	$write->printRow();
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
	$write->easyCell('Tdk', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
	$write->printRow();

	$sqlgetunitkompetensib="SELECT * FROM `kelompok_pekerjaan` RIGHT JOIN `unit_kompetensi` ON `kelompok_pekerjaan`.`id_unitkompetensi`=`unit_kompetensi`.`id` WHERE `kelompok_pekerjaan`.`id_kelompokpekerjaan`='$gtu[id]' ORDER BY `kelompok_pekerjaan`.`id` ASC";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	$nopp=1;
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb[id_unitkompetensi]' ORDER BY `id` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				
				$write->easyCell($nopp.'.', 'align:C; valign:T; font-size:11; font-style:B; bgcolor:#C6C6C6; border:LTBR');
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; border:TBR');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRBR;');
						$write->printRow();
				$write->rowStyle('min-height:20');
				$write->easyCell('Tanggapan:
	', 'align:L; valign:T; font-size:11; font-style:B; colspan:2; border:LTBR');
				$write->easyCell('', 'align:C; valign:T; border:TRB;');
				$write->easyCell('', 'align:C; valign:T; border:TRBR;');
				$write->printRow();
				$nopp++;
			}
		}

	}
	$write->endTable(5);

	//end while unitkompetensi =============================================

}



	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	
	$write->easyCell('Umpan balik asesi:
', 'align:L; valign:T; font-size:11; font-style:B; colspan:4; border:LTBR');
	$write->printRow();
	$write->endTable(5);
// tandatangan
// Tandatangan Asesi dan Asesor
$write=new easyTable($pdf, '{60,10, 120}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('ASESI :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
// tandatangan Asesi LSP
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();
$write->easyCell('ASESOR :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();

	$write->easyCell('Nama', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	// tandatangan Asesor LSP
		$write->rowStyle('min-height:20');
		$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
$write->easyCell('Diadaptasi dari template yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang instrumen asesmen untuk hasil yang berkualitas di VET, 2008', 'align:L; font-style:I; valign:T; colspan:3');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();


// FORM IA 04A

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.04A. DIT - DAFTAR INSTRUKSI TERSTRUKTUR (PENJELASAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA*)', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{190}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:LT;');
$write->easyCell('Tentukan proyek singkat atau kegiatan terstruktur lainnya yang harus dipersiapkan dan dipresentasikan oleh asesi.', 'align:L; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Proyek singkat atau kegiatan terstruktur lainnya dibuat untuk keseluruhan unit kompetensi dalam Skema Sertifikasi atau untuk masing-masing kelompok pekerjaan.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Kumpulkan hasil proyek singkat atau kegiatan terstruktur lainnya sesuai dengan hasil keluaran yang telah ditetapkan.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);
		$write=new easyTable($pdf, '{60,130}', 'width:190; align:L font-family:arial; font-size:10');
		$write->rowStyle('min-height:20');
		$write->easyCell('Hal yang harus disiapkan atau dilakukan atau dihasilkan untuk suatu proyek singkat/ kegiatan terstruktur', 'align:L; valign:T; border:LTR; font-style:B;');
		$write->easyCell('SITUATION (S): ', 'align:L; font-size:10; border:TR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; font-size:10; border:LR;');
		$write->easyCell('TASK (T): ', 'align:L; font-size:10; border:TR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; font-size:10; border:LR;');
		$write->easyCell('ACTION (A): ', 'align:L; font-size:10; border:TR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; font-size:10; border:LR;');
		$write->easyCell('RESULT (R): ', 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('Hal yang perlu didemonstrasikan/ dipresentasikan', 'align:L; valign:T; border:LTBR; font-style:B;');
		$write->easyCell('', 'align:L; font-size:10; border:TBR;');
		$write->printRow();	
	$write->endTable(5);
}
// umpan balik asesi

$write=new easyTable($pdf, '{60,65,65}', 'width:190; align:L font-family:arial; font-size:10');
$write->rowStyle('min-height:20');
$write->easyCell('Umpan Balik Untuk Asesi:
', 'align:L; valign:T; border:LTBR; colspan:3');
$write->printRow();	
$noasr=1;
$asesortampil='';
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['nama'];
		}
	}
	$noregasesor=$asr['no_induk'];
	$namaasesor=$noasr.'. '.$namaasesor;
	$noregasesor=$noasr.'. '.$noregasesor;
	$asesortampil=$asesortampil."
	".$namaasesor;
	$write->rowStyle('min-height:20');
	// tandatangan Asesi
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$urltandatangan=$iden['url_domain']."/asesi/media.php?module=fr-ia-04a&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.04A. DIT - DAFTAR INSTRUKSI TERSTRUKTUR (PENJELASAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA*)' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	if($noasr<2){
		if($jumttdasesi>0){
			$write->easyCell('Tanda Tangan Asesi', 'img:'.$ttdas['file'].', h20; align:C; valign:T; border:LTBR;');
		}else{
			$write->easyCell('Tanda Tangan Asesi', 'align:C; valign:T; border:LTBR;');
		}
	}else{
		if($jumttdasesi>0){
			$write->easyCell('', 'align:C; valign:T; border:LTBR;');
		}else{
			$write->easyCell('', 'align:C; valign:T; border:LTBR;');
		}
	}
	// tandatangan Asesor LSP
		$write->easyCell('Tanda Tangan Asesor', 'align:C; valign:T; border:LTBR;');
		$write->easyCell('Nama & Tanda Tangan
		Supervisor (Jika Ada)', 'align:C; valign:T; border:LTBR;');
	$write->printRow();
	$noasr++;
}
$write->endTable(5);
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-1'";
$getpenyusunb=$conn->query($sqlgetpenyusunb);
$jumpenyusun=$getpenyusunb->num_rows;
if($jumpenyusun>0){
	$penyb=$getpenyusunb->fetch_assoc();
	$sqlgetasesor="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb[id_asesor]'";
	$getasesor=$conn->query($sqlgetasesor);
	$gas=$getasesor->fetch_assoc();
	$write->easyCell($gas['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a' ORDER BY `id` DESC LIMIT 1";
	$getperstja=$conn->query($sqlgetperstja);
	$prstja=$getperstja->fetch_assoc();
	//cek tandatangan digital
	$urltandatangana=$iden['url_domain']."/persetujuandokumen.php?id=".$prstja['id_persetujuan'];
	$namadokumena="Surat Tugas Penyusun MAPA 01 kepada ".$gas['nama'];
	$sqlcekttdasesiapl01a="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumena' AND `penandatangan`='$gas[nama]' AND `url_ditandatangani`='$urltandatangana' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01a=$conn->query($sqlcekttdasesiapl01a);
	$jumttdasesia=$cekttdasesiapl01a->num_rows;
	$ttdasa=$cekttdasesiapl01a->fetch_assoc();
	$tglttdnyaa=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesia>0){
		$write->easyCell($tglttdnyaa, 'img:../'.$ttdasa['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
		$jumttdspcp1=$cekttdspesimenp1->num_rows;
		$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
		if($jumttdspcp1>0){
			$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-2'";
$getpenyusunb2=$conn->query($sqlgetpenyusunb2);
$jumpenyusun2=$getpenyusunb2->num_rows;
if($jumpenyusun2>0){
	$penyb2=$getpenyusunb2->fetch_assoc();
	$sqlgetasesor2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb2[id_asesor]'";
	$getasesor2=$conn->query($sqlgetasesor2);
	$gas2=$getasesor2->fetch_assoc();
	$write->easyCell($gas2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b' ORDER BY `id` DESC LIMIT 1";
	$getperstjb=$conn->query($sqlgetperstjb);
	$prstjb=$getperstjb->fetch_assoc();
	//cek tandatangan digital
	$urltandatanganb=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjb['id_persetujuan'];
	$namadokumenb="Surat Tugas Penyusun MAPA 01 kepada ".$gas2['nama'];
	$sqlcekttdasesiapl01b="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenb' AND `penandatangan`='$gas2[nama]' AND `url_ditandatangani`='$urltandatanganb' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01b=$conn->query($sqlcekttdasesiapl01b);
	$jumttdasesib=$cekttdasesiapl01b->num_rows;
	$ttdasb=$cekttdasesiapl01b->fetch_assoc();
	$tglttdnyab=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesib>0){
		$write->easyCell($tglttdnyab, 'img:../'.$ttdasb['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp2=$conn->query($sqlcekttdspesimenp2);
		$jumttdspcp2=$cekttdspesimenp2->num_rows;
		$ttdspcp2=$cekttdspesimenp2->fetch_assoc();
		if($jumttdspcp2>0){
			$write->easyCell($tglttdnyab, 'img:'.$ttdspcp2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-1'";
$getpenyusunbval=$conn->query($sqlgetpenyusunbval);
$jumpenyusunval=$getpenyusunbval->num_rows;
if($jumpenyusunval>0){
	$penybval=$getpenyusunbval->fetch_assoc();
	$sqlgetasesorval="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval[id_asesor]'";
	$getasesorval=$conn->query($sqlgetasesorval);
	$gasval=$getasesorval->fetch_assoc();
	$write->easyCell($gasval['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1' ORDER BY `id` DESC LIMIT 1";
	$getperstj=$conn->query($sqlgetperstj);
	$prstj=$getperstj->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj['id_persetujuan'];
	$namadokumen="Surat Tugas Validator MAPA 01 kepada ".$gasval['nama'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen' AND `penandatangan`='$gasval[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$tglttdnya=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi>0){
		$write->easyCell($tglttdnya, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen=$conn->query($sqlcekttdspesimen);
		$jumttdspc=$cekttdspesimen->num_rows;
		$ttdspc=$cekttdspesimen->fetch_assoc();
		if($jumttdspc>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-2'";
$getpenyusunbval2=$conn->query($sqlgetpenyusunbval2);
$jumpenyusunval2=$getpenyusunbval2->num_rows;
if($jumpenyusunval2>0){
	$penybval2=$getpenyusunbval2->fetch_assoc();
	$sqlgetasesorval2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval2[id_asesor]'";
	$getasesorval2=$conn->query($sqlgetasesorval2);
	$gasval2=$getasesorval2->fetch_assoc();
	$write->easyCell($gasval2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya2' ORDER BY `id` DESC LIMIT 1";
	$getperstj2=$conn->query($sqlgetperstj2);
	$prstj2=$getperstj2->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan2=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj2['id_persetujuan'];
	$namadokumen2="Surat Tugas Validator MAPA 01 kepada ".$gasval2['nama'];
	$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen2' AND `penandatangan`='$gasval2[nama]' AND `url_ditandatangani`='$urltandatangan2' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
	$jumttdasesi2=$cekttdasesiapl012->num_rows;
	$ttdas2=$cekttdasesiapl012->fetch_assoc();
	$tglttdnya2=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi2>0){
		$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
		$jumttdspc2=$cekttdspesimen2->num_rows;
		$ttdspc2=$cekttdspesimen2->fetch_assoc();
		if($jumttdspc2>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->endTable(5);
$pdf->AliasNbPages();

// FORM IA 04B

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.04B. PENILAIAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{190}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:LT;');
$write->easyCell('Lakukan penilaian pencapaian hasil proyek singkat atau kegiatan terstruktur lainnya melalui presentasi.', 'align:L; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Penilaian dilakukan sesuai dengan IA.04A DIT - Daftar Instruksi Terstruktur (Penjelasan Proyek Singkat/ Kegiatan Terstruktur Lainnya).', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaan disampaikan oleh asesor pada setelah asesi melakukan presentasi proyek singkat/ kegiatan terstruktur lainnya.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaaan dapat dikembangkan oleh asesor berdasarkan dokumen presentasi dan atau hasil presentasi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaan yang disampaikan untuk pemenuhan pencapaian 5 dimensi kompetensi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Isilah kolom lingkup penyajian proyek atau kegiatan terstruktur lainnya sesuai sektor/ sub-sektor/ profesi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Berikan keputusan pencapaian berdasarkan kesimpulan jawaban asesi.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
	$write->endTable(5);
	// Get Datanya
	$sqlgetia04skema="SELECT * FROM `skema_DIT` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getia04skema=$conn->query($sqlgetia04skema);
	$jumia04=$getia04skema->num_rows;
	if($jumia04>0){
		$write=new easyTable($pdf, '{10,60,40,56,12,12}', 'width:190; align:L font-family:arial; font-size:10');
		$write->easyCell('Aspek Penilaian', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; colspan:4;');
		$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:10; border:TBR; font-style:B; colspan:2;');
		$write->printRow();
		$write->easyCell('Ya', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('Tdk', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->easyCell('Lingkup Penyajian proyek atau kegiatan terstruktur lainnya', 'align:L; valign:M; border:LTBR; font-style:B; colspan:2;');
		$write->easyCell('Daftar Pertanyaan', 'align:L; valign:M; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('Kesesuaian dengan standar kompetensi kerja (unit/elemen/KUK)', 'align:L; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$no=1;
		while($gia04=$getia04skema->fetch_assoc()){
			$write->rowStyle('min-height:20');
			$write->easyCell($no, 'align:C; valign:T; font-size:10; border:LTBR;');
			$write->easyCell($gia04['demonstration'], 'align:L; valign:T; font-size:10; border:LTBR;');
			$sqlgetia04bskema="SELECT * FROM `skema_DITpertanyaan` WHERE `id_skemakkni`='$sq[id]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
			$getia04bskema=$conn->query($sqlgetia04bskema);
			$gia04b=$getia04bskema->fetch_assoc();
				$daftarpertanyaan="Pertanyaan:"."\n".$gia04b['pertanyaan']."\n"."Tanggapan:"."\n";
				$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
				$write->easyCell($gia04b['kesesuaian'], 'align:L; valign:T; font-size:10; border:LTBR;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
				$write->printRow();
			$no++;
		}
	}else{
		$write=new easyTable($pdf, '{10,60,40,56,12,12}', 'width:190; align:L font-family:arial; font-size:10');
		$write->easyCell('Aspek Penilaian', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; colspan:4;');
		$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:10; border:TBR; font-style:B; colspan:2;');
		$write->printRow();
		$write->easyCell('Ya', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('Tdk', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->easyCell('Lingkup Penyajian proyek atau kegiatan terstruktur lainnya', 'align:L; valign:M; border:LTBR; font-style:B; colspan:2;');
		$write->easyCell('Daftar Pertanyaan', 'align:L; valign:M; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('Kesesuaian dengan standar kompetensi kerja (unit/elemen/KUK)', 'align:L; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('1', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('2', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('3', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('4', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
	}
	$write->endTable(5);
}
// umpan balik asesi

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Rekomendasi Asesor:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3');
		$write->easyCell('Asesi telah memenuhi/belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan:', 'align:L; valign:T; border:LTR; colspan:2');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:L;');
		$write->easyCell('Kompeten', 'align:L; valign:T; border:R;');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LB;');
		$write->easyCell('Belum Kompeten', 'align:L; valign:T; border:BR;');
		$write->printRow();
$write->easyCell('Asesi:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesi
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('Asesor:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
	//$noregasesor=$noasr.'. '.$noregasesor;
	$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg.', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	// tandatangan Asesor LSP
		$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();

$write->endTable(5);
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-1'";
$getpenyusunb=$conn->query($sqlgetpenyusunb);
$jumpenyusun=$getpenyusunb->num_rows;
if($jumpenyusun>0){
	$penyb=$getpenyusunb->fetch_assoc();
	$sqlgetasesor="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb[id_asesor]'";
	$getasesor=$conn->query($sqlgetasesor);
	$gas=$getasesor->fetch_assoc();
	$write->easyCell($gas['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1a1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya1a2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya1a3="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya1a4="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya1a5="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a1' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a2' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a3' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a4' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a5' ORDER BY `id` DESC LIMIT 1";
	$getperstja=$conn->query($sqlgetperstja);
	$prstja=$getperstja->fetch_assoc();
	//cek tandatangan digital
	$urltandatangana=$iden['url_domain']."/persetujuandokumen.php?id=".$prstja['id_persetujuan'];
	$namadokumena="Surat Tugas Penyusun MAPA 01 kepada ".$gas['nama'];
	$sqlcekttdasesiapl01a="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumena' AND `penandatangan`='$gas[nama]' AND `url_ditandatangani`='$urltandatangana' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01a=$conn->query($sqlcekttdasesiapl01a);
	$jumttdasesia=$cekttdasesiapl01a->num_rows;
	$ttdasa=$cekttdasesiapl01a->fetch_assoc();
	$tglttdnyaa=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesia>0){
		$write->easyCell($tglttdnyaa, 'img:../'.$ttdasa['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
		$jumttdspcp1=$cekttdspesimenp1->num_rows;
		$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
		if($jumttdspcp1>0){
			$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-2'";
$getpenyusunb2=$conn->query($sqlgetpenyusunb2);
$jumpenyusun2=$getpenyusunb2->num_rows;
if($jumpenyusun2>0){
	$penyb2=$getpenyusunb2->fetch_assoc();
	$sqlgetasesor2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb2[id_asesor]'";
	$getasesor2=$conn->query($sqlgetasesor2);
	$gas2=$getasesor2->fetch_assoc();
	$write->easyCell($gas2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1b1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya1b2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya1b3="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya1b4="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya1b5="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b1' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b2' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b3' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b4' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b5' ORDER BY `id` DESC LIMIT 1";
	$getperstjb=$conn->query($sqlgetperstjb);
	$prstjb=$getperstjb->fetch_assoc();
	//cek tandatangan digital
	$urltandatanganb=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjb['id_persetujuan'];
	$namadokumenb="Surat Tugas Penyusun MAPA 01 kepada ".$gas2['nama'];
	$sqlcekttdasesiapl01b="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenb' AND `penandatangan`='$gas2[nama]' AND `url_ditandatangani`='$urltandatanganb' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01b=$conn->query($sqlcekttdasesiapl01b);
	$jumttdasesib=$cekttdasesiapl01b->num_rows;
	$ttdasb=$cekttdasesiapl01b->fetch_assoc();
	$tglttdnyab=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesib>0){
		$write->easyCell($tglttdnyab, 'img:../'.$ttdasb['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp2=$conn->query($sqlcekttdspesimenp2);
		$jumttdspcp2=$cekttdspesimenp2->num_rows;
		$ttdspcp2=$cekttdspesimenp2->fetch_assoc();
		if($jumttdspcp2>0){
			$write->easyCell($tglttdnyab, 'img:'.$ttdspcp2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-1'";
$getpenyusunbval=$conn->query($sqlgetpenyusunbval);
$jumpenyusunval=$getpenyusunbval->num_rows;
if($jumpenyusunval>0){
	$penybval=$getpenyusunbval->fetch_assoc();
	$sqlgetasesorval="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval[id_asesor]'";
	$getasesorval=$conn->query($sqlgetasesorval);
	$gasval=$getasesorval->fetch_assoc();
	$write->easyCell($gasval['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya11="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya12="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya13="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya14="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya15="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya11' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya12' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya13' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya14' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya15' ORDER BY `id` DESC LIMIT 1";
	$getperstj=$conn->query($sqlgetperstj);
	$prstj=$getperstj->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj['id_persetujuan'];
	$namadokumen="Surat Tugas Validator MAPA 01 kepada ".$gasval['nama'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen' AND `penandatangan`='$gasval[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$tglttdnya=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi>0){
		$write->easyCell($tglttdnya, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen=$conn->query($sqlcekttdspesimen);
		$jumttdspc=$cekttdspesimen->num_rows;
		$ttdspc=$cekttdspesimen->fetch_assoc();
		if($jumttdspc>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-2'";
$getpenyusunbval2=$conn->query($sqlgetpenyusunbval2);
$jumpenyusunval2=$getpenyusunbval2->num_rows;
if($jumpenyusunval2>0){
	$penybval2=$getpenyusunbval2->fetch_assoc();
	$sqlgetasesorval2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval2[id_asesor]'";
	$getasesorval2=$conn->query($sqlgetasesorval2);
	$gasval2=$getasesorval2->fetch_assoc();
	$write->easyCell($gasval2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya21="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya22="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya23="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya24="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya25="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya21' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya22' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya23' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya24' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya25' ORDER BY `id` DESC LIMIT 1";
	$getperstj2=$conn->query($sqlgetperstj2);
	$prstj2=$getperstj2->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan2=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj2['id_persetujuan'];
	$namadokumen2="Surat Tugas Validator MAPA 01 kepada ".$gasval2['nama'];
	$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen2' AND `penandatangan`='$gasval2[nama]' AND `url_ditandatangani`='$urltandatangan2' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
	$jumttdasesi2=$cekttdasesiapl012->num_rows;
	$ttdas2=$cekttdasesiapl012->fetch_assoc();
	$tglttdnya2=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi2>0){
		$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
		$jumttdspc2=$cekttdspesimen2->num_rows;
		$ttdspc2=$cekttdspesimen2->fetch_assoc();
		if($jumttdspc2>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->endTable(5);

$pdf->AliasNbPages();

// FORM IA 05 A

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);

//===============================================================

$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.05A. DPT - PERTANYAAN TERTULIS PILIHAN GANDA', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$write=new easyTable($pdf, '{10,10,160}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Jawab semua pertanyaan berikut:', 'align:L; valign:T; colspan:3; font-size:11;');
$write->printRow();
// cek apakah ada paket soal
$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
$cekpaketsoal=$conn->query($sqlcekpaketsoal);
$jumpaketsoal=$cekpaketsoal->num_rows;
if($jumpaketsoal>0){
	while($pktslx=$cekpaketsoal->fetch_assoc()){
		// ===================================== kondisi terdapat paket soal =======================================================
		if (!empty($pktslx['id'])){
			$id_paketsoal=$pkts['id'];
		}
		// ambil paket soal
		$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
		$cekpaketsoal=$conn->query($sqlcekpaketsoal);
		$pkts=$cekpaketsoal->fetch_assoc();
		$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
		$getsoal2ps=$conn->query($sqlgetsoal2ps);
		while ($unkps=$getsoal2ps->fetch_assoc()){
			$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
			$getsoal2=$conn->query($sqlgetsoal2);
			$unk=$getsoal2->fetch_assoc();
			// cek apa ada foto soal
			if (!empty($unk['fotosoal1'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; rowspan:2; border:LTB');
				$pertanyaanx=str_replace("<p>","",$unk['pertanyaan']);
				$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
				$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
				$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
				$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
				$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
				$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
				$write->easyCell('', 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TR');
				$write->printRow();
				if(!empty($unk['fotosoal2'])){
					$write->easyCell($pertanyaanx7, 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TRB');
					$write->printRow();
				}else{
					$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:RB');
					$write->printRow();
				}
			}else{
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
				$pertanyaanx=str_replace("<p>","",$unk['pertanyaan']);
				$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
				$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
				$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
				$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
				$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
				$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
				if(!empty($unk['fotosoal2'])){
					$write->easyCell($pertanyaanx7, 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TRB');
					$write->printRow();
				}else{
					$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:TRB');
					$write->printRow();
				}
			}
			// pilihan jawaban
			$write->easyCell('', 'align:L; valign:T; font-size:12; border:LT');
			$write->easyCell('a. ', 'align:L; valign:T; font-size:12; border:T');
			$write->easyCell($unk['pilihan_a'], 'align:L; valign:T; font-size:12; border:TR');
			$write->printRow();
			$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
			$write->easyCell('b. ', 'align:L; valign:T; font-size:12;');
			$write->easyCell($unk['pilihan_b'], 'align:L; valign:T; font-size:12; border:R');
			$write->printRow();
			if (!empty($unk['pilihan_d'])){
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
				$write->easyCell('c. ', 'align:L; valign:T; font-size:12;');
				$write->easyCell($unk['pilihan_c'], 'align:L; valign:T; font-size:12; border:R');
				$write->printRow();
				if (!empty($unk['pilihan_e'])){
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
					$write->easyCell('d. ', 'align:L; valign:T; font-size:12;');
					$write->easyCell($unk['pilihan_d'], 'align:L; valign:T; font-size:12; border:R');
					$write->printRow();
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
					$write->easyCell('e. ', 'align:L; valign:T; font-size:12; border:B');
					$write->easyCell($unk['pilihan_e'], 'align:L; valign:T; font-size:12; border:RB');
					$write->printRow();
				}else{
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
					$write->easyCell('d. ', 'align:L; valign:T; font-size:12; border:B');
					$write->easyCell($unk['pilihan_d'], 'align:L; valign:T; font-size:12; border:RB');
					$write->printRow();
				}
			}else{
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
				$write->easyCell('c. ', 'align:L; valign:T; font-size:12; border:B');
				$write->easyCell($unk['pilihan_c'], 'align:L; valign:T; font-size:12; border:RB');
				$write->printRow();
			}
			$nopp++;
		}

	}
}else{
	$noku=1;
	$nopp=1;
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;

		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
				$pertanyaanx=str_replace("<p>","",$gpp['pertanyaan']);
				$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
				$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
				$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
				$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
				$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
				$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
				$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:TRB');
				$write->printRow();
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:LT');
				$write->easyCell('a. ', 'align:L; valign:T; font-size:12; border:T');
				$write->easyCell($gpp['pilihan_a'], 'align:L; valign:T; font-size:12; border:TR');
				$write->printRow();
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
				$write->easyCell('b. ', 'align:L; valign:T; font-size:12;');
				$write->easyCell($gpp['pilihan_b'], 'align:L; valign:T; font-size:12; border:R');
				$write->printRow();
				if (!empty($gpp['pilihan_d'])){
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
					$write->easyCell('c. ', 'align:L; valign:T; font-size:12;');
					$write->easyCell($gpp['pilihan_c'], 'align:L; valign:T; font-size:12; border:R');
					$write->printRow();
					if (!empty($gpp['pilihan_e'])){
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
						$write->easyCell('d. ', 'align:L; valign:T; font-size:12;');
						$write->easyCell($gpp['pilihan_d'], 'align:L; valign:T; font-size:12; border:R');
						$write->printRow();
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
						$write->easyCell('e. ', 'align:L; valign:T; font-size:12; border:B');
						$write->easyCell($gpp['pilihan_e'], 'align:L; valign:T; font-size:12; border:RB');
						$write->printRow();
					}else{
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
						$write->easyCell('d. ', 'align:L; valign:T; font-size:12; border:B');
						$write->easyCell($gpp['pilihan_d'], 'align:L; valign:T; font-size:12; border:RB');
						$write->printRow();
					}
				}else{
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
					$write->easyCell('c. ', 'align:L; valign:T; font-size:12; border:B');
					$write->easyCell($gpp['pilihan_c'], 'align:L; valign:T; font-size:12; border:RB');
					$write->printRow();
				}
				$nopp++;
			}
		}
	}
}
$write->endTable(5);

// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,55,50,40}', 'width:180; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-1'";
$getpenyusunb=$conn->query($sqlgetpenyusunb);
$jumpenyusun=$getpenyusunb->num_rows;
if($jumpenyusun>0){
	$penyb=$getpenyusunb->fetch_assoc();
	$sqlgetasesor="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb[id_asesor]'";
	$getasesor=$conn->query($sqlgetasesor);
	$gas=$getasesor->fetch_assoc();
	$write->easyCell($gas['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a' ORDER BY `id` DESC LIMIT 1";
	$getperstja=$conn->query($sqlgetperstja);
	$prstja=$getperstja->fetch_assoc();
	//cek tandatangan digital
	$urltandatangana=$iden['url_domain']."/persetujuandokumen.php?id=".$prstja['id_persetujuan'];
	$namadokumena="Surat Tugas Penyusun MAPA 01 kepada ".$gas['nama'];
	$sqlcekttdasesiapl01a="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumena' AND `penandatangan`='$gas[nama]' AND `url_ditandatangani`='$urltandatangana' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01a=$conn->query($sqlcekttdasesiapl01a);
	$jumttdasesia=$cekttdasesiapl01a->num_rows;
	$ttdasa=$cekttdasesiapl01a->fetch_assoc();
	$tglttdnyaa=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesia>0){
		$write->easyCell($tglttdnyaa, 'img:../'.$ttdasa['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
		$jumttdspcp1=$cekttdspesimenp1->num_rows;
		$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
		if($jumttdspcp1>0){
			$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-2'";
$getpenyusunb2=$conn->query($sqlgetpenyusunb2);
$jumpenyusun2=$getpenyusunb2->num_rows;
if($jumpenyusun2>0){
	$penyb2=$getpenyusunb2->fetch_assoc();
	$sqlgetasesor2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb2[id_asesor]'";
	$getasesor2=$conn->query($sqlgetasesor2);
	$gas2=$getasesor2->fetch_assoc();
	$write->easyCell($gas2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b' ORDER BY `id` DESC LIMIT 1";
	$getperstjb=$conn->query($sqlgetperstjb);
	$prstjb=$getperstjb->fetch_assoc();
	//cek tandatangan digital
	$urltandatanganb=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjb['id_persetujuan'];
	$namadokumenb="Surat Tugas Penyusun MAPA 01 kepada ".$gas2['nama'];
	$sqlcekttdasesiapl01b="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenb' AND `penandatangan`='$gas2[nama]' AND `url_ditandatangani`='$urltandatanganb' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01b=$conn->query($sqlcekttdasesiapl01b);
	$jumttdasesib=$cekttdasesiapl01b->num_rows;
	$ttdasb=$cekttdasesiapl01b->fetch_assoc();
	$tglttdnyab=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesib>0){
		$write->easyCell($tglttdnyab, 'img:../'.$ttdasb['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp2=$conn->query($sqlcekttdspesimenp2);
		$jumttdspcp2=$cekttdspesimenp2->num_rows;
		$ttdspcp2=$cekttdspesimenp2->fetch_assoc();
		if($jumttdspcp2>0){
			$write->easyCell($tglttdnyab, 'img:'.$ttdspcp2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-1'";
$getpenyusunbval=$conn->query($sqlgetpenyusunbval);
$jumpenyusunval=$getpenyusunbval->num_rows;
if($jumpenyusunval>0){
	$penybval=$getpenyusunbval->fetch_assoc();
	$sqlgetasesorval="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval[id_asesor]'";
	$getasesorval=$conn->query($sqlgetasesorval);
	$gasval=$getasesorval->fetch_assoc();
	$write->easyCell($gasval['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1' ORDER BY `id` DESC LIMIT 1";
	$getperstj=$conn->query($sqlgetperstj);
	$prstj=$getperstj->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj['id_persetujuan'];
	$namadokumen="Surat Tugas Validator MAPA 01 kepada ".$gasval['nama'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen' AND `penandatangan`='$gasval[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$tglttdnya=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi>0){
		$write->easyCell($tglttdnya, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen=$conn->query($sqlcekttdspesimen);
		$jumttdspc=$cekttdspesimen->num_rows;
		$ttdspc=$cekttdspesimen->fetch_assoc();
		if($jumttdspc>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-2'";
$getpenyusunbval2=$conn->query($sqlgetpenyusunbval2);
$jumpenyusunval2=$getpenyusunbval2->num_rows;
if($jumpenyusunval2>0){
	$penybval2=$getpenyusunbval2->fetch_assoc();
	$sqlgetasesorval2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval2[id_asesor]'";
	$getasesorval2=$conn->query($sqlgetasesorval2);
	$gasval2=$getasesorval2->fetch_assoc();
	$write->easyCell($gasval2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya2' ORDER BY `id` DESC LIMIT 1";
	$getperstj2=$conn->query($sqlgetperstj2);
	$prstj2=$getperstj2->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan2=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj2['id_persetujuan'];
	$namadokumen2="Surat Tugas Validator MAPA 01 kepada ".$gasval2['nama'];
	$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen2' AND `penandatangan`='$gasval2[nama]' AND `url_ditandatangani`='$urltandatangan2' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
	$jumttdasesi2=$cekttdasesiapl012->num_rows;
	$ttdas2=$cekttdasesiapl012->fetch_assoc();
	$tglttdnya2=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi2>0){
		$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
		$jumttdspc2=$cekttdspesimen2->num_rows;
		$ttdspc2=$cekttdspesimen2->fetch_assoc();
		if($jumttdspc2>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->endTable(5);

$pdf->AliasNbPages();

// FORM IA 05B

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');


// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.05B. LEMBAR KUNCI JAWABAN PERTANYAAN TERTULIS PILIHAN GANDA', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->printRow();
$write->endTable(5);
// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
$write=new easyTable($pdf, '{40,10,40,90}', 'width:180; align:L font-family:arial; font-size:10');
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
}
$write->endTable(5);

// kunci jawaban
$noku=1;
$write=new easyTable($pdf, '{10,80,10,80}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Kunci Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('No.', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
$write->easyCell('Kunci Jawaban', 'align:C; colspan:3; valign:M; font-size:11; font-style:B; border:LTRB');
//$write->easyCell('No.', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
//$write->easyCell('Kunci Jawaban', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
$write->printRow();

// cek apakah ada paket soal
$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
$cekpaketsoal=$conn->query($sqlcekpaketsoal);
$jumpaketsoal=$cekpaketsoal->num_rows;
if($jumpaketsoal>0){
	while($pktslx=$cekpaketsoal->fetch_assoc()){
		$id_paketsoal=$pktslx['id'];
		// ambil paket soal
		$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
		$cekpaketsoal=$conn->query($sqlcekpaketsoal);
		$pkts=$cekpaketsoal->fetch_assoc();
		$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
		$getsoal2ps=$conn->query($sqlgetsoal2ps);
		// jumlah soal
		// bagi jumlah soal menjadi 2 bagian
		$jumlahsoal=$getsoal2ps->num_rows;
		$hasilbagi=$jumlahsoal/2;
		$nokk2=$nokk+$hasilbagi;
		$nopp=1;
		while ($unkps=$getsoal2ps->fetch_assoc()){
			$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
			$getsoal2=$conn->query($sqlgetsoal2);
			$unk=$getsoal2->fetch_assoc();
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
			$write->easyCell($unk['kunci_jawaban'], 'align:L; valign:T; font-size:12; colspan:3; border:TRB');
			$write->printRow();
			$nopp++;
		}
	}
}else{
	$nopp=1;
	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;
		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:12; colspan:3; border:TRB');
				$write->printRow();
				$nopp++;
			}
		}
	}
}
$write->endTable(5);

$pdf->AliasNbPages();

// FORM IA 05C
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');


// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.05C. LEMBAR JAWABAN PILIHAN GANDA', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->endTable(5);

$write=new easyTable($pdf, '{10,140,20,20}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');
$write->printRow();
$write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR');
$write->printRow();
$nopp=1;

// cek apakah ada paket soal
$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
$cekpaketsoal=$conn->query($sqlcekpaketsoal);
$jumpaketsoal=$cekpaketsoal->num_rows;
if($jumpaketsoal>0){
	while($pktslx=$cekpaketsoal->fetch_assoc()){
		$id_paketsoal=$pktslx['id'];
		// ambil paket soal
		$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
		$cekpaketsoal=$conn->query($sqlcekpaketsoal);
		$pkts=$cekpaketsoal->fetch_assoc();
		$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
		$getsoal2ps=$conn->query($sqlgetsoal2ps);
		// jumlah soal
		// bagi jumlah soal menjadi 2 bagian
		$jumlahsoal=$getsoal2ps->num_rows;
		$hasilbagi=$jumlahsoal/2;
		$nokk2=$nokk+$hasilbagi;
		$nopp=1;
		while ($unkps=$getsoal2ps->fetch_assoc()){
			$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
			$getsoal2=$conn->query($sqlgetsoal2);
			$unk=$getsoal2->fetch_assoc();
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
			$write->easyCell('', 'align:L; valign:T; font-size:12; border:TRB');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->printRow();
			$nopp++;
		}
	}
}else{
	$nopp=1;
	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;
		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:TRB');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				$write->printRow();
				$nopp++;
			}
		}
	}
}

// hitung jumlah soal/jawaban

// dibagi dua kolom

$write->endTable(5);

// umpan balik asesi
$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusan=$conn->query($sqlgetkeputusan);
$getk=$getkeputusan->fetch_assoc();

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');
$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
$write->printRow();
$write->easyCell('', 'align:L; valign:T; border:LBR;');
$write->printRow();
$write->easyCell('Asesi:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesi
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('Asesor:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
	$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg.', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$noasr++;
$write->endTable(5);
$pdf->AliasNbPages();

// FORM IA 06A

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.06A. DPT - DAFTAR PERTANYAAN TERTULIS ESAI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Jawablah semua pertanyaan di bawah ini:', 'align:L; valign:T; colspan:2; font-size:11;');
$write->printRow();

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$noku=1;
$nopp=1;
while ($unkb=$getunitkompetensib->fetch_assoc()){

	$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows;

	while ($gpp=$getpertanyaan->fetch_assoc()){
		if (!empty($gpp['pertanyaan'])){
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
			// remove html character =============================
			$string1=$gpp['pertanyaan'];
    			$string1=str_replace("<p>", "", $string1 );
    			$string1=str_replace("<ol>", "", $string1 );
    			$string1=str_replace("<li>", "", $string1 );
    			$string1=str_replace("<ul>", "", $string1 );
    			$string1=str_replace("</p>", "", $string1 );
    			$string1=str_replace("</ol>", "", $string1 );
    			$string1=str_replace("</li>", "", $string1 );
    			$string1=str_replace("</ul>", "", $string1 );
			$string1=str_replace("&nbsp", " ", $string1 );
    			$string1=str_replace("&", "", $string1 );
    			$string1=str_replace(">", "", $string1 );
    			$string1=str_replace("<", "", $string1 );
    			$string1=str_replace("&agrave;", "", $string1 );
    			$string1=str_replace("&euml;", "", $string1 );
    			$string1=str_replace("\"", "", $string1 );
    			$string1=str_replace("&lt;br /&gt;", "", $string1 );
    			$string1=str_replace("&eacute;", "", $string1 );
    			$string1=str_replace("�", "", $string1 );
			//==================================================

			$write->easyCell($string1, 'align:L; valign:T; font-size:12; border:TRB');
			$write->printRow();
			$nopp++;
		}
	}
	
}
$write->endTable(5);
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();


// FORM IA 06B

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.06.B. LEMBAR KUNCI JAWABAN PERTANYAAN TERTULIS ESAI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Jawaban:', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$noku=1;
$nopp=1;
while ($unkb=$getunitkompetensib->fetch_assoc()){

	$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows;

	while ($gpp=$getpertanyaan->fetch_assoc()){
		if (!empty($gpp['pertanyaan'])){
			$write->rowStyle('min-height:40');
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:11; font-style:B; border:LTB');
			if (!empty($gpp['kunci_jawaban'])){
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:11; font-style:B; border:TRB');
			}else{
				$write->easyCell('', 'align:L; valign:T; font-size:11; font-style:B; border:TRB');
			}
			$write->printRow();
			$nopp++;
		}
	}
	
}
$write->endTable(5);
//end while unitkompetensi =============================================
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();

// FORM IA 06C
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.06.C. LEMBAR JAWABAN PERTANYAAN TERTULIS ESAI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Jawaban:', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; rowspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();
$write->easyCell('Ya', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Tidak', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$noku=1;
$nopp=1;
while ($unkb=$getunitkompetensib->fetch_assoc()){

	$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows;

	while ($gpp=$getpertanyaan->fetch_assoc()){
		if (!empty($gpp['pertanyaan'])){
			$write->rowStyle('min-height:40');
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:11; font-style:B; border:LTB');
			$write->easyCell('', 'align:L; valign:T; font-size:11; font-style:B; border:TRB');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->printRow();
			$nopp++;
		}
	}
	
}
$write->endTable(5);
// umpan balik asesi

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');
$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
$write->printRow();
$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
$write->printRow();
$write->easyCell('', 'align:L; valign:T; border:LBR;');
$write->printRow();
$write->easyCell('Asesi:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesi
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$write->easyCell('', 'align:C; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('Asesor:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg.', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesor LSP	
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();


// FORM IA 07

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.07. PERTANYAAN LISAN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaan lisan merupakan jenis bukti tambahan untuk mendukung bukti-bukti yang sudah ada.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Buatlah pertanyaan lisan yang dapat mencakupi penguatan informasi berdasarkan KUK, batasan variabel, pengetahuan dan ketrampilan esensial, sikap dan aspek kritis.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Perkiraan jawaban dapat dibuat pada lembar lain.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Tanggapan/penilaian dapat diisi dengan centang (v) pada kolom K (kompeten) atau BK (belum kompeten). Dibutuhkan jastifikasi profesional asesor untuk memutuskan hal ini.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
//while unitkompetensi ==================================================================
$write=new easyTable($pdf, '{40, 30, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:10');
while ($unk=$getunitkompetensi->fetch_assoc()){
	$write->easyCell('Unit Kompetensi', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($unk['kode_unit'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($unk['judul'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
}
$write->endTable(5);

$write=new easyTable($pdf, '{40, 10, 140}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Instruksi:', 'align:L; valign:T; rowspan:3; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('1.', 'align:C; valign:T; font-size:12; border:LT');
$write->easyCell('Ajukan pertanyaan kepada Asesi dari daftar terlampir untuk mengonfirmasi pengetahuan, sebagaimana diperlukan.', 'align:L; valign:T; font-size:12; border:TR');
$write->printRow();
$write->easyCell('2.', 'align:C; valign:T; font-size:12; border:L');
$write->easyCell('Tempatkan centang di kotak untuk mencerminkan prestasi Asesi (Kompeten �K� atau Belum Kompeten �BK�).', 'align:L; valign:T; font-size:12; border:R');
$write->printRow();
$write->easyCell('3.', 'align:C; valign:T; font-size:12; border:LB');
$write->easyCell('Tulis jawaban Asesi secara singkat di tempat yang disediakan untuk setiap pertanyaan.', 'align:L; valign:T; font-size:12; border:RB');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{160,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; font-style:B; rowspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Rekomendasi', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();
$write->easyCell('K', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('BK', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$noku=1;
while ($unkb=$getunitkompetensib->fetch_assoc()){

	$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanlisan` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows;

	$nopp=1;
	while ($gpp=$getpertanyaan->fetch_assoc()){
		if (!empty($gpp['pertanyaan'])){
			// cek jawaban
			$sqlcekjawaban="SELECT * FROM `asesmen_ia07` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp[id]'";
			$cekjawaban=$conn->query($sqlcekjawaban);
			$jjw=$cekjawaban->fetch_assoc();
			$jumjjw=$cekjawaban->num_rows;
			$write->easyCell('Pertanyaan :', 'align:L; valign:T; font-size:11; font-style:B; border:LTR');
			$write->easyCell('', 'align:C; valign:T; border:TR;');
			$write->easyCell('', 'align:C; valign:T; border:TR;');
			$write->printRow();
			if ($jumjjw>0){
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; font-style:I; border:LR');
				switch ($jjw['rekomendasi']){
					case "K":
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;
					case "BK":
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;
					default:
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;

				}
				$write->printRow();
				$write->easyCell('Kunci Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:11; font-style:I; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell('Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($jjw['jawaban'], 'align:L; valign:T; font-size:11; font-style:B; border:LBR');
				$write->easyCell('', 'align:C; valign:T; border:RB;');
				$write->easyCell('', 'align:C; valign:T; border:BR;');
				$write->printRow();
			}else{
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; font-style:I; border:LR');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
				$write->printRow();
				$write->easyCell('Kunci Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:11; font-style:I; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->rowStyle('min-height:20');
				$write->easyCell('Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LBR');
				$write->easyCell('', 'align:C; valign:T; border:RB;');
				$write->easyCell('', 'align:C; valign:T; border:BR;');
				$write->printRow();
			}
			$nopp++;
		}
	}
	
}
$write->endTable(5);
//end while unitkompetensi =============================================


$write=new easyTable($pdf, '{30,80,80}', 'width:190; align:L; font-family:arial; font-size:12');
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$write->easyCell('Nama:', 'align:L; valign:M; border:LTRB; rowspan:2');
$write->easyCell('Asesi:', 'align:L; valign:T;  border:TR;');
$write->easyCell('Asesor:', 'align:L; valign:T;  border:TR;');
$write->printRow();
$write->easyCell('', 'align:L; border:LBR; font-style:B;');
$write->easyCell('', 'align:L; border:LBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Tanda Tangan dan Tanggal', 'rowspan:2; align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:TR; font-style:TB;');
$write->easyCell('', 'align:L; border:TR; font-style:TB;');
$write->printRow();
$write->easyCell('', 'align:C; valign:T; font-size:10; font-style:B; border:BR;');
$write->easyCell('', 'align:C; valign:T; font-size:10; font-style:B; border:BR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{70,60,60}', 'width:190; align:L; font-family:arial; font-size:12');
$write->rowStyle('min-height:15');
$write->easyCell('Nama', 'align:C; valign:M; border:LTRB; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('Jabatan', 'align:C; valign:M;  border:TR; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('Tandatangan', 'align:C; valign:M;  border:TR; font-style:B; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('', 'align:C; valign:M; border:LTRB;');
$write->easyCell('Penyusun', 'align:L; valign:T;  border:TR;');
$write->easyCell('', 'align:C; valign:T;  border:TR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('', 'align:C; valign:M; border:LTRB;');
$write->easyCell('Validator', 'align:L; valign:T;  border:TRB;');
$write->easyCell('', 'align:C; valign:T;  border:TRB;');
$write->printRow();
$write->endTable(0);



$pdf->AliasNbPages();

// FORM IA 08

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
if ($lq['fax']=="" OR $lq['fax']=="-"){
	$telpemail="Telp.: ".$lq['telepon']." Email : ".$lq['email'].", ".$lq['website'];
}else{
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
}
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.08. CVP - CEKLIS VERIFIKASI PORTOFOLIO', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{180}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:LT;');
$write->easyCell('Verifikasi portofolio dapat dilakukan untuk keseluruhan unit kompetensi dalam skema sertifikasi atau dilakukan untuk masing-masing kelompok pekerjaan dalam satu skema sertifikasi.', 'align:L; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Isilah bukti portofolio sesuai ketentuan bukti berkualitas dan relevan dengan standar kompetensi kerja sebagaimana yang telah disepakati pada rekaman asesmen mandiri', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Lakukan verifikasi portofolio berdasarkan aturan bukti.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Berikan hasil verifikasi portofolio dengan memberi centang (V) pada kolom yang sesuai.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Jika hasil verifikasi dokumen portofolio belum memenuhi aturan bukti maka asesor melanjutkan dengan metode tanya jawab pertanyaan wawancara dan/atau verifikasi pihak ketiga.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10, 50, 15, 15, 15, 15, 15, 15, 15, 15}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Bukti Portofolio:', 'align:C; valign:M; rowspan:3; colspan:2; font-style:B; border:LTBR');
$write->easyCell('Aturan Bukti', 'align:C; valign:T; font-size:12; colspan:8; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();
$write->easyCell('Valid', 'align:C; valign:T; colspan:2; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Asli', 'align:C; valign:T; colspan:2; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Terkini', 'align:C; valign:T; colspan:2; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Memadai', 'align:C; valign:T; colspan:2; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();
$write->easyCell('Ya', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Tidak', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Ya', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Tidak', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Ya', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Tidak', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Ya', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Tidak', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
$write->printRow();
// portofolio
	$ii=1;
	while ($ii<4){
		$write->easyCell($ii.'.', 'align:R; valign:T; font-size:12; font-style:B; border:LTB');
		$write->easyCell('', 'align:C; valign:T; font-size:12; font-style:B; border:TBR');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->printRow();
		$ii++;
	}
$write->endTable(5);

$write=new easyTable($pdf, '{20,30,30,100}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Sebagai tindak lanjut dari hasil verifikasi bukti, substansi materi di bawah ini (no elemen yg di cek list) harus diklarifikasi selama wawancara:', 'align:L; valign:T; font-size:12; font-style:B; colspan:4; border:LTBR');
$write->printRow();
$write->easyCell('Cek
List', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->easyCell('No. Unit
Kompetensi', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->easyCell('No. Elemen', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->easyCell('Materi/substansi wawancara (elemen/KUK)', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->printRow();
	$i=1;
	while ($i<6){
		$write->rowStyle('min-height:10');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
		$write->easyCell('', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
		$write->easyCell('', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
		$write->printRow();
		$i++;
	}
$write->easyCell('Bukti tambahan diperlukan pada unit / elemen kompetensi sebagai berikut:', 'align:L; valign:T; colspan:4; font-size:12; font-style:B; border:LTR');
$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Contoh :', 'align:L; valign:T; font-size:12; font-style:B; border:LB');
	$write->easyCell('', 'align:C; valign:M; colspan:3; font-size:12; font-style:B; border:BR');
	$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{50,10,120}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi Asesor:', 'align:L; valign:T; font-size:12; rowspan:6; font-style:B; bgcolor:#C6C6C6; border:LTBR');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTB;');
		$write->easyCell('Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan KOMPETEN', 'align:L; valign:T; font-size:12; font-style:B; border:TBR');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LT;');
		$write->easyCell('Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan OBSERVASI LANGSUNG pada:', 'align:L; valign:T; font-size:12; font-style:B; border:TR');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; font-size:12; font-style:B; border:L');
		$write->easyCell('Kelompok Pekerjaan ', 'align:L; valign:T; font-size:12; font-style:B; border:R');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; font-size:12; font-style:B; border:L');
		$write->easyCell('Unit ', 'align:L; valign:T; font-size:12; font-style:B; border:R');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; font-size:12; font-style:B; border:L');
		$write->easyCell('Elemen ', 'align:L; valign:T; font-size:12; font-style:B; border:R');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; font-size:12; font-style:B; border:LB');
		$write->easyCell('KUK ', 'align:L; valign:T; font-size:12; font-style:B; border:BR');
		$write->printRow();
$write->endTable(5);
// Tandatangan Asesi dan Asesor
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

$write=new easyTable($pdf, '{30,5,145}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Asesi :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
$write->easyCell('', 'align:L; valign:M; border:LTRB;');
$write->printRow();
// tandatangan Asesi
	$write->easyCell('Tanda tangan
	dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:M; border:LRB;');
	$write->printRow();
// Tandatangan Asesor
$write->easyCell('Asesor :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
		$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell('', 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('No. Reg', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell('', 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('Tanda tangan
		dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:M; border:LRB;');
		$write->printRow();
$write->easyCell('* Coret yang tidak perlu', 'align:L; valign:T; colspan:3;');
$write->printRow();
$write->endTable(5);
// ----------------------------------------

$pdf->AliasNbPages();


// FORM IA 09

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
if ($lq['fax']=="" OR $lq['fax']=="-"){
	$telpemail="Telp.: ".$lq['telepon']." Email : ".$lq['email'].", ".$lq['website'];
}else{
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
}
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.09. PW - PERTANYAAN WAWANCARA', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/Sewaktu/Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('* Coret yang tidak perlu', 'align:L; font-size:10; colspan:3;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; font-style:B; border:LTBR; colspan:2;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:LT;');
$write->easyCell('Pertanyaan wawancara dapat dilakukan untuk keseluruhan unit kompetensi dalam skema sertifikasi atau dilakukan untuk masing-masing kelompok pekerjaan dalam satu skema sertifikasi.', 'align:L; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:L;');
$write->easyCell('Isilah bukti portofolio sesuai dengan bukti yang diminta pada skema sertifikasi sebagaimana yang telah dibuat pada FR-IA.08', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:L;');
$write->easyCell('Ajukan pertanyaan verifikasi portofolio untuk semua unit/elemen kompetensi yang di checklist pada FR-IA.08', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:L;');
$write->easyCell('Ajukan pertanyaan kepada asesi sebagai tindak lanjut hasil verifikasi portofolio.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:L;');
$write->easyCell('Jika hasil verifikasi potofolio telah memenuhi aturan bukti maka pertanyaan wawancara tidak erlu dilakukan terhadap bukti tersebut.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:L; border:BL;');
$write->easyCell('Tuliskan pencapaian atas setiap kesimpulan pertanyaan wawancara dengan cara mencentang (V) "Ya" atau "Tidak".', 'align:L; border:BR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10, 170}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('No.', 'align:C; valign:M; font-style:B; border:LTBR');
$write->easyCell('Bukti Portofolio', 'align:C; valign:M; font-style:B; border:LTBR');
$write->printRow();
// portofolio
for ($ii = 1; $ii <= 3; $ii++) {
	$write->easyCell($ii.'.', 'align:R; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
	$write->printRow();
}
$write->endTable(5);

$write=new easyTable($pdf, '{10,60,50,30,30}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Daftar Pertanyaan Wawancara', 'align:C; valign:M; font-size:12; colspan:2; rowspan:2; font-style:B; border:LTB');
$write->easyCell('Kesimpulan Jawaban Asesi', 'align:C; valign:M; font-size:12; rowspan:2; font-style:B; border:LTB');
$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:12; colspan:2; font-style:B; border:LTBR');
$write->printRow();
$write->easyCell('Ya', 'align:C; valign:M; font-size:12; font-style:B; border:LTB');
$write->easyCell('Tidak', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->printRow();
for ($i = 1; $i <= 3; $i++) {
	$write->rowStyle('min-height:20');
	$write->easyCell($i.'.', 'align:R; valign:T; font-size:12; border:LTB');
	$write->easyCell('Sesuai dengan bukti : ', 'align:L; valign:T; font-size:12; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTB');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
	$write->printRow();
}
$write->endTable(5);
// Tandatangan Asesi dan Asesor
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$namaasesi=$as['nama'];

$write=new easyTable($pdf, '{30,5,145}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Asesi :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
$write->easyCell('', 'align:L; valign:M; border:LTRB;');
$write->printRow();
// tandatangan Asesi
	$write->easyCell('Tanda tangan
	dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:M; border:LRB;');
	$write->printRow();
// Tandatangan Asesor
$write->easyCell('Asesor :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
		$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell($namaasesor, 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('No. Reg', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell($asr['no_induk'], 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('Tanda tangan
		dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:M; border:LRB;');
		$write->printRow();
$write->endTable(5);
// ----------------------------------------
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,55,50,40}', 'width:180; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();

// FORM IA 10

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
$noku=1;
//while unitkompetensi ==================================================================
while ($unk=$getunitkompetensi->fetch_assoc()){

	$pdf->AddPage();
	$pdf->SetFont('Arial','',10);
	$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
	$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
	$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
	$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

	// kop LSP ======================================================

	//tampilan Form
	$id_wilayah=trim($wil1['nm_wil']);
	$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
	$namalsp=strtoupper($lq['nama']);
	$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
	$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
	$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
	$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

	$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
	//$pdf->Cell(0, 5, '', '0', 1, 'C');
	$pdf->Ln();
	$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
	$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
	$write->easyCell($namalsp, 'align:C; font-size:14;');
	$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
	$write->printRow();
	$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
	$write->printRow();
	$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
	$write->printRow();
	$write->endTable(5);


	//===============================================================

	$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
	$write->easyCell('FR.IA.10. KLARIFIKASI BUKTI PIHAK KETIGA', 'align:L;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
	$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$sqlgetjenistuk="SELECT * FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
	$getjenistuk=$conn->query($sqlgetjenistuk);
	$jnstuk=$getjenistuk->fetch_assoc();
	$write->easyCell($jnstuk['jenis_tuk'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();

		$noasr=1;
		$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
		while ($gas=$getasesor->fetch_assoc()){
			$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
			$asesor=$conn->query($sqlasesor);
			$asr=$asesor->fetch_assoc();
			if (!empty($asr['gelar_depan'])){
				if (!empty($asr['gelar_blk'])){
					$namaasesor=$asr['gelar_depan']." ".$asr['nama'].", ".$asr['gelar_blk'];
				}else{
					$namaasesor=$asr['gelar_depan']." ".$asr['nama'];
				}
			}else{
				if (!empty($asr['gelar_blk'])){
					$namaasesor=$asr['nama'].", ".$asr['gelar_blk'];
				}else{
					$namaasesor=$asr['nama'];
				}
			}
			$noregasesor=$asr['no_induk'];
			$namaasesor=$noasr.'. '.$namaasesor;
			$noregasesor=$noasr.'. '.$noregasesor;

			$noasr++;

		}


	$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();

	$write->endTable(5);

	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
	$write->printRow();
	$write->endTable(0);
	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Lengkapi formulir ini sesuai dengan pertanyaan/pernyataan dalam tabel ini secara seksama.', 'align:L; border:LRB;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{40, 30, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
	$write->easyCell('Unit Kompetensi', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Kode Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['kode_unit'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['judul'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:15');
	$write->easyCell('Nama Pengawas/penyelia/atasan/orang lain di perusahaan :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Tempat kerja :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Alamat :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Telepon :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; colspan:2; border:LTB');
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; border:LTB');
	$write->easyCell('Tdk', 'align:C; valign:M; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi bekerja dengan mempertimbangkan Kesehatan, Keamanan dan Keselamatan Kerja?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi berinteraksi dengan harmonis didalam kelompoknya?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat mengelola tugas-tugas secara bersamaan?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat dengan cepat beradaptasi dengan peralatan dan lingkungan yang baru?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat merespon dengan cepat masalah-masalah yang ada di tempat kerjanya?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah Anda bersedia dihubungi jika verifikasi lebih lanjut dari pernyataan ini diperlukan?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->endTable(5);


	$write=new easyTable($pdf, '{70,120}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	$write->easyCell('Apa hubungan Anda dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Berapa lama Anda bekerja dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Seberapa dekat Anda bekerja dengan asesi di area yang dinilai?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Apa pengalaman teknis dan / atau kualifikasi Anda di bidang yang dinilai? (termasuk asesmen atau kualifikasi pelatihan)', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{120,70}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	$write->easyCell('Secara keseluruhan, apakah Anda yakin asesi melakukan sesuai standar yang diminta oleh unit kompetensi secara konsisten?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Identifikasi kebutuhan pelatihan lebih lanjut untuk asesi:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Ada komentar lain:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Tanda tangan Asesor:', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('Tanggal:', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
	$write->printRow();
	$write->easyCell('Diadopsi dari templat yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang alat asesmen untuk hasil yang berkualitas di VET. 2008', 'align:L; valign:T; font-size:12; colspan:2; font-style:I;');
	$write->printRow();
	$write->endTable(5);

}

//end while unitkompetensi =============================================


$pdf->AliasNbPages();


// FORM IA 11


// FORM AK 01
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
if ($lq['fax']=="" OR $lq['fax']=="-"){
	$telpemail="Telp.: ".$lq['telepon']." Email : ".$lq['email'].", ".$lq['website'];
}else{
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
}
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.01. PERSETUJUAN ASESMEN DAN KERAHASIAAN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{60, 30, 90}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Persetujuan Asesmen ini untuk menjamin bahwa Asesi telah diberi arahan secara rinci tentang perencanaan dan proses asesmen', 'align:L; valign:M; font-size:11; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Skema Sertifikasi
(KKNI/Okupasi/Klaster)', 'align:L; valign:M; font-size:11; rowspan:2; border:LTR;');
$write->easyCell('Judul :', 'align:L; valign:M; font-size:11; border:LTBR;');
$write->easyCell($skemakkni, 'align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();
$write->easyCell('Nomor :', 'align:L; valign:M; font-size:11; border:LTBR;');
$write->easyCell($sq['kode_skema'], 'align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:L; font-size:10; border:LTBR');
$write->easyCell('Mandiri/ Sewaktu/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:L; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:L; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{60, 10, 50, 10, 50}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Bukti yang akan dikumpulkan', 'align:L; valign:M; font-size:11; border:LTBR; rowspan:4');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Verifikasi Portfolio', 'align:L; valign:M; font-size:11; border:TBR;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Reviu Produk', 'align:L; valign:M; font-size:11; border:TBR;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Observasi Langsung', 'align:L; valign:M; font-size:11; border:TBR;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Kegiatan Terstruktur', 'align:L; valign:M; font-size:11; border:TBR;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Pertanyaan Lisan', 'align:L; valign:M; font-size:11; border:TBR;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Pertanyaan Tertulis', 'align:L; valign:M; font-size:11; border:TBR;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
$write->easyCell('Hasil Pertanyaan Wawancara', 'align:L; valign:M; font-size:11; border:TBR;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTB;');
	$ketlainnya='';
$write->easyCell('Lainnya :'.$ketlainnya, 'align:L; valign:M; font-size:11; border:TBR;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{60, 40, 5, 75}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Pelaksanaan asesmen disepakati pada:', 'align:L; valign:M; font-size:11; border:LTBR; rowspan:3');
$write->easyCell('Hari/ Tanggal', 'align:L; valign:M; font-size:11; border:LTB;');
$write->easyCell(':', 'align:L; valign:M; font-size:11; border:TB; ');

$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:TBR; ');
$write->printRow();
$write->easyCell('Waktu', 'align:L; valign:M; font-size:11; border:LTB;');
$write->easyCell(':', 'align:L; valign:M; font-size:11; border:TB; ');
$write->easyCell('', 'align:L; valign:M; font-style:B; font-size:11; border:TBR; ');
$write->printRow();
$write->easyCell('TUK', 'align:L; valign:M; font-size:11; border:LTB;');
$write->easyCell(':', 'align:L; valign:M; font-size:11; border:TB; ');
$write->easyCell('', 'align:L; valign:M; font-style:B;font-size:11; border:TBR; ');
$write->printRow();
$write->endTable(0);



$write=new easyTable($pdf, '{180}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Asesor :', 'align:L;  valign:M; font-style:B; font-size:11; border:LTR;');
$write->printRow();
$write->easyCell('Menyatakan tidak akan membuka hasil pekerjaan yang saya peroleh karena penugasan saya sebagai Asesor dalam pekerjaan Asesmen kepada siapapun atau organisasi apapun selain kepada pihak yang berwenang sehubungan dengan kewajiban saya sebagai Asesor yang ditugaskan oleh LSP.', 'align:L;  valign:M; font-style:I; font-size:11; border:LRB;');
$write->printRow();
$write->easyCell('Asesi :', 'align:L;  valign:M; font-style:B; font-size:11; border:LTR;');
$write->printRow();
$write->easyCell('Saya setuju mengikuti asesmen dengan pemahaman bahwa informasi yang dikumpulkan hanya digunakan untuk pengembangan profesional dan hanya dapat diakses oleh orang tertentu saja.', 'align:L;  valign:M; font-style:I; font-size:11; border:LRB;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{40,5,70,20,45}', 'width:180; align:C; font-family:arial; font-size:10');

$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
		$write->rowStyle('min-height:25');
		$write->easyCell('Tandatangan Asesor', 'align:L; valign:B; font-size:11; border:L;');
		$write->easyCell(':', 'align:L; valign:B; font-size:11;');
		$write->easyCell('', 'align:L; valign:B; font-size:11;');
		$write->easyCell('Tanggal :', 'align:L; valign:B; font-size:11;');
		$write->easyCell('.......................................', 'align:L; valign:B; font-size:11; border:R;');
		$write->printRow();	
// tandatangan Asesi
	$write->rowStyle('min-height:25');
	$write->easyCell('Tandatangan Asesi', 'align:L; valign:B; font-size:11; border:LB;');
	$write->easyCell(':', 'align:L; valign:B; font-size:11; border:B;');
	$write->easyCell('', 'align:L; valign:B; font-size:11; border:B;');
	$write->easyCell('Tanggal :', 'align:L; valign:B; font-size:11; border:B;');
	$write->easyCell('.......................................', 'align:L; valign:B; font-size:11; border:BR;');
	$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

// FORM AK 02

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.02. REKAMAN ASESMEN KOMPETENSI', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/ Sewaktu/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal Asesmen', 'align:L; font-size:10; rowspan:2; border:LTBR');
$write->easyCell('Mulai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Selesai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Beri tanda centang (V) di kolom yang sesuai untuk mencerminkan bukti yang diperoleh untuk menentukan Kompetensi asesi untuk setiap Unit Kompetensi.', 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{76,14,14,28,14,15,14,15}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Unit Kompetensi', 'align:C; valign:M;  font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-1.jpg, w14, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-2.jpg, w14, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-3.jpg, w28, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-4.jpg, w14, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-5.jpg, w15, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-6.jpg, w14, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->easyCell('', 'img:../images/ak02-7.jpg, w15, h35; align:C; valign:M; font-style:B; font-size:10; border:LTBR');
$write->printRow();
$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
//while unitkompetensi ==================================================================
while ($unk=$getunitkompetensi->fetch_assoc()){
	$write->easyCell($unk['judul'], 'align:L; valign:T; font-size:10; border:LTBR');
	// mendapatkan mapa 1
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	$write->printRow();
}
$write->endTable(0);

$write=new easyTable($pdf, '{76,10,25,10,69}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi hasil asesmen', 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:LTB');
		$write->easyCell('Kompeten / ', 'align:L; valign:T; font-size:12; border:TB');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:TB');
		$write->easyCell('Belum kompeten', 'align:L; valign:T; font-size:12; border:TBR');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{76,114}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Tindak lanjut yang dibutuhkan', 'align:L; valign:T; font-style:B; font-size:12; border:LTR');
	$write->easyCell('', 'align:L; rowspan:2; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('(Masukkan pekerjaan tambahan dan asesmen yang diperlukan untuk mencapai kompetensi) ', 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->rowStyle('min-height:20;');
	$write->easyCell('Komentar/ Observasi oleh asesor', 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->easyCell($getk['umpan_balik'], 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
$write->endTable(5);

// Tandatangan Asesi dan Asesor
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

$write=new easyTable($pdf, '{30,5,155}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('Asesi :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
$write->easyCell('', 'align:L; valign:M; border:LTRB;');
$write->printRow();
// tandatangan Asesi
	$write->easyCell('Tanda tangan
	dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:M; border:LRB;');
	$write->printRow();
// Tandatangan Asesor
$write->easyCell('Asesor :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
	// tandatangan Asesor LSP
		$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell($namaasesor, 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('No. Reg', 'align:L; valign:M; border:LTRB;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
		$write->easyCell($asr['no_induk'], 'align:L; valign:M; border:LTRB;');
		$write->printRow();
		$write->easyCell('Tanda tangan
		dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
		$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:M; border:LRB;');
		$write->printRow();
$write->endTable(5);
// ----------------------------------------

$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('LAMPIRAN DOKUMEN:', 'align:L; valign:T; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('1.', 'align:L; valign:T; font-size:12;');
$write->easyCell('Dokumen APL 01 Peserta', 'align:L; valign:T; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; valign:T; font-size:12;');
$write->easyCell('Dokumen APL 02 Peserta', 'align:L; valign:T; font-size:12;');
$write->printRow();
$write->easyCell('3.', 'align:L; valign:T; font-size:12;');
$write->easyCell('Bukti-bukti berkualitas Peserta', 'align:L; valign:T; font-size:12;');
$write->printRow();
$write->easyCell('4.', 'align:L; valign:T; font-size:12;');
$write->easyCell('Tinjauan proses asesmen.', 'align:L; valign:T; font-size:12;');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

// FORM AK 03

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.03. UMPAN BALIK DAN CATATAN ASESMEN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:C; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Sewaktu/ Mandiri/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal Asesmen', 'align:L; font-size:10; rowspan:2; border:LTBR');
$write->easyCell('Mulai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Selesai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$sqlgetak01="SELECT * FROM `asesmen_ak03` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getak01=$conn->query($sqlgetak01);
$jjw=$getak01->fetch_assoc();

$write=new easyTable($pdf, '{110, 15, 15, 50}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Umpan balik dari Asesi (diisi oleh Asesi setelah pengambilan keputusan) :', 'align:L;  valign:M; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('Komponen', 'align:C; valign:M; rowspan:2; font-style:B; font-size:11; border:LTBR;');
$write->easyCell('Hasil', 'align:C; valign:M; colspan:2; font-style:B; font-size:11; border:LTBR;');
$write->easyCell('Catatan/Komentar Asesi', 'align:C;  valign:M; rowspan:2; font-style:B; font-size:11; border:LTBR;');
$write->printRow();
$write->easyCell('Ya', 'align:C; valign:M; font-style:B; font-size:11; border:LTBR;');
$write->easyCell('Tidak', 'align:C;  valign:M; font-style:B; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya mendapatkan penjelasan yang cukup memadai mengenai proses asesmen/uji kompetensi', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK1'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya diberikan kesempatan untuk mempelajari standar kompetensi yang akan diujikan dan menilai diri sendiri terhadap pencapaiannya', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK2'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor memberikan kesempatan untuk mendiskusikan/menegosiasikan metoda, instrumen dan sumber asesmen serta jadwal asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK3'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor berusaha menggali seluruh bukti pendukung yang sesuai dengan latar belakang pelatihan dan pengalaman yang saya miliki', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK4'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya sepenuhnya diberikan kesempatan untuk mendemonstrasikan kompetensi yang saya miliki selama asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK5'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya mendapatkan penjelasan yang memadai mengenai keputusan asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK6'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor memberikan umpan balik yang mendukung setelah asesmen serta tindak lanjutnya', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK7'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor bersama saya mempelajari semua dokumen asesmen serta menandatanganinya', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK8'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya mendapatkan jaminan kerahasiaan hasil asesmen serta penjelasan penanganan dokumen asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK9'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor menggunakan keterampilan komunikasi yang efektif selama asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
$write->easyCell($jjw['catatanK10'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Catatan/komentar lainnya (apabila ada) :
', 'align:L;  valign:T; colspan:4; font-size:11; border:LTBR;');
$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();

// FORM AK 04
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
if ($lq['fax']=="" OR $lq['fax']=="-"){
	$telpemail="Telp.: ".$lq['telepon']." Email : ".$lq['email'].", ".$lq['website'];
}else{
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
}
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.04. BANDING ASESMEN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{60, 30, 90}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Nama Asesi', 'align:L; valign:M; font-size:11; border:LTBR;');
$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR; colspan:2');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; valign:M; font-size:11; border:LTBR;');
$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR; colspan:2');
$write->printRow();
$write->easyCell('Tanggal Asesmen', 'align:L; valign:M; font-size:11; border:LTBR;');
$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR; colspan:2');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{130, 25, 25}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Jawablah dengan Ya atau Tidak pertanyaan-pertanyaan berikut ini :', 'bgcolor:#C6C6C6; align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('YA', 'bgcolor:#C6C6C6; align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('TIDAK', 'bgcolor:#C6C6C6; align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();

$write->easyCell('Apakah Proses Banding telah dijelaskan kepada Anda?', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();
$write->easyCell('Apakah Anda telah mendiskusikan Banding dengan Asesor?', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();
$write->easyCell('Apakah Anda mau melibatkan orang lain membantu Anda dalam Proses Banding?', 'align:L; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->easyCell('', 'align:C; valign:M; font-size:11; font-style:B; border:LTBR;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{50,5,125}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Banding ini diajukan atas Keputusan Asesmen yang dibuat terhadap Skema Sertifikasi
(Kualifikasi/ Klaster/ Okupasi) berikut :', 'align:L; valign:M; font-size:11; colspan:3; border:LTR;');
$write->printRow();
	$write->easyCell('Skema Sertifikasi', 'align:L; valign:M; font-size:11; border:L;');
	$write->easyCell(':', 'align:L; valign:M; font-size:11;');
	$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('No. Skema Sertifikasi', 'align:L; valign:M; font-size:11; border:L;');
	$write->easyCell(':', 'align:L; valign:M; font-size:11;');
	$write->easyCell('', 'align:L; valign:M; font-size:11; font-style:B; border:R;');
	$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{180}', 'width:180; align:C; font-family:arial; font-size:10');
$write->easyCell('Banding ini diajukan atas alasan sebagai berikut :', 'align:L; valign:M; font-size:11; border:LTR;');
$write->printRow();
$write->rowStyle('min-height:25');
$write->easyCell('', 'align:L; valign:M; font-size:11; border:LBR;');

$write->printRow();
$write->easyCell('Anda mempunyai hak mengajukan banding jika Anda menilai proses asesmen tidak sesuai SOP dan tidak memenuhi Prinsip Asesmen.', 'align:L; valign:M; font-size:11; border:LTR;');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{40,5,70,20,45}', 'width:180; align:C; font-family:arial; font-size:10');

$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
// tandatangan Asesi
	$write->rowStyle('min-height:25');
	$write->easyCell('Tandatangan Asesi', 'align:L; valign:B; font-size:11; border:LB;');
	$write->easyCell(':', 'align:L; valign:B; font-size:11; border:B;');
		$write->easyCell('', 'align:L; valign:B; font-size:11; border:B;');
	$write->easyCell('Tanggal :', 'align:L; valign:B; font-size:11; border:B;');
	$write->easyCell('.......................................', 'align:L; valign:B; font-size:11; border:BR;');
	$write->printRow();
	$write->endTable(5);
	//this is the second method
	$write=new easyTable($pdf, '{95,95}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B;');
$write->printRow();
$write->endTable(0);

$pdf->AliasNbPages();

// FORM AK 05
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================
//tampilan Form

$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];
$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
$pdf->Ln();

$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);
//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.05. LAPORAN ASESMEN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Sewaktu/ Mandiri/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,75,15,15,75}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('No.', 'align:C; border:LT; font-style:B; rowspan:2');
$write->easyCell('Nama Asesi', 'align:C; border:LTR; font-style:B; rowspan:2');
$write->easyCell('Rekomendasi', 'align:C; border:TR; font-style:B; colspan:2');
$write->easyCell('Keterangan**', 'align:C; valign:M; rowspan:2; font-style:B; border:TR;');
$write->printRow();
$write->easyCell('K', 'align:C; font-style:B; border:TR;');
$write->easyCell('BK', 'align:C; font-style:B; border:TR;');
$write->printRow();
for ($noas=1; $noas<=10; $noas++){
	$write->rowStyle('min-height:15');
	$write->easyCell($noas.'.', 'align:L; border:LTB; font-style:B;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:B;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TBR;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TBR;');
			$write->easyCell('', 'align:L; valign:T; border:TBR;');
			$write->printRow();
	$noas++;
}
$write->easyCell('** tuliskan Kode dan Judul Unit Kompetensi yang dinyatakan BK bila mengases satu skema', 'font-size:10; align:L; colspan:5');
$write->printRow();
$write->endTable(5);
	$write=new easyTable($pdf, '{90,100}', 'width:190; align:L font-family:arial; font-size:12');
	$write->rowStyle('min-height:15');
	$write->easyCell('Aspek Negatif dan Positif dalam Asesemen', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Pencatatan Penolakan Hasil Asesmen', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Saran Perbaikan :
	(Asesor/Personil Terkait)', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; border:LTBR;');
	$write->printRow();
	$write->endTable(5);
$write=new easyTable($pdf, '{100,30,60}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Catatan:
	', 'align:L; valign:T; border:LTR; font-size:12; font-style:B; rowspan:4');
	$write->easyCell('Asesor:', 'align:L; font-size:12; font-style:B; border:LTBR; colspan:2');
	$write->printRow();
	$write->easyCell('Nama', 'align:L; font-size:12; border:LTBR;');
	$write->easyCell('', 'align:L; font-size:12; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-size:12; border:LTBR;');
	$write->easyCell('', 'align:L; font-size:12; border:LTBR;');
	$write->printRow();
	$write->easyCell('Tanda Tangan/
	Tanggal', 'align:L; font-size:12; border:LTR;');
	// tandatangan asesor
		$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:12; border:LBR;');
	$write->easyCell('', 'align:L; font-size:12; border:LBR;');
	$write->easyCell('', 'align:C; font-size:12; border:LBR;');
	$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();


// FORM AK 06
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');
// kop LSP ======================================================
//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];
$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);
//===============================================================
$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.06. MENINJAU PROSES ASESMEN', 'align:L;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/ Sewaktu/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);
// garis penutup tabel ============
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Penjelasan:', 'align:L; border:LTBR; colspan:2; font-style:B;');
$write->printRow();
$write->easyCell('1.', 'align:L; border:L;');
$write->easyCell('Peninjauan dapat dilakukan oleh lead asesor atau asesor yang melaksanakan asesmen.', 'align:L; border:R;');
$write->printRow();
$write->easyCell('2.', 'align:L; border:L;');
$write->easyCell('Peninjauan dapat dilakukan secara terpadu dalam skema sertifikasi dan / atau peserta kelompok yang homogen.', 'align:L; border:R;');
$write->printRow();
$write->easyCell('3.', 'align:L; border:LB;');
$write->easyCell('Isilah pemenuhan dimensi kompetensi dengan menulis kode rekaman formulir yang membuktikan terpenuhinya dimensi kompetensi', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);
//=================================
$write=new easyTable($pdf, '{5,85,25,25,25,25}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Aspek yang ditinjau', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; colspan:2; bgcolor:#C6C6C6;');
$write->easyCell('Kesesuaian dengan prinsip asesmen', 'align:C; border:LTR; colspan:4; font-style:B; bgcolor:#C6C6C6;');
$write->printRow();
$write->easyCell('Validitas', 'align:C; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
$write->easyCell('Reliabel', 'align:C; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
$write->easyCell('Fleksibel', 'align:C; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
$write->easyCell('Adil', 'align:C; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
$write->printRow();
$write->easyCell('Prosedur asesmen:', 'align:L; border:LTBR; colspan:6');
$write->printRow();
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LTB;');
$write->easyCell('Persiapan asesmen', 'align:L; border:TBR;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LTB;');
$write->easyCell('Implementasi asesmen', 'align:L; border:TBR;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LTB;');
$write->easyCell('Keputusan asesmen', 'align:L; border:TBR;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->easyCell('', 'align:L; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LTB;');
$write->easyCell('Umpan balik asesmen', 'align:L; border:TBR;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->easyCell('', 'align:L; border:LTBR; font-style:BI; bgcolor:#C6C6C6;');
	$write->easyCell('', 'align:L; border:LTBR; font-style:BI;');
$write->printRow();
	$write->rowStyle('min-height:25');
	$write->easyCell('Rekomendasi untuk peningkatan', 'align:L; border:LTRB; colspan:6;');
	$write->printRow();
$write->endTable(5);
//=================================
$write=new easyTable($pdf, '{65,25,25,25,25,25}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Aspek yang ditinjau', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; bgcolor:#C6C6C6;');
$write->easyCell('Pemenuhan dimensi kompetensi', 'align:C; border:LTR; colspan:5; font-style:B; bgcolor:#C6C6C6;');
$write->printRow();
$write->easyCell('Task Skills', 'align:C; valign:M; border:LTR; font-style:I; bgcolor:#C6C6C6; font-size:10');
$write->easyCell('Task Management Skills', 'align:C; valign:M; border:LTR; font-style:I; bgcolor:#C6C6C6; font-size:10');
$write->easyCell('Contingency Management Skills', 'align:C; valign:M; border:LTR; font-style:I; bgcolor:#C6C6C6; font-size:10');
$write->easyCell('Job Role/ Environment Skills', 'align:C; valign:M; border:LTR; font-style:I; bgcolor:#C6C6C6; font-size:10');
$write->easyCell('Transfer Skills', 'align:C; border:LTR; valign:M; font-style:I; bgcolor:#C6C6C6; font-size:10');
$write->printRow();
$write->easyCell('Konsistensi keputusan asesmen', 'align:L; valign:B; border:LTR; font-style:B; font-size:12;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:M; border:LTR; font-style:I;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:M; border:LTR; font-style:I;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:M; border:LTR; font-style:I;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:M; border:LTR; font-style:I;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTR; valign:M; font-style:I;');
$write->printRow();
$write->easyCell('Bukti dari berbagai asesmen diperiksa untuk konsistensi dimensi kompetensi', 'align:L; valign:T; border:LBR; font-size:12');
	$write->easyCell('', 'align:C; valign:M; border:LBR; font-style:I;');
	$write->easyCell('', 'align:C; valign:M; border:LBR; font-style:I;');
	$write->easyCell('', 'align:C; valign:M; border:LBR; font-style:I;');
	$write->easyCell('', 'align:C; valign:M; border:LBR; font-style:I;');
	$write->easyCell('', 'align:C; border:LBR; valign:M; font-style:I;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi untuk peningkatan:', 'align:L; border:LTR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('', 'align:L; border:LBR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{60,60,70}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Nama Lead
	Asesor/Asesor', 'align:L; valign:T; border:LTR; font-size:12; font-style:B;');
	$write->easyCell('Tanggal & Tanda Tangan', 'align:L; font-size:12; font-style:B; border:LTR;');
	$write->easyCell('Komentar', 'align:L; font-size:12; font-style:B; border:LTR;');
	$write->printRow();
	$write->easyCell('', 'align:L; font-size:12; border:LBR;');
		// tandatangan asesor
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
		$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B; border:LBR;');
	$write->easyCell('', 'align:L; font-size:12; border:LBR;');
	$write->printRow();
	// data asesor end
$write->endTable(5);
$pdf->AliasNbPages();


// FORM AK 07
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================
$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR dan BERALASAN', 'align:L;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{50, 20, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('Skema Sertifikasi (KKNI/Okupasi/Klaster)', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('Judul', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($skemakkni, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nomor', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Mandiri/ Sewaktu/ Tempat Kerja', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->endTable(5);
//================================================================================
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; font-size:10; border:LTBR; colspan:2;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LT;');
$write->easyCell('Formulir ini digunakan pada saat pelaksanaan pra asesmen ada asesi yang mempunyai keterbatasan sesuai karakteristik yang dimilikinya sehinga diperlukan penyesuaian yang wajar dan beralasan dan atau ada penyesuaian rencana asesemen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Formulir ini terdiri dari dua bagian yaitu bagian A, jika asesi mempunyai keterbatasan sesuai karakteristik yang dimilikinya dan agian B: penyesuaian rencana asesmen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Coretalah pada tanda * yang tidak sesuai.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V pada kotak [ ] pada kolom potensi asesi', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan berilah tanda V di kotak [ ] yang tersedia dan pilihannya boleh lebih dari satu pilihan disesuiakan kebutuhan.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Formulir ini juga digunakan untuk bagian B, jika rekaman rencana asesmen tervalidasi tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LB;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan dengan***tuliskan penyesuaian yang diperlukan .', 'align:L; font-size:10; border:BR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{40,10,140}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Potensi Asesi', 'align:L; font-size:10; border:LTBR; rowspan:5;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana Kurikulum dan fasilitas praktek mampu telusur terhadap standar kompetensi', 'align:L; font-size:10; border:TR;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana kurikulum belum berbasis kompetensi.', 'align:L; font-size:10; border:R;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya mampu telusur dengan standar kompetensi', 'align:L; font-size:10; border:R;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya belum berbasis kompetensi.', 'align:L; font-size:10; border:R;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:B;');
$write->easyCell('Pelatihan / belajar mandiri atau otodidak.', 'align:L; font-size:10; border:RB;');
$write->printRow();
$write->endTable(5);

$pdf->AddPage();
// Bagian A
$write=new easyTable($pdf, '{10,65,15,20,10,70}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Bagian A. Penyesuaian sesuai karekteristik asesi', 'align:L; font-style:B; colspan:6;');
$write->printRow();
$write->easyCell('No.', 'align:L; border:LTRB; font-style:B; rowspan:2;');
$write->easyCell('Mengidentifikasi Persyaratan Modifikasi dan Kontekstualisasi (karaktersitik asesi):', 'align:L; border:TRB; font-style:B; rowspan:2;');
$write->easyCell('Diperlukan penyesuaian)**', 'align:L; border:TRB; font-style:B; colspan:2;');
$write->easyCell('Keterangan', 'align:C; border:TRB; font-style:B; rowspan:2; colspan:2;');
$write->printRow();
$write->easyCell('Ya', 'align:L; border:TRB; font-style:B;');
$write->easyCell('Tidak', 'align:L; border:TRB; font-style:B;');
$write->printRow();
$write->easyCell('1.', 'align:L; valign:T; border:LTRB; rowspan:6;');
$write->easyCell('Keterbatasan asesi terhadap persyaratan bahasa, literasi, numerasi.', 'align:L; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Memerlukan dukungan pembaca, penerjemah, pelayan, penulis. untuk merekam jawaban asesi.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Melakukan asesmen verbal (gunakan pertanyaan lisan/pertanyaan wawancara) dengan dilengkapi gambar diagram dan bentuk-benbentuk visual.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan Hasil produksi', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Mengunakan Ceklis observasi/ demonstrasi.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('2.', 'align:L; valign:T; border:LTRB; rowspan:3;');
$write->easyCell('Penyediaan dukungan pembaca, penerjemah, pelayan, penulis.', 'align:L; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan pertanyaan lisan dengan dilengkapi gambar diagram dan bentuk-bentuk visual.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan pertanyaan wawancara dengan dilengkapi gambar diagram dan bentuk- bentuk visual.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('3.', 'align:L; valign:T; border:LTRB; rowspan:8;');
$write->easyCell('Penggunaan teknologi adaptif atau peralatan khusus. (Tidak dapat menggunakan teknologi adaptif (misal: mengoperasikan komputer dan printer, peralatan digital dsb).', 'align:L; valign:T; border:TRB; rowspan:8;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:8;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:8;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Ceklis observasi/ demonstrasi Demonstrasi.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan tertulis.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Ceklis verifikasi portofolio.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan dukungan operator komputer.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('4.', 'align:L; valign:T; border:LTRB; rowspan:6;');
$write->easyCell('Pelaksanaan asesmen secara fleksibel karena alasan keletihan atau keperluan pengobatan.', 'align:L; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan juru tulis.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan kamaramen perekam vidio/ audio.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Memperbolehkan periode waktu yang lebih panjang untuk menyelesaikan tugas pekrejaan dalam asesmen.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Melakukan tugas pekerjaan dalam asesmen dengan waktu lebih pendek.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan instruksi-instruksi spesifik pada proyek yang dapat dilakukan pada berbagai tingkatan.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('5.', 'align:L; valign:T; border:LTRB; rowspan:3;');
$write->easyCell('Penyediaan peralatan asesmen berupa braille, audio/ video-tape.', 'align:L; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('6.', 'align:L; valign:T; border:LTRB; rowspan:7;');
$write->easyCell('Penyesuaian tempat fisik/ lingkungan asesmen', 'align:L; valign:T; border:TRB; rowspan:7;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:7;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:7;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan tulis.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Ceklis Verifikasi portofolio.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Ceklis reviu produk.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('7.', 'align:L; valign:T; border:LTRB; rowspan:5;');
$write->easyCell('Pertimbangan umur/ usia lanjut/ gender asesi. (Adanya perbedaan usia dengan asesor yang lebih muda).', 'align:L; valign:T; border:TRB; rowspan:5;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:5;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:5;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan studi kasus/ daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan instrumen asesmen dengan huruf normal jangan terlalu kecil.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan asesor dengan jenis kelamin yang sama dengan asesi.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan instrumen asesmen yang sama walaupun berbeda jenis kelamain (tidak boleh memberi tanda tambahan pada instrumen asesmen yang digunakan dengan tujuan untuk membedakan jenis kelamin).', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->easyCell('8.', 'align:L; valign:T; border:LTRB; rowspan:4;');
$write->easyCell('Pertimbangan budaya/ tradisi/ agama.', 'align:L; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan studi kasus daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan asesor tanpa pertimbangan budaya/ tradisi/ agama.', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
$write->easyCell('Menggunakan instrumen asesmen yang sama walaupun berbeda budaya/ tradisi/ agama).', 'align:L; border:TRB;');
$write->printRow();
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
	$write->easyCell('........................................', 'align:L; border:TRB;');
$write->printRow();
$write->endTable(5);
// Bagian B
$write=new easyTable($pdf, '{10,65,15,20,80}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Bagian B. Penyesuaian rencana asesemen sesuai acuan pembanding ,potensi asesi dan konteks asesi.', 'align:L; font-style:B; colspan:5;');
$write->printRow();
$write->easyCell('Rekaman Rencana Asesmen', 'align:C; border:LTB; font-style:B; colspan:2;');
$write->easyCell('Ya)**', 'align:C; border:LTB; font-style:B;');
$write->easyCell('Tidak)**', 'align:C; border:LTB; font-style:B;');
$write->easyCell('Keputusan Penyesuaian)***', 'align:C; border:LTBR; font-style:B; colspan:2;');
$write->printRow();
$write->easyCell('1.', 'align:L; valign:T; border:LTB; rowspan:6;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi dibuat menggunakan acuan pembanding, minimal standar kompetensi kerja?', 'align:L; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
$write->easyCell('Standar Industri:', 'align:L; border:TR;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:R;');
$write->printRow();
$write->easyCell('SOP (jika ada):', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:R;');
$write->printRow();
$write->easyCell('Regulasi Teknik:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:RB;');
$write->printRow();
$write->easyCell('2.', 'align:L; valign:T; border:LTB; rowspan:4;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan potensi asesi yang akan diujikan?', 'align:L; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
$write->easyCell('Metode asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:R;');
$write->printRow();
$write->easyCell('Instrumen Asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:RB;');
$write->printRow();
$write->easyCell('3.', 'align:L; valign:T; border:LTB; rowspan:4;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan konteks asesi (berdasarkan rekaman APL.01 tervalidasi LSP dan rekaman APL.02 tervalidasi asesi?', 'align:L; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
$write->easyCell('Metode asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:R;');
$write->printRow();
$write->easyCell('Instrumen Asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

//end bagian 2 =============================================
$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('A.', 'align:L; border:LT; font-size:12;');
$write->easyCell('Hasil penyesuaian sesuai karekteristik asesi', 'align:L; font-size:12; border:TR; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('1)', 'align:L; font-size:12;');
$write->easyCell('Acuan Pembanding Asesmen: (tuliskan nama acuan pembanding)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('2)', 'align:L; font-size:12;');
$write->easyCell('Metode Asesmen: (tuliskan nama metode asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('3)', 'align:L; font-size:12;');
$write->easyCell('Instrumen Asesmen: (tuliskan nama formulir instrumen asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
$write->printRow();
$write->easyCell('B.', 'align:L; border:L; font-size:12;');
$write->easyCell('Hasil penyesuaian rencana asesemen sesuai acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:12; border:R; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('1)', 'align:L; font-size:12;');
$write->easyCell('Acuan Pembanding Asesmen: (tuliskan nama acuan pembanding)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('2)', 'align:L; font-size:12;');
$write->easyCell('Metode Asesmen: (tuliskan nama metode asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('3)', 'align:L; font-size:12;');
$write->easyCell('Instrumen Asesmen: (tuliskan nama formulir instrumen asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:LB; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:B;');
	$write->easyCell('', 'align:L; font-size:12; border:RB;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{95,95}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Nama Asesor:', 'align:L; font-size:12; border:LTR;');
	$write->easyCell('Tanggal dan Tanda Tangan Asesor:', 'align:L; font-size:12; border:TR;');
	$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; font-size:12; border:LBR;');
	// tandatangan Asesor LSP
		$write->easyCell('', 'align:C; font-size:12; valign:B; border:BR;');
	$write->printRow();
	$noasr++;

$write->easyCell('Nama Asesi:', 'align:L; font-size:12; border:LTR;');
$write->easyCell('Tanggal dan Tanda Tangan Asesi:', 'align:L; font-size:12; border:TR;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; font-size:12; border:LBR;');
// tandatangan Asesi
	$write->easyCell('', 'align:C; valign:C; font-size:12; border:BR;');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

// FORM MKVA

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->AddFont('FontUTF8','','Arimo-Regular.php'); 
$pdf->AddFont('FontUTF8','B','Arimo-Bold.php');
$pdf->AddFont('FontUTF8','I','Arimo-Italic.php');
$pdf->AddFont('FontUTF8','BI','Arimo-BoldItalic.php');

// kop LSP ======================================================

//tampilan Form
$id_wilayah=trim($wil1['nm_wil']);
$id_wilayah2=trim($wil2['nm_wil']).", ".trim($wil3['nm_wil']);
$namalsp=strtoupper($lq['nama']);
$alamatlsp=$lq['alamat']." ".$lq['kelurahan']." ".$id_wilayah;
$alamatlsp2=$id_wilayah2." Kodepos : ".$lq['kodepos'];
$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];

$alamatlsptampil=$alamatlsp." ".$alamatlsp2." ".$telpemail;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.VA. MEMBERIKAN KONTRIBUSI DALAM VALIDASI ASESMEN', 'align:L;');
$write->printRow();
$write->endTable(5);


$write=new easyTable($pdf, '{30, 70, 30, 60}', 'width:190; align:L; font-style:B; font-family:arial; font-size:11');
$write->rowStyle('min-height:10');
$write->easyCell('Tim Validasi', 'align:L; rowspan:2; border:LTBR');
$write->easyCell('1. ', 'align:L; font-size:11; border:LTBR');
$write->easyCell('Hari/ Tanggal', 'align:L; font-size:11; border:LTBR');

$write->easyCell('', 'align:L; font-size:11; border:LTBR');
$write->printRow();
$write->rowStyle('min-height:10');

$write->easyCell('2. ', 'align:L; font-size:11; border:LTBR');
$write->easyCell('Tempat', 'align:L; font-size:11; border:LTBR');
$write->easyCell('', 'align:L; font-size:11; border:LTBR');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{30, 5, 7, 38, 7, 40, 7, 56}', 'width:190; align:L; font-style:B; font-family:arial; font-size:11');
$write->rowStyle('min-height:10');
$write->easyCell('Periode', 'align:L; valign:M; border:LTBR');
$write->easyCell(':', 'align:C; valign:M; font-size:11; border:LTB');
/* $sqlcekmkva="SELECT * FROM `mkva` WHERE `id_jadwal`='$id_jadwal'";
$cekmkva=$conn->query($sqlcekmkva);
$cmkv=$cekmkva->fetch_assoc(); */

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');
	$write->easyCell('Sebelum Asesmen', 'align:L; valign:M; font-size:11; border:TB');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');
	$write->easyCell('Pada Saat Asesmen', 'align:L; valign:M; font-size:11; border:TB');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');
	$write->easyCell('Setelah Asesmen', 'align:L; valign:M; font-size:11; border:TBR');

$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{30, 5, 155}', 'width:190; align:L; font-family:arial; font-size:12');
$write->rowStyle('min-height:10');
$write->easyCell('Nama Skema', 'align:L; border:LTBR');
$write->easyCell(':', 'align:C; font-size:11; border:LTB');
$write->easyCell($skemakkni, 'align:L; font-style:B; font-size:11; border:TBR');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('Nomor Skema', 'align:L; font-size:11; border:LTBR');
$write->easyCell(':', 'align:C; font-size:11; border:LTB');
$write->easyCell($sq['kode_skema'], 'align:L; font-size:11; border:TBR');
$write->printRow();
$write->endTable(5);


$write=new easyTable($pdf, '{10,7,62,7,50,7,47}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('1', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->easyCell('Menyiapkan proses validasi', 'align:L; colspan:6; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LTBR; rowspan:8; font-style:B;');
$write->easyCell('Tujuan dan fokus validasi', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->easyCell('Konteks validasi', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->easyCell('Pendekatan validasi', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Bagian dari proses penjaminan mutu organisasi', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Internal organisasi', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Panel  asesmen', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Mengantisipasi risiko', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Eksternal organisasi', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Pertemuan moderasi', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Memenuhi persyaratan BNSP', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Proses lisensi/re lisensi', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Mengkaji perangkat asesmen', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Memastikan kesesuaian bukti-bukti', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Dengan kolega asesor', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Acuan pembanding', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Meningkatkan kualitas asesmen', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Kolega dari organisasi pelatihan atau asesmen', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Pengujian lapangan dan uji coba perangkat asesmen', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Mengevaluasi kualitas perangkat asesmen', 'align:L; border:TBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');


	$write->easyCell('.....................................', 'align:L; valign:B; border:TBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Umpan balik dari klien', 'align:L; border:TBR;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');


	$write->easyCell('.....................................', 'align:L; valign:B; border:TBR;');

$write->easyCell('', 'align:L; border:TB;');
$write->easyCell('', 'align:L; border:TBR;');
$write->easyCell('', 'align:L; border:TB;');
$write->easyCell('', 'align:L; border:TBR;');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{10,7,62,7,50,7,47}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('', 'align:L; border:LTR; font-style:B;');
$write->easyCell('Orang yang relevan', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->easyCell('Nama', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->easyCell('Hasil konfirmasi/diskusi tujuan, fokus & konteks', 'align:L; colspan:2; border:LTBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; rowspan:3; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; rowspan:3; border:TBR;');

$write->easyCell('Asesor kompetensi (wajib)', 'align:L; valign:T; rowspan:3; border:TBR;');

	$write->easyCell('1.', 'align:L; colspan:2; border:TBR;');


	$write->easyCell('', 'align:L; colspan:2; border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('2.', 'align:L; colspan:2; border:TBR;');


	$write->easyCell('', 'align:L; colspan:2; border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('3.', 'align:L; colspan:2; border:TBR;');


	$write->easyCell('', 'align:L; colspan:2; border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TBR;');

$write->easyCell('Lead Asesor', 'align:L; border:TBR;');

	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');


	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TBR;');

$write->easyCell('Manager, supervisor', 'align:L; border:TBR;');

	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');


	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TBR;');

$write->easyCell('Tenaga ahli di bidangnya', 'align:L; border:TBR;');

	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');


	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TBR;');

$write->easyCell('Koord. Pelatihan', 'align:L; border:TBR;');

	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');


	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TBR;');

$write->easyCell('Anggota asosiasi industry/profesi', 'align:L; border:TBR;');

	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');


	$write->easyCell('', 'align:L;colspan:2;  border:TBR;');

$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{10,7,83,7,83}', 'width:190; align:L; font-family:arial; font-size:12');
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');
$write->easyCell('Acuan Pembanding :', 'align:L; colspan:2; border:LR; font-style:B;');
$write->easyCell('Dokumen terkait dan bahan-bahan :', 'align:L; colspan:2; border:LR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Standar kompetensi', 'align:L; border:TR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Skema sertifikasi', 'align:L; border:TR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('SOP/IK', 'align:L; border:TR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('SKKNI/SK3/SKI', 'align:L; border:TR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Manual Instruction/book', 'align:L; border:TR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Perangkat asesmen', 'align:L; border:TR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Standar Kinerja', 'align:L; border:TR; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('Peraturan/Pedoman', 'align:L; border:TR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; border:LRB; font-style:B;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');


	$write->easyCell('.....................................', 'align:L; valign:B; border:TRB; font-style:B;');

$write->easyCell('', 'align:L; colspan:2; border:LTRB; font-style:B;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,85,10,85}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('2', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->easyCell('Memberikan kontribusi dalam proses validasi', 'align:L; colspan:3; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('', 'align:L; rowspan:4; border:LTBR; font-style:B;');
$write->easyCell('Keterampilan komunikasi yang digunakan dalam kegiatan validasi :', 'align:L; valign:T; rowspan:4; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('PRO AKTIF', 'align:L; border:TBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');

$write->easyCell('ACTIVE LISTENING', 'align:L; border:TBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');


	$write->easyCell('', 'align:L; border:TBR; font-style:B;');

$write->printRow();
$write->rowStyle('min-height:10');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TB;');


	$write->easyCell('', 'align:L; border:TBR; font-style:B;');

$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,100,10,10,10,10,10,10,10,10}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('No.', 'align:C; border:LTBR; rowspan:3; font-style:B; font-size:12');
$write->easyCell('Aspek-Aspek Dalam Kegiatan Validasi
(Meninjau, Membandingkan, Mengevaluasi)', 'align:C; border:LTBR; rowspan:3; font-style:B;');
$write->easyCell('Pemenuhan Terhadap :', 'align:C; colspan:8; border:LTBR; font-style:B;');
$write->printRow();
$write->easyCell('Aturan Bukti', 'align:C; colspan:4; border:LTBR; font-style:B;');
$write->easyCell('Prinsip Asesmen', 'align:C; colspan:4; border:LTBR; font-style:B;');
$write->printRow();
$write->easyCell('V', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('A', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('T', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('M', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('V', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('R', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('F', 'align:C; border:LTBR; font-style:B;');
$write->easyCell('F', 'align:C; border:LTBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('1.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Proses asesmen', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('2.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Rencana asesmen', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');


	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('3.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Interpretasi standar kompetensi', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('4.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Interpretasi acuan pembanding lainnya', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('5.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Penyeleksian dan penerapan metode asesmen', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('6.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Penyeleksian dan penerapan perangkat asesmen', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('7.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Bukti-bukti yang dikumpulkan', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell('8.', 'align:C; valign:T; border:LTBR;');
$write->easyCell('Proses pengambilan keputusan', 'align:L; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');

$write->printRow();
$write->endTable(5);

$pdf->AddPage();

$write=new easyTable($pdf, '{10,10,85,85}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('3.', 'align:C; border:LTBR; bgcolor:#C6C6C6; font-style:B; font-size:12');
$write->easyCell('Memberikan kontribusi untuk hasil asesmen', 'align:L; border:LTBR; colspan:3; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();

	$write->easyCell('', 'align:C; valign:T; rowspan:5; border:LTBR;');
	$write->easyCell('Temuan-temuan validasi :', 'align:L; valign:T; colspan:2; border:LTBR;');
	$write->easyCell('Rekomendasi-rekomendasi untuk meningkatkan praktek asesmen', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('1.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('2.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('3.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('4.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->endTable(0);


$write=new easyTable($pdf, '{10,10,80,40,50}', 'width:190; align:L; font-family:arial; font-size:12');
$write->rowStyle('min-height:10');

	$write->easyCell('', 'align:C; valign:T; rowspan:6; border:LTBR;');
	$write->easyCell('Rencana Implementasi  perubahan/perbaikan pelaksanaan asesmen :', 'align:L; valign:M; colspan:4; font-style:B; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell('No.', 'align:C; valign:M; border:LTBR;');
	$write->easyCell('Kegiatan Perbaikan sesuai
	Rekomendasi', 'align:C; valign:M; border:LTBR;');
	$write->easyCell('Waktu Penyelesaian', 'align:C; valign:M; border:LTBR;');
	$write->easyCell('Penanggungjawab', 'align:C; valign:M; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('1.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('2.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('3.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('4.', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->endTable(5);


$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FORM-MUK-v2023-Lengkap-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>