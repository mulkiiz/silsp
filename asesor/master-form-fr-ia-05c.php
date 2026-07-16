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
$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell('', 'align:L; font-size:10; border:LTBR');
$write->printRow();
$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
$write->endTable(5);

$write=new easyTable($pdf, '{10,140,20,20}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
$write->printRow();
$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');
$write->printRow();
$write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR');
$write->printRow();
$nopp=1;

// cek apakah ada paket soal
$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
$cekpaketsoal=$conn->query($sqlcekpaketsoal);
$jumpaketsoal=$cekpaketsoal->num_rows;
if($jumpaketsoal>0){
	while($pktslx=$cekpaketsoal->fetch_assoc()){
		$id_paketsoal=$pktslx['id'];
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
			$write->easyCell('', 'align:L; valign:T; font-size:12; border:TRB');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			$write->printRow();
			$nopp++;
		}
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
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:TRB');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				$write->printRow();
				$nopp++;
			}
		}
	}
}

// hitung jumlah soal/jawaban

// dibagi dua kolom

$write->endTable(5);

// umpan balik asesi
$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]'";
$getkeputusan=$conn->query($sqlgetkeputusan);
$getk=$getkeputusan->fetch_assoc();

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');
$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
$write->printRow();
$write->easyCell('', 'align:L; valign:T; border:LBR;');
$write->printRow();
$write->easyCell('Asesi:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
// tandatangan Asesi
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$write->easyCell('', 'align:L; valign:T; border:LTBR;');
$write->printRow();
$write->easyCell('Asesor:', 'align:L; valign:T; border:LTBR; colspan:3;');
$write->printRow();
	$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg.', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:30');
	$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	$write->easyCell('', 'align:L; valign:T; border:LTBR;');
	$write->printRow();
	$noasr++;
$write->endTable(5);
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FR-IA-05C-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>