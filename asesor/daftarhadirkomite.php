<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{

$id_jadwal=addslashes($_GET['idj']);

ob_start();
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
$tgl_cetak = tgl_indo($jdq['tgl_asesmen_akhir']);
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
/* $sqlasesor="SELECT * FROM `asesor` WHERE `no_ktp`='$_SESSION[namauser]'";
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
} */
$pdf=new exFPDF();
$pdf->AddPage('L');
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
$write=new easyTable($pdf, '{30, 217, 30}', 'width:277; align:L; font-style:B; font-family:arial;');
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
$write=new easyTable($pdf, 1, 'width:277;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('DAFTAR HADIR KOMITE TEKNIS / KOMITE PEMUTUS', 'align:C;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{35, 5, 237}', 'width:277; align:L; font-size:10;font-family:arial;');
$haritanggalnya=$tgl_cetak;
$keterangan2b=$tq['nama'];
$sqlgetplenotgl="SELECT * FROM `komite_keputusan` WHERE `id_jadwal`='$id_jadwal' ORDER BY `waktu` DESC LIMIT 1";
$getplenotgl=$conn->query($sqlgetplenotgl);
$tglpln=$getplenotgl->fetch_assoc();
$thn_plenonya=substr($tglpln['waktu'],0,4);
$tgl_plenonya=substr($tglpln['waktu'],8,2);
$bln_plenonya=substr($tglpln['waktu'],5,2);
switch ($bln_plenonya){
	case "01":
		$bulanplenonya="Januari";
	break;
	case "02":
		$bulanplenonya="Februari";
	break;
	case "03":
		$bulanplenonya="Maret";
	break;
	case "04":
		$bulanplenonya="April";
	break;
	case "05":
		$bulanplenonya="Mei";
	break;
	case "06":
		$bulanplenonya="Juni";
	break;
	case "07":
		$bulanplenonya="Juli";
	break;
	case "08":
		$bulanplenonya="Agustus";
	break;
	case "09":
		$bulanplenonya="September";
	break;
	case "10":
		$bulanplenonya="Oktober";
	break;
	case "11":
		$bulanplenonya="November";
	break;
	case "12":
		$bulanplenonya="Desember";
	break;
	default:
		$bulanplenonya="";
	break;
}
$tglberitaacara=tgl_indo($thn_plenonya."-".$bln_plenonya."-".$tgl_plenonya);
$tglcetakkota = ucwords(strtolower($namakotax)).", ".$tglberitaacara;

$write->easyCell('Tanggal','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($tglberitaacara,'font-style:B');
$write->printRow();
$write->easyCell('Skema','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($skemakkni,'font-style:B');
$write->easyCell('TUK','font-style:B');
$write->easyCell(':','font-style:B');
$write->easyCell($keterangan2b,'font-style:B');
$write->printRow();
$write->endTable(0);
$write=new easyTable($pdf, '{10, 80, 100, 40, 47}', 'width:277; align:L; border-color:#000000; font-size:9;font-family:arial;');
$write->easyCell('No.', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Nama', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Alamat', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('No. Telp/ HP', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTB');
$write->easyCell('Tanda Tangan', 'align:C; bgcolor:#C6C6C6; font-style:B; border:LTBR');
$write->printRow();
$sqlgetkomite0="SELECT DISTINCT `id_komite` FROM `jadwal_komite` WHERE `id_jadwal`='$id_jadwal' ORDER BY `id_komite` ASC";
$getkomite0=$conn->query($sqlgetkomite0);
$nkmt=1;
while ($gkmt0=$getkomite0->fetch_assoc()){
    $sqlgetkomite="SELECT * FROM `komite` WHERE `id`='$gkmt0[id_komite]'";
    $getkomite=$conn->query($sqlgetkomite);
    $gkmt=$getkomite->fetch_assoc();
    $write->rowStyle('min-height:15');
	$write->easyCell($nkmt.'.', 'align:L; border:LTBR');
	if (!empty($gkmt['gelar_depan'])){
		if (!empty($gkmt['gelar_blk'])){
			$namaasesorkomite=$gkmt['gelar_depan']." ".$gkmt['nama'].", ".$gkmt['gelar_blk'];
		}else{
			$namaasesorkomite=$gkmt['gelar_depan']." ".$gkmt['nama'];
		}
	}else{
		if (!empty($gkmt['gelar_blk'])){
			$namaasesorkomite=$gkmt['nama'].", ".$gkmt['gelar_blk'];
		}else{
			$namaasesorkomite=$gkmt['nama'];
		}
	}

	$write->easyCell($namaasesorkomite, 'align:L; border:LTBR');
	$write->easyCell($gkmt['alamat'], 'align:L; border:LTBR');
	$write->easyCell($gkmt['no_hp'], 'align:L; border:LTBR');

	// cek tandatangan digital
	$url = $iden['url_domain']."/komite/media.php?module=pesertaasesmen&idj=".$id_jadwal;
	$iddokumen=md5($url);
	$sqlcektandatangan="SELECT * FROM `logdigisign` WHERE `id_dokumen`='$iddokumen' AND `penandatangan`='$gkmt[nama]' ORDER BY `id` DESC";
	$cektandatangan=$conn->query($sqlcektandatangan);
	$jumttd=$cektandatangan->num_rows;
	$ttdx=$cektandatangan->fetch_assoc();
	if ($jumttd>0){
		$write->easyCell('', 'img:../foto_tandatangan/'.$ttdx['file'].', h15; align:L; valign:T; font-size:10; font-style:B; border:LTBR');
	}else{
		$write->easyCell('..........................................', 'align:L; valign:B; border:LTBR');
	}
	
	$write->printRow();
	$nkmt++;
}
$write->endTable(10);

$pdf->AliasNbPages();
//output file pdf
$fileoutputnya="daftar-hadir-komite-teknis-".$skemakkni."-".$id_jadwal.".pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>