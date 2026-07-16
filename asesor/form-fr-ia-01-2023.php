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
$jumspanx=($jumlahasesor*3)+1;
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

//output file pdf
$fileoutputnya="FR-IA-01-".$skemakkni."-".$as['nama']."-v2023.pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>