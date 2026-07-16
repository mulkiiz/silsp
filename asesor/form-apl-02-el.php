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

ob_start();
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
require_once "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
if(isset($_GET['idj'])){
	$id_jadwal=addslashes($_GET['idj']);
	$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
	$jadwal=$conn->query($sqljadwal);
	$jdq=$jadwal->fetch_assoc();
	$sqljadwal2="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$jadwal2=$conn->query($sqljadwal2);
	$idss=$jadwal2->fetch_assoc();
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
}else{
	$id_asesmen=addslashes($_GET['idss']);
	$sqljadwal2="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id`='$id_asesmen'";
	$jadwal2=$conn->query($sqljadwal2);
	$idss=$jadwal2->fetch_assoc();
	$tgl_cetak = tgl_indo(date("Y-m-d"));
	$sqllsp="SELECT * FROM `lsp`";
	$lsp=$conn->query($sqllsp);
	$lq=$lsp->fetch_assoc();
	$sqlskema="SELECT * FROM `skema_kkni` WHERE `id`='$idss[id_skemakkni]'";
	$skema=$conn->query($sqlskema);
	$sq=$skema->fetch_assoc();
}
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
		//if(isset($id_jadwal)){
		//	$getcatatanbukti="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$id_asesi' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sq[id]' AND `id_jadwal`='$id_jadwal'";
		//}else{
			$getcatatanbukti="SELECT * FROM `asesi_apl02` WHERE `id_asesi`='$id_asesi' AND `id_elemen`='$el[id]' AND `id_skemakkni`='$sq[id]' AND `id_asesmen`='$idss[id]'";
		//}
		$catatanbukti=$conn->query($getcatatanbukti);
		// cek sudah isi APL 02 atau belum
		$jumcatatatanbukti=$catatanbukti->num_rows;
		if($jumcatatatanbukti>0){
			$cbkt=$catatanbukti->fetch_assoc();
			switch ($cbkt['jawaban']){
				case '1':
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; border:TR;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
				break;
				case '0':
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
					$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; border:TR;');
				break;
				default:
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
				break;
			}
			$getfilebukti="SELECT * FROM `asesi_apl02doc` WHERE `id_asesi`='$id_asesi' AND `id_elemenkompetensi`='$el[id]' AND `id_skemakkni`='$sq[id]'";
			$filebukti=$conn->query($getfilebukti);
			$jumbuktielemen=$filebukti->num_rows;
			if($jumbuktielemen>0){
				$catatanbuktinya="";
				$namabuktidok="";
				$nodokapl02=1;
				while($fbk=$filebukti->fetch_assoc()){
					$sqlcekgetnama="SELECT `nama_doc` FROM `asesi_portfolio` WHERE `id_asesi`='$id_asesi' AND `file`='$fbk[file_portfolio]'";
					$cekgetnama=$conn->query($sqlcekgetnama);
					$jmnmpor=$cekgetnama->num_rows;
					if($jmnmpor>0){
						$nmport=$cekgetnama->fetch_assoc();
						if($nodokapl02<2){
							$namabuktidok=$nmport['nama_doc'];
						}else{
							$namabuktidok=$nmport['nama_doc'].", ".$namabuktidok;
						}
					}
					$nodokapl02++;
				}
				if (!empty($cbkt['keterangan_bukti'])){
					$catatanbuktinya="Bukti dokumen ". $namabuktidok.", ".$cbkt['keterangan_bukti'];
				}else{
					$catatanbuktinya="Bukti dokumen ". $namabuktidok;
				}
			}else{
				$catatanbuktinya=$cbkt['keterangan_bukti'];
			}
	
		}else{
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
			$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; border:TR;');
			$catatanbuktinya='';
		}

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
$sqlgetasesmen="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id`='$idss[id]'";
$getasesmen=$conn->query($sqlgetasesmen);
$getassm=$getasesmen->fetch_assoc();
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
$jumasesornya=$getasesor->num_rows;
if($jumasesornya>0){
	$jumspankol=(6+($jumasesornya*3))-3;
	switch ($getassm['status_apl02']){
		default:
			if ($jumasesornya>1){
				$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
				melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:'.$jumspankol.';');
			}else{
				if(empty($idss['pendekatan_apl02'])){
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
				}else{
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:6;');
				}
			}
		break;
		case "A":
			if ($jumasesornya>1){
				$write->easyCell('Asesmen dapat dilanjutkan
				melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:'.$jumspankol.';');	
			}else{
				if(empty($idss['pendekatan_apl02'])){
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
				}else{
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:6;');
				}
			}
		break;
		case "R":
			if ($jumasesornya>1){
				$write->easyCell('Asesmen tidak dapat dilanjutkan
				melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:'.$jumspankol.';');
			}else{
				if(empty($idss['pendekatan_apl02'])){
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
				}else{
					$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan
					melalui pendekatan '.$idss['pendekatan_apl02'], 'align:L; valign:T; border:LBR; rowspan:6;');
				}
			}
		break;
	}
	$write->easyCell('Nama', 'align:L; border:LTBR;');
	$write->easyCell($as['nama'], 'align:L; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/
	Tanggal', 'align:L; border:LTBR;');
	$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;ida=".$as['no_pendaftaran']."&amp;idj=".$jdq['id'];
	$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;idss=".$idss['id']."&amp;ida=".$as['no_pendaftaran'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	if ($jumttdasesi>0){
		$ttdas=$cekttdasesiapl01->fetch_assoc();
		$tgl_cetakasesi=$jdq['tgl_pra_asesmen'];
		$tgl_cetakas=tgl_indo($tgl_cetakasesi);
		$write->easyCell($tgl_cetakas, 'img:'.$ttdas['file'].', h20; align:C; border:LTBR; font-style:B;');
	}else{
		$write->easyCell($tgl_cetakas, 'align:L; border:LTBR;');
	}
	$write->printRow();
	$write->easyCell('Ditinjau Oleh Asesor :', 'align:L; border:LTR; colspan:2;');
	$write->printRow();
	$noasr=1;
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
		$write->easyCell('Nama :', 'align:L; border:LTBR;');
		$write->easyCell($namaasesor, 'align:L; border:LTBR;');
		$write->printRow();
		$write->easyCell('No. Reg:', 'align:L; border:LTBR;');
		$write->easyCell($asr['no_induk'], 'align:L; border:LTBR;');
		$write->printRow();
		$write->rowStyle('min-height:20');
		$write->easyCell('Tanda tangan/
		Tanggal', 'align:L; border:LTBR;');
		// tandatangan asesor
		$urltandatanganas=$iden['url_domain']."/asesor/media.php?module=form-apl-02-el&amp;ida=".$as['no_pendaftaran']."&amp;idj=".$jdq['id'];
		$urltandatanganasalt=$iden['url_domain']."/asesor/media.php?module=form-apl-02-el&amp;ida=".$as['no_pendaftaran']."&amp;idss=".$idss['id'];
		$sqlcekttdasesiapl01as="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganas' OR `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganasalt' ORDER BY `id` DESC";
		$cekttdasesiapl01as=$conn->query($sqlcekttdasesiapl01as);
		$jumttdasesias=$cekttdasesiapl01as->num_rows;
		if ($jumttdasesias>0){
			$ttdasas=$cekttdasesiapl01as->fetch_assoc();
			$tgl_ttdasesor=$jdq['tgl_pra_asesmen'];
			$tgl_cetakaso=tgl_indo($tgl_ttdasesor);
			$write->easyCell($tgl_cetakaso, 'img:'.$ttdasas['file'].', h20; align:C; valign:T; border:LTBR;');
		}else{
			$write->easyCell('', 'align:L; border:LTBR;');
		}
		$write->printRow();
	}
}else{
	$write->easyCell('Asesmen dapat / tidak dapat dilanjutkan melalui pendekatan ....................', 'align:L; valign:T; border:LBR; rowspan:6;');
	$write->easyCell('Nama', 'align:L; border:LTBR;');
	$write->easyCell($as['nama'], 'align:L; border:LTBR;');
	$write->printRow();
	$write->rowStyle('min-height:20');
	$write->easyCell('Tanda tangan/
	Tanggal', 'align:L; border:LTBR;');
	$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;ida=".$as['no_pendaftaran']."&amp;idj=".$jdq['id'];
	$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=form-apl-02-el&amp;idss=".$idss['id']."&amp;ida=".$as['no_pendaftaran'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$tgl_cetakasesi=$jdq['tgl_pra_asesmen'];
	$tgl_cetakas=tgl_indo($tgl_cetakasesi);
	if ($jumttdasesi>0){
		$ttdas=$cekttdasesiapl01->fetch_assoc();
		$write->easyCell($tgl_cetakas, 'img:'.$ttdas['file'].', h20; align:C; border:LTBR; font-style:B;');
	}else{
		$write->easyCell($tgl_cetakas, 'align:L; border:LTBR;');
	}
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
}
$write->endTable(0);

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
$fileoutputnya="FR-APL-02-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>