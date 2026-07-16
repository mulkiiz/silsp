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
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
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
//$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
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

$write=new easyTable($pdf, '{30, 160}', 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.MAPA.02', 'align:L;');
$write->easyCell('PETA INSTRUMEN ASESSMEN HASIL PENDEKATAN ASESMEN DAN PERENCANAAN ASESMEN*', 'align:L;');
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

$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$id_skema' ORDER BY `id` ASC";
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

	$write=new easyTable($pdf, '{10, 130, 10, 10, 10, 10, 10}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('No.', 'align:C; rowspan:2; border:LTBR; font-style:B');
	$write->easyCell('INSTRUMEN ASESMEN', 'align:C; rowspan:2; border:LTBR; font-style:B');
	$write->easyCell('Potensi Asesi**', 'align:C; colspan:5; border:LTBR; font-style:B');
	$write->printRow();
	$write->easyCell('1', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('2', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('3', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('4', 'align:C; border:LTBR; font-style:B');
	$write->easyCell('5', 'align:C; border:LTBR; font-style:B');
	$write->printRow();
	$sqlgetmuk="SELECT * FROM `muk2023` WHERE `aktif`='Y' ORDER BY `id` ASC";
	$getmuk=$conn->query($sqlgetmuk);
	$nomuk=1;
	while ($gmuk=$getmuk->fetch_assoc()){
		//$sqlgetmukx="SELECT * FROM `skema_mapa2` WHERE `id_skema`='$id_skema' AND `id_unitkompetensi`='$unk[id]' AND `id_muk`='$gmuk[id]'";
		$sqlgetmukx="SELECT * FROM `skema_mapa2_23` WHERE `id_skema`='$id_skema' AND `id_muk`='$gmuk[id]' LIMIT 1";
		$getmukx=$conn->query($sqlgetmukx);
		$gtmukx=$getmukx->fetch_assoc();
		if($nomuk<4){
			$write->easyCell($nomuk, 'align:C; border:LTBR; font-size:11;');
			$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
			if ($gtmukx['kandidat1']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat2']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat3']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat4']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat5']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			$write->printRow();
		}elseif($nomuk==4){
			$write->easyCell($nomuk, 'align:C; border:LTBR; font-size:11; rowspan:2;');
			$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
			if ($gtmukx['kandidat1']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat2']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat3']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat4']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			if ($gtmukx['kandidat5']=="1"){
				$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}else{
				$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
			}
			$write->printRow();	
		}else{
			if($nomuk==5){
				$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
				if ($gtmukx['kandidat1']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat2']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat3']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat4']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat5']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				$write->printRow();	
			}elseif($nomuk>5){
				$write->easyCell($nomuk-1, 'align:C; border:LTBR; font-size:11');
				$write->easyCell($gmuk['judul'], 'align:L; border:LTBR; font-size:11');
				if ($gtmukx['kandidat1']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat2']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat3']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat4']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				if ($gtmukx['kandidat5']=="1"){
					$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}else{
					$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
				}
				$write->printRow();	
			}
		}
		$nomuk++;

	}
	$write->endTable(0);

	$write=new easyTable($pdf, '{5,185}', 'width:190; align:L; font-family:arial; font-size:10');
	$write->easyCell('*) diisi berdasarkan hasil penentuan pendekatan asesmen dan perencanaan asesmen', 'align:L; colspan:2;');
	$write->printRow();
	$write->endTable(5);
}
$write=new easyTable($pdf, '{85, 5,100}', 'width:190; align:L; font-family:arial; font-size:10');
$write->easyCell('Penyusun dan Validator', 'align:L; colspan:3;');
$write->printRow();
$write->easyCell('Nama Penyusun', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg.', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tandatangan dan Tanggal', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();

$write->easyCell('Nama Validator', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->easyCell('No. Reg.', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; border:LTBR;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Tandatangan dan Tanggal', 'align:L; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTBR;');
$write->easyCell('', 'align:L; colspan:3; border:LTBR;');
$write->printRow();
$write->endTable(0);

$write=new easyTable($pdf, '{5,185}', 'width:190; align:L; font-family:arial; font-size:10');
$write->easyCell('**) Keterangan:', 'align:L; colspan:2;');
$write->printRow();
$sqlgetkatkandidat="SELECT * FROM `kategori_kandidat` ORDER BY `kode` ASC";
$getkatkandidat=$conn->query($sqlgetkatkandidat);
$nogkkan=1;
while ($gkkan=$getkatkandidat->fetch_assoc()){
	$write->easyCell($nogkkan.'.', 'align:L;');
	$write->easyCell($gkkan['deskripsi'], 'align:L;');
	$write->printRow();
	$nogkkan++;
}

$write->endTable(0);

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Master-FR-MAPA-02-v2023-".$skemakkni.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>