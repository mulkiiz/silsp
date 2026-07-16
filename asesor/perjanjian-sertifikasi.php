<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
//ini_set('display_errors',1); 
//error_reporting(E_ALL);
$id_jadwal=addslashes($_GET['idj']);
$id_asesi=addslashes($_GET['ida']);

ob_start();
include 'fpdf-easytable-master/fpdf.php';
include 'fpdf-easytable-master/exfpdf.php';
include 'fpdf-easytable-master/easyTable.php';
include "../config/koneksi.php";
include "../config/library.php";
include "../config/fungsi_indotgl.php";

function penyebut($nilai) {
	$nilai = abs(intval($nilai));
	$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	$temp = "";
	if ($nilai < 12) {
		$temp = " ". $huruf[$nilai];
	} else if ($nilai <20) {
		$temp = penyebut($nilai - 10). " belas";
	} else if ($nilai < 100) {
		$temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
	} else if ($nilai < 200) {
		$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
		$temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
		$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
		$temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
		$temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
		$temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
	} else if ($nilai < 1000000000000000) {
		$temp = penyebut($nilai/1000000000000) . " trilyun" . penyebut(fmod($nilai,1000000000000));
	}     
	return $temp;
}

function terbilang($nilai) {
	if($nilai<0) {
		$hasil = "minus ". trim(penyebut($nilai));
	} else {
		$hasil = trim(penyebut($nilai));
	}     		
	return $hasil;
}
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();

$sqlasesi="SELECT * FROM `asesi` WHERE `no_pendaftaran`='$id_asesi'";
$asesi=$conn->query($sqlasesi);
$as=$asesi->fetch_assoc();
$namaasesi=strtoupper($as['nama']);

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
$write=new easyTable($pdf, '{30, 130, 30}', 'width:190; align:L; font-family:arial;');
$write->easyCell('', 'img:../images/logolsp.jpg, w25, h25; align:C; rowspan:3');
$write->easyCell($namalsp, 'align:C; font-size:14;');
$write->easyCell('', 'img:../images/logo-bnsp.jpg, w25, h25;align:C; rowspan:3');
$write->printRow();
$write->easyCell($nomorlisensi, 'align:C; font-size:12;');
$write->printRow();
$write->easyCell($alamatlsptampil, 'align:C; font-size:8;');
$write->printRow();
$write->endTable(5);


//===============================================================

$write=new easyTable($pdf, 1, 'width:180; align:C; font-style:B; font-size:14;font-family:arial;');
$write->printRow();
$write->printRow();
$write->easyCell('SURAT PENJANJIAN SERTIFIKASI PERSONIL', 'align:C;');
$write->printRow();
$write->endTable(5);
$sqlgetplenotgl="SELECT * FROM `jadwal_asesmen` WHERE `id`='$id_jadwal'";
$getplenotgl=$conn->query($sqlgetplenotgl);
$tglpln=$getplenotgl->fetch_assoc();
$thn_plenonya=substr($tglpln['tgl_pra_asesmen'],0,4);
$tgl_plenonya=substr($tglpln['tgl_pra_asesmen'],8,2);
$bln_plenonya=substr($tglpln['tgl_pra_asesmen'],5,2);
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
$sqlcekasesi="SELECT * FROM `asesi_asesmen` WHERE `id_jadwal`='$id_jadwal'";
$cekasesi=$conn->query($sqlcekasesi);
$jumasesi=$cekasesi->num_rows;
$redaksi1="Perjanjian ini dibuat pada tanggal ".$tgl_plenonya." (".terbilang($tgl_plenonya).") ".$bulanplenonya." tahun ".$thn_plenonya." (".terbilang($thn_plenonya).") oleh dan diantara :";
$write=new easyTable($pdf, 1, 'width:180; align:C; font-size:12;font-family:arial;');
$write->easyCell($redaksi1, 'align:L;');
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('1.', 'align:C; font-size:12;');
$pihakke1=$lq['direktur'].", bertindak dalam kedudukannya selaku ".$lq['nama_jabatanpimpinan']." ".$namalsp.", berkedudukan di ".$alamatlsp." ".$alamatlsp2.", untuk selanjutnya disebut sebagai PIHAK PERTAMA.";
$write->easyCell($pihakke1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:C; font-size:12;');
$pihakke2=$namaasesi.", dalam hal ini selaku pemohon sertifikasi personil, untuk selanjutnya disebut sebagai PIHAK KEDUA, dan :";
$write->easyCell($pihakke2, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Mengingat
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('MENGINGAT', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$mengingat1="BAHWA Pihak Pertama adalah Lembaga Independen yang merupakan Lembaga Sertifikasi Personil yang berwenang memberikan Jasa Sertifikasi Kompetensi Kerja berdasarkan Sertifikat Lisensi Nomor : ".$lq['nomor_sk']." dan ".$lq['no_lisensi'];
$mengingat2="BAHWA Pihak Kedua adalah pihak yang memerlukan dan berkehendak untuk menggunakan jasa Pihak Pertama, untuk mendapatkan Sertifikat Kompetensi kerja, dari Pihak Pertama.";
$mengingat3="Maka berdasarkan pertimbangan-pertimbangan tersebut di atas, para pihak mengadakan Perjanjian Kerja dengan syarat-syarat dan kondisi-kondisi sebagai berikut:";
$write->easyCell('-', 'align:L; font-size:12;');
$write->easyCell($mengingat1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('-', 'align:L; font-size:12;');
$write->easyCell($mengingat2, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('-', 'align:L; font-size:12;');
$write->easyCell($mengingat3, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// =========================Pasal-Pasal===========================
// Pasal 1
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 1', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Ruang Lingkup Pemberian Jasa', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal1_1="Atas permintaan Pihak Kedua, Pihak Pertama dengan ini sepakat untuk melakukan jasa sertifikasi kompetensi kerja Pihak Kedua, guna memperoleh Sertifikasi Kompetensi Kerja berdasarkan syarat - syarat dan kondisi-kondisi sebagaimana diatur dalam Surat Perjanjian Sertifikasi ini;";
$pasal1_2="Pihak Pertama akan menggunakan tenaga Asesor Kompetensi yang berkualitas, memiliki sertifikat kompetensi Asesor, independen dan dijamin dapat menjaga kerahasiaan Pihak Kedua, dalam melaksanakan Jasa Sertifikasi Kompetensi Kerja;";
$pasal1_3="Pihak Pertama akan melaksanakan uji/asesmen kesesuaian berdasarkan permohonan sertifikasi dari Pihak Kedua, sesuai dengan prosedur yang telah ditetapkan oleh ".$namalsp.";";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal1_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal1_2, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('3.', 'align:L; font-size:12;');
$write->easyCell($pasal1_3, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 2
$pdf->AddPage();
$write=new easyTable($pdf, '{10,10,160}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 2', 'align:C; font-style:B; font-size:12; colspan:3;');
$write->printRow();
$write->easyCell('Kewajiban Para Pihak', 'align:C; font-style:B; font-size:12; colspan:3;');
$write->printRow();
$pasal2_1="Kewajiban Pihak Pertama adalah:";
$pasal2_2="KewajibanPihakKeduaadalah:";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal2_1, 'align:L; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('a.', 'align:L; font-size:12;');
$write->easyCell('Menyediakan Asesor yang sesuai kompetensinya, independen dan tidak bersikap memihak dalam melaksanakan tugasnya;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('b.', 'align:L; font-size:12;');
$write->easyCell('Menjamin setiap Asesor yang ditugaskan dapat menjaga kerahasiaan seluruh data dan tidak mengungkapkan informasi kepada pihak lain, kecuali atas persetujuan Pihak Kedua;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('c.', 'align:L; font-size:12;');
$write->easyCell('Memfasilitasi Tempat Uji Kompetensi/ TUK;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('d.', 'align:L; font-size:12;');
$write->easyCell('Menerbitkan Sertifikat;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('e.', 'align:L; font-size:12;');
$write->easyCell('Menyelesaikan proses penanganan keluhan dan banding.', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal2_2, 'align:L; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('a.', 'align:L; font-size:12;');
$write->easyCell('Memenuhi ketentuan skema sertifikasi;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('b.', 'align:L; font-size:12;');
$write->easyCell('Sertifikasinya hanya berlaku untuk ruang lingkup sertifikasi;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('c.', 'align:L; font-size:12;');
$write->easyCell('Memberikan Data , Dokumen ( KTP , Ijasah , NPWP , Referensi ) yang benar , valid , sah , tidak di palsukan , sebagai pemenuhan permohonan sertifikat , segala risiko yang timbul, termasuk yang diakibatkan, menjadi tanggung jawab Pihak Kedua;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('d.', 'align:L; font-size:12;');
$write->easyCell('Menyepakati jadwal asesmen yang ditetapkan '.$namalsp.';', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('e.', 'align:L; font-size:12;');
$write->easyCell('Pihak Kedua dapat mengusulkan Reschedule dengan batasan waktu maksimal 1x24 Jam sebelum Jadwal Kegiatan Asesmen;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('f.', 'align:L; font-size:12;');
$write->easyCell('Pihak Kedua hanya dapat reschedule sebanyak 1 (satu) kali, jika tidak menghadiri jadwal asesmen berikutnya, maka Pihak Kedua menyatakan mengundurkan diri dan Belum Kompeten (BK);', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('g.', 'align:L; font-size:12;');
$write->easyCell('Tidak menyalahgunakan Sertifikat Kompetensi Kerja (SKK) yang dapat merugikan '.$namalsp.' dan tidak memberikan persyaratan yang berkaitan dengan sertifikasi yang menurut '.$namalsp.' dianggap dapat menyesatkan atau tidak sah;', 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('', 'align:L; font-size:12;');
$write->easyCell('h.', 'align:L; font-size:12;');
$write->easyCell('Dalam hal Sertifikat Kompetensi Kerja (SKK) telah dibekukan atau dicabut oleh '.$namalsp.', Pihak Kedua menghentikan penggunaan semua pernyataan yang berhubungan dengan sertifikasi yang tertuang dalam Sertifikat Kompetensi Kerja (SKK).', 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 3
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 3', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Sertifikasi', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal3_1="Pelaksanaan Sertifikasi dilakukan Pihak Pertama, setelah Pihak Kedua memenuhi persyaratan;";
$pasal3_2="Sertifikat Kompetensi Kerja hanya akan diberikan kepada Pihak Kedua, bilamana berdasarkan hasil uji kompetensi oleh Asesor Kompetensi Pihak Pertama memenuhi kesesuaian;";
$pasal3_3="Bilamana berdasarkan hasil uji kompetensi oleh Asesor Kompetensi Pihak Pertama, tidak memenuhi kriteria penilaian maka sertifikat tidak diberikan.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal3_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal3_2, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('3.', 'align:L; font-size:12;');
$write->easyCell($pasal3_3, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 4
$pdf->AddPage();
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 4', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Masa Berlaku Sertifikat', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal4_1="Sertifikat berlaku untuk jangka waktu 5 (lima) tahun, dan untuk Fresh Graduate sertifikat berlaku untuk jangka waktu 3 (tiga) tahun terhitung sejak tanggal diterbitkan;";
$pasal4_2="Pihak Kedua dapat mengajukan sertifikasi ulang kepada Pihak Pertama, minimal 2 (dua) bulan sebelum masa berakhir sertifikat.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal4_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal4_2, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 5
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 5', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Pembiayaan dan Cara Pembayaran', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal5_1="Untuk setiap permohonan sertifikasi, Pihak Kedua dikenakan biaya yang sudah termasuk Pajak;";
$pasal5_2="Sebelum pelaksanaan asesmen, Pihak Kedua harus melunasi biaya sertifikasi dalam waktu 10 (sepuluh) hari kerja sejak ditandatangani Surat Perjanjian Sertifikasi Personil;";
$pasal5_3="Jika dalam waktu 10 hari Pihak Kedua tidak melunasi pembayaran biaya sertifikasi yang ditagihkan maka permohonan dianggap batal dan Pihak Pertama berhak menghapus data permohonan yang diajukan;";
$pasal5_4="Biaya Akomodasi dan Transportasi (termasuk makan dan kebutuhan selama surveilen) ditanggung oleh Pihak Kedua. Dan apabila biaya tersebut direimburst oleh Pihak Pertama kepada Pihak Kedua, maka wajib disertakan bukti-bukti asli;";
$pasal5_5="Apabila dilakukan pengawasan insidental / surveilen biaya pengawasan dibebankan kepada Pihak Kedua. Biaya pengawasan mencakup biaya surveilen, akomodasi, dan transportasi;";
$pasal5_6="Pembayaran oleh Pihak Kedua kepada Pihak Pertama dilakukan dengan cara transfer melalui Nomor Rekening atau Nomor Virtual Account yang tercantum di Invoice yang ditujukan kepada Pihak Pertama.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal5_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal5_2, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('3.', 'align:L; font-size:12;');
$write->easyCell($pasal5_3, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('4.', 'align:L; font-size:12;');
$write->easyCell($pasal5_4, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('5.', 'align:L; font-size:12;');
$write->easyCell($pasal5_5, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('6.', 'align:L; font-size:12;');
$write->easyCell($pasal5_6, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 6
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 6', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Jaminan Sertifikat dan Kerahasiaan', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal6_1="Dalam melakukan jasa sertifikasi sebagaimana dimaksud dalam perjanjian ini, Pihak Pertama tidak memberikan jaminan bahwa Pihak Kedua akan berhasil memperoleh Sertifikat Kompetensi Kerja. Sertifikat akan diberikan apabila Pihak Kedua bila memenuhi persyaratan administrasi maupun pemenuhan persyaratan sertifikasi yang ditetapkan;";
$pasal6_2="Pihak Pertama menjamin segala kerahasiaan sertifikasi yang dilakukan terhadap Pihak Kedua dari pihak manapun, kecuali atas persetujuan tertulis ".$namalsp.".";
$pasal6_3="Pihak Kedua setuju untuk tidak membocorkan, menyebarkan materi, dan tidak berpartisipasi dalam kecurangan pelaksanaan ujian yang berlangsung.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal6_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal6_2, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('3.', 'align:L; font-size:12;');
$write->easyCell($pasal6_3, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 7
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 7', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Liabilitas', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal7_1="Pihak Pertama memberikan jaminan kerugian yang timbul akibat ketidaksesuaian hasil uji yang dilakukan oleh Asesor Kompetensi Pihak Pertama, maka Pihak Pertama akan membayar kerugian maksimal sebesar biaya sertifikasi yang telah dibayarkan oleh Pihak Kedua kepada Pihak Kedua;";
$pasal7_2="Bilamana terjadi perselisihan, kedua belah pihak sepakat untuk menyelesaikannya sebagaimana tercantum pada Pasal 8 Perjanjian ini.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal7_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal7_2, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 8
$pdf->AddPage();
$write=new easyTable($pdf, '{180}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 8', 'align:C; font-style:B; font-size:12;');
$write->printRow();
$write->easyCell('Perselisihan', 'align:C; font-style:B; font-size:12;');
$write->printRow();
$pasal8_1="Semua sengketa yang timbul dari atau berkenaan dengan perjanjian sertifikasi personil ini yang tidak dapat diselesaikan secara damai dalam waktu 30 hari setelah sengketa ini diberitahukan secara tertulis oleh pihak yang satu kepada pihak lainnya, akan diselesaikan dalam tingkat pertama dan terakhir menurut peraturan prosedur Badan Arbitrase Nasional Indonesia (BANI) oleh arbiter - arbiter yang ditunjuk menurut peraturan tersebut. Biaya Arbitrase tersebut dipikul bersama secara proporsional oleh masing-masing Pihak.";
$write->easyCell($pasal8_1, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// Pasal 9
$write=new easyTable($pdf, '{10,170}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('Pasal 9', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$write->easyCell('Lain-Lain', 'align:C; font-style:B; font-size:12; colspan:2;');
$write->printRow();
$pasal9_1="Hal lain yang belum diatur dalam perjanjian ini, apabila dipandang perlu akan diatur kemudian melalui Kesepakatan;";
$pasal9_2="Perjanjian ini berlaku sejak tanggal ditandatangani oleh kedua belah pihak.";
$write->easyCell('1.', 'align:L; font-size:12;');
$write->easyCell($pasal9_1, 'align:L; font-size:12;');
$write->printRow();
$write->easyCell('2.', 'align:L; font-size:12;');
$write->easyCell($pasal9_2, 'align:L; font-size:12;');
$write->printRow();
$write->endTable(5);
// tandatangan pihak pihak
$namakota0=trim($wil2['nm_wil']);
$namakota=ucwords(strtolower($namakota0));
switch ($namakota){
	default:
		$namakotax=$namakota;
	break;
	case "Kota Adm. Jakarta Utara":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Selatan":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Timur":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Barat":
		$namakotax="Jakarta";
	break;
	case "Kota Adm. Jakarta Pusat":
		$namakotax="Jakarta";
	break;
}

$tglberitaacara=tgl_indo($thn_plenonya."-".$bln_plenonya."-".$tgl_plenonya);
$tglcetakkota = ucwords(strtolower($namakotax)).", ".$tglberitaacara;

$write=new easyTable($pdf, '{90,90}', 'width:180; align:C; font-size:12; font-family:arial;');
$write->easyCell('', 'align:L;');
$write->easyCell($tglcetakkota, 'align:C;');
$write->printRow();
$write->easyCell('Pihak Pertama', 'align:C; font-size:12;');
$write->easyCell('Pihak Kedua', 'align:C; font-size:12;');
$write->printRow();
$write->easyCell($namalsp, 'align:C; font-size:12;');
$write->easyCell('', 'align:C; font-size:12;');
$write->printRow();
$write->rowStyle('min-height:30');
// Tanda tangan
$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=syarat&amp;id=".$jdq['id_skemakkni']."&amp;ida=".$as['no_pendaftaran'];
$urltandatanganalt=$iden['url_domain']."/asesi/media.php?module=updatesyarat&amp;id=".$jdq['id_skemakkni']."&amp;ida=".$as['no_pendaftaran'];
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' OR `nama_dokumen`='FR-APL-01. FORMULIR PERMOHONAN SERTIFIKASI KOMPETENSI' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatanganalt' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
if (!empty($lq['ttddigital'])){
	$write->easyCell('','img:../images/ttd-stempel-pimpinan.png, h25; align:L');
}else{
	$write->easyCell('','align:L');
}
if ($jumttdasesi>0){
	$write->easyCell('', 'img:'.$ttdas['file'].', h20; align:C; valign:T; font-style:B; font-size:12;');
}else{
	$write->easyCell('', 'align:C; valign:B; font-style:B; font-size:12;');
}
$write->printRow();
$write->easyCell($lq['direktur'], 'align:C; valign:B; font-style:B; font-size:12;');
$write->easyCell($namaasesi, 'align:C; valign:B; font-style:B; font-size:12;');
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="Surat-Perjanjian-Sertifikasi-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
 
ob_end_flush();
}
?>