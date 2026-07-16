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

ob_start();
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqllsp="SELECT * FROM `lsp`";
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

$sqlwil1b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$tq[id_wilayah]'";
$wilayah1b=$conn->query($sqlwil1b);
$wil1b=$wilayah1b->fetch_assoc();
$sqlwil2b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1b[id_induk_wilayah]'";
$wilayah2b=$conn->query($sqlwil2b);
$wil2b=$wilayah2b->fetch_assoc();
$sqlwil3b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2b[id_induk_wilayah]'";
$wilayah3b=$conn->query($sqlwil3b);
$wil3b=$wilayah3b->fetch_assoc();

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

//output file pdf
$fileoutputnya="Master-FR-AK-01-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>