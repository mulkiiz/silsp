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
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
$id_asesi=addslashes($_GET['ida']);
$id_jadwal=addslashes($_GET['idj']);

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);
$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getasesmen=$conn->query($sqlgetasesmen);
$gasm=$getasesmen->fetch_assoc();
$id_asesmen=$gasm['id'];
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
$write->easyCell('FR.IA.04B. PENILAIAN PROYEK SINGKAT/ KEGIATAN TERSTRUKTUR LAINNYA', 'align:L;');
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
	$asesortampil=$asesortampil."\n".$namaasesor;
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

$write=new easyTable($pdf, '{190}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; border:LTBR; bgcolor:#C6C6C6; font-style:B;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10,180}', 'width:190; align:C; font-family:arial; font-size:12');
$write->easyCell(chr(149), 'align:C; border:LT;');
$write->easyCell('Lakukan penilaian pencapaian hasil proyek singkat atau kegiatan terstruktur lainnya melalui presentasi.', 'align:L; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Penilaian dilakukan sesuai dengan IA.04A DIT - Daftar Instruksi Terstruktur (Penjelasan Proyek Singkat/ Kegiatan Terstruktur Lainnya).', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaan disampaikan oleh asesor pada setelah asesi melakukan presentasi proyek singkat/ kegiatan terstruktur lainnya.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaaan dapat dikembangkan oleh asesor berdasarkan dokumen presentasi dan atau hasil presentasi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Pertanyaan yang disampaikan untuk pemenuhan pencapaian 5 dimensi kompetensi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:L;');
$write->easyCell('Isilah kolom lingkup penyajian proyek atau kegiatan terstruktur lainnya sesuai sektor/ sub-sektor/ profesi.', 'align:L; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; border:LB;');
$write->easyCell('Berikan keputusan pencapaian berdasarkan kesimpulan jawaban asesi.', 'align:L; border:RB;');
$write->printRow();
$write->endTable(5);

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
	$sqlgetia04skema="SELECT * FROM `skema_DIT` WHERE `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
	$getia04skema=$conn->query($sqlgetia04skema);
	$jumia04=$getia04skema->num_rows;
	if($jumia04>0){
		$write=new easyTable($pdf, '{10,60,40,56,12,12}', 'width:190; align:L font-family:arial; font-size:10');
		$write->easyCell('Aspek Penilaian', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; colspan:4;');
		$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:10; border:TBR; font-style:B; colspan:2;');
		$write->printRow();
		$write->easyCell('Ya', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('Tdk', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->easyCell('Lingkup Penyajian proyek atau kegiatan terstruktur lainnya', 'align:L; valign:M; border:LTBR; font-style:B; colspan:2;');
		$write->easyCell('Daftar Pertanyaan', 'align:L; valign:M; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('Kesesuaian dengan standar kompetensi kerja (unit/elemen/KUK)', 'align:L; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$no=1;
		while($gia04=$getia04skema->fetch_assoc()){
			$write->rowStyle('min-height:20');
			$write->easyCell($no, 'align:C; valign:T; font-size:10; border:LTBR;');
			$write->easyCell($gia04['demonstration'], 'align:L; valign:T; font-size:10; border:LTBR;');
			$sqlgetia04bskema="SELECT * FROM `skema_DITpertanyaan` WHERE `id_skemakkni`='$sq[id]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
			$getia04bskema=$conn->query($sqlgetia04bskema);
			$gia04b=$getia04bskema->fetch_assoc();
			$sqlgetia04b="SELECT * FROM `asesmen_ia04b` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen' AND `id_skemakkni`='$gasm[id_skemakkni]' AND `id_kelompokpekerjaan`='$gtu[id]' ORDER BY `id` ASC";
			$getia04b=$conn->query($sqlgetia04b);
			$ia04b=$getia04b->fetch_assoc();
			$jumia04b=$getia04b->num_rows;
			if($jumia04b>0){
				$daftarpertanyaan="Pertanyaan:"."\n".$ia04b['pertanyaan']."\n"."\n"."Tanggapan:"."\n".$ia04b['tanggapan'];
				$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
				$write->easyCell($ia04b['kesesuaian'], 'align:L; valign:T; font-size:10; border:LTBR;');
				switch ($ia04b['penilaian']){
					case "K":
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');	
					break;
					case "BK":
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTBR;');	
					break;
					default:
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');	
					break;
				}
				$write->printRow();
			}else{
				$daftarpertanyaan="Pertanyaan:"."\n".$gia04b['pertanyaan']."\n"."Tanggapan:"."\n";
				$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
				$write->easyCell($gia04b['kesesuaian'], 'align:L; valign:T; font-size:10; border:LTBR;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
				$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTBR;');
				$write->printRow();
			}
			$no++;
		}
	}else{
		$write=new easyTable($pdf, '{10,60,40,56,12,12}', 'width:190; align:L font-family:arial; font-size:10');
		$write->easyCell('Aspek Penilaian', 'align:C; valign:M; border:LTR; font-style:B; rowspan:2; colspan:4;');
		$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:10; border:TBR; font-style:B; colspan:2;');
		$write->printRow();
		$write->easyCell('Ya', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('Tdk', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->easyCell('Lingkup Penyajian proyek atau kegiatan terstruktur lainnya', 'align:L; valign:M; border:LTBR; font-style:B; colspan:2;');
		$write->easyCell('Daftar Pertanyaan', 'align:L; valign:M; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('Kesesuaian dengan standar kompetensi kerja (unit/elemen/KUK)', 'align:L; font-size:10; border:TBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR; font-style:B;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('1', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('2', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('3', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('4', 'align:C; valign:M; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:C; valign:M; font-size:10; border:LTBR;');
		$daftarpertanyaan="Pertanyaan:"."\n"."\n"."Tanggapan:"."\n";
		$write->easyCell($daftarpertanyaan, 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'align:L; valign:T; font-size:10; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LTBR;');
		$write->printRow();
	}
	$write->endTable(5);
}
// umpan balik asesi
$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getkeputusan=$conn->query($sqlgetkeputusan);
$getk=$getkeputusan->fetch_assoc();

$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
$write->easyCell('Rekomendasi Asesor:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3');
switch($gasm['rekomendasi_ia04b']){
	case "K":
		$write->easyCell('Asesi telah memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan:', 'align:L; valign:T; border:LTR; colspan:2');
		$write->printRow();
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; border:L;');
		$write->easyCell('Kompeten', 'align:L; valign:T; border:R;');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LB;');
		$write->easyCell('Belum Kompeten', 'align:L; valign:T; border:BR;');
		$write->printRow();
	break;
	case "BK":
		$write->easyCell('Asesi belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan:', 'align:L; valign:T; border:LTR; colspan:2');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:L;');
		$write->easyCell('Kompeten', 'align:L; valign:T; border:R;');
		$write->printRow();
		$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; border:LB;');
		$write->easyCell('Belum Kompeten', 'align:L; valign:T; border:BR;');
		$write->printRow();
	break;
	default:
		$write->easyCell('Asesi telah memenuhi/belum memenuhi pencapaian seluruh kriteria unjuk kerja, direkomendasikan:', 'align:L; valign:T; border:LTR; colspan:2');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:L;');
		$write->easyCell('Kompeten', 'align:L; valign:T; border:R;');
		$write->printRow();
		$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:LB;');
		$write->easyCell('Belum Kompeten', 'align:L; valign:T; border:BR;');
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
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=fr-ia-04b&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.04B. PENILAIAN PROYEK SINGKAT ATAU KEGIATAN TERSTRUKTUR LAINNYA' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
if($jumttdasesi>0){
	$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:T; border:LTBR;');
}else{
	$write->easyCell($tgl_cetak, 'align:L; valign:T; border:LTBR;');
}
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
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
	$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
	// tandatangan Asesor LSP
	$urltandatanganasesor=$iden['url_domain']."/asesor/media.php?module=fr-ia-04b&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdasesor="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.04B. PENILAIAN PROYEK SINGKAT ATAU KEGIATAN TERSTRUKTUR LAINNYA' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganasesor' ORDER BY `id` DESC";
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
	$urldokumennya1a1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya1a2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya1a3="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya1a4="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya1a5="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstja="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a1' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a2' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a3' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a4' OR `persetujuan`='A' AND `entitas`='Penyusun Pertama MAPA 01' AND `url_dokumen`='$urldokumennya1a5' ORDER BY `id` DESC LIMIT 1";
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
	$urldokumennya1b1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya1b2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya1b3="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya1b4="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya1b5="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstjb="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b1' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b2' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b3' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b4' OR `persetujuan`='A' AND `entitas`='Penyusun Kedua MAPA 01' AND `url_dokumen`='$urldokumennya1b5' ORDER BY `id` DESC LIMIT 1";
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
	$urldokumennya11="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya12="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya13="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya14="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya15="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstj="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya11' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya12' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya13' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya14' OR `persetujuan`='A' AND `entitas`='Validator Pertama MAPA 01' AND `url_dokumen`='$urldokumennya15' ORDER BY `id` DESC LIMIT 1";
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
	$urldokumennya21="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
	$urldokumennya22="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=2&idsk=".$sq['id'];
	$urldokumennya23="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=3&idsk=".$sq['id'];
	$urldokumennya24="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=4&idsk=".$sq['id'];
	$urldokumennya25="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=5&idsk=".$sq['id'];
	$sqlgetperstj2="SELECT * FROM `persetujuan_dokumen` WHERE `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya21' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya22' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya23' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya24' OR `persetujuan`='A' AND `entitas`='Validator Kedua MAPA 01' AND `url_dokumen`='$urldokumennya25' ORDER BY `id` DESC LIMIT 1";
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
// cek lisensi paperless
$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='PAPERLESS'";
$cekparameter=$conn->query($sqlcekparameter);
$cprm=$cekparameter->fetch_assoc();
$ttdpaperless=$cprm['aktif'];
if($ttdpaperless=='Y'){
	//memanggil library QR Code
	require_once("../phpqrcode/qrlib.php");

	$qrcodetext="http://".$iden['url_domain']."/signed.php?id=$ttdas[id]";
	$qrcodetext2="http://".$iden['url_domain']."/signed.php?id=$ttdasr[id]";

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
	if (!empty($ttdasr['id'])){
		$write->easyCell('', 'img:../foto_tandatangan/generateqr2.png, h20; align:R; valign:T; font-size:10; font-style:B;');
	}else{
		$write->easyCell('', 'align:R; valign:T; font-size:10; font-style:B;');
	}
	$write->printRow();
	$write->endTable(0);
}

$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-IA-04B-v2023-".$skemakkni."-".$id_jadwal."-".$id_asesi."-versi-2023.pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>