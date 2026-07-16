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
$id_asesi=addslashes($_GET['ida']);

include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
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

/* $sqlwil1b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$tq[id_wilayah]'";
$wilayah1b=$conn->query($sqlwil1b);
$wil1b=$wilayah1b->fetch_assoc();
$sqlwil2b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1b[id_induk_wilayah]'";
$wilayah2b=$conn->query($sqlwil2b);
$wil2b=$wilayah2b->fetch_assoc();
$sqlwil3b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2b[id_induk_wilayah]'";
$wilayah3b=$conn->query($sqlwil3b);
$wil3b=$wilayah3b->fetch_assoc(); */


$pdf=new exFPDF();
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
// mendapatkan data isian MAPA 01 ================================================
if (!empty($_GET['kand'])){
	$getskemamapa1content="SELECT * FROM `skema_mapa1a23` WHERE `id_skemakkni`='$id_skema' AND `profil_kandidat`='$_GET[kand]'";
}else{
	$getskemamapa1content="SELECT * FROM `skema_mapa1a23` WHERE `id_skemakkni`='$id_skema'";
}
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

/* $write->easyCell('Sertifikasi Ulang', 'align:L; font-size:10; border:R; colspan:5;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:10; border:LR');
$write->easyCell('', 'align:L; font-size:10; border:LR');
if ($smapa1['tujuan']=="3"){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:L;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:L;');
} */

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
		$sqlgetskemamapa1b="SELECT * FROM `skema_mapa1b23` WHERE `id_skemakkni`='$id_skema' AND `profil_kandidat`='$_GET[kand]' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_unitkompetensi`='$gelx2[id_unitkompetensi]' ORDER BY `id` ASC";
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
$urldokumennyaMSR="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$_GET['kand']."&idsk=".$sq['id'];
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
	$tglttdnyaa=tgl_indo($ttdasa['waktu']);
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
	$tglttdnyab=tgl_indo($ttdasb['waktu']);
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
	$tglttdnya1=tgl_indo($ttdas['waktu']);
	if($jumttdasesi>0){
		$write->easyCell($tglttdnya1, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen=$conn->query($sqlcekttdspesimen);
		$jumttdspc=$cekttdspesimen->num_rows;
		$ttdspc=$cekttdspesimen->fetch_assoc();
		if($jumttdspc>0){
			$write->easyCell($tglttdnya1, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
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
	$tglttdnya2=tgl_indo($ttdas2['waktu']);
	if($jumttdasesi2>0){
		$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
		$jumttdspc2=$cekttdspesimen2->num_rows;
		$ttdspc2=$cekttdspesimen2->fetch_assoc();
		if($jumttdspc2>0){
			$write->easyCell($tglttdnya2, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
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

//output file pdf
$fileoutputnya="FR-MAPA-01-v2023-".$skemakkni."-(kandidat-".$_GET['kand'].")-versi-2023.pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>