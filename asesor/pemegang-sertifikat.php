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
$id_jadwal=addslashes($_GET['idj']);
$id_asesi=addslashes($_GET['ida']);

include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf2.php';
include 'fpdf-easytable-master/easyTable.php';
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$namaasesi=ucwords(strtolower($as['nama']));

$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);

$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jdq[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqllsp="SELECT * FROM `lsp`";
$lsp=$conn->query($sqllsp);
$lq=$lsp->fetch_assoc();
$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$jdq[id_skemakkni]'";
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
$sqlgetak01="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$jdq[id_skemakkni]' AND `id_jadwal`='$id_jadwal'";
$getak01=$conn->query($sqlgetak01);
$jjw=$getak01->fetch_assoc();
$sqlgetcert="SELECT * FROM `sertifikat` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getcert=$conn->query($sqlgetcert);
$certx=$getcert->fetch_assoc();
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:10;font-family:arial;');
$write->easyCell('', 'align:C;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:12;font-family:arial;');
$write->easyCell('SURAT PERNYATAAN PEMEGANG SERTIFIKAT', 'align:C;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10, 55, 5, 110}', 'width:180; align:C; font-family:arial; font-size:9');
$write->easyCell('Dengan ini Saya yang bertandatangan di bawah ini:', 'align:L; valign:M; font-size:9; colspan:4;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('Nama Pemegang Sertifikat', 'align:L; valign:M; font-size:9;');
$write->easyCell(':', 'align:L; valign:M; font-size:9;');
$write->easyCell($namaasesi, 'align:L; valign:M; font-size:9; font-style:B;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('Nomor Sertifikat', 'align:L; valign:M; font-size:9;');
$write->easyCell(':', 'align:L; valign:M; font-size:9;');
$write->easyCell($certx['no_blangko'], 'align:L; valign:M; font-size:9; font-style:B;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('Nomor Registrasi', 'align:L; valign:M; font-size:9;');
$write->easyCell(':', 'align:L; valign:M; font-size:9;');
$write->easyCell($certx['no_registrasisertifikat'], 'align:L; valign:M; font-size:9; font-style:B;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{10, 10, 160}', 'width:180; align:C; font-family:arial; font-size:9');
$menyatakan1="Menyatakan bersedia memenuhi ketentuan-ketentuan yang disyaratkan oleh ".$namalsp.", sebagai berikut.";
$write->easyCell($menyatakan1, 'align:L; valign:M; font-size:9; colspan:3;');
$write->printRow();
$write->easyCell('I.', 'align:L; valign:T; font-size:9; font-style:B;');
$write->easyCell('Penggunaan Sertifikat, Logo, dan Penanda', 'align:L; valign:T; font-size:9; font-style:B; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('1.1.', 'align:L; valign:T; font-size:9;');
$write->easyCell('Pemegang Sertifikat dapat menggunakan sertifikat, logo, dan penanda pada bidang pekerjaan dan kualifikasi / kompetensi  yang tercantum pada sertifikat.', 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('1.2.', 'align:L; valign:T; font-size:9;');
$write->easyCell('Pemegang Sertifikat dapat menggandakan dan memberikan salinan sertifikat kepada pihak lain untuk kepentingan yang berkaitan dengan bidang pekerjaan dan kualifikasi / kompetensi yang tercantum pada sertifikat.', 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('1.3.', 'align:L; valign:T; font-size:9;');
$menyatakan13="Pemegang Sertifikat tidak diperkenankan menggunakan sertifikat, logo, dan penanda dengan cara yang tidak sesuai, tidak dapat dipertanggungjawabkan, atau dapat mencemarkan nama baik ".$namalsp.", serta apabila sertifikat telah berakhir masa berlakunya, sedang dibekukan, atau telah dicabut.";
$write->easyCell($menyatakan13, 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('II.', 'align:L; valign:T; font-size:9; font-style:B;');
$write->easyCell('Pemeliharaan Sertifikasi (Survailen) dan Sertifikasi Ulang', 'align:L; valign:T; font-size:9; font-style:B; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('2.1.', 'align:L; valign:T; font-size:9;');
$menyatakan21="Untuk memastikan terpeliharanya kompetensi, Pemegang Sertifikat wajib mengikuti program pemeliharaan sertifikasi (survailen) yang ditetapkan ".$namalsp." yang akan dimulai pada bulan ke-15 setelah tanggal terbit sertifikat.";
$write->easyCell($menyatakan21, 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('2.2.', 'align:L; valign:M; font-size:9;');
$write->easyCell('Untuk memperpanjang masa berlaku sertifikat, Pemegang Sertifikat dapat melakukan uji kompetensi melalui LSP P3 yang relevan, minimal 2 (dua) bulan sebelum berakhirnya masa berlaku sertifikat.', 'align:L; valign:M; font-size:9;');
$write->printRow();
$write->easyCell('III.', 'align:L; valign:T; font-size:9; font-style:B;');
$write->easyCell('Pembekuan dan Pencabutan Sertifikat', 'align:L; valign:T; font-size:9; font-style:B; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('3.1.', 'align:L; valign:T; font-size:9;');
$menyatakan31="Apabila Pemegang Sertifikat tidak memenuhi ketentuan-ketentuan yang disebutkan pada Bagian I dan II, maka ".$namalsp." dapat menerbitkan Surat Pembekuan Sertifikat";
$write->easyCell($menyatakan31, 'align:L; valign:M; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('3.2.', 'align:L; valign:T; font-size:9;');
$menyatakan32=$namalsp." akan menerbikan Surat Pengaktifan Kembali Sertifikat setelah Pemegang Sertifikat dinilai berhasil melakukan tindakan perbaikan dalam batas waktu yang ditetapkan ".$namalsp.".";
$write->easyCell($menyatakan32, 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('3.3.', 'align:L; valign:T; font-size:9;');
$menyatakan33="Apabila Pemegang Sertifikat dinilai gagal dalam melakukan tindakan perbaikan, maka ".$namalsp." dapat menerbitkan Surat Pencabutan Sertifikat. Pemegang Sertifikat diwajibkan mengembalikan sertifikat yang telah dicabut kepada ".$namalsp.".";
$write->easyCell($menyatakan33, 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->easyCell('', 'align:L; valign:M; font-size:9;');
$write->easyCell('3.4.', 'align:L; valign:T; font-size:9;');
$menyatakan34="Perihal pembekuan dan pencabutan sertifikat tersebut dapat dipublikasikan pada website ".$namalsp.".";
$write->easyCell($menyatakan34, 'align:L; valign:T; font-size:9;');
$write->printRow();
$write->endTable(5);

$tanggal = $jdq['tgl_asesmen'];
$day = date('D', strtotime($tanggal));
$dayList = array(
	'Sun' => 'Minggu',
	'Mon' => 'Senin',
	'Tue' => 'Selasa',
	'Wed' => 'Rabu',
	'Thu' => 'Kamis',
	'Fri' => 'Jumat',
	'Sat' => 'Sabtu'
);
$tahunnya0=date("Y-m-d");
$tahunnya=tgl_indo($tahunnya0);
$jadwal = $dayList[$day].", ".$tgl_cetak;
$jamasesmen = "Pukul ".$jdq['jam_asesmen']." - ";

$write=new easyTable($pdf, '{40,5,40,20,75}', 'width:180; align:C; font-family:arial; font-size:9');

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
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=pemegangcert&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='SURAT PERNYATAAN PEMEGANG SERTIFIKAT' AND `penandatangan`='$namaasesi' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
$tglttdasesi=tgl_indo($ttdas['tanggal_asesittd']);
if ($jumttdasesi>0){
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:R; valign:B; font-size:9;');
	$write->easyCell($namakotax.', '.$tahunnya, 'align:L; valign:T; font-size:9;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'img:'.$ttdas['file'].', h20; align:C; valign:T; font-size:9; font-style:B;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell($namaasesi, 'align:L; valign:B; font-size:9; font-style:B;');
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:L; valign:B; font-size:9;');
	$write->easyCell('', 'align:R; valign:B; font-size:9;');
	$write->easyCell($namakotax.', '.$tahunnya, 'align:L; valign:B; font-size:9;');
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
	$write->easyCell($namaasesi, 'align:L; valign:B; font-size:9; font-style:B;');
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
$fileoutputnya="Pernyataan-Pemegang-Sertifikat-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>