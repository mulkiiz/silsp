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
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$id_jadwal'";
$getasesmen=$conn->query($sqlgetasesmen);
$gasm=$getasesmen->fetch_assoc();

$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);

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
$write->easyCell('FR.IA.10. KLARIFIKASI BUKTI PIHAK KETIGA', 'align:L;');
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
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($tgl_cetak, 'align:L; font-size:10; border:LTBR');
$write->printRow();

$write->endTable(5);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Lengkapi formulir ini sesuai dengan pertanyaan/pernyataan dalam tabel ini secara seksama.', 'align:L; border:LRB;');
$write->printRow();
$write->endTable(5);
// unitkompetensi ==================================================================
$write=new easyTable($pdf, '{40, 30, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
$noku=1;
while ($unk=$getunitkompetensi->fetch_assoc()){
	$write->easyCell('Unit Kompetensi', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Kode Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['kode_unit'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['judul'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();

}
$write->endTable(5);
//end unitkompetensi =============================================
$sqlcekgetak01="SELECT * FROM `asesmen_ia10` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$gasm[id]'";
$cekgetak01=$conn->query($sqlcekgetak01);
$cekak01=$cekgetak01->num_rows;

if($cekak01>0){
	$jjw=$cekgetak01->fetch_assoc();
	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Nama Pengawas/penyelia/atasan/orang lain di perusahaan :', 'align:L; valign:T; font-size:12; border:LTR');
	$write->printRow();
	$write->easyCell($jjw['nama_dikonfirmasi'], 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->easyCell('Tempat kerja :', 'align:L; valign:T; font-size:12; border:LTR');
	$write->printRow();
	$write->easyCell($jjw['tempat_kerja'], 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->easyCell('Alamat :', 'align:L; valign:T; font-size:12; border:LTR');
	$write->printRow();
	$write->easyCell($jjw['alamat'], 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->easyCell('Telepon :', 'align:L; valign:T; font-size:12; border:LTR');
	$write->printRow();
	$write->easyCell($jjw['telepon'], 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; colspan:2; border:LTB');
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; border:LTB');
	$write->easyCell('Tdk', 'align:C; valign:M; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi bekerja dengan mempertimbangkan Kesehatan, Keamanan dan Keselamatan Kerja?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p1']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi berinteraksi dengan harmonis didalam kelompoknya?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p2']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat mengelola tugas-tugas secara bersamaan?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p3']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat dengan cepat beradaptasi dengan peralatan dan lingkungan yang baru?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p4']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat merespon dengan cepat masalah-masalah yang ada di tempat kerjanya?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p5']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah Anda bersedia dihubungi jika verifikasi lebih lanjut dari pernyataan ini diperlukan?', 'align:L; valign:T; font-size:12; border:TBR');
	switch ($jjw['p6']){
		case 1:
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		case 0:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
		default:
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
		break;
	}
	$write->endTable(5);


	$write=new easyTable($pdf, '{70,120}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Apa hubungan Anda dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell($jjw['p7'], 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Berapa lama Anda bekerja dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell($jjw['p8'], 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Seberapa dekat Anda bekerja dengan asesi di area yang dinilai?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell($jjw['p9'], 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Apa pengalaman teknis dan / atau kualifikasi Anda di bidang yang dinilai? (termasuk asesmen atau kualifikasi pelatihan)', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell($jjw['p10'], 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{120,70}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Secara keseluruhan, apakah Anda yakin asesi melakukan sesuai standar yang diminta oleh unit kompetensi secara konsisten?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell($jjw['sesuai_standar'], 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Identifikasi kebutuhan pelatihan lebih lanjut untuk asesi:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell($jjw['kebutuhan_pelatihan'], 'align:L; valign:T; font-size:12; colspan:2; border:LBR');
	$write->printRow();
	$write->easyCell('Ada komentar lain:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell($jjw['komentar'], 'align:L; valign:T; font-size:12; colspan:2; border:LBR');
	$write->printRow();
	$write->easyCell('Tanda tangan Asesor:', 'align:L; valign:T; font-size:12; font-style:B; border:LT');
	$write->easyCell('Tanggal:', 'align:C; valign:T; font-size:12; font-style:B; border:LTR');
	$write->printRow();
	// Tandatangan Asesi dan Asesor
	$sqlidentitas="SELECT * FROM `identitas`";
	$identitas=$conn->query($sqlidentitas);
	$iden=$identitas->fetch_assoc();
	$namaasesi=$as['nama'];

	// tandatangan Asesor LSP
	$noasr=1;
	$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal' ORDER BY `id` ASC");
	$jumasesornya=$getasesor->num_rows;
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
		$namaasesor=$noasr.'. '.$namaasesor;
		// tanda tangannya
		$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ia-10&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
		$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.10. KLARIFIKASI BUKTI PIHAK KETIGA' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
		$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
		$jumttdadmin=$cekttdadminapl01->num_rows;
		$ttdad=$cekttdadminapl01->fetch_assoc();
		if ($jumttdadmin>0){
			$write->rowStyle('min-height:30');
			$write->easyCell($asr['nama'], 'img:'.$ttdad['file'].', h20; align:C; valign:B; font-size:10; font-style:B; border:LB');
			$write->easyCell($tgl_cetak, 'align:C; valign:M; font-size:12; font-style:B; border:LBR');
			$write->printRow();
		}else{
			$write->rowStyle('min-height:30');
			$write->easyCell($asr['nama'], 'align:C; valign:B; font-size:10; font-style:B; border:LB');
			$write->easyCell('', 'align:C; valign:M; font-size:12; font-style:B; border:LBR');
			$write->printRow();
		}
	}
	$write->easyCell('Diadopsi dari templat yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang alat asesmen untuk hasil yang berkualitas di VET. 2008', 'align:L; valign:T; font-size:12; colspan:2; font-style:I;');
	$write->printRow();
	$write->endTable(5);
}else{
	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:15');
	$write->easyCell('Nama Pengawas/penyelia/atasan/orang lain di perusahaan :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Tempat kerja :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:15');
	$write->easyCell('Alamat :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Telepon :', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; colspan:2; border:LTB');
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; border:LTB');
	$write->easyCell('Tdk', 'align:C; valign:M; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi bekerja dengan mempertimbangkan Kesehatan, Keamanan dan Keselamatan Kerja?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi berinteraksi dengan harmonis didalam kelompoknya?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat mengelola tugas-tugas secara bersamaan?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat dengan cepat beradaptasi dengan peralatan dan lingkungan yang baru?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah asesi dapat merespon dengan cepat masalah-masalah yang ada di tempat kerjanya?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->easyCell('-', 'align:C; valign:T; font-size:12; border:LTB');
	$write->easyCell('Apakah Anda bersedia dihubungi jika verifikasi lebih lanjut dari pernyataan ini diperlukan?', 'align:L; valign:T; font-size:12; border:TBR');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
	$write->printRow();
	$write->endTable(5);


	$write=new easyTable($pdf, '{70,120}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	$write->easyCell('Apa hubungan Anda dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Berapa lama Anda bekerja dengan asesi?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Seberapa dekat Anda bekerja dengan asesi di area yang dinilai?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Apa pengalaman teknis dan / atau kualifikasi Anda di bidang yang dinilai? (termasuk asesmen atau kualifikasi pelatihan)', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{120,70}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	$write->easyCell('Secara keseluruhan, apakah Anda yakin asesi melakukan sesuai standar yang diminta oleh unit kompetensi secara konsisten?', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Identifikasi kebutuhan pelatihan lebih lanjut untuk asesi:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Ada komentar lain:', 'align:L; valign:T; font-size:12; colspan:2; font-style:B; border:LTBR');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Tanda tangan Asesor:', 'align:L; valign:T; font-size:12; font-style:B; border:LTB');
	$write->easyCell('Tanggal:', 'align:C; valign:T; font-size:12; font-style:B; border:LTBR');
	$write->printRow();
	$write->easyCell('Diadopsi dari templat yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang alat asesmen untuk hasil yang berkualitas di VET. 2008', 'align:L; valign:T; font-size:12; colspan:2; font-style:I;');
	$write->printRow();
	$write->endTable(5);

}


// cek lisensi paperless
$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='PAPERLESS'";
$cekparameter=$conn->query($sqlcekparameter);
$cprm=$cekparameter->fetch_assoc();
$ttdpaperless=$cprm['aktif'];
if($ttdpaperless=='Y'){
	//memanggil library QR Code
	require_once("../phpqrcode/qrlib.php");

	$qrcodetext="http://".$iden['url_domain']."/signed.php?id=$ttdas[id]";
	$qrcodetext2="http://".$iden['url_domain']."/signed.php?id=$ttdad[id]";

	//create a QR Code and save it as a png image file named generateqr.png
	QRcode::png($qrcodetext,"../foto_tandatangan/generateqr.png");
	QRcode::png($qrcodetext2,"../foto_tandatangan/generateqr2.png");

	//this is the second method
	$write=new easyTable($pdf, '{95,95}', 'width:190; align:L; font-family:arial; font-size:12');
	if (!empty($ttdas['id'])){
		$write->easyCell('', 'img:../foto_tandatangan/generateqr.png, h20; align:L; valign:T; font-size:10; font-style:B;');
	}else{
		$write->easyCell('', 'align:L; valign:T; font-size:10; font-style:B;');
	}
	if (!empty($ttdad['id'])){
		$write->easyCell('', 'img:../foto_tandatangan/generateqr2.png, h20; align:R; valign:T; font-size:10; font-style:B;');
	}else{
		$write->easyCell('', 'align:R; valign:T; font-size:10; font-style:B;');
	}
	$write->printRow();
	$write->endTable(0);
}

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-IA-10-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>