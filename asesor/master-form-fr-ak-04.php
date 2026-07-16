<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
$id_skema=addslashes($_GET['idsk']);

//ini_set('display_errors',1); 
//error_reporting(E_ALL);
ob_start();
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqllsp="SELECT * FROM `lsp` ORDER BY `id` LIMIT 1";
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

//output file pdf
$fileoutputnya="Master-FR-AK-04-BANDING-ASEMEN-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>