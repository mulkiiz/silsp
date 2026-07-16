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

//output file pdf
$fileoutputnya="Master-FR-AK-02-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>