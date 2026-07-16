<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
$id_asesi=addslashes($_GET['ida']);
$id_jadwal=addslashes($_GET['idj']);

ob_start();
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);
$tgl_cetak1 = tgl_indo($jdq['tgl_asesmen']);
$tgl_cetak2 = tgl_indo($jdq['tgl_asesmen_akhir']);

$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jdq[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqllsp="SELECT * FROM `lsp` WHERE `id`='$tq[lsp_induk]'";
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
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($as['nama'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Tanggal Asesmen', 'align:L; font-size:10; rowspan:2; border:LTBR');
$write->easyCell('Mulai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($tgl_cetak1, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Selesai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($tgl_cetak2, 'align:L; font-size:10; border:LTBR');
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
switch ($jjw['K1']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK1'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya diberikan kesempatan untuk mempelajari standar kompetensi yang akan diujikan dan menilai diri sendiri terhadap pencapaiannya', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K2']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK2'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor memberikan kesempatan untuk mendiskusikan/menegosiasikan metoda, instrumen dan sumber asesmen serta jadwal asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K3']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK3'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor berusaha menggali seluruh bukti pendukung yang sesuai dengan latar belakang pelatihan dan pengalaman yang saya miliki', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K4']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK4'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya sepenuhnya diberikan kesempatan untuk mendemonstrasikan kompetensi yang saya miliki selama asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K5']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK5'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya mendapatkan penjelasan yang memadai mengenai keputusan asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K6']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK6'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor memberikan umpan balik yang mendukung setelah asesmen serta tindak lanjutnya', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K7']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK7'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor bersama saya mempelajari semua dokumen asesmen serta menandatanganinya', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K8']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK8'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Saya mendapatkan jaminan kerahasiaan hasil asesmen serta penjelasan penanganan dokumen asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K9']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK9'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Asesor menggunakan keterampilan komunikasi yang efektif selama asesmen', 'align:L; valign:T; font-size:11; border:LTBR;');
switch ($jjw['K10']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "1":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
	case "0":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	break;
}
$write->easyCell($jjw['catatanK10'], 'align:L;  valign:T; font-size:11; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Catatan/komentar lainnya (apabila ada) :
'.$jjw['catatanL'], 'align:L;  valign:T; colspan:4; font-size:11; border:LTBR;');
$write->printRow();
$write->endTable(5);

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-AK-03-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>