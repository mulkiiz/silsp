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
				$sqlcekjawaban="SELECT * FROM `asesmen_ia03` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp[id]'";
				$cekjawaban=$conn->query($sqlcekjawaban);
				$jjw=$cekjawaban->fetch_assoc();
				
				$write->easyCell($nopp.'.', 'align:C; valign:T; font-size:11; font-style:B; bgcolor:#C6C6C6; border:LTBR');
				$write->easyCell($gpp['pertanyaan'], 'align:L; valign:T; font-size:12; border:TBR');
				switch ($jjw['rekomendasi']){
					case "K":
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRBR;');
						$write->printRow();
					break;
					case "BK":
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:TRBR;');
						$write->printRow();
					break;
					default:
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:TRBR;');
						$write->printRow();
					break;
				}
				$write->rowStyle('min-height:20');
				$write->easyCell('Tanggapan:
	'.$jjw['tanggapan'], 'align:L; valign:T; font-size:11; font-style:B; colspan:2; border:LTBR');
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

	$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getkeputusan=$conn->query($sqlgetkeputusan);
	$getk=$getkeputusan->fetch_assoc();
	
	$write->easyCell('Umpan balik asesi:
'.$getk['umpan_balik_ia03'], 'align:L; valign:T; font-size:11; font-style:B; colspan:4; border:LTBR');
	$write->printRow();
	$write->endTable(5);
// tandatangan
// Tandatangan Asesi dan Asesor
$write=new easyTable($pdf, '{60,10, 120}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('ASESI :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
// tandatangan Asesi LSP
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-ia-03&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiia01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiia01=$conn->query($sqlcekttdasesiia01);
$jumttdasesi=$cekttdasesiia01->num_rows;
$ttdas=$cekttdasesiia01->fetch_assoc();

//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
if ($jumttdasesi>0){
	$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:M; border:LTB; font-size:12; border:LTBR;');
	if ($jumttdasesi>0){
		$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:B; font-size:10; font-style:B; border:TBR;');
	}else{
		$write->easyCell('', 'align:L; border:BR;');
	}
	$write->printRow();
}else{
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();
}
$write->easyCell('ASESOR :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$noasrx=1;
$getasesor2=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
while ($gas2=$getasesor2->fetch_assoc()){
	$sqlasesor2="SELECT * FROM `asesor` WHERE `id`='$gas2[id_asesor]'";
	$asesor2=$conn->query($sqlasesor2);
	$asr2=$asesor2->fetch_assoc();
	if (!empty($asr2['gelar_depan'])){
		if (!empty($asr2['gelar_blk'])){
			$namaasesor2=$asr2['gelar_depan']." ".$asr2['nama'].", ".$asr2['gelar_blk'];
		}else{
			$namaasesor2=$asr2['gelar_depan']." ".$asr2['nama'];
		}
	}else{
		if (!empty($asr2['gelar_blk'])){
			$namaasesor2=$asr2['nama'].", ".$asr2['gelar_blk'];
		}else{
			$namaasesor2=$asr2['nama'];
		}
	}
	$noregasesor2=$asr2['no_induk'];
	$namaasesor2=$noasrx.'. '.$namaasesor2;
	$noasrx++;

	$write->easyCell('Nama', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell($namaasesor2, 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	$write->easyCell('No. Reg', 'align:L; font-style:B; border:LTBR;');
	$write->easyCell(':', 'align:C; font-style:B; border:LTBR;');
	$write->easyCell($noregasesor2, 'align:L; font-style:B; border:LTBR;');
	$write->printRow();
	// tandatangan Asesor LSP
	$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ia-03&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.03. PERTANYAAN UNTUK MENDUKUNG OBSERVASI' AND `penandatangan`='$asr2[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc();

	//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
	if ($jumttdadmin>0){
		$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; valign:M; border:LTB; font-size:12; border:LTBR;');
		if ($jumttdadmin>0){
			$write->easyCell($tgl_cetak, 'img:'.$ttdad['file'].', h20; align:L; valign:B; font-size:10; font-style:B; border:TBR;');
		}else{
			$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$asr2[nama]' ORDER BY `id` DESC LIMIT 1";
			$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
			$jumttdspcp1=$cekttdspesimenp1->num_rows;
			$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
			if($jumttdspcp1>0){
				$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:L; valign:B; font-size:10; border:TBR;');
			}else{
				$write->easyCell('', 'align:L; border:BR;');
			}
		}
		$write->printRow();
	}else{
		$write->rowStyle('min-height:20');
		$write->easyCell('Tanda tangan dan Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
	}
}
$write->easyCell('Diadaptasi dari template yang disediakan di Departemen Pendidikan dan Pelatihan, Australia. Merancang instrumen asesmen untuk hasil yang berkualitas di VET, 2008', 'align:L; font-style:I; valign:T; colspan:3');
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
	$qrcodetext2="http://".$iden['url_domain']."/signed.php?id=$ttdasas[id]";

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
	if (!empty($ttdasas['id'])){
		$write->easyCell('', 'img:../foto_tandatangan/generateqr2.png, h20; align:R; valign:T; font-size:10; font-style:B;');
	}else{
		$write->easyCell('', 'align:R; valign:T; font-size:10; font-style:B;');
	}
	$write->printRow();
	$write->endTable(0);
}
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-IA-03-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>