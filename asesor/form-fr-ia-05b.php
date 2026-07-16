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

$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.05B. LEMBAR KUNCI JAWABAN PERTANYAAN TERTULIS PILIHAN GANDA', 'align:L;');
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
$sqlgetjenistuk="SELECT * FROM `tuk_jenis` WHERE `id`='$tq[jenis_tuk]'";
$getjenistuk=$conn->query($sqlgetjenistuk);
$jnstuk=$getjenistuk->fetch_assoc();
$write->easyCell($jnstuk['jenis_tuk'], 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->printRow();
$write->endTable(5);
// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
$write=new easyTable($pdf, '{40,10,40,90}', 'width:180; align:L font-family:arial; font-size:10');
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write->easyCell('Kelompok Pekerjaan '.$gtu['judul_pekerjaan'], 'align:L; border:LTBR; rowspan:'.$jumkolomkelker.';');
	$write->easyCell('No.', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->easyCell('Judul Unit', 'align:L; font-size:10; font-style:B; border:TBR;');
	$write->printRow();
	$sqlgetkelkerja="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja=$conn->query($sqlgetkelkerja);
	while ($gelx=$getkelkerja->fetch_assoc()){
		$sqlgetunitnya="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$gelx[id_unitkompetensi]'";
		$getunitnya=$conn->query($sqlgetunitnya);
		$gunt=$getunitnya->fetch_assoc();
		$write->easyCell($noel.'.', 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['kode_unit'], 'align:L; font-size:10; border:TBR;');
		$write->easyCell($gunt['judul'], 'align:L; font-size:10; border:TBR;');
		$write->printRow();
		$noel++;
	}
}
$write->endTable(5);

// kunci jawaban
$noku=1;
$write=new easyTable($pdf, '{10,80,10,80}', 'width:180; align:C; font-family:arial; font-size:12');
$write->easyCell('Kunci Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('No.', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
$write->easyCell('Kunci Jawaban', 'align:C; colspan:3; valign:M; font-size:11; font-style:B; border:LTRB');
//$write->easyCell('No.', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
//$write->easyCell('Kunci Jawaban', 'align:C; valign:M; font-size:11; font-style:B; border:LTRB');
$write->printRow();

// cek apakah ada paket soal
$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
$cekpaketsoal=$conn->query($sqlcekpaketsoal);
$jumpaketsoal=$cekpaketsoal->num_rows;
if($jumpaketsoal>0){
	// cek triger asesor
	$sqlgettrigersoal="SELECT `id`,`id_paketsoal` FROM `asesi_aksessoal` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$sq[id]' AND `id_jadwal`='$id_jadwal' AND `jenis_soal`='FR.IA.05' ORDER BY `id` DESC LIMIT 1";
	$gettrigersoal=$conn->query($sqlgettrigersoal);
	$jumtriger=$gettrigersoal->num_rows;
	if($jumtriger>0){
		$pktslx=$gettrigersoal->fetch_assoc();
		// ===================================== kondisi terdapat paket soal =======================================================
		if (!empty($pktslx['id_paketsoal'])){
			switch($pktslx['id_paketsoal']){
				case "R":
					$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]' ORDER BY RAND() LIMIT 1";
					$cekpaketsoal=$conn->query($sqlcekpaketsoal);
					$pkts=$cekpaketsoal->fetch_assoc();
					$id_paketsoal=$pkts['id'];
				break;
				default:
					$id_paketsoal=$pktslx['id_paketsoal'];
				break;
			}
		}
		// ambil paket soal
		$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
		$cekpaketsoal=$conn->query($sqlcekpaketsoal);
		$pkts=$cekpaketsoal->fetch_assoc();
		$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
		$getsoal2ps=$conn->query($sqlgetsoal2ps);
		// jumlah soal
		// bagi jumlah soal menjadi 2 bagian
		$jumlahsoal=$getsoal2ps->num_rows;
		$hasilbagi=$jumlahsoal/2;
		$nokk2=$nokk+$hasilbagi;
		$nopp=1;
		while ($unkps=$getsoal2ps->fetch_assoc()){
			$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
			$getsoal2=$conn->query($sqlgetsoal2);
			$unk=$getsoal2->fetch_assoc();
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
			$write->easyCell($unk['kunci_jawaban'], 'align:L; valign:T; font-size:12; colspan:3; border:TRB');
			$write->printRow();
			$nopp++;
		}
	}else{
		$write->easyCell('(Asesor belum memilih paket soal)', 'align:L; valign:T; font-size:12; colspan:4; border:TRB');
		$write->printRow();
	}
}else{
	$nopp=1;
	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;
		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTBR');
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:12; colspan:3; border:TRB');
				$write->printRow();
				$nopp++;
			}
		}
	}
}
$write->endTable(5);

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-IA-05B-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>