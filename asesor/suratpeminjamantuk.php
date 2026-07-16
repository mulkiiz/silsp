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
$namakota=trim($wil2['nm_wil']);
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
$write=new easyTable($pdf, '{30, 5, 145}', 'width:180; align:L; font-size:10;font-family:arial;');
$write->easyCell('Nomor', 'align:L;');
$write->easyCell(':', 'align:L;');
$write->easyCell($jdq['no_suratpeminjamantuk'], 'align:L;');
$write->printRow();
$write->easyCell('Perihal', 'align:L;');
$write->easyCell(':', 'align:L;');
$write->easyCell('Permohonan peminjaman kantor dan fasilitas sarana prasarana TUK', 'align:L;');
$write->printRow();
$write->endTable(10);
$write=new easyTable($pdf, '{30, 5, 145}', 'width:180; align:L; font-size:10;font-family:arial;');
$write->easyCell('Kepada Yth.', 'align:L; font-style:B; colspan:3;');
$write->printRow();
$write->easyCell($tq['penanggungjawab'], 'align:L; font-style:B; colspan:3;');
$write->printRow();
$write->easyCell('Penanggungjawab TUK '.$tq['nama'], 'align:L; font-style:B; colspan:3;');
$write->printRow();
$write->easyCell('di Tempat', 'align:L; font-style:B; colspan:3;');
$write->printRow();
$write->endTable(10);
$write=new easyTable($pdf, '{180}', 'width:180; align:L; font-size:10;font-family:arial;');
$write->easyCell('Dengan Hormat,');
$write->printRow();
$write->easyCell(strtoupper($lq['nama']).' berniat untuk melaksanakan kegiatan uji kompetensi, dalam rangka melayani proses dan kegiatan sertifikasi kompetensi kerja (SKK). Oleh karena itu, kami memohon kesediaan bapak/Ibu Penanggungjawab TUK untuk memberikan ijin peminjaman kantor dan fasilitas sarana prasarana TUK '.strtoupper($tq['nama']).' Dalam rangka mendukung proses dan kegiatan sertifikasi kompetensi kerja (SKK). Adapun kegiatan kegiatan sertifikasi kompetensi kerja (SKK) diselenggarakan pada:', 'align:L;');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10, 35, 5, 130}', 'width:180; align:L; font-size:10;font-family:arial;');
$write->easyCell('');
$write->easyCell('Hari dan Tanggal');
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
$write->easyCell('Waktu');
$write->easyCell(':');
$pklpelaksanaan="Pukul ".$jdq['jam_asesmen']." s/d Selesai";
$write->easyCell($pklpelaksanaan);
$write->printRow();
$write->easyCell('');
$write->easyCell('Skema Uji');
$write->easyCell(':');
$write->easyCell($skemakkni);
$write->printRow();
$write->easyCell('');
$write->easyCell('Tempat');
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
$write->endTable(0);
$write=new easyTable($pdf, '{180}', 'width:180; align:L; font-size:10;font-family:arial;');
$write->easyCell('Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.', 'align:L;');
$write->printRow();
$write->endTable(10);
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
	$sqlpermohonandoc="SELECT * FROM `persetujuan_dokumen` WHERE `nomor_doc`='$jdq[no_surattugaspengawas]' AND `penandatangan`='$ttdcetakketua'";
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
		$write->rowStyle('min-height:15');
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
$pdf->AliasNbPages();
//output file pdf
$fileoutputnya="surat-peminjaman-TUK-asesmen-".$skemakkni."-".$id_jadwal.".pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>