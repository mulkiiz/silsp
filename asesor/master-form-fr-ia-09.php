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

//output file pdf
$fileoutputnya="Master-FR-IA-09-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>