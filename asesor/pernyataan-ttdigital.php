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
$id_asesi=addslashes($_GET['ida']);

include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf2.php';
include 'fpdf-easytable-master/easyTable.php';
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$namaasesi=ucwords(strtolower($as['nama']));

$sqllsp="SELECT * FROM `lsp`";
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
$write->easyCell($namalsp, 'align:C; font-size:12;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:9;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:10;font-family:arial;');
$write->easyCell('', 'align:C;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:12;font-family:arial;');
$write->easyCell('SURAT PERNYATAAN PERSETUJUAN
PENGGUNAAN SPESIMEN TANDA TANGAN', 'align:C;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10, 55, 5, 110}', 'width:180; align:C; font-family:arial; font-size:11');
$write->easyCell('Dengan ini Saya yang bertandatangan di bawah ini:', 'align:L; valign:M; font-size:11; colspan:4;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:11;');
$write->easyCell('Nama', 'align:L; valign:M; font-size:11;');
$write->easyCell(':', 'align:L; valign:M; font-size:11;');
$write->easyCell($namaasesi, 'align:L; valign:M; font-size:11; font-style:B;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:11;');
$write->easyCell('NIK / No. KTP', 'align:L; valign:M; font-size:11;');
$write->easyCell(':', 'align:L; valign:M; font-size:11;');
$write->easyCell($as['no_ktp'], 'align:L; valign:M; font-size:11; font-style:B;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{10, 10, 160}', 'width:180; align:C; font-family:arial; font-size:11');
$menyatakan1="Dengan ini menyatakan bahwa saya memberikan persetujuan kepada ".$namalsp." untuk menggunakan spesimen tanda tangan saya sebagaimana tercantum pada dokumen resmi, untuk keperluan pengisian dan validasi formulir elektronik maupun dokumen lainnya dalam aplikasi Sistem Informasi ".$namalsp.".";
$write->easyCell($menyatakan1, 'align:L; valign:M; font-size:11; colspan:3;');
$write->printRow();
$menyatakan2="Pernyataan ini dibuat dengan sebenar-benarnya dan tanpa paksaan dari pihak manapun. Apabila di kemudian hari terdapat ketidaksesuaian data atau penyalahgunaan, saya bersedia bertanggung jawab sesuai dengan ketentuan yang berlaku.";
$write->easyCell($menyatakan2, 'align:L; valign:M; font-size:11; colspan:3;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{40,5,40,20,75}', 'width:180; align:C; font-family:arial; font-size:11');

$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$namakota0=trim($wil2['nm_wil']);
$namakota=ucwords(strtolower($namakota0));
switch ($namakota){
	default:
		$namakotax=$namakota;
	break;
	case "Kota Adm. Jakarta Utara":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Selatan":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Timur":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Barat":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Pusat":
		$namakotax="Jakarta";
	break;
}

// tandatangan Asesi
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=pernyataanttdigital&amp;ida=".$id_asesi;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='SURAT PERNYATAAN PENGGUNAAN TANDATANGAN DIGITAL' AND `penandatangan`='$namaasesi' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
$tglttdasesi=tgl_indo($ttdas['tanggal_asesittd']);
if ($jumttdasesi>0){
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:R; valign:B; font-size:9;');
	$write->easyCell($namakotax.', '.$tahunnya, 'align:L; valign:T; font-size:11;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'img:'.$ttdas['file'].', h20; align:C; valign:T; font-size:11; font-style:B;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell($namaasesi, 'align:L; valign:B; font-size:11; font-style:B;');
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:R; valign:B; font-size:9;');
	$write->easyCell($namakotax.', '.$tahunnya, 'align:L; valign:B; font-size:11;');
	$write->printRow();
	$write->rowStyle('min-height:28');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:R; valign:B; font-size:9;');
	$write->easyCell('materai 10.000', 'align:L; valign:M; font-size:7; font-style:I;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell($namaasesi, 'align:L; valign:B; font-size:11; font-style:B;');
	$write->printRow();
}

$write->endTable(5);
//memanggil library QR Code
require_once("../phpqrcode/qrlib.php");

$qrcodetext="http://".$iden['url_domain']."/signed.php?id=$ttdas[id]";
$qrcodetext2="http://".$iden['url_domain']."/signed.php?id=$ttdad[id]";

//create a QR Code and save it as a png image file named generateqr.png
QRcode::png($qrcodetext,"../foto_tandatangan/generateqr.png");
QRcode::png($qrcodetext2,"../foto_tandatangan/generateqr2.png");

//this is the second method
/* $write=new easyTable($pdf, '{95,95}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('', 'align:L; valign:T; font-size:9; font-style:B;');
if (!empty($ttdad['id'])){
	$write->easyCell('', 'img:../foto_tandatangan/generateqr2.png, h20; align:R; valign:T; font-size:9; font-style:B;');
}else{
	$write->easyCell('', 'align:R; valign:T; font-size:9; font-style:B;');
}
$write->printRow();
$write->endTable(0); */

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Pernyataan-Tandatangan-Digital-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>