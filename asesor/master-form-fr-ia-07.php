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
$write->easyCell('FR.IA.07. PERTANYAAN LISAN', 'align:L;');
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
$write->easyCell('Pertanyaan lisan merupakan jenis bukti tambahan untuk mendukung bukti-bukti yang sudah ada.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Buatlah pertanyaan lisan yang dapat mencakupi penguatan informasi berdasarkan KUK, batasan variabel, pengetahuan dan ketrampilan esensial, sikap dan aspek kritis.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Perkiraan jawaban dapat dibuat pada lembar lain.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Tanggapan/penilaian dapat diisi dengan centang (v) pada kolom K (kompeten) atau BK (belum kompeten). Dibutuhkan jastifikasi profesional asesor untuk memutuskan hal ini.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
//while unitkompetensi ==================================================================
$write=new easyTable($pdf, '{40, 30, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:10');
while ($unk=$getunitkompetensi->fetch_assoc()){
	$write->easyCell('Unit Kompetensi', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Kode Unit', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($unk['kode_unit'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; font-size:10; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($unk['judul'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
}
$write->endTable(5);

$write=new easyTable($pdf, '{40, 10, 140}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Instruksi:', 'align:L; valign:T; rowspan:3; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('1.', 'align:C; valign:T; font-size:12; border:LT');
$write->easyCell('Ajukan pertanyaan kepada Asesi dari daftar terlampir untuk mengonfirmasi pengetahuan, sebagaimana diperlukan.', 'align:L; valign:T; font-size:12; border:TR');
$write->printRow();
$write->easyCell('2.', 'align:C; valign:T; font-size:12; border:L');
$write->easyCell('Tempatkan centang di kotak untuk mencerminkan prestasi Asesi (Kompeten �K� atau Belum Kompeten �BK�).', 'align:L; valign:T; font-size:12; border:R');
$write->printRow();
$write->easyCell('3.', 'align:C; valign:T; font-size:12; border:LB');
$write->easyCell('Tulis jawaban Asesi secara singkat di tempat yang disediakan untuk setiap pertanyaan.', 'align:L; valign:T; font-size:12; border:RB');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{160,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
$write->easyCell('Pertanyaan', 'align:C; valign:M; font-size:12; font-style:B; rowspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('Rekomendasi', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();
$write->easyCell('K', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->easyCell('BK', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
$write->printRow();

$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
$noku=1;
while ($unkb=$getunitkompetensib->fetch_assoc()){

	$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanlisan` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows;

	$nopp=1;
	while ($gpp=$getpertanyaan->fetch_assoc()){
		if (!empty($gpp['pertanyaan'])){
			// cek jawaban
			$sqlcekjawaban="SELECT * FROM `asesmen_ia07` WHERE `id_asesi`='$_GET[ida]' AND `id_jadwal`='$_GET[idj]' AND `id_pertanyaan`='$gpp[id]'";
			$cekjawaban=$conn->query($sqlcekjawaban);
			$jjw=$cekjawaban->fetch_assoc();
			$jumjjw=$cekjawaban->num_rows;
			$write->easyCell('Pertanyaan :', 'align:L; valign:T; font-size:11; font-style:B; border:LTR');
			$write->easyCell('', 'align:C; valign:T; border:TR;');
			$write->easyCell('', 'align:C; valign:T; border:TR;');
			$write->printRow();
			if ($jumjjw>0){
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; font-style:I; border:LR');
				switch ($jjw['rekomendasi']){
					case "K":
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;
					case "BK":
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;
					default:
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
					break;

				}
				$write->printRow();
				$write->easyCell('Kunci Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:11; font-style:I; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell('Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($jjw['jawaban'], 'align:L; valign:T; font-size:11; font-style:B; border:LBR');
				$write->easyCell('', 'align:C; valign:T; border:RB;');
				$write->easyCell('', 'align:C; valign:T; border:BR;');
				$write->printRow();
			}else{
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; font-style:I; border:LR');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:R;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:RR;');
				$write->printRow();
				$write->easyCell('Kunci Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->easyCell($gpp['kunci_jawaban'], 'align:L; valign:T; font-size:11; font-style:I; border:LR');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->easyCell('', 'align:C; valign:T; border:R;');
				$write->printRow();
				$write->rowStyle('min-height:20');
				$write->easyCell('Jawaban :', 'align:L; valign:T; font-size:11; font-style:B; border:LBR');
				$write->easyCell('', 'align:C; valign:T; border:RB;');
				$write->easyCell('', 'align:C; valign:T; border:BR;');
				$write->printRow();
			}
			$nopp++;
		}
	}
	
}
$write->endTable(5);
//end while unitkompetensi =============================================


$write=new easyTable($pdf, '{30,80,80}', 'width:190; align:L; font-family:arial; font-size:12');
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$write->easyCell('Nama:', 'align:L; valign:M; border:LTRB; rowspan:2');
$write->easyCell('Asesi:', 'align:L; valign:T;  border:TR;');
$write->easyCell('Asesor:', 'align:L; valign:T;  border:TR;');
$write->printRow();
$write->easyCell('', 'align:L; border:LBR; font-style:B;');
$write->easyCell('', 'align:L; border:LBR; font-style:B;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('Tanda Tangan dan Tanggal', 'rowspan:2; align:L; border:LTBR;');
$write->easyCell('', 'align:L; border:TR; font-style:TB;');
$write->easyCell('', 'align:L; border:TR; font-style:TB;');
$write->printRow();
$write->easyCell('', 'align:C; valign:T; font-size:10; font-style:B; border:BR;');
$write->easyCell('', 'align:C; valign:T; font-size:10; font-style:B; border:BR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{70,60,60}', 'width:190; align:L; font-family:arial; font-size:12');
$write->rowStyle('min-height:15');
$write->easyCell('Nama', 'align:C; valign:M; border:LTRB; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('Jabatan', 'align:C; valign:M;  border:TR; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('Tandatangan', 'align:C; valign:M;  border:TR; font-style:B; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('', 'align:C; valign:M; border:LTRB;');
$write->easyCell('Penyusun', 'align:L; valign:T;  border:TR;');
$write->easyCell('', 'align:C; valign:T;  border:TR;');
$write->printRow();
$write->rowStyle('min-height:15');
$write->easyCell('', 'align:C; valign:M; border:LTRB;');
$write->easyCell('Validator', 'align:L; valign:T;  border:TRB;');
$write->easyCell('', 'align:C; valign:T;  border:TRB;');
$write->printRow();
$write->endTable(0);



$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FR-IA-07-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>