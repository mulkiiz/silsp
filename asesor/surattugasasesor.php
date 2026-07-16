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
$id_asesmen=addslashes($_GET['idas']);
$id_jadwal=addslashes($_GET['idj']);

include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf2.php';
include 'fpdf-easytable-master/easyTable.php';
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
// cek apakah LSP Kontruksi
$sqlakunpupr="SELECT * FROM `user_pupr`";
$akunpupr=$conn->query($sqlakunpupr);
$pupr=$akunpupr->num_rows;
$sqlasesi="SELECT * FROM `asesor` WHERE `id`='$id_asesmen'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$sqljadwal="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$jadwal=$conn->query($sqljadwal);
$jdq=$jadwal->fetch_assoc();
$tgl_cetak = tgl_indo($jdq['tgl_asesmen']);
$tgl_cetak2 = tgl_indo($jdq['tgl_asesmen_akhir']);
$sqltuk="SELECT * FROM `tuk` WHERE `id`='$jdq[tempat_asesmen]'";
$tuk=$conn->query($sqltuk);
$tq=$tuk->fetch_assoc();
$sqllsp="SELECT * FROM `lsp`";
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
$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$id_asesmen'";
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
$sqlgetparameter="SELECT * FROM `parameter` WHERE `shortcode`='TTDDIR'";
$getparameter=$conn->query($sqlgetparameter);
$gprm=$getparameter->fetch_assoc();
//------------------------------------------------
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
if ($lq['fax']=="" OR $lq['fax']=="-"){
	$telpemail="Telp.: ".$lq['telepon']." Email : ".$lq['email'].", ".$lq['website'];
}else{
	$telpemail="Telp./Fax.: ".$lq['telepon']." / ".$lq['fax']." Email : ".$lq['email'].", ".$lq['website'];
}
$tampilperiode="Periode ".$jdq['periode']." Tahun ".$jdq['tahun']." Gelombang ".$jdq['gelombang'];
$nomorlisensi="Nomor Lisensi : ".$lq['no_lisensi'];
$alamatlsptampil=$alamatlsp." ".$alamatlsp2;
//$pdf->Cell(0, 5, '', '0', 1, 'C');
$pdf->Ln();
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-style:B; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:10;');
$write->printRow();
$write->easyCell($alamatlsptampil.'
'.$telpemail, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);
//===============================================================
$write=new easyTable($pdf, 1, 'width:190;  font-size:12;font-family:arial;');
$write->easyCell('SURAT PERINTAH TUGAS', 'font-style:B,U; align:C;');
$write->printRow();
$nomorsurattugas="No. ".$jdq['no_surattugas'];
$write->easyCell($nomorsurattugas, 'align:C;');
$write->printRow();
$write->endTable(5);
$namakota=trim($wil2b['nm_wil']);
$tglcetakkota = ucwords(strtolower($namakota)).", ".$tgl_cetak;
$tanggal = $jdq['tgl_asesmen'];
$day = date('D', strtotime($tanggal));
$dayList = array(
	'Sun' => 'Minggu',
	'Mon' => 'Senin',
	'Tue' => 'Selasa',
	'Wed' => 'Rabu',
	'Thu' => 'Kamis',
	'Fri' => 'Jumat',
	'Sat' => 'Sabtu'
);
$tanggal2 = $jdq['tgl_asesmen_akhir'];
$day2 = date('D', strtotime($tanggal2));
$dayList2 = array(
	'Sun' => 'Minggu',
	'Mon' => 'Senin',
	'Tue' => 'Selasa',
	'Wed' => 'Rabu',
	'Thu' => 'Kamis',
	'Fri' => 'Jumat',
	'Sat' => 'Sabtu'
);
$write=new easyTable($pdf, 1, 'width:190;  font-size:10;font-family:arial;');
$write->easyCell('DIPERINTAHKAN:', 'font-style:B; align:C;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{70, 5, 115}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('Kepada');
$write->easyCell(':');
$write->easyCell('');
$write->printRow();
$noasr0=1;
$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
$jumasesor1=$getasesor->num_rows;
while ($gas=$getasesor->fetch_assoc()){
	$sqlasesor="SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
	$asesor=$conn->query($sqlasesor);
	$asr=$asesor->fetch_assoc();
	if (!empty($asr['gelar_depan'])){
		if (!empty($asr['gelar_blk'])){
			$namaasesor=$asr['gelar_depan']." ".strtoupper($asr['nama']).", ".$asr['gelar_blk'];
		}else{
			$namaasesor=$asr['gelar_depan']." ".strtoupper($asr['nama']);
		}
	}else{
		if (!empty($asr['gelar_blk'])){
			$namaasesor=strtoupper($asr['nama']).", ".$asr['gelar_blk'];
		}else{
			$namaasesor=strtoupper($asr['nama']);
		}
	}
	if($noasr0>1){
		$write->easyCell('');
		$write->easyCell('');
		$write->easyCell($noasr0.'. '.$namaasesor.' (No. Reg. '.$asr['no_induk'].')', 'font-style:B;');
		$write->printRow();
	}else{
		if($jumasesor1>1){
			$write->easyCell('Nama');
			$write->easyCell(':');
			$write->easyCell($noasr0.'. '.$namaasesor.' (No. Reg. '.$asr['no_induk'].')', 'font-style:B;');
			$write->printRow();
		}else{
			$write->easyCell('Nama');
			$write->easyCell(':');
			$write->easyCell($namaasesor.' (No. Reg. '.$asr['no_induk'].')', 'font-style:B;');
			$write->printRow();
		}
	}
	$noasr0++;
}
$write->easyCell('Jabatan');
$write->easyCell(':');
$write->easyCell('Asesor');
$write->printRow();
$write->easyCell('Asal Instansi');
$write->easyCell(':');
$write->easyCell($asr['institusi_asal']);
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{70, 5, 5, 110}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('Tugas');
$write->easyCell(':');
$write->easyCell('1.');
$write->easyCell('Mengases Kompetensi');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{70, 5, 5, 40, 5, 65}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('');
$write->easyCell('');
$write->easyCell('2.');
$write->easyCell('Skema Kompetensi');
$write->easyCell(':');
$write->easyCell($skemakkni);
$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('3.');
$write->easyCell('Tempat Pelaksanaan');
$write->easyCell(':');
$sqlgetkotaprov="SELECT * FROM `data_wilayah` WHERE `id_wil`='$tq[id_wilayah]'";
$kec0=$conn->query($sqlgetkotaprov);
$kec=$kec0->fetch_assoc();
$kotaprov=trim($kec['nm_wil']);
$sqlgetkotaprov2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$kec[id_induk_wilayah]'";
$kec20=$conn->query($sqlgetkotaprov2);
$kec2=$kec20->fetch_assoc();
$kotaprov2=trim($kec2['nm_wil']);
$sqlgetkotaprov3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$kec2[id_induk_wilayah]'";
$kec30=$conn->query($sqlgetkotaprov3);
$kec3=$kec30->fetch_assoc();
$kotaprov3=trim($kec3['nm_wil']);
$keckotaprov=$kotaprov." ".$kotaprov2." ".$kotaprov3;
$tempatpelaksanaan=$tq['nama'].", ".$tq['alamat']." ".$tq['kelurahan']." ".ucwords(strtolower($keckotaprov));
$write->easyCell($tempatpelaksanaan);
$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('4.');
$write->easyCell('Hari/ Tanggal');
$write->easyCell(':');
$tglpelaksanaan=$dayList[$day]."/ ".$tgl_cetak;
$tglpelaksanaan2=$dayList2[$day2]."/ ".$tgl_cetak2;
if ($tgl_cetak==$tgl_cetak2){
	$write->easyCell($tglpelaksanaan);
}else{
	$tglpelaksanaanx=$tglpelaksanaan." sd. ".$tglpelaksanaan2;
	$write->easyCell($tglpelaksanaanx);
}
$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('5.');
$write->easyCell('Waktu');
$write->easyCell(':');
$pklpelaksanaan="Pukul ".$jdq['jam_asesmen']." s/d Selesai";
$write->easyCell($pklpelaksanaan);
$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('6.');
$write->easyCell('Peserta');
$write->easyCell(':');
$sqlasesmenasesi0="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$jdq[id]' ORDER BY `id_asesi` ASC";
$asesmenasesi0=$conn->query($sqlasesmenasesi0);
$jumlahasesi=$asesmenasesi0->num_rows;
$write->easyCell($jumlahasesi.' orang (Terlampir)');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{70, 5, 5, 110}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('');
$write->easyCell('');
$write->easyCell('7.');
if($pupr>0){
	$write->easyCell('Membuat laporan setelah selesai melaksankan tugas ditujukan kepada Ketua LSP dan paling lambat 3 (tiga) hari kerja setelah selesai melaksanakan tugas.');
}else{
	$write->easyCell('Membuat laporan setelah selesai melaksankan tugas ditujukan kepada Ketua LSP dan paling lambat 5 (lima) hari kerja setelah selesai melaksanakan tugas.');
}

$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('8.');
$write->easyCell('Melaksanakan perintah ini dengan sebaik-baiknya dan penuh tanggung jawab');
$write->printRow();
$write->easyCell('');
$write->easyCell('');
$write->easyCell('9.');
$write->easyCell('Menjaga asas ketidakberpihakan, bebas dari kepentingan apapun dan kerahasiaan dan keamanan proses uji kompetensi');
$write->printRow();
$write->endTable(5);
/*$write=new easyTable($pdf, '{10, 60, 30, 50, 40}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('No.','align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Nama Asesi/Peserta','align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Hasil Asesmen*)','align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Rekomendasi Tindak Lanjut','align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Keterangan','align:C; bgcolor:#C6C6C6; font-style:B; border:LTBR');
$write->printRow();
$sqlasesmenasesi0="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$jdq[id]' ORDER BY `id_asesi` ASC";
$asesmenasesi0=$conn->query($sqlasesmenasesi0);
$nops=1;
while ($asdj=$asesmenasesi0->fetch_assoc()){
	$sqlasesi0="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$asdj[id_asesi]'";
	$asesi0=$conn->query($sqlasesi0);
	$dtm0=$asesi0->fetch_assoc();
	$namaasesi=$dtm0['nama'];
	$organisasi=$dtm0['nama_kantor'];
	$write->easyCell($nops,'align:R; border:LTB');
	$write->easyCell($namaasesi,'align:L; border:LTB');
	$write->easyCell('','align:L; border:LTB');
	$write->easyCell('','align:L; border:LTB');
	$write->easyCell('','align:L; border:LTBR');
	$write->printRow();
	$nops++;
}
$write->easyCell('Keterangan : *)  Diisi dengan K (Kompeten) atau BK (Belum Kompeten)','align:L; colspan:5;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{190}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('Demikian berita acara ini dibuat dengan sebenarnya, untuk digunakan sebagaimana mestinya.');
$write->printRow();
$write->endTable(5); */
if ($lq['nama_jabatanpimpinan']=='Direktur'){
	$namapimpinan='Direktur';
}else{
	$namapimpinan='Ketua';
}
$ttdcetakketua=$lq['direktur'];
$write=new easyTable($pdf, '{100,90}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->easyCell('');
$write->easyCell($tglcetakkota);
$write->printRow();
if($gprm['aktif']=='N'){
	$sqlpermohonandoc="SELECT * FROM `persetujuan_dokumen` WHERE `nomor_doc`='$jdq[no_surattugas]' AND `penandatangan`='$ttdcetakketua'";
	$permohonandoc=$conn->query($sqlpermohonandoc);
	$pmdc=$permohonandoc->fetch_assoc();
	$url=$iden['url_domain']."/persetujuandokumen.php?id=".$pmdc['id_persetujuan'];
	$iddokumen=md5($url);
	$sqlgetlogdigisign="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$ttdcetakketua'";
	$getlogdigisign=$conn->query($sqlgetlogdigisign);
	$logdigisign=$getlogdigisign->fetch_assoc();
	//memanggil library QR Code
	require_once("../phpqrcode/qrlib.php");
	$qrcodetext="https://".$iden['url_domain']."/signed.php?id=".$logdigisign['id'];
	//create a QR Code and save it as a png image file named generateqr.png
	QRcode::png($qrcodetext,"../foto_tandatangan/generateqr.png");
	if (!empty($logdigisign['id'])){
		$write->easyCell('');
		$write->easyCell($namapimpinan,'valign:T;');
		$write->printRow();
		$write->easyCell('');
		$write->easyCell('','img:../images/ttd-stempel-pimpinan.png, h25; align:L');
		$write->printRow();
		$write->endTable(5);
		$write=new easyTable($pdf, '{100,90}', 'width:190; align:L; font-style:B; font-size:10;font-family:arial;');
		$write->easyCell('');
		$write->easyCell($ttdcetakketua, 'align:L;');
	}else{
		$write->rowStyle('min-height:25');
		$write->easyCell('');
		$write->easyCell($namapimpinan,'valign:T;');
		$write->printRow();
		$write->easyCell('');
		$write->easyCell('','align:L');
		$write->printRow();
		$write->endTable(5);
		$ttdcetakketua=$lq['direktur'];
		$write=new easyTable($pdf, '{100,90}', 'width:190; align:L; font-style:B; font-size:10;font-family:arial;');
		$write->easyCell('');
		$write->easyCell($ttdcetakketua, 'align:L;');
	}
	$kodeqrttd="../foto_tandatangan/generateqr.png";
	$pdf-> Image($kodeqrttd,170,260,25,25);

}else{
	if (!empty($lq['ttddigital'])){
		$write->easyCell('');
		$write->easyCell($namapimpinan,'valign:T;');
		$write->printRow();
		$write->easyCell('');
		$write->easyCell('','img:../images/ttd-stempel-pimpinan.png, h25; align:L');
		$write->printRow();
		$write->endTable(5);
		$ttdcetakketua=$lq['direktur'];
		$write=new easyTable($pdf, '{100,90}', 'width:190; align:L; font-style:B; font-size:10;font-family:arial;');
		$write->easyCell('');
		$write->easyCell($ttdcetakketua, 'align:L;');
	}else{
		$write->rowStyle('min-height:25');
		$write->easyCell('');
		$write->easyCell($namapimpinan,'valign:T;');
		$write->printRow();
		$write->endTable(5);
		$ttdcetakketua=$lq['direktur'];
		$write=new easyTable($pdf, '{100,90}', 'width:190; align:L; font-style:B; font-size:10;font-family:arial;');
		$write->easyCell('');
		$write->easyCell($ttdcetakketua, 'align:L;');
	}
}
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{70, 5, 115}', 'width:190; align:L; font-size:8;font-family:arial;');
$write->easyCell('Tembusan:');
$write->easyCell('');
$write->easyCell('');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{5, 70, 115}', 'width:190; align:L; font-size:8;font-family:arial;');
$write->easyCell('1.');
$write->easyCell('Manajer Sertifikasi LSP');
$write->easyCell('');
$write->printRow();
$write->easyCell('2.');
$write->easyCell('Manajer Administrasi & Keuangan LSP');
$write->easyCell('');
$write->printRow();
$write->easyCell('3.');
$write->easyCell('Arsip');
$write->easyCell('');
$write->printRow();
$write->endTable(0);
$pdf->AddPage('L');
$write=new easyTable($pdf, '{277}', 'width:277; font-size:12;font-family:arial;');
$write->easyCell('Lampiran : Surat '.$nomorsurattugas, 'align:L;');
$write->printRow(5);
$write->easyCell('DAFTAR PESERTA ASESMEN', 'align:C;  font-style:B;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{35, 5, 237}', 'width:277; align:L; font-size:10;font-family:arial;');
$haritanggalnya=$dayList[$day].", ".$tgl_cetak;
$keterangan2b=$tq['nama']." Ruang ...................................................................";
$write->easyCell('Hari/ tanggal','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($haritanggalnya,'font-style:B');
$write->printRow();
$write->easyCell('Tempat','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($keterangan2b,'font-style:B');
$write->printRow();
$write->easyCell('Skema Kompetensi','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($skemakkni,'font-style:B');
$write->printRow();
$write->endTable(0);
//$write=new easyTable($pdf, '{10, 40, 40, 60, 40, 40, 47}', 'width:277; align:L; border-color:#000000; font-size:9;font-family:arial;');
$write=new easyTable($pdf, '{10, 40, 40, 107, 40, 40}', 'width:277; align:L; border-color:#000000; font-size:9;font-family:arial;');
$write->easyCell('No.', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Nama Peserta', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Institusi/ Perusahaan', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Alamat', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Pekerjaan', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('No. Telp/ HP', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTBR');
//$write->easyCell('Tanda Tangan', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTBR');
$write->printRow();
$nomnya=1;
$sqlasesmenasesi="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$jdq[id]' ORDER BY `id_asesi` ASC";
$asesmenasesi=$conn->query($sqlasesmenasesi);
while ($dt=$asesmenasesi->fetch_assoc()){
	$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$dt[id_asesi]'";
	$asesi=$conn->query($sqlasesi);
	$dtm=$asesi->fetch_assoc();
	$nomnya2=$nomnya.".";
	$sqlwil1asesi="SELECT * FROM `data_wilayah` WHERE `id_wil`='$dtm[kecamatan]'";
	$wilayah1asesi=$conn->query($sqlwil1asesi);
	$wil1as=$wilayah1asesi->fetch_assoc();
	$sqlwil2asesi="SELECT * FROM `data_wilayah` WHERE `id_wil`='$dtm[kota]'";
	$wilayah2asesi=$conn->query($sqlwil2asesi);
	$wil2as=$wilayah2asesi->fetch_assoc();
	$sqlwil3asesi="SELECT * FROM `data_wilayah` WHERE `id_wil`='$dtm[propinsi]'";
	$wilayah3asesi=$conn->query($sqlwil3asesi);
	$wil3as=$wilayah3asesi->fetch_assoc();
	$alamatasesi=$dtm['alamat']." RT ".$dtm['RT']." RW ".$dtm['RW']." ".$dtm['kelurahan'].", ".trim(strtoupper($wil1as['nm_wil'])).", ".trim($wil2as['nm_wil']).", ".trim($wil3as['nm_wil']);
	$write->easyCell($nomnya2, 'border:LTB');
	$write->easyCell($dtm['nama'], 'border:LTB');
	$write->easyCell($dtm['nama_kantor'], 'border:LTB');
	$write->easyCell($alamatasesi, 'border:LTB; font-size:7');
	$sqlgetkerjaan="SELECT * FROM `pekerjaan` WHERE `id`='$dtm[pekerjaan]'";
	$getkerjaan=$conn->query($sqlgetkerjaan);
	$krjn=$getkerjaan->fetch_assoc();
	$write->easyCell($krjn['pekerjaan'], 'border:LTB');
	$write->easyCell($dtm['nohp'], 'border:LTBR');
	if($nomnya % 2 == 0){
		$nogangen=$nomnya.".";
	}else{
		$nogangen="      ".$nomnya.".";
	}
	// tandatangan Asesi
	/* $urltandatangan=$iden['url_domain']."/media.php?module=form-fr-ak-01&amp;ida=".$dt['id_asesi']."&amp;idj=".$jdq['id'];
	$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN' AND `penandatangan`='".$dtm['nama']."' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
	$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
	$jumttdasesi=$cekttdasesiapl01->num_rows;
	$ttdas=$cekttdasesiapl01->fetch_assoc();
	$urltandatangan2=$iden['url_domain']."/media.php?module=form-apl-02-el&amp;ida=".$dt['id_asesi']."&amp;idj=".$jdq['id'];
	$sqlcekttdasesiapl012="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.APL.02. ASESMEN MANDIRI' AND `penandatangan`='".$dtm['nama']."' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
	$cekttdasesiapl012=$conn->query($sqlcekttdasesiapl012);
	$jumttdasesi2=$cekttdasesiapl012->num_rows;
	$ttdas2=$cekttdasesiapl012->fetch_assoc();
	if ($jumttdasesi>0){
		$write->easyCell($nogangen, 'img:../'.$ttdas['file'].', h20; align:L; valign:T; border:LTBR');
	}else{
		if ($jumttdasesi2>0){
			$write->easyCell($nogangen, 'img:../'.$ttdas2['file'].', h20; align:L; valign:T; border:LTBR');
		}else{
			$write->easyCell($nogangen, 'border:LTBR');
		}
	} */
	$write->printRow();
	$nomnya++;
}
$write->endTable(10);
$write=new easyTable($pdf, '{90,90,97}', 'width:190; align:L; font-size:10;font-family:arial;');
$write->printRow();
//$noasr0=1;
//$getasesor0=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
//while ($gas0=$getasesor0->fetch_assoc()){
	//$asesorkompetensi="Asesor Kompetensi ".$noasr0." :";
	//$write->easyCell($asesorkompetensi,'valign:T; align:C');		
	//$write->easyCell('','valign:T; align:C');		
	//$noasr0++;
//}
$write->easyCell($namapimpinan,'valign:T;');

$write->printRow();

$noasr=1;
//$getasesor=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
/* while ($gas=$getasesor->fetch_assoc()){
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
	//$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ak-01&amp;ida=".$dt['id_asesi']."&amp;idj=".$jdq['id'];
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.01. FORMULIR PERSETUJUAN ASESMEN DAN KERAHASIAAN' AND `penandatangan`='$asr[nama]' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc(); */
	//if ($jumttdadmin>0){
	//	$write->easyCell('', 'img:'.$ttdad['file'].', h20; align:C; valign:T; font-size:10; font-style:B;');
	//}else{
		$write->rowStyle('min-height:30');
		//$write->easyCell('', 'align:C; valign:T; font-size:10; font-style:B;');
	//}
	//$noasr++;
//}
if($gprm['aktif']=='N'){
	$sqlpermohonandoc="SELECT * FROM `persetujuan_dokumen` WHERE `nomor_doc`='$jdq[no_surattugas]' AND `penandatangan`='$ttdcetakketua'";
	$permohonandoc=$conn->query($sqlpermohonandoc);
	$pmdc=$permohonandoc->fetch_assoc();
	$url=$iden['url_domain']."/persetujuandokumen.php?id=".$pmdc['id_persetujuan'];
	$iddokumen=md5($url);
	$sqlgetlogdigisign="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$ttdcetakketua'";
	$getlogdigisign=$conn->query($sqlgetlogdigisign);
	$logdigisign=$getlogdigisign->fetch_assoc();
	//memanggil library QR Code
	require_once("../phpqrcode/qrlib.php");
	$qrcodetext="https://".$iden['url_domain']."/signed.php?id=$logdigisign[id]";
	//create a QR Code and save it as a png image file named generateqr.png
	QRcode::png($qrcodetext,"../foto_tandatangan/generateqr.png");
	if (!empty($logdigisign['id'])){
		$write->easyCell('','img:../images/ttd-stempel-pimpinan.png, h25; align:L');
		//$write->easyCell('', 'img:../foto_tandatangan/generateqr.png, h20; align:L; valign:T; font-size:10; font-style:B;');
	}else{
		$write->easyCell('','align:L');
	}
	$kodeqrttd="../foto_tandatangan/generateqr.png";
	$pdf-> Image($kodeqrttd,260,170,25,25);
}else{
	if (!empty($lq['ttddigital'])){
		$write->easyCell('','img:../images/ttd-stempel-pimpinan.png, h25; align:L');
	}else{
		$write->easyCell('','align:L');
	}
}
$write->printRow();
/* $getasesor1=$conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$id_jadwal'");
while ($gas1=$getasesor1->fetch_assoc()){
	$sqlasesor1="SELECT * FROM `asesor` WHERE `id`='$gas1[id_asesor]'";
	$asesor1=$conn->query($sqlasesor1);
	$asr1=$asesor1->fetch_assoc();
	if (!empty($asr1['gelar_depan'])){
		if (!empty($asr1['gelar_blk'])){
			$namaasesor1=$asr1['gelar_depan']." ".strtoupper($asr1['nama']).", ".$asr1['gelar_blk'];
		}else{
			$namaasesor1=$asr1['gelar_depan']." ".strtoupper($asr1['nama']);
		}
	}else{
		if (!empty($asr1['gelar_blk'])){
			$namaasesor1=strtoupper($asr1['nama']).", ".$asr1['gelar_blk'];
		}else{
			$namaasesor1=strtoupper($asr1['nama']);
		}
	}
	$asesornya="( ".$namaasesor1." )";
	//$asesornya1=$asesornya1.$asesornya;
	$noregasr="No. Reg ".$asr['no_induk'];
	$write->easyCell($asesornya,'align:C;font-style:B');
} */
$write->easyCell($ttdcetakketua, 'align:L;');

$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();
//output file pdf
$fileoutputnya="surat-tugas-asesor-".$skemakkni."-".$id_jadwal.".pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>