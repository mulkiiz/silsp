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
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
$id_asesi=addslashes($_GET['ida']);
$id_jadwal=addslashes($_GET['idj']);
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
$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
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
$write->easyCell('FR.IA.05C. LEMBAR JAWABAN PILIHAN GANDA', 'align:L;');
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
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($tgl_cetak, 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($jdq['jam_asesmen'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->endTable(5);

//$write=new easyTable($pdf, '{10,42.5,20,20,5,10,42.5,20,20}', 'width:180; align:C; font-family:arial; font-size:12');
$write=new easyTable($pdf, '{10,140,20,20}', 'width:190; align:C; font-family:arial; font-size:12');
//$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:9; font-size:11;');
$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');
/*$write->easyCell('', 'align:C; font-size:10;');
$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');*/
$write->printRow();
$write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR');
//$write->easyCell('', 'align:C; font-size:10;');
/* $write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR'); */
$write->printRow();
$nopp=1;
//$skortotal=0;
// mendapatkan paket soal
$sqlgettrigersoal="SELECT `id`,`id_paketsoal` FROM `asesi_aksessoal` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `jenis_soal`='FR.IA.05' ORDER BY `id` DESC LIMIT 1";
$gettrigersoal=$conn->query($sqlgettrigersoal);
$jumtriger=$gettrigersoal->num_rows;
if($jumtriger>0){
	$pktslx=$gettrigersoal->fetch_assoc();
	// ===================================== kondisi terdapat paket soal =======================================================
	if (!empty($pktslx['id_paketsoal'])){
		switch($pktslx['id_paketsoal']){
			case "R":
				$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id_skemakkni`='$jd[id_skemakkni]' ORDER BY RAND() LIMIT 1";
				$cekpaketsoal=$conn->query($sqlcekpaketsoal);
				$pkts=$cekpaketsoal->fetch_assoc();
				$id_paketsoal=$pkts['id'];
				$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
			break;
			default:
				$id_paketsoal=$pktslx['id_paketsoal'];
				$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `percobaan`='$id_paketsoal' ORDER BY `id_pertanyaan` ASC";
			break;
		}
	}else{
		$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
	}
}else{
	$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
	$id_paketsoal == NULL;
}
/* $getpertanyaan=$conn->query($sqlgetpertanyaan);
$jumpertanyaan=$getpertanyaan->num_rows; */
$getpertanyaan=$conn->query($sqlgetpertanyaan);
while ($gpp=$getpertanyaan->fetch_assoc()){
	//$sqlgetpertanyaanxx="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_unitkompetensi`='$unkb[id]' AND `percobaan`='$id_paketsoal' AND `jawaban` IS NOT NULL ORDER BY `id_pertanyaan` ASC";
	//$getpertanyaanxx=$conn->query($sqlgetpertanyaanxx);
	//$gppxx=$getpertanyaanxx->fetch_assoc();
	//if (!empty($gpp['id_pertanyaan'])){
		//$sqlambiljawaban="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_unitkompetensi`='$unkb[id]' AND `id_pertanyaan`='$gpp[id]'";
		//$sqlambiljawaban="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp[id_pertanyaan]' AND `percobaan`='$id_paketsoal' ORDER BY `waktu` DESC LIMIT 1";
		//$ambiljawaban=$conn->query($sqlambiljawaban);
		/*$jwbnx=$getpertanyaan->fetch_assoc();
		$sqlgetpertanyaanx="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$gpp[id_pertanyaan]'";
		$getpertanyaanx=$conn->query($sqlgetpertanyaanx);
		$gppx=$getpertanyaanx->fetch_assoc(); */
		
		$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
		/* $pertanyaanx=str_replace("<p>","",$gppx['pertanyaan']);
		$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
		$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
		$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
		$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
		$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5); */
		//switch ($gpp['jawaban']){
			/* default:
				$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			break;
			case "a": */
				$write->easyCell($gpp['jawaban'], 'align:L; valign:T; font-size:12; border:LTBR');
				if($gpp['skor']>0){
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}
			/* break;
			case "b":
				$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
				if($gpp['skor']==1){
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}
			break;
			case "c":
				$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
				if($gpp['skor']==1){
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}
			break;
			case "d":
				$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
				if($gpp['skor']==1){
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}
			break;
			case "e":
				$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
				if($gpp['skor']==1){
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				}
			break;
		} */
		//$write->easyCell('SKOR', 'align:C; valign:T; font-size:12; border:LTBR; font-style:B; colspan:2');
		//$write->easyCell($jwbnx['skor'], 'align:L; valign:T; font-size:12; font-style:B; border:LTRB;');
		//$write->easyCell('', 'align:L; valign:T; font-size:12;');
		//$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
		//$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
		//$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');

		$write->printRow();
		//$skortotal=$skortotal+$jwbnx['skor'];
		$nopp++;
	//}
}

// hitung jumlah soal/jawaban

// dibagi dua kolom

$write->endTable(5);

// umpan balik asesi
$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusan=$conn->query($sqlgetkeputusan);
$getk=$getkeputusan->fetch_assoc();

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');

switch($getk['rekomendasi_ia05']){
	case "K":
		$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan tercapai', 'align:L; valign:T; border:LTR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; border:LBR;');
		$write->printRow();
	break;
	case "BK":
		$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan belum tercapai', 'align:L; valign:T; border:LTR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
		$write->printRow();
		$write->easyCell($getk['umpan_balik_ia05'], 'align:L; valign:T; border:LBR;');
		$write->printRow();
	break;
	default:
		$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
		$write->printRow();
		$write->easyCell('', 'align:L; valign:T; border:LBR;');
		$write->printRow();
	break;
}
$write->easyCell('Asesi:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesi
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-ia-05&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('Asesor:', 'align:L; valign:T; border:LTBR; colspan:3;');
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
	//$noregasesor=$noasr.'. '.$noregasesor;
	$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell($namaasesor, 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg.', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell($noregasesor, 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	// tandatangan Asesor LSP
	$urltandatanganasesor=$iden['url_domain']."/asesor/media.php?module=form-ia-05&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdasesor="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganasesor' ORDER BY `id` DESC";
	$cekttdasesor=$conn->query($sqlcekttdasesor);
	$jumttdasr=$cekttdasesor->num_rows;
	$ttdasr=$cekttdasesor->fetch_assoc();
	if(!empty($ttdasr['file'])){
		$write->easyCell($tgl_cetak, 'img:'.$ttdasr['file'].', h20; align:L; valign:T; border:LTBR;');
	}else{
		$write->easyCell($tgl_cetak, 'align:L; valign:T; border:LTBR;');
	}

	$write->printRow();
	$noasr++;
}
$write->endTable(5);
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-IA-05C-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>