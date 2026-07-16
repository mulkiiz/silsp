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
	$write->easyCell('FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI', 'align:L;');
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

	$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
	$write->printRow();
	$write->endTable(0);
	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Formulir ini di isi oleh asesor kompetensi dapat sebelum, pada saat atau setelah melakukan asesmen dengan metode observasi demonstrasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Pertanyaan dibuat dengan tujuan untuk menggali, dapat berisi pertanyaan yang berkaitan dengan dimensi kompetensi, batasan variabel dan aspek kritis yang relevan dengan skenario tugas dan praktik demonstrasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika pertanyaan disampaikan sebelum asesi melakukan praktik demonstrasi, maka pertanyaan dibuat berkaitan dengan aspek K3L, SOP, penggunaan peralatan dan perlengkapan.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika setelah asesi melakukan praktik demonstrasi terdapat item pertanyaan pendukung observasi telah terpenuhi, maka pertanyaan tersebut tidak perlu ditanyakan lagi dan cukup memberi catatan bahwa sudah terpenuhi pada saat tugas praktek demonstrasi pada kolom tanggapan', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:L;');
	$write->easyCell('Jika pada saat observasi ada hal yang perlu dikonfirmasi sedangkan di instrumen daftar pertanyaan pendukung observasi tidak ada, maka asesor dapat memberikan pertanyaan dengan syarat pertanyaan harus berkaitan dengan tugas praktek demonstrasi. Jika dilakukan, asesor harus mencatat dalam instrumen pertanyaan pendukung observasi.', 'align:L; border:R;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:C; border:LB;');
	$write->easyCell('Tanggapan asesi ditulis pada kolom tanggapan.', 'align:L; border:RB;');
	$write->printRow();
	$write->endTable(5);
// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$sq[id]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	$write=new easyTable($pdf, '{40,10,40,100}', 'width:190; align:L font-family:arial; font-size:10');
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
	$write->endTable(5);
	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; rowspan:2; border:LTBR');
	$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; border:LTBR');
	$write->printRow();
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
	$write->easyCell('Tdk', 'align:C; valign:M; font-size:12; font-style:B; border:LTBR');
	$write->printRow();

	$sqlgetunitkompetensib="SELECT * FROM `kelompok_pekerjaan` RIGHT JOIN `unit_kompetensi` ON `kelompok_pekerjaan`.`id_unitkompetensi`=`unit_kompetensi`.`id` WHERE `kelompok_pekerjaan`.`id_kelompokpekerjaan`='$gtu[id]' ORDER BY `kelompok_pekerjaan`.`id` ASC";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	$nopp=1;
	while ($unkb=$getunitkompetensib->fetch_assoc()){
		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanpendukung` WHERE `id_unitkompetensi`='$unkb[id_unitkompetensi]' ORDER BY `id` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				
				$write->easyCell($nopp.'.', 'align:C; valign:T; font-size:11; font-style:B; bgcolor:#C6C6C6; border:LTBR');
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; border:TBR');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRBR;');
						$write->printRow();
				$write->rowStyle('min-height:20');
				$write->easyCell('Tanggapan:
	', 'align:L; valign:T; font-size:11; font-style:B; colspan:2; border:LTBR');
				$write->easyCell('', 'align:C; valign:T; border:TRB;');
				$write->easyCell('', 'align:C; valign:T; border:TRBR;');
				$write->printRow();
				$nopp++;
			}
		}

	}
	$write->endTable(5);

	//end while unitkompetensi =============================================

}



	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->rowStyle('min-height:20');
	
	$write->easyCell('Umpan balik asesi:
', 'align:L; valign:T; font-size:11; font-style:B; colspan:4; border:LTBR');
	$write->printRow();
	$write->endTable(5);
// tandatangan
// Tandatangan Asesi dan Asesor
$write=new easyTable($pdf, '{60,10, 120}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('ASESI :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell('', 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
// tandatangan Asesi LSP
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();
$write->easyCell('ASESOR :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();

	$write->easyCell('Nama', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	// tandatangan Asesor LSP
		$write->rowStyle('min-height:20');
		$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
$write->easyCell('Diadaptasi dari template yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang instrumen asesmen untuk hasil yang berkualitas di VET, 2008', 'align:L; font-style:I; valign:T; colspan:3');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FR-IA-03-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>