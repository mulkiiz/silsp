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
/*$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$_GET[ida]'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();*/
//$sqltambahkolom="ALTER TABLE `asesmen_ak06` ADD `rekomendasi2` TEXT NULL DEFAULT NULL AFTER `trs`";
//$conn->query($sqltambahkolom);
//$sqltambahkolom2="ALTER TABLE `asesmen_ak06` ADD `ts_c` INT(1) NULL DEFAULT NULL AFTER `trs`, ADD `tms_c` INT(1) NULL DEFAULT NULL AFTER `ts_c`, ADD `cms_c` INT(1) NULL DEFAULT NULL AFTER `tms_c`, ADD `jres_c` INT(1) NULL DEFAULT NULL AFTER `cms_c`, ADD `trs_c` INT(1) NULL DEFAULT NULL AFTER `jres_c`;";
//$conn->query($sqltambahkolom2);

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
//output file pdf
$fileoutputnya="Master-FR-AK-06-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>