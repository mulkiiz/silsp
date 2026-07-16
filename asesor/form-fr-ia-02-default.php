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
$write->easyCell('FR.IA.02. TUGAS PRAKTIK DEMONSTRASI', 'align:L;');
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

	$noasr++;

}


$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
$write->easyCell($namaasesor, 'align:L; font-size:10; border:LTBR');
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

$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
$noku=1;
//while unitkompetensi ==================================================================
while ($unk=$getunitkompetensi->fetch_assoc()){
	$jumgetunitkompetensi=$getunitkompetensi->num_rows;
	if ($noku>1){
		$pdf->AddPage();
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
		$write->easyCell('FR.IA.02. TUGAS PRAKTIK DEMONSTRASI', 'align:L;');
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

				$noasr++;

			}


		$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
		$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
		$write->easyCell($namaasesor, 'align:L; font-size:10; border:LTBR');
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

	}
	$write=new easyTable($pdf, '{40, 30, 5, 115}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
	$write->easyCell('Unit Kompetensi', 'align:L; rowspan:2; border:LTBR');
	$write->easyCell('Kode Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['kode_unit'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();
	$write->easyCell('Judul Unit', 'align:L; font-size:12; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:12; border:LTBR');
	$write->easyCell($unk['judul'], 'align:L; font-size:12; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('A.', 'align:L; valign:T; font-size:12; font-style:B;');
	$write->easyCell('Petunjuk', 'align:L; valign:T;font-size:12; font-style:B;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('', 'align:C; valign:T; font-size:12;');
	$write->easyCell('1.', 'align:L; valign:T; font-size:12;');
	$write->easyCell('Baca dan pelajari setiap instruksi kerja di bawah ini dengan cermat sebelum melaksanakan praktek', 'align:L; valign:T;');
	$write->printRow();
	$write->easyCell('', 'align:C; valign:T; font-size:12;');
	$write->easyCell('2.', 'align:L; valign:T; font-size:12;');
	$write->easyCell('Klarifikasi kepada Asesor apabila ada hal-hal yang belum jelas', 'align:L; valign:T;');
	$write->printRow();
	$write->easyCell('', 'align:C; valign:T; font-size:12;');
	$write->easyCell('3.', 'align:L; valign:T; font-size:12;');
	$write->easyCell('Laksanakan pekerjaan sesuai dengan urutan proses yang sudah ditetapkan', 'align:L; valign:T;');
	$write->printRow();
	$write->easyCell('', 'align:C; valign:T; font-size:12;');
	$write->easyCell('4.', 'align:L; valign:T; font-size:12;');
	$write->easyCell('Seluruh proses kerja mengacu kepada SOP/WI yang dipersyaratkan', 'align:L; valign:T;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('B.', 'align:L; valign:T; font-size:12; font-style:B;');
	$write->easyCell('Skenario', 'align:L; valign:T;font-size:12; font-style:B;');
	$write->printRow();
	$write->easyCell('', 'align:C; valign:T; font-size:12; font-style:B;');
	$skenario='Anda seorang tenaga '.$skemakkni.' diminta untuk melakukan '.$unk['judul'].' selama .............. menit, dalam penerapan tugasnya dituntut untuk memperhatikan K3.';
	$write->easyCell($skenario, 'align:L; valign:T;font-size:12;');
	$write->printRow();
	$write->easyCell('', 'align:C; valign:T; font-size:12; font-style:B;');
	$skenario2='Lakukan dan peragakan '.$unk['judul'].' dengan langkah di bawah ini.';
	$write->easyCell($skenario2, 'align:L; valign:T;font-size:12;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('C.', 'align:L; valign:T; font-size:12; font-style:B;');
	$write->easyCell('Langkah kerja', 'align:L; valign:T; font-size:12; font-style:B;');
	$write->printRow();
	$write->endTable(5);

	//while elemen
	$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$unk[id]' ORDER BY `id` ASC";
	$getelemen=$conn->query($sqlgetelemen);
	$noel=1;
	$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:L; font-family:arial; font-size:12');
	while ($el=$getelemen->fetch_assoc()){
		$elemen=$el['elemen_kompetensi'];
		$write->easyCell('', 'align:C; valign:T; font-size:12;');
		$write->easyCell($noel.'.', 'align:L; valign:T; font-size:12;');
		$write->easyCell($elemen, 'align:L; valign:T; font-size:12;');
		$write->printRow();
		$noel++;
		//end while elemen ==================================

	}
	$write->endTable(10);
	$noku++;
	//end while unitkompetensi ============================================
}
$pdf->AliasNbPages();

//end while unitkompetensi =============================================

//output file pdf
$fileoutputnya="FR-IA-02-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>