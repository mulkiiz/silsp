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
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);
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

//Data Asesmen
$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusan=$conn->query($sqlgetkeputusan);
$getk=$getkeputusan->fetch_assoc();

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
$write->easyCell($tgl_cetak, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Selesai', 'align:L; font-size:10; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($tgl_cetak2, 'align:L; font-size:10; border:LTBR');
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
	$sqlgetmapa1b="SELECT * FROM `asesmen_ak02` WHERE `id_asesi`='$id_asesi' AND `id_unitkompetensi`='$unk[id]' AND `id_jadwal`='$id_jadwal'";
	$getmapa1b=$conn->query($sqlgetmapa1b);
	$gmapa1=$getmapa1b->fetch_assoc();
	if ($gmapa1['CL']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['VP']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['PW']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['DPL']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['DPT']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['CUP']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	if ($gmapa1['Lainnya']=="1"){
		$write->easyCell('', 'img:../images/checkedonly.jpg, w5, h5; align:C; valign:M; font-size:10; border:LTBR');
	}else{
		$write->easyCell('', 'align:C; font-size:10; border:LTBR');
	}
	$write->printRow();
}
$write->endTable(0);

$write=new easyTable($pdf, '{76,10,25,10,69}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi hasil asesmen', 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
switch($getk['keputusanak02_asesor']){
	default:
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:LTB');
		$write->easyCell('Kompeten / ', 'align:L; valign:T; font-size:12; border:TB');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:TB');
		$write->easyCell('Belum kompeten', 'align:L; valign:T; font-size:12; border:TBR');
	break;
	case "R":
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; font-size:12; border:LTB');
		$write->easyCell('Kompeten / ', 'align:L; valign:T; font-size:12; border:TB');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:TB');
		$write->easyCell('Belum kompeten', 'align:L; valign:T; font-size:12; border:TBR');
	break;
	case "NR":
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; font-size:12; border:LTB');
		$write->easyCell('Kompeten / ', 'align:L; valign:T; font-size:12; border:TB');
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; font-size:12; border:TB');
		$write->easyCell('Belum kompeten', 'align:L; valign:T; font-size:12; border:TBR');
	break;

}
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{76,114}', 'width:190; align:L; font-family:arial; font-size:12');
if (!empty($getk['tindak_lanjut_ak02'])){
	$write->easyCell('Tindak lanjut yang dibutuhkan', 'align:L; valign:T; font-style:B; font-size:12; border:LTR');
	$write->easyCell($getk['tindak_lanjut_ak02'], 'align:L; rowspan:2; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('(Masukkan pekerjaan tambahan dan asesmen yang diperlukan untuk mencapai kompetensi) ', 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->rowStyle('min-height:20;');
	$write->easyCell('Komentar/ Observasi oleh asesor', 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->easyCell($getk['umpan_balik'], 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
}else{
	$write->easyCell('Tindak lanjut yang dibutuhkan', 'align:L; valign:T; font-style:B; font-size:12; border:LTR');
	$write->easyCell('', 'align:L; rowspan:2; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('(Masukkan pekerjaan tambahan dan asesmen yang diperlukan untuk mencapai kompetensi) ', 'align:L; valign:T; font-size:12; border:LBR');
	$write->printRow();
	$write->rowStyle('min-height:20;');
	$write->easyCell('Komentar/ Observasi oleh asesor', 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->easyCell($getk['umpan_balik'], 'align:L; valign:T; font-style:B; font-size:12; border:LTBR');
	$write->printRow();
}
$write->endTable(5);

// Tandatangan Asesi dan Asesor
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$namaasesi=$as['nama'];

$write=new easyTable($pdf, '{30,5,155}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('Asesi :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:M; border:LTRB;');
$write->easyCell(':', 'align:L; valign:M; border:LTRB;');
$write->easyCell($namaasesi, 'align:L; valign:M; border:LTRB;');
$write->printRow();
// tandatangan Asesi
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-fr-ak-02&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
if ($jumttdasesi>0){
	$write->easyCell('Tanda tangan
	dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell('', 'img:'.$ttdas['file'].', h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell($tgl_cetak, 'align:L; valign:M; border:LRB;');
	$write->printRow();
}else{
	$write->easyCell('Tanda tangan
	dan tanggal', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell(':', 'align:L; valign:M; border:LTRB; rowspan:2;');
	$write->easyCell('', 'h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
	$write->printRow();
	$write->easyCell('', 'align:L; valign:M; border:LRB;');
	$write->printRow();
}
// Tandatangan Asesor
$write->easyCell('Asesor :', 'align:L; valign:M; border:LTRB; colspan:3');
$write->printRow();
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
	// tandatangan Asesor LSP
	$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ak-02&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.02. FORMULIR REKAMAN ASESMEN KOMPETENSI' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc();
	if ($jumttdadmin>0){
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
		$write->easyCell('', 'img:'.$ttdad['file'].', h20; align:L; valign:T; font-size:10; font-style:B; border:R;');
		$write->printRow();
		$write->easyCell($tgl_cetak, 'align:L; valign:M; border:LRB;');
		$write->printRow();
	}else{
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
	}
	$noasr++;	
}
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
$fileoutputnya="FR-AK-02-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>