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
	$id_asesi=addslashes($_GET['ida']);
	$id_jadwal=addslashes($_GET['idj']);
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
	$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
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

	$write=new easyTable($pdf, 1, 'width:180;  font-style:B; font-size:12;font-family:arial;');
	$write->easyCell('FR.IA.05A. DPT - PERTANYAAN TERTULIS PILIHAN GANDA', 'align:L;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{50, 20, 5, 105}', 'width:180; align:C; font-style:B; font-family:arial; font-size:12');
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
	$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($jdq['jam_asesmen'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->endTable(5);

	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	$write=new easyTable($pdf, '{10,10,160}', 'width:180; align:C; font-family:arial; font-size:12');
	$write->easyCell('Jawab semua pertanyaan berikut:', 'align:L; valign:T; colspan:3; font-size:11;');
	$write->printRow();
	// cek apakah ada paket soal
	$sqlcekpaketsoal="SELECT `id` FROM `skema_paketsoal` WHERE `id_skemakkni`='$sq[id]'";
	$cekpaketsoal=$conn->query($sqlcekpaketsoal);
	$jumpaketsoal=$cekpaketsoal->num_rows;
	if($jumpaketsoal>0){
		// cek triger asesor
		$sqlgettrigersoal="SELECT `id`,`id_paketsoal` FROM `asesi_aksessoal` WHERE `id_asesi`='$id_asesi' AND `id_skemakkni`='$jdq[id_skemakkni]' AND `id_jadwal`='$id_jadwal' AND `jenis_soal`='FR.IA.05' ORDER BY `id` DESC LIMIT 1";
		$gettrigersoal=$conn->query($sqlgettrigersoal);
		$jumtriger=$gettrigersoal->num_rows;
		if($jumtriger>0){
			$pktslx=$gettrigersoal->fetch_assoc();
			// ===================================== kondisi terdapat paket soal =======================================================
			if (!empty($pktslx['id_paketsoal'])){
				switch($pktslx['id_paketsoal']){
					case "R":
						$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id_skemakkni`='$jd[id_skemakkni]' ORDER BY RAND() LIMIT 1";
						$cekpaketsoal=$conn->query($sqlcekpaketsoal);
						$pkts=$cekpaketsoal->fetch_assoc();
						$id_paketsoal=$pkts['id'];
					break;
					default:
						$id_paketsoal=$pktslx['id_paketsoal'];
					break;
				}
			}
			// ambil paket soal
			$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id`='$id_paketsoal'";
			$cekpaketsoal=$conn->query($sqlcekpaketsoal);
			$pkts=$cekpaketsoal->fetch_assoc();
			$sqlgetsoal2ps="SELECT * FROM `skema_soalpg` WHERE `id_paketsoal`='$id_paketsoal' ORDER BY `id` ASC, `no_urut` ASC";
			$getsoal2ps=$conn->query($sqlgetsoal2ps);
			$noku=1;
			$nopp=1;
			while ($unkps=$getsoal2ps->fetch_assoc()){
				$sqlgetsoal2="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$unkps[id_soal]'";
				$getsoal2=$conn->query($sqlgetsoal2);
				$unk=$getsoal2->fetch_assoc();
				// cek apa ada foto soal
				if (!empty($unk['fotosoal1'])){
					$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; rowspan:2; border:LTB');
					$pertanyaanx=str_replace("<p>","",$unk['pertanyaan']);
					$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
					$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
					$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
					$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
					$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
					$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
					$write->easyCell('', 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TR');
					$write->printRow();
					if(!empty($unk['fotosoal2'])){
						$write->easyCell($pertanyaanx7, 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TRB');
						$write->printRow();
					}else{
						$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:RB');
						$write->printRow();
					}
				}else{
					$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
					$pertanyaanx=str_replace("<p>","",$unk['pertanyaan']);
					$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
					$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
					$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
					$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
					$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
					$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
					if(!empty($unk['fotosoal2'])){
						$write->easyCell($pertanyaanx7, 'img:../foto_soal/'.$unk['fotosoal1'].', w170; align:L; valign:T; font-size:12; colspan:2; border:TRB');
						$write->printRow();
					}else{
						$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:TRB');
						$write->printRow();
					}
				}
				// pilihan jawaban
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:LT');
				$write->easyCell('a. ', 'align:L; valign:T; font-size:12; border:T');
				$write->easyCell($unk['pilihan_a'], 'align:L; valign:T; font-size:12; border:TR');
				$write->printRow();
				$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
				$write->easyCell('b. ', 'align:L; valign:T; font-size:12;');
				$write->easyCell($unk['pilihan_b'], 'align:L; valign:T; font-size:12; border:R');
				$write->printRow();
				if (!empty($unk['pilihan_d'])){
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
					$write->easyCell('c. ', 'align:L; valign:T; font-size:12;');
					$write->easyCell($unk['pilihan_c'], 'align:L; valign:T; font-size:12; border:R');
					$write->printRow();
					if (!empty($unk['pilihan_e'])){
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
						$write->easyCell('d. ', 'align:L; valign:T; font-size:12;');
						$write->easyCell($unk['pilihan_d'], 'align:L; valign:T; font-size:12; border:R');
						$write->printRow();
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
						$write->easyCell('e. ', 'align:L; valign:T; font-size:12; border:B');
						$write->easyCell($unk['pilihan_e'], 'align:L; valign:T; font-size:12; border:RB');
						$write->printRow();
					}else{
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
						$write->easyCell('d. ', 'align:L; valign:T; font-size:12; border:B');
						$write->easyCell($unk['pilihan_d'], 'align:L; valign:T; font-size:12; border:RB');
						$write->printRow();
					}
				}else{
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
					$write->easyCell('c. ', 'align:L; valign:T; font-size:12; border:B');
					$write->easyCell($unk['pilihan_c'], 'align:L; valign:T; font-size:12; border:RB');
					$write->printRow();
				}
				$nopp++;
			}
		}else{
			$write->easyCell('(Asesor belum memilih paket soal)', 'align:L; valign:T; font-size:12; colspan:3; border:TRB');
			$write->printRow();
		}
	}else{
		$noku=1;
		$nopp=1;
		while ($unkb=$getunitkompetensib->fetch_assoc()){
			$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaantulispg` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id_unitkompetensi` ASC, `no_urut` ASC";
			$getpertanyaan=$conn->query($sqlgetpertanyaan);
			$jumpertanyaan=$getpertanyaan->num_rows;

			while ($gpp=$getpertanyaan->fetch_assoc()){
				if (!empty($gpp['pertanyaan'])){
					$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
					$pertanyaanx=str_replace("<p>","",$gpp['pertanyaan']);
					$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
					$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
					$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
					$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
					$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5);
					$pertanyaanx7=str_replace("&nbsp;",' ',$pertanyaanx6);
					$write->easyCell($pertanyaanx7, 'align:L; valign:T; font-size:12; colspan:2; border:TRB');
					$write->printRow();
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:LT');
					$write->easyCell('a. ', 'align:L; valign:T; font-size:12; border:T');
					$write->easyCell($gpp['pilihan_a'], 'align:L; valign:T; font-size:12; border:TR');
					$write->printRow();
					$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
					$write->easyCell('b. ', 'align:L; valign:T; font-size:12;');
					$write->easyCell($gpp['pilihan_b'], 'align:L; valign:T; font-size:12; border:R');
					$write->printRow();
					if (!empty($gpp['pilihan_d'])){
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
						$write->easyCell('c. ', 'align:L; valign:T; font-size:12;');
						$write->easyCell($gpp['pilihan_c'], 'align:L; valign:T; font-size:12; border:R');
						$write->printRow();
						if (!empty($gpp['pilihan_e'])){
							$write->easyCell('', 'align:L; valign:T; font-size:12; border:L');
							$write->easyCell('d. ', 'align:L; valign:T; font-size:12;');
							$write->easyCell($gpp['pilihan_d'], 'align:L; valign:T; font-size:12; border:R');
							$write->printRow();
							$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
							$write->easyCell('e. ', 'align:L; valign:T; font-size:12; border:B');
							$write->easyCell($gpp['pilihan_e'], 'align:L; valign:T; font-size:12; border:RB');
							$write->printRow();
						}else{
							$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
							$write->easyCell('d. ', 'align:L; valign:T; font-size:12; border:B');
							$write->easyCell($gpp['pilihan_d'], 'align:L; valign:T; font-size:12; border:RB');
							$write->printRow();
						}
					}else{
						$write->easyCell('', 'align:L; valign:T; font-size:12; border:LB');
						$write->easyCell('c. ', 'align:L; valign:T; font-size:12; border:B');
						$write->easyCell($gpp['pilihan_c'], 'align:L; valign:T; font-size:12; border:RB');
						$write->printRow();
					}
					$nopp++;
				}
			}
		}
	}
	$write->endTable(5);

	// Penyusun dan Validator
	$write=new easyTable($pdf, '{25,10,55,50,40}', 'width:180; align:L font-family:arial; font-size:12');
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
		$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
	// IA 05 C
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
	$write=new easyTable($pdf, '{30, 120, 30}', 'width:180; align:C; font-style:B; font-family:arial;');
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
	$write->easyCell('FR.IA.05C. LEMBAR JAWABAN PILIHAN GANDA', 'align:L;');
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
	$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($jdq['jam_asesmen'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
	$write->endTable(5);

	//$write=new easyTable($pdf, '{10,42.5,20,20,5,10,42.5,20,20}', 'width:180; align:C; font-family:arial; font-size:12');
	$write=new easyTable($pdf, '{10,140,20,20}', 'width:190; align:C; font-family:arial; font-size:12');
	//$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:9; font-size:11;');
	$write->easyCell('Lembar Jawaban Pertanyaan Tertulis - Pilihan Ganda:', 'align:L; valign:T; colspan:4; font-size:11;');
	$write->printRow();
	$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
	$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
	$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');
	/*$write->easyCell('', 'align:C; font-size:10;');
	$write->easyCell('No.', 'align:C; font-size:10; border:LTBR; rowspan:2;');
	$write->easyCell('Jawaban', 'align:C; font-size:10; border:LTBR; rowspan:2;');
	$write->easyCell('Pencapaian', 'align:C; font-size:10; border:LTBR; colspan:2;');*/
	$write->printRow();
	$write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR');
	//$write->easyCell('', 'align:C; font-size:10;');
	/* $write->easyCell('Ya', 'align:C; font-size:10; border:LTBR');
	$write->easyCell('Tidak', 'align:C; font-size:10; border:LTBR'); */
	$write->printRow();
	$nopp=1;
	//$skortotal=0;
	// mendapatkan paket soal
	$sqlgettrigersoal="SELECT `id`,`id_paketsoal` FROM `asesi_aksessoal` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `jenis_soal`='FR.IA.05' ORDER BY `id` DESC LIMIT 1";
	$gettrigersoal=$conn->query($sqlgettrigersoal);
	$jumtriger=$gettrigersoal->num_rows;
	if($jumtriger>0){
		$pktslx=$gettrigersoal->fetch_assoc();
		// ===================================== kondisi terdapat paket soal =======================================================
		if (!empty($pktslx['id_paketsoal'])){
			switch($pktslx['id_paketsoal']){
				case "R":
					$sqlcekpaketsoal="SELECT * FROM `skema_paketsoal` WHERE `id_skemakkni`='$jd[id_skemakkni]' ORDER BY RAND() LIMIT 1";
					$cekpaketsoal=$conn->query($sqlcekpaketsoal);
					$pkts=$cekpaketsoal->fetch_assoc();
					$id_paketsoal=$pkts['id'];
					$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
				break;
				default:
					$id_paketsoal=$pktslx['id_paketsoal'];
					$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `percobaan`='$id_paketsoal' ORDER BY `id_pertanyaan` ASC";
				break;
			}
		}else{
			$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
		}
	}else{
		$sqlgetpertanyaan="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' ORDER BY `id_pertanyaan` ASC";
		$id_paketsoal == NULL;
	}
	/* $getpertanyaan=$conn->query($sqlgetpertanyaan);
	$jumpertanyaan=$getpertanyaan->num_rows; */
	$getpertanyaan=$conn->query($sqlgetpertanyaan);
	while ($gpp=$getpertanyaan->fetch_assoc()){
		//$sqlgetpertanyaanxx="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_unitkompetensi`='$unkb[id]' AND `percobaan`='$id_paketsoal' AND `jawaban` IS NOT NULL ORDER BY `id_pertanyaan` ASC";
		//$getpertanyaanxx=$conn->query($sqlgetpertanyaanxx);
		//$gppxx=$getpertanyaanxx->fetch_assoc();
		//if (!empty($gpp['id_pertanyaan'])){
			//$sqlambiljawaban="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_unitkompetensi`='$unkb[id]' AND `id_pertanyaan`='$gpp[id]'";
			//$sqlambiljawaban="SELECT * FROM `asesmen_ia05` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp[id_pertanyaan]' AND `percobaan`='$id_paketsoal' ORDER BY `waktu` DESC LIMIT 1";
			//$ambiljawaban=$conn->query($sqlambiljawaban);
			/*$jwbnx=$getpertanyaan->fetch_assoc();
			$sqlgetpertanyaanx="SELECT * FROM `skema_pertanyaantulispg` WHERE `id`='$gpp[id_pertanyaan]'";
			$getpertanyaanx=$conn->query($sqlgetpertanyaanx);
			$gppx=$getpertanyaanx->fetch_assoc(); */
			
			$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
			/* $pertanyaanx=str_replace("<p>","",$gppx['pertanyaan']);
			$pertanyaanx2=str_replace("</p>","",$pertanyaanx);
			$pertanyaanx3=str_replace("&hellip;",";",$pertanyaanx2);
			$pertanyaanx4=str_replace("&lsquo;","'",$pertanyaanx3);
			$pertanyaanx5=str_replace("&rsquo;","'",$pertanyaanx4);
			$pertanyaanx6=str_replace("&ldquo;",'"',$pertanyaanx5); */
			//switch ($gpp['jawaban']){
				/* default:
					$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
				break;
				case "a": */
					$write->easyCell($gpp['jawaban'], 'align:L; valign:T; font-size:12; border:LTBR');
					if($gpp['skor']>0){
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}else{
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}
				/* break;
				case "b":
					$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
					if($gpp['skor']==1){
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}else{
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}
				break;
				case "c":
					$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
					if($gpp['skor']==1){
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}else{
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}
				break;
				case "d":
					$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
					if($gpp['skor']==1){
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}else{
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}
				break;
				case "e":
					$write->easyCell($gpp['jawaban'].' - '.$gpp['id_pertanyaan'], 'align:L; valign:T; font-size:12; border:LTBR');
					if($gpp['skor']==1){
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}else{
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					}
				break;
			} */
			//$write->easyCell('SKOR', 'align:C; valign:T; font-size:12; border:LTBR; font-style:B; colspan:2');
			//$write->easyCell($jwbnx['skor'], 'align:L; valign:T; font-size:12; font-style:B; border:LTRB;');
			//$write->easyCell('', 'align:L; valign:T; font-size:12;');
			//$write->easyCell('', 'align:L; valign:T; font-size:12; border:LTBR');
			//$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
			//$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');

			$write->printRow();
			//$skortotal=$skortotal+$jwbnx['skor'];
			$nopp++;
		//}
	}

	// hitung jumlah soal/jawaban

	// dibagi dua kolom

	$write->endTable(5);

	// umpan balik asesi
	$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getkeputusan=$conn->query($sqlgetkeputusan);
	$getk=$getkeputusan->fetch_assoc();

	$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
	$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');

	switch($getk['rekomendasi_ia05']){
		case "K":
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan tercapai', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell('', 'align:L; valign:T; border:LBR;');
			$write->printRow();
		break;
		case "BK":
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan belum tercapai', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell($getk['umpan_balik_ia05'], 'align:L; valign:T; border:LBR;');
			$write->printRow();
		break;
		default:
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell('', 'align:L; valign:T; border:LBR;');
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
	$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-ia-05&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:T; border:LTBR;');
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
		$write->rowStyle('min-height:30');
		$write->easyCell('Tanda tangan/ tanggal', 'align:L; valign:T; border:LTBR;');
		$write->easyCell(':', 'align:C; valign:T; border:LTBR;');
		// tandatangan Asesor LSP
		$urltandatanganasesor=$iden['url_domain']."/asesor/media.php?module=form-ia-05&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
		$sqlcekttdasesor="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.05. PERTANYAAN TERTULIS PILIHAN GANDA' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganasesor' ORDER BY `id` DESC";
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
	$pdf->AliasNbPages();
	// IA 06 A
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
	$write->easyCell('FR.IA.06A. DPT - DAFTAR PERTANYAAN TERTULIS ESAI', 'align:L;');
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
	$write->easyCell('Waktu', 'align:L; font-size:10; colspan:2; border:LTBR');
	$write->easyCell(':', 'align:C; font-size:10; border:LTBR');
	$write->easyCell($jdq['jam_asesmen'], 'align:L; font-size:10; border:LTBR');
	$write->printRow();
	$write->easyCell('*Coret yang tidak perlu', 'align:L; font-size:10; colspan:4;');
	$write->printRow();
	$write->endTable(5);

	$write=new easyTable($pdf, '{10,180}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Jawablah semua pertanyaan di bawah ini:', 'align:L; valign:T; colspan:2; font-size:11;');
	$write->printRow();

	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	$noku=1;
	$nopp=1;
	while ($unkb=$getunitkompetensib->fetch_assoc()){

		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;

		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:12; border:LTB');
				// remove html character =============================
				$string1=$gpp['pertanyaan'];
					$string1=str_replace("<p>", "", $string1 );
					$string1=str_replace("<ol>", "", $string1 );
					$string1=str_replace("<li>", "", $string1 );
					$string1=str_replace("<ul>", "", $string1 );
					$string1=str_replace("</p>", "", $string1 );
					$string1=str_replace("</ol>", "", $string1 );
					$string1=str_replace("</li>", "", $string1 );
					$string1=str_replace("</ul>", "", $string1 );
				$string1=str_replace("&nbsp", " ", $string1 );
					$string1=str_replace("&", "", $string1 );
					$string1=str_replace(">", "", $string1 );
					$string1=str_replace("<", "", $string1 );
					$string1=str_replace("&agrave;", "", $string1 );
					$string1=str_replace("&euml;", "", $string1 );
					$string1=str_replace("\"", "", $string1 );
					$string1=str_replace("&lt;br /&gt;", "", $string1 );
					$string1=str_replace("&eacute;", "", $string1 );
					$string1=str_replace("�", "", $string1 );
				//==================================================

				$write->easyCell($string1, 'align:L; valign:T; font-size:12; border:TRB');
				$write->printRow();
				$nopp++;
			}
		}
		
	}
	/* $write->easyCell('* Pelatih/Asesor harus menggunakan kebijaksanaan (professional justification) saat menentukan apakah jawaban yang diberikan oleh Asesi dapat diterima atau tidak', 'align:L; valign:T; colspan:2; font-style:I; font-size:11;');
	$write->printRow();
	$write->easyCell('Catatan:', 'align:L; valign:T; colspan:2; font-style:I; font-size:11;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:L; valign:T; font-style:I; font-size:11;');
	$write->easyCell('Daftar pertanyaan dapat berisi pertanyaan dari semua dimensi kompetensi. Jika ada pertanyaan yang tidak dijawab, maka dapat dieksplorasi dari menilai melalui pertanyaan verbal.', 'align:L; valign:T; font-style:I; font-size:11;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:L; valign:T; font-style:I; font-size:11;');
	$write->easyCell('Pertanyaan juga dapat difokuskan pada akurasi dan presisi yang dapat membantu memberikan rekomendasi tindak lanjut untuk menilai.', 'align:L; valign:T; font-style:I; font-size:11;');
	$write->printRow();
	$write->easyCell(chr(149), 'align:L; valign:T; font-style:I; font-size:11;');
	$write->easyCell('Pertanyaan presisi jika tidak dapat dijawab, penilai disarankan untuk menambahkan lebih banyak latihan / bekerja di bawah pengawasan, sedangkan jika pertanyaan akurasi dilewatkan maka penilai direkomendasikan untuk pelatihan ulang.', 'align:L; valign:T; font-style:I; font-size:11;');
	$write->printRow(); */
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
		$urldokumennya1a="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya1b="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya1="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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
		$urldokumennya2="https://".$iden['url_domain']."/asesor/form-mapa-01-2023.php?kand=1&idsk=".$sq['id'];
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

	// cek lisensi paperless
	$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='PAPERLESS'";
	$cekparameter=$conn->query($sqlcekparameter);
	$cprm=$cekparameter->fetch_assoc();
	$ttdpaperless=$cprm['aktif'];
	if($ttdpaperless=='Y'){
		//memanggil library QR Code
		require_once("../phpqrcode/qrlib.php");

		$qrcodetext="http://".$iden['url_domain']."/signed.php?id=$ttdas[id]";
		$qrcodetext2="http://".$iden['url_domain']."/signed.php?id=$ttdad[id]";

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
		if (!empty($ttdad['id'])){
			$write->easyCell('', 'img:../foto_tandatangan/generateqr2.png, h20; align:R; valign:T; font-size:10; font-style:B;');
		}else{
			$write->easyCell('', 'align:R; valign:T; font-size:10; font-style:B;');
		}
		$write->printRow();
		$write->endTable(0);
	}
	$pdf->AliasNbPages();
	// IA 06 C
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
	$write->easyCell('FR.IA.06.C. LEMBAR JAWABAN PERTANYAAN TERTULIS ESAI', 'align:L;');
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

	$write=new easyTable($pdf, '{10,150,15,15}', 'width:190; align:L; font-family:arial; font-size:12');
	$write->easyCell('Jawaban:', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; rowspan:2; bgcolor:#C6C6C6; border:LTBR');
	$write->easyCell('Pencapaian', 'align:C; valign:M; font-size:12; font-style:B; colspan:2; bgcolor:#C6C6C6; border:LTBR');
	$write->printRow();
	$write->easyCell('Ya', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
	$write->easyCell('Tidak', 'align:C; valign:M; font-size:12; font-style:B; bgcolor:#C6C6C6; border:LTBR');
	$write->printRow();

	$sqlgetunitkompetensib="SELECT * FROM `unit_kompetensi` WHERE `id_skemakkni`='$sq[id]'";
	$getunitkompetensib=$conn->query($sqlgetunitkompetensib);
	$noku=1;
	$nopp=1;
	while ($unkb=$getunitkompetensib->fetch_assoc()){

		$sqlgetpertanyaan="SELECT * FROM `skema_pertanyaanesai` WHERE `id_unitkompetensi`='$unkb[id]' ORDER BY `id` ASC";
		$getpertanyaan=$conn->query($sqlgetpertanyaan);
		$jumpertanyaan=$getpertanyaan->num_rows;

		while ($gpp=$getpertanyaan->fetch_assoc()){
			if (!empty($gpp['pertanyaan'])){
				$write->rowStyle('min-height:40');
				$write->easyCell($nopp.'.', 'align:L; valign:T; font-size:11; font-style:B; border:LTB');
				$sqlcekjawaban="SELECT * FROM `asesmen_ia06` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal' AND `id_pertanyaan`='$gpp[id]'";
				$cekjawaban=$conn->query($sqlcekjawaban);
				$jwbx=$cekjawaban->fetch_assoc();
				if (!empty($jwbx['jawaban'])){
					$write->easyCell($jwbx['jawaban'], 'align:L; valign:T; font-size:11; font-style:B; border:TRB');
				}else{
					$write->easyCell('', 'align:L; valign:T; font-size:11; font-style:B; border:TRB');
				}
				switch ($jwbx['rekomendasi']){
					default:
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					break;
					case "K":
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					break;
					case "BK":
						$write->easyCell('', 'img:../images/unchecked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
						$write->easyCell('', 'img:../images/checked.jpg, w5, h5; align:C; valign:T; border:LTRB;');
					break;
				}
				$write->printRow();
				$nopp++;
			}
		}
		
	}
	$write->endTable(5);
	// umpan balik asesi
	$sqlgetkeputusan="SELECT * FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
	$getkeputusan=$conn->query($sqlgetkeputusan);
	$getk=$getkeputusan->fetch_assoc();

	$write=new easyTable($pdf, '{40,5,145}', 'width:190; align:L font-family:arial; font-size:10');
	$write->easyCell('Umpan balik untuk asesi:', 'align:L; valign:T; border:LTBR;  font-style:B; rowspan:3;');
	$write->easyCell(':', 'align:C; valign:M; border:LTBR; rowspan:3;');

	switch($getk['rekomendasi_ia06']){
		case "K":
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan tercapai', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell('', 'align:L; valign:T; border:LBR;');
			$write->printRow();
		break;
		case "BK":
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan belum tercapai', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell($getk['umpan_balik_ia06'], 'align:L; valign:T; border:LBR;');
			$write->printRow();
		break;
		default:
			$write->easyCell('Aspek pengetahuan seluruh unit pada kelompok pekerjaan yang diujikan (tercapai/ belum tercapai)*', 'align:L; valign:T; border:LTR;');
			$write->printRow();
			$write->rowStyle('min-height:20');
			$write->easyCell('Tuliskan unit/elemen/KUK jika belum tercapai:', 'align:L; valign:T; border:LR;');
			$write->printRow();
			$write->easyCell('', 'align:L; valign:T; border:LBR;');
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
	$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-ia-06&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.06. PERTANYAAN TERTULIS ESAI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$write->easyCell($tgl_cetak, 'img:'.$ttdas['file'].', h20; align:L; valign:T; border:LTBR;');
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
		$urltandatanganasesor=$iden['url_domain']."/asesor/media.php?module=form-fr-ia-06&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
		$sqlcekttdasesor="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.IA.06. PERTANYAAN TERTULIS ESAI' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganasesor' ORDER BY `id` DESC";
		$cekttdasesor=$conn->query($sqlcekttdasesor);
		$jumttdasr=$cekttdasesor->num_rows;
		$ttdasr=$cekttdasesor->fetch_assoc();
		if($jumttdasr>0){
			$write->easyCell($tgl_cetak, 'img:'.$ttdasr['file'].', h20; align:L; valign:T; border:LTBR;');
		}else{
			$write->easyCell($tgl_cetak, 'align:L; valign:T; border:LTBR;');
		}
		$write->printRow();
		$noasr++;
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
	$fileoutputnya="Rekaman-Uji-Tulis-FR-IA-05-dan-FR-IA-06-".$skemakkni."-".$id_jadwal."-".$id_asesi.".pdf";
	$pdf->Output($fileoutputnya,'D');
	
	ob_end_flush();

}
?>