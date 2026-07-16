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
$write->easyCell('FR.IA.09. PERTANYAAN WAWANCARA', 'align:L;');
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

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
//while unitkompetensi ==================================================================
$write=new easyTable($pdf, '{40, 30, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:10');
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

$write=new easyTable($pdf, '{180}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Setiap pertanyaan harus terkait dengan Elemen', 'align:L; font-style:B;');
$write->printRow();
$write->easyCell('Tuliskan bukti-bukti yang terdapat pada Ceklis Verifikasi Portofolio yang memerlukan wawancara', 'align:L; font-style:I;');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{10, 170}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('No.', 'align:C; valign:M; font-style:B; border:LTBR');
$write->easyCell('Bukti-Bukti Kompetensi', 'align:C; valign:M; font-style:B; border:LTBR');
$write->printRow();
// portofolio
$sqlgetportofolio="SELECT * FROM `asesi_portfolio` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]' AND `id_skemakkni`='$sq[id]' OR `id_asesi`='$_GET[ida]' AND `id_skemakkni`='$sq[id]' ORDER BY `tgl_doc` DESC";
$getportofolio=$conn->query($sqlgetportofolio);
$noprtas=1;
$jumportofolio=$getportofolio->num_rows;
if ($jumportofolio>0){
	while ($prtas=$getportofolio->fetch_assoc()){
		$write->easyCell($noprtas.'.', 'align:R; valign:T; font-size:12; border:LTB');
		$write->easyCell(ucwords($prtas['peran_portfolio']).' '.$prtas['nama_doc'], 'align:L; valign:T; font-size:12; border:LTBR');
		$write->printRow();
		$noprtas++;
	}
}else{
	$ii=1;
	while ($ii<4){
		$write->easyCell($ii.'.', 'align:R; valign:T; font-size:12; font-style:B; border:LTB');
		$write->easyCell('', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
		$write->printRow();
		$ii++;
	}
}
$write->endTable(5);

$write=new easyTable($pdf, '{10,60,50,30,30}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Daftar Pertanyaan Wawancara', 'align:C; valign:M; font-size:12; colspan:2; rowspan:2; font-style:B; border:LTB');
$write->easyCell('Kesimpulan Jawaban Asesi', 'align:C; valign:M; font-size:12; rowspan:2; font-style:B; border:LTB');
$write->easyCell('Rekomendasi', 'align:C; valign:M; font-size:12; colspan:2; font-style:B; border:LTBR');
$write->printRow();
$write->easyCell('K', 'align:C; valign:M; font-size:12; font-style:B; border:LTB');
$write->easyCell('BK', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
$write->printRow();
$sqlgetunitkompetensib2="SELECT * FROM `skema_pertanyaanwawancara` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id_unitkompetensi` ASC";
$getunitkompetensib2=$conn->query($sqlgetunitkompetensib2);
$nopp2a=1;
$nopp2=1;
while ($unkb2=$getunitkompetensib2->fetch_assoc()){
	$write->easyCell($nopp2.'.', 'align:R; valign:T; font-size:12; border:LTB');
	$write->easyCell('Sesuai dengan bukti : No. ....
	'.$unkb2['pertanyaan'], 'align:L; valign:T; font-size:12; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTB');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
	$write->printRow();
	$nopp2++;
	$nopp2a++;
}
$write->endTable(0);

$write=new easyTable($pdf, '{30,75,75}', 'width:180; align:C; font-family:arial; font-size:12');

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

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FR-IA-09-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>