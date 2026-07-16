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

//ini_set('display_errors',1); 
//error_reporting(E_ALL);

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
$sqllsp="SELECT * FROM `lsp` ORDER BY `id` ASC LIMIT 1";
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

/* $sqlwil1b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$tq[id_wilayah]'";
$wilayah1b=$conn->query($sqlwil1b);
$wil1b=$wilayah1b->fetch_assoc();
$sqlwil2b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil1b[id_induk_wilayah]'";
$wilayah2b=$conn->query($sqlwil2b);
$wil2b=$wilayah2b->fetch_assoc();
$sqlwil3b="SELECT * FROM `data_wilayah` WHERE `id_wil`='$wil2b[id_induk_wilayah]'";
$wilayah3b=$conn->query($sqlwil3b);
$wil3b=$wilayah3b->fetch_assoc(); */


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

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI', 'align:L;');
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
$asesortampil='';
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

// panduan asesor
$write=new easyTable($pdf, '{10, 180}', 'width:190; align:L; font-style:B; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; colspan:2; border:LTBR');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LT');
$write->easyCell('Lengkapi nama unit kompetensi, elemen, dan kriteria unjuk kerja sesuai kolom dalam tabel.', 'align:L; font-size:10; border:TR');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Isilah standar industri atau tempat kerja', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Beri tanda centang (V) pada kolom YA jika Anda yakin asesi dapat melakukan/ mendemonstrasikan tugas sesuai KUK, atau centang (V) pada kolom Tidak bila sebaliknya.', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L');
$write->easyCell('Penilaian Lanjut diisi bila hasil belum dapat disimpulkan, untuk itu gunakan metode lain sehingga keputusan dapat dibuat.', 'align:L; font-size:10; border:R');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LB');
$write->easyCell('Isilah kolom KUK sesuai dengan Unit Kompetensi/ SKKNI', 'align:L; font-size:10; border:BR');
$write->printRow();

$write->endTable(5);

// kelompok pekerjaan
$sqlgetunit="SELECT * FROM `skema_kelompokpekerjaan` WHERE `id_skemakkni`='$jdq[id_skemakkni]' ORDER BY `id` ASC";
$getunit=$conn->query($sqlgetunit);
$nokk=1;
while ($gtu=$getunit->fetch_assoc()){
	$sqlunitkelker="SELECT `id`,`id_unitkompetensi` FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]'";
	$unitkelker=$conn->query($sqlunitkelker);
	$jumkelker=$unitkelker->num_rows;
	$unkxx=$unitkelker->fetch_assoc();
	$jumkolomkelker=$jumkelker+1;
	$noel=1;
	// unit dalam kelompok pekerjaan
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
	// ceklist
	$sqlgetkelkerja2="SELECT * FROM `kelompok_pekerjaan` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getkelkerja2=$conn->query($sqlgetkelkerja2);
	while ($gelx2=$getkelkerja2->fetch_assoc()){
		$sqlgetunitkompetensi="SELECT * FROM `unit_kompetensi` WHERE `id`='$gelx2[id_unitkompetensi]'";
		$getunitkompetensi=$conn->query($sqlgetunitkompetensi);
		$no=1;
		while ($unk=$getunitkompetensi->fetch_assoc()){
			// unit kompetensi
			$write=new easyTable($pdf, '{50,35,5,100}', 'width:190; align:L font-family:arial; font-size:10');
			$sqlgetunitkomp="SELECT `id`,`kode_unit`,`judul` FROM `unit_kompetensi` WHERE `id`='$unk[id]'";
			$getunitkomp=$conn->query($sqlgetunitkomp);
			$guni=$getunitkomp->fetch_assoc();
			$write->easyCell('Unit Kompetensi '.$guni['judul'], 'align:L; border:LTBR; rowspan:2;');
			$write->easyCell('Kode Unit', 'align:L; border:TBR;');
			$write->easyCell(':', 'align:L; border:TBR;');
			$write->easyCell($guni['kode_unit'], 'align:L; border:TBR;');
			$write->printRow();
			$write->easyCell('Judul Unit', 'align:L; border:BR;');
			$write->easyCell(':', 'align:L; border:BR;');
			$write->easyCell($guni['judul'], 'align:L; border:BR;');
			$write->printRow();
			$write->endTable(5);

			$write=new easyTable($pdf, '{10, 40, 60, 35, 10, 15, 20}', 'width:190; align:L; font-family:arial; font-size:10');
			$write->easyCell('No.', 'align:C; valign:M; border:LTBR; font-style:B; rowspan:2;');
			$write->easyCell('Elemen', 'align:C; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Kriteria Unjuk Kerja', 'align:C; valign:M; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Standar Industri atau Tempat Kerja', 'align:C; valign:M; rowspan:2; border:TBR; font-style:B');
			$write->easyCell('Pencapaian', 'align:C; colspan:2; border:TBR; font-style:B');
			$write->easyCell('Penilaian Lanjut', 'align:C; rowspan:2; border:TBR; font-style:B');
			$write->printRow();
			$write->easyCell('Ya', 'align:C; valign:M; border:TBR; font-style:B');
			$write->easyCell('Tidak', 'align:C; valign:M; border:TBR; font-style:B');
			$write->printRow();
			// elemen ceklis
			$no2=1;
			$sqlgetelemen="SELECT * FROM `elemen_kompetensi` WHERE `id_unitkompetensi`='$guni[id]' ORDER BY `id` ASC";
			$getelemen=$conn->query($sqlgetelemen);
			while ($el=$getelemen->fetch_assoc()){
				$no3=1;
				// kuk
				$sqlgetkriteria="SELECT * FROM `kriteria_unjukkerja` WHERE `id_elemenkompetensi`='$el[id]' ORDER BY `id` ASC";
				$getkriteria=$conn->query($sqlgetkriteria);
				$jumkriteria=$getkriteria->num_rows;
				while($kr=$getkriteria->fetch_assoc()){
					$sqlcekjawaban0="SELECT * FROM `asesmen_ia01asesi` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$sq[id]' AND `id_kelompokpekerjaan`='$gtu[id]' AND `id_elemen`='$el[id]' AND `id_kriteria`='$kr[id]' AND `id_jadwal`='$jdq[id]'";
					$cekjawaban0=$conn->query($sqlcekjawaban0);
					$jjw0=$cekjawaban0->fetch_assoc();
					if ($no3===1){
						$write->easyCell($no2, 'align:C; valign:M; border:LTBR; font-style:B; rowspan:'.$jumkriteria.';');
						$write->easyCell($el['elemen_kompetensi'], 'align:L; rowspan:'.$jumkriteria.'; border:TBR; font-style:B');
						$write->easyCell($no2.'.'.$no3.'. '.$kr['kriteria'], 'align:L; valign:M; border:TBR; font-style:B');
						$write->easyCell($jjw0['standar'], 'align:L; valign:M; rowspan:'.$jumkriteria.'; border:TBR; font-style:B');
						switch ($jjw0['pencapaian']){
							case "K":
								$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
							case "BK":
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
							default:
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
						}
						$write->easyCell($jjw0['penilaian_lanjut'], 'align:L; border:TBR; font-style:B');
						$write->printRow();
					
					}else{
						$write->easyCell($no2.'.'.$no3.'. '.$kr['kriteria'], 'align:L; valign:M; border:TBR; font-style:B');
						switch ($jjw0['pencapaian']){
							case "K":
								$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
							case "BK":
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
							default:
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
								$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:TRB;');
							break;
						}
						$write->easyCell($jjw0['penilaian_lanjut'], 'align:L; border:TBR; font-style:B');
						$write->printRow();
					}
					$no3++;
				}	
				$no2++;
			}
			$write->endTable(5);
		}
	}
	// umpan balik tiap kelompok pekerjaan
	$sqlgetkeputusan="SELECT * FROM `asesmen_ia01` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_kelompokpekerjaan`='$gtu[id]'";
	$getkeputusan=$conn->query($sqlgetkeputusan);
	$getk=$getkeputusan->fetch_assoc();
	$write=new easyTable($pdf, '{190}', 'width:190; align:L font-family:arial; font-size:12');
	$write->easyCell('Umpan Balik untuk asesi:', 'align:L; font-style:B; border:LTR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell($getk['umpan_balik'], 'align:L; border:LBR;');
	$write->printRow();
	$write->endTable(5);
}
// rekomendasi asesor
$sqlgetkeputusanasr="SELECT * FROM `asesmen_ia01asesor` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusanasr=$conn->query($sqlgetkeputusanasr);
$jjwr=$getkeputusanasr->fetch_assoc();
// jumlah asesor
$jumlahasesor=$getasesor->num_rows;
$write=new easyTable($pdf, '{10,85,40,5,50}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Rekomendasi:', 'align:L; font-style:B; colspan:2; border:LTR;');
$write->easyCell('Asesi', 'align:L; font-style:B; border:LTBR; colspan:3');
$write->printRow();
if ($jjwr['rekomendasi']=='K'){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:L; rowspan:2;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:L; rowspan:2;');
}
$write->easyCell('Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan KOMPETEN', 'align:L; valign:T; border:R; font-size:12; font-style:B; rowspan:2;');
$write->easyCell('Nama', 'align:L; border:LTB; font-size:12; font-style:B; border:LTBR;');
$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
//$write->rowStyle('min-height:20');
// tandatangan Asesi LSP
$urltandatanganasesi=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiia01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatanganasesi' ORDER BY `id` DESC";
$cekttdasesiia01=$conn->query($sqlcekttdasesiia01);
$jumttdasesi=$cekttdasesiia01->num_rows;
$ttdas=$cekttdasesiia01->fetch_assoc();

//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
if ($jumttdasesi>0){
	$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	if ($jumttdasesi>0){
		$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; font-style:B; border:BR;');
	}else{
		$write->easyCell('', 'align:L; border:BR;');
	}
	$write->printRow();
}else{
	$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
	$write->printRow();
}

// rowspan asesor
$jumspanx=($jumlahasesor*4)-1;
//$jumspanx=$jumspan+1;

if ($jjwr['rekomendasi']=='BK'){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:LB; rowspan:'.$jumspanx.';');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:LB; rowspan:'.$jumspanx.';');
}
$write->easyCell('Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan BELUM KOMPETEN pada:
Kelompok Pekerjaan : '.$jjwr['kelompokbkrekom'].'
Unit : '.$jjwr['unitbkrekom'].'
Elemen : '.$jjwr['elemenbkrekom'].'
KUK : '.$jjwr['kukbkrekom'], 'align:L; valign:T; border:BR; font-size:12; font-style:B; rowspan:'.$jumspanx.';');
$write->easyCell('Asesor', 'align:L; font-style:B; colspan:3; border:LTBR;');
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
	$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ia-01-2023&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI' AND `penandatangan`='$asr2[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc();

	//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
	if ($jumttdadmin>0){
		$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		if ($jumttdadmin>0){
			$write->easyCell($tgl_cetak, 'img:'.$ttdad['file'].', h20; align:C; valign:B; font-size:10; font-style:B; border:BR;');
		}else{
			$write->easyCell('', 'align:L; border:BR;');
		}
		$write->printRow();
	}else{
		$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
	}
}
$write->endTable(5);

$pdf->AliasNbPages();
// FORM IA 02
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

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.IA.02. TPD - TUGAS PRAKTIK DEMONSTRASI', 'align:L;');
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
if(isset($id_jadwal)){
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
}else{
	$write->easyCell('TUK', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('Nama Asesor', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('Nama Asesi', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
if(isset($id_asesi)){
	$write->easyCell($as['nama'], 'align:L; font-size:10; border:LTBR');
}else{
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('Tanggal', 'align:L; font-size:10; colspan:2; border:LTBR');
$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
if(isset($id_jadwal)){
	$write->easyCell($tgl_cetak, 'align:L; font-size:10; border:LTBR');
}else{
	$write->easyCell('', 'align:L; font-size:10; border:LTBR');
}
$write->printRow();
$write->easyCell('* Coret yang tidak perlu', 'align:L; font-size:10; rowspan:3;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('A.', 'align:C; font-style:B;');
$write->easyCell('Petunjuk', 'align:L; colspan:2; font-style:B;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('1.', 'align:R; ');
$write->easyCell('Baca dan pelajari setiap instruksi kerja di bawah ini dengan cermat sebelum melaksanakan praktek', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('2.', 'align:R;');
$write->easyCell('Klarifikasi kepada asesor kompetensi apabila ada hal-hal yang belum jelas', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('3.', 'align:R;');
$write->easyCell('Laksanakan pekerjaan sesuai dengan urutan proses yang sudah ditetapkan', 'align:L;');
$write->printRow();
$write->easyCell('', 'align:C;');
$write->easyCell('4.', 'align:R;');
$write->easyCell('Seluruh proses kerja mengacu kepada SOP/WI yang dipersyaratkan (Jika Ada)', 'align:L;');
$write->printRow();
$write->endTable(5);
//
$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('B.', 'align:C; font-style:B;');
$write->easyCell('Skenario Tugas Praktik Demonstrasi', 'align:L; colspan:2; font-style:B;');
$write->printRow();
$write->endTable(5);
//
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
	// Get Datanya
	$sqlgetia02skema="SELECT * FROM `skema_ia02` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getia02skema=$conn->query($sqlgetia02skema);
	$jumia02=$getia02skema->num_rows;
	if($jumia02>0){
		$ia02=$getia02skema->fetch_assoc();
		$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Skenario Tugas Praktik Demonstrasi :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data skenarionya
		$write->easyCell('', 'align:C; font-style:B;');
		$skenariox=str_replace("</p><p>","\n",$ia02['skenario']);
        $skenariox2=str_replace("</p>","",$skenariox);
        $skenariox3=str_replace("&hellip;",";",$skenariox2);
        $skenariox4=str_replace("&lsquo;","'",$skenariox3);
        $skenariox5=str_replace("&rsquo;","'",$skenariox4);
        $skenariox6=str_replace("&ldquo;",'"',$skenariox5);
        $skenariox7=str_replace("</li><li>","\n",$skenariox6);
        $skenariox8=str_replace("</li>",'; ',$skenariox7);
        $skenariox9=str_replace("<ol>",'',$skenariox8);
        $skenariox10=str_replace("</ol>",'',$skenariox9);
        $skenariox11=str_replace("&nbsp;",' ',$skenariox10);
        $skenariox12=str_replace("<strong>",'',$skenariox11);
        $skenariox13=str_replace("</strong>",'',$skenariox12);
		$skenariox14=str_replace("<span>",'',$skenariox13);
		$skenariox15=str_replace("</span>",'',$skenariox14);
		$skenariox16=str_replace("<p>",'',$skenariox15);
		$skenariox17=str_replace("<li>",'',$skenariox16);
		$write->easyCell($skenariox17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['skenario']), 'align:L; colspan:2;');
		$write->printRow();
		// data langkah kerja
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Langkah Kerja :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$langkah_kerjax=str_replace("</p><p>","\n",$ia02['langkah_kerja']);
		$langkah_kerjax2=str_replace("</p>","",$langkah_kerjax);
		$langkah_kerjax3=str_replace("&hellip;",";",$langkah_kerjax2);
		$langkah_kerjax4=str_replace("&lsquo;","'",$langkah_kerjax3);
		$langkah_kerjax5=str_replace("&rsquo;","'",$langkah_kerjax4);
		$langkah_kerjax6=str_replace("&ldquo;",'"',$langkah_kerjax5);
		$langkah_kerjax7=str_replace("</li><li>","\n",$langkah_kerjax6);
		$langkah_kerjax8=str_replace("</li>",'; ',$langkah_kerjax7);
		$langkah_kerjax9=str_replace("<ol>",'',$langkah_kerjax8);
		$langkah_kerjax10=str_replace("</ol>",'',$langkah_kerjax9);
		$langkah_kerjax11=str_replace("&nbsp;",' ',$langkah_kerjax10);
		$langkah_kerjax12=str_replace("<strong>",'',$langkah_kerjax11);
		$langkah_kerjax13=str_replace("</strong>",'',$langkah_kerjax12);
		$langkah_kerjax14=str_replace("<span>",'',$langkah_kerjax13);
		$langkah_kerjax15=str_replace("</span>",'',$langkah_kerjax14);
		$langkah_kerjax16=str_replace("<p>",'',$langkah_kerjax15);
		$langkah_kerjax17=str_replace("<li>",'',$langkah_kerjax16);
		$write->easyCell($langkah_kerjax17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['langkah_kerja']), 'align:L; colspan:2;');

		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Perlengkapan dan Peralatan :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data perlengkapannya
		$write->easyCell('', 'align:C; font-style:B;');
		$peralatanx=str_replace("</p><p>","\n",$ia02['peralatan']);
        $peralatanx2=str_replace("</p>","",$peralatanx);
        $peralatanx3=str_replace("&hellip;",";",$peralatanx2);
        $peralatanx4=str_replace("&lsquo;","'",$peralatanx3);
        $peralatanx5=str_replace("&rsquo;","'",$peralatanx4);
        $peralatanx6=str_replace("&ldquo;",'"',$peralatanx5);
        $peralatanx7=str_replace("</li><li>","\n",$peralatanx6);
        $peralatanx8=str_replace("</li>",'; ',$peralatanx7);
        $peralatanx9=str_replace("<ol>",'',$peralatanx8);
        $peralatanx10=str_replace("</ol>",'',$peralatanx9);
        $peralatanx11=str_replace("&nbsp;",' ',$peralatanx10);
        $peralatanx12=str_replace("<strong>",'',$peralatanx11);
        $peralatanx13=str_replace("</strong>",'',$peralatanx12);
        $peralatanx14=str_replace("<span>",'',$peralatanx13);
        $peralatanx15=str_replace("</span>",'',$peralatanx14);
		$peralatanx16=str_replace("<p>",'',$peralatanx15);
		$peralatanx17=str_replace("<li>",'',$peralatanx16);
		$write->easyCell($peralatanx17, 'align:L; colspan:2;');
		//$write->easyCell(iconv("UTF-8", 'KOI8-R',$ia02['peralatan']), 'align:L; colspan:2;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Waktu :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data waktunya
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell($ia02['waktu'].' menit', 'align:L; colspan:2;');
		$write->printRow();
		$write->endTable(5);
	}else{
		$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:C; font-family:arial; font-size:12');
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Skenario Tugas Praktik Demonstrasi :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data skenarionya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Perlengkapan dan Peralatan :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data perlengkapannya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->easyCell('', 'align:C; font-style:B;');
		$write->easyCell('Waktu :', 'align:L; colspan:2; font-style:B;');
		$write->printRow();
		// data waktunya
		$write->rowStyle('min-height:20');
		$write->easyCell('', 'align:L; colspan:3;');
		$write->printRow();
		$write->endTable(5);
	}
}
// Tandatangan Asesi dan Asesor
$write=new easyTable($pdf, '{60,10, 120}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('ASESI :', 'align:L; valign:T; colspan:3; border:LTBR;');
$write->printRow();
$write->easyCell('Nama', 'align:L; valign:T; border:LTBR;');
$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
$write->easyCell($as['nama'], 'align:L; font-size:12; font-style:B; border:LTBR;');
$write->printRow();
//$write->rowStyle('min-height:20');
// tandatangan Asesi LSP
$urltandatanganasesi=$iden['url_domain']."/asesi/media.php?module=form-fr-ia-01-2023&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiia01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatanganasesi' ORDER BY `id` DESC";
$cekttdasesiia01=$conn->query($sqlcekttdasesiia01);
$jumttdasesi=$cekttdasesiia01->num_rows;
$ttdas=$cekttdasesiia01->fetch_assoc();

//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
if ($jumttdasesi>0){
	$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:M; border:LTB; font-size:12; border:LTBR;');
	if ($jumttdasesi>0){
		$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:B; font-size:10; font-style:B; border:TBR;');
	}else{
		$write->easyCell('', 'align:L; border:BR;');
	}
	$write->printRow();
}else{
	$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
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
	$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ia-01-2023&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.01. CL - CEKLIS OBSERVASI AKTIVITAS DI TEMPAT KERJA ATAU TEMPAT KERJA SIMULASI' AND `penandatangan`='$asr2[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc();

	//$tglttdasesi=tgl_indo($jjw['tanggal_asesittd']);
	if ($jumttdadmin>0){
		$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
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
		$write->easyCell('Tanda tangan/ Tanggal', 'align:L; valign:M; border:LTBR;');
		$write->easyCell(':', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->easyCell('', 'align:C; border:LTB; font-size:12; font-style:B; border:LTBR;');
		$write->printRow();
	}
}
$write->endTable(5);
// Penyusun dan Validator
$write=new easyTable($pdf, '{25,10,65,50,40}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PENYUSUN DAN VALIDATOR', 'align:L; font-style:B; colspan:3');
$write->printRow();
$write->easyCell('STATUS', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NO.', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NAMA', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('NOMOR MET', 'align:C; border:LTB; font-size:12; font-style:B; bgcolor:#C6C6C6;');
$write->easyCell('TANDA TANGAN DAN TANGGAL', 'align:C; font-size:12; font-style:B; border:LTBR; bgcolor:#C6C6C6;');
$write->printRow();
$write->rowStyle('min-height:20');
$write->easyCell('Penyusun', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-1'";
$getpenyusunb=$conn->query($sqlgetpenyusunb);
$jumpenyusun=$getpenyusunb->num_rows;
if($jumpenyusun>0){
	$penyb=$getpenyusunb->fetch_assoc();
	$sqlgetasesor="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb[id_asesor]'";
	$getasesor=$conn->query($sqlgetasesor);
	$gas=$getasesor->fetch_assoc();
	$write->easyCell($gas['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$getkandidat."&idsk=".$sq['id'];
	$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a' ORDER BY `id` DESC LIMIT 1";
	$getperstja=$conn->query($sqlgetperstja);
	$prstja=$getperstja->fetch_assoc();
	//cek tandatangan digital
	$urltandatangana=$iden['url_domain']."/persetujuandokumen.php?id=".$prstja['id_persetujuan'];
	$namadokumena="Surat Tugas Penyusun MAPA 01 kepada ".$gas['nama'];
	$sqlcekttdasesiapl01a="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumena' AND `penandatangan`='$gas[nama]' AND `url_ditandatangani`='$urltandatangana' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01a=$conn->query($sqlcekttdasesiapl01a);
	$jumttdasesia=$cekttdasesiapl01a->num_rows;
	$ttdasa=$cekttdasesiapl01a->fetch_assoc();
	$tglttdnyaa=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesia>0){
		$write->easyCell($tglttdnyaa, 'img:../'.$ttdasa['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp1="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp1=$conn->query($sqlcekttdspesimenp1);
		$jumttdspcp1=$cekttdspesimenp1->num_rows;
		$ttdspcp1=$cekttdspesimenp1->fetch_assoc();
		if($jumttdspcp1>0){
			$write->easyCell($tglttdnyaa, 'img:'.$ttdspcp1['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunb2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Penyusun-2'";
$getpenyusunb2=$conn->query($sqlgetpenyusunb2);
$jumpenyusun2=$getpenyusunb2->num_rows;
if($jumpenyusun2>0){
	$penyb2=$getpenyusunb2->fetch_assoc();
	$sqlgetasesor2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penyb2[id_asesor]'";
	$getasesor2=$conn->query($sqlgetasesor2);
	$gas2=$getasesor2->fetch_assoc();
	$write->easyCell($gas2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gas2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$getkandidat."&idsk=".$sq['id'];
	$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b' ORDER BY `id` DESC LIMIT 1";
	$getperstjb=$conn->query($sqlgetperstjb);
	$prstjb=$getperstjb->fetch_assoc();
	//cek tandatangan digital
	$urltandatanganb=$iden['url_domain']."/persetujuandokumen.php?id=".$prstjb['id_persetujuan'];
	$namadokumenb="Surat Tugas Penyusun MAPA 01 kepada ".$gas2['nama'];
	$sqlcekttdasesiapl01b="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumenb' AND `penandatangan`='$gas2[nama]' AND `url_ditandatangani`='$urltandatanganb' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01b=$conn->query($sqlcekttdasesiapl01b);
	$jumttdasesib=$cekttdasesiapl01b->num_rows;
	$ttdasb=$cekttdasesiapl01b->fetch_assoc();
	$tglttdnyab=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesib>0){
		$write->easyCell($tglttdnyab, 'img:../'.$ttdasb['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimenp2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gas2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimenp2=$conn->query($sqlcekttdspesimenp2);
		$jumttdspcp2=$cekttdspesimenp2->num_rows;
		$ttdspcp2=$cekttdspesimenp2->fetch_assoc();
		if($jumttdspcp2>0){
			$write->easyCell($tglttdnyab, 'img:'.$ttdspcp2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:10; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('Validator', 'align:L; valign:M; border:LTBR; rowspan:2');
$write->easyCell('1', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-1'";
$getpenyusunbval=$conn->query($sqlgetpenyusunbval);
$jumpenyusunval=$getpenyusunbval->num_rows;
if($jumpenyusunval>0){
	$penybval=$getpenyusunbval->fetch_assoc();
	$sqlgetasesorval="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval[id_asesor]'";
	$getasesorval=$conn->query($sqlgetasesorval);
	$gasval=$getasesorval->fetch_assoc();
	$write->easyCell($gasval['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$getkandidat."&idsk=".$sq['id'];
	$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1' ORDER BY `id` DESC LIMIT 1";
	$getperstj=$conn->query($sqlgetperstj);
	$prstj=$getperstj->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj['id_persetujuan'];
	$namadokumen="Surat Tugas Validator MAPA 01 kepada ".$gasval['nama'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen' AND `penandatangan`='$gasval[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$tglttdnya=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi>0){
		$write->easyCell($tglttdnya, 'img:../'.$ttdas['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen=$conn->query($sqlcekttdspesimen);
		$jumttdspc=$cekttdspesimen->num_rows;
		$ttdspc=$cekttdspesimen->fetch_assoc();
		if($jumttdspc>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->rowStyle('min-height:20');
$write->easyCell('2', 'align:L; valign:M; font-size:12; border:TBR;');
$sqlgetpenyusunbval2="SELECT `id_asesor` FROM `asesor_mapa1` WHERE `id_skemakkni`='$sq[id]' AND `sebagai`='Validator-2'";
$getpenyusunbval2=$conn->query($sqlgetpenyusunbval2);
$jumpenyusunval2=$getpenyusunbval2->num_rows;
if($jumpenyusunval2>0){
	$penybval2=$getpenyusunbval2->fetch_assoc();
	$sqlgetasesorval2="SELECT `id`,`nama`,`no_induk` FROM `asesor` WHERE `id`='$penybval2[id_asesor]'";
	$getasesorval2=$conn->query($sqlgetasesorval2);
	$gasval2=$getasesorval2->fetch_assoc();
	$write->easyCell($gasval2['nama'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell($gasval2['no_induk'], 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	//cek persetujuan dokumen
	$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=".$getkandidat."&idsk=".$sq['id'];
	$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya2' ORDER BY `id` DESC LIMIT 1";
	$getperstj2=$conn->query($sqlgetperstj2);
	$prstj2=$getperstj2->fetch_assoc();
	//cek tandatangan digital
	$urltandatangan2=$iden['url_domain']."/persetujuandokumen.php?id=".$prstj2['id_persetujuan'];
	$namadokumen2="Surat Tugas Validator MAPA 01 kepada ".$gasval2['nama'];
	$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='$namadokumen2' AND `penandatangan`='$gasval2[nama]' AND `url_ditandatangani`='$urltandatangan2' ORDER BY `id` DESC LIMIT 1";
	$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
	$jumttdasesi2=$cekttdasesiapl012->num_rows;
	$ttdas2=$cekttdasesiapl012->fetch_assoc();
	$tglttdnya2=tgl_indo($jdq['tgl_pra_asesmen']);
	if($jumttdasesi2>0){
		$write->easyCell($tglttdnya2, 'img:../'.$ttdas2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
	}else{
		$sqlcekttdspesimen2="SELECT * FROM `logdigisign` WHERE `nama_dokumen` LIKE 'FR.APL.02. ASESMEN MANDIRI%' AND `penandatangan`='$gasval2[nama]' ORDER BY `id` DESC LIMIT 1";
		$cekttdspesimen2=$conn->query($sqlcekttdspesimen2);
		$jumttdspc2=$cekttdspesimen2->num_rows;
		$ttdspc2=$cekttdspesimen2->fetch_assoc();
		if($jumttdspc2>0){
			$write->easyCell($tglttdnya, 'img:'.$ttdspc2['file'].', h20; align:C; valign:B; font-size:10; border:TBR;');
		}else{
			$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
		}
	}
	$write->printRow();
}else{
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->easyCell('', 'align:L; valign:M; font-size:12; font-style:B; border:TBR;');
	$write->printRow();
}
$write->endTable(5);
$pdf->AliasNbPages();
//output file pdf
$fileoutputnya="Formulir-Uji-Praktek-dan-Observasi-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>