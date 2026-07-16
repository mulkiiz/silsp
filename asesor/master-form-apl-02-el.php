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
$id_skemakkni=addslashes($_GET['idsk']);
$sqllsp="SELECT * FROM `lsp`";
$lsp=$conn->query($sqllsp);
$lq=$lsp->fetch_assoc();
$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$id_skemakkni'";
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
$write->easyCell('FR.APL.02. ASESMEN MANDIRI', 'align:L;');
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
$write->endTable(5);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('PANDUAN ASESMEN MANDIRI', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->easyCell('Instruksi:', 'align:L; border:LR; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Baca setiap pertanyaan di kolom sebelah kiri', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Beri tanda centang (V) pada kotak jika Anda yakin dapat melakukan tugas yang dijelaskan', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Isi kolom di sebelah kanan dengan menuliskan bukti yang relevan Anda miliki untuk menunjukkan bahwa anda melakukan pekerjaan.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
$noku=1;
//while unitkompetensi ==================================================================
while ($unk=$getunitkompetensi->fetch_assoc()){

	$write=new easyTable($pdf, '{30,25,5,130}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Unit Kompetensi '.$noku, 'align:L; border:LTBR; font-style:B; bgcolor:#DFDFDF; rowspan:2;');
	$write->easyCell('Kode Unit', 'align:L; border:LTBR; font-style:B; bgcolor:#DFDFDF;');
	$write->easyCell(':', 'align:C; border:LTBR; font-style:B; bgcolor:#DFDFDF;');
	$write->easyCell($unk['kode_unit'], 'align:L; border:TRB; font-style:B; bgcolor:#DFDFDF;');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; border:LTBR; font-style:B; bgcolor:#DFDFDF;');
	$write->easyCell(':', 'align:C; border:LTBR; font-style:B; bgcolor:#DFDFDF;');
	$write->easyCell($unk['judul'], 'align:L; border:TRB; font-style:B; bgcolor:#DFDFDF;');
	$write->printRow();
	$write->endTable(0);
	$write=new easyTable($pdf, '{120,10,10,50}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Dapatkah Saya .......................?', 'align:L; border:LTBR; font-style:B;');
	$write->easyCell('K', 'align:C; border:TRB; font-style:B;');
	$write->easyCell('BK', 'align:C; border:TRB; font-style:B;');
	$write->easyCell('Bukti yang relevan', 'align:C; border:TRB; font-style:B;');
	$write->printRow();
	$write->endTable(0);
	
	//while elemen
	$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
	$getelemen=$conn->query($sqlgetelemen);
	$noel=1;
	while ($el=$getelemen->fetch_assoc()){
		// hitung rowspan berdasarkan KUK elemen
		$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
		$getkriteria=$conn->query($sqlgetkriteria);
		$jumkukelemen0=$getkriteria->num_rows;
		$jumkukelemen=$jumkukelemen0+2;// 2 = judul elemen dan heading kriteria
		$write=new easyTable($pdf, '{10,10,100,10,10,50}', 'width:190; align:L; font-family:arial; font-size:12');
		$elemen=$el['elemen_kompetensi'];
		$write->easyCell($noel.'.', 'align:L; border:LT; font-style:B;');
		$write->easyCell('Elemen :'.$elemen, 'align:L; border:LTR; font-style:B; colspan:2;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
			$catatanbuktinya='';
		$write->easyCell($catatanbuktinya, 'align:L; valign:T; rowspan:'.$jumkukelemen.'; border:TR;');
		$write->printRow();
		//judul kriteria
		$write->easyCell('', 'align:L; border:LR; font-style:B;');
		$write->easyCell('Kriteria Unjuk Kerja :', 'align:L; border:LR; font-style:B; colspan:2; font-size:10');
		$write->easyCell('', 'align:C; border:R;');
		$write->easyCell('', 'align:C; border:R;');
		//$write->easyCell('', 'align:C; border:R;');
		$write->printRow();
		//$write->endTable(0);
		
		//while kriteria ============================

		$nokrit=1;
		while($kr=$getkriteria->fetch_assoc()){
			//$write=new easyTable($pdf, '{10,10,100,10,10,50}', 'width:190; align:L; font-family:arial; font-size:10');
			$write->easyCell('', 'align:C; border:LR;');
			$write->easyCell($noel.'.'.$nokrit.'.', 'align:R; font-size:10');
			$write->easyCell($kr['kriteria'], 'align:L; border:R; font-size:10');
			$write->easyCell('', 'align:C; border:R;');
			$write->easyCell('', 'align:C; border:R;');
			//$write->easyCell('', 'align:C; border:R;');
			$write->printRow();
			//$write->endTable(0);
			$nokrit++;
		}
		$write->endTable(0);
		//end while kriteria =========================
		$noel++;
	}
	//end while elemen ==================================
	//enc while unitkompetensi ============================================
	// garis penutup tabel ============
	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('', 'align:C; border:T;');
	$write->printRow();
	$write->endTable(0);
	//=================================
	$noku++;
}

//end while unitkompetensi =============================================
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

// tandatangan asesi dan asesor ============
$write=new easyTable($pdf, '{95,30,65}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Rekomendasi untuk Asesi:', 'align:L; border:LTR;');
$write->easyCell('Asesi:', 'align:L; border:LTR; colspan:2;');
$write->printRow();
	$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
	$write->easyCell('Nama', 'align:L; border:LTBR;');
	$write->easyCell('', 'align:L; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/
	Tanggal', 'align:L; border:LTBR;');
		$write->easyCell('', 'align:L; border:LTBR;');
	$write->printRow();
	$write->easyCell('Ditinjau Oleh Asesor :', 'align:L; border:LTR; colspan:2;');
	$write->printRow();
	$write->easyCell('Nama :', 'align:L; border:LTBR;');
	$write->easyCell('', 'align:L; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg:', 'align:L; border:LTBR;');
	$write->easyCell('', 'align:L; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/
	Tanggal', 'align:L; border:LTBR;');
	$write->easyCell('', 'align:L; border:LTBR;');
	$write->printRow();
$write->endTable(0);

$pdf->AliasNbPages();
//output file pdf
$fileoutputnya="Master-FR-APL-02-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>