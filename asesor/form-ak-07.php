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
$id_asesi=addslashes($_GET['ida']);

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
$sqlgetasesmen="SELECT `id` FROM `asesi_asesmen` WHERE `id_asesi`='$id_asesi' AND `id_jadwal`='$id_jadwal'";
$getasesmen=$conn->query($sqlgetasesmen);
$idasm=$getasesmen->fetch_assoc();
$id_asesmen=$idasm['id'];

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
$sqlgetak07="SELECT * FROM `asesmen_ak07` WHERE `id_asesi`='$id_asesi' AND `id_asesmen`='$id_asesmen'";
$getak07=$conn->query($sqlgetak07);
$dtak07=$getak07->fetch_assoc();

$write=new easyTable($pdf, 1, 'width:190;  font-style:B; font-size:12;font-family:arial;');
$write->easyCell('FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR dan BERALASAN', 'align:L;');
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
$asesortampil="";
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
//================================================================================
$write=new easyTable($pdf, '{10,180}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('PANDUAN BAGI ASESOR', 'align:L; font-size:10; border:LTBR; colspan:2;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LT;');
$write->easyCell('Formulir ini digunakan pada saat pelaksanaan pra asesmen ada asesi yang mempunyai keterbatasan sesuai karakteristik yang dimilikinya sehinga diperlukan penyesuaian yang wajar dan beralasan dan atau ada penyesuaian rencana asesemen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:TR;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Formulir ini terdiri dari dua bagian yaitu bagian A, jika asesi mempunyai keterbatasan sesuai karakteristik yang dimilikinya dan agian B: penyesuaian rencana asesmen, jika tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Coretalah pada tanda * yang tidak sesuai.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V pada kotak [ ] pada kolom potensi asesi', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda ** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan berilah tanda V di kotak [ ] yang tersedia dan pilihannya boleh lebih dari satu pilihan disesuiakan kebutuhan.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:L;');
$write->easyCell('Formulir ini juga digunakan untuk bagian B, jika rekaman rencana asesmen tervalidasi tidak sesuai dengan acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:10; border:R;');
$write->printRow();
$write->easyCell(chr(149), 'align:C; font-size:10; border:LB;');
$write->easyCell('Berilah tanda V Ya atau Tidak pada tanda** sesuai pilihan dan jika jawaban Ya selanjutanya pada kolom keterangan dengan***tuliskan penyesuaian yang diperlukan .', 'align:L; font-size:10; border:BR;');
$write->printRow();
$write->endTable(5);

$write=new easyTable($pdf, '{40,10,140}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Potensi Asesi', 'align:L; font-size:10; border:LTBR; rowspan:5;');
if($dtak07['kandidat']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:T;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:T;');
}
$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana Kurikulum dan fasilitas praktek mampu telusur terhadap standar kompetensi', 'align:L; font-size:10; border:TR;');
$write->printRow();
if($dtak07['kandidat']==2){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
}
$write->easyCell('Hasil pelatihan dan / atau pendidikan, dimana kurikulum belum berbasis kompetensi.', 'align:L; font-size:10; border:R;');
$write->printRow();
if($dtak07['kandidat']==3){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
}
$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya mampu telusur dengan standar kompetensi', 'align:L; font-size:10; border:R;');
$write->printRow();
if($dtak07['kandidat']==4){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M;');
}
$write->easyCell('Pekerja berpengalaman, dimana berasal dari industri/tempat kerja yangdalam operasionalnya belum berbasis kompetensi.', 'align:L; font-size:10; border:R;');
$write->printRow();
if($dtak07['kandidat']==5){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:M; border:B;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:M; border:B;');
}
$write->easyCell('Pelatihan / belajar mandiri atau otodidak.', 'align:L; font-size:10; border:RB;');
$write->printRow();
$write->endTable(5);

$pdf->AddPage();
// Bagian A
$write=new easyTable($pdf, '{10,65,15,20,10,70}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Bagian A. Penyesuaian sesuai karekteristik asesi', 'align:L; font-style:B; colspan:6;');
$write->printRow();
$write->easyCell('No.', 'align:L; border:LTRB; font-style:B; rowspan:2;');
$write->easyCell('Mengidentifikasi Persyaratan Modifikasi dan Kontekstualisasi (karaktersitik asesi):', 'align:L; border:TRB; font-style:B; rowspan:2;');
$write->easyCell('Diperlukan penyesuaian)**', 'align:L; border:TRB; font-style:B; colspan:2;');
$write->easyCell('Keterangan', 'align:C; border:TRB; font-style:B; rowspan:2; colspan:2;');
$write->printRow();
$write->easyCell('Ya', 'align:L; border:TRB; font-style:B;');
$write->easyCell('Tidak', 'align:L; border:TRB; font-style:B;');
$write->printRow();
$write->easyCell('1.', 'align:L; valign:T; border:LTRB; rowspan:6;');
$write->easyCell('Keterbatasan asesi terhadap persyaratan bahasa, literasi, numerasi.', 'align:L; valign:T; border:TRB; rowspan:6;');
if($dtak07['bagian_1']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
}
if($dtak07['1a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Memerlukan dukungan pembaca, penerjemah, pelayan, penulis. untuk merekam jawaban asesi.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['1b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Melakukan asesmen verbal (gunakan pertanyaan lisan/pertanyaan wawancara) dengan dilengkapi gambar diagram dan bentuk-benbentuk visual.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['1c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan Hasil produksi', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['1d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Mengunakan Ceklis observasi/ demonstrasi.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['1e']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['1f']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['1f_ket'])){
	$write->easyCell($dtak07['1f_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('2.', 'align:L; valign:T; border:LTRB; rowspan:3;');
$write->easyCell('Penyediaan dukungan pembaca, penerjemah, pelayan, penulis.', 'align:L; valign:T; border:TRB; rowspan:3;');
if($dtak07['bagian_2']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:3;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
}
if($dtak07['2a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan pertanyaan lisan dengan dilengkapi gambar diagram dan bentuk-bentuk visual.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['2b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan pertanyaan wawancara dengan dilengkapi gambar diagram dan bentuk- bentuk visual.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['2c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['2c_ket'])){
	$write->easyCell($dtak07['2c_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('3.', 'align:L; valign:T; border:LTRB; rowspan:8;');
$write->easyCell('Penggunaan teknologi adaptif atau peralatan khusus. (Tidak dapat menggunakan teknologi adaptif (misal: mengoperasikan komputer dan printer, peralatan digital dsb).', 'align:L; valign:T; border:TRB; rowspan:8;');
if($dtak07['bagian_3']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:8;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:8;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:8;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:8;');
}
if($dtak07['3a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Ceklis observasi/ demonstrasi Demonstrasi.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan tertulis.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3e']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3f']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Ceklis verifikasi portofolio.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3g']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan dukungan operator komputer.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['3h']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['3h_ket'])){
	$write->easyCell($dtak07['3h_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('4.', 'align:L; valign:T; border:LTRB; rowspan:6;');
$write->easyCell('Pelaksanaan asesmen secara fleksibel karena alasan keletihan atau keperluan pengobatan.', 'align:L; valign:T; border:TRB; rowspan:6;');
if($dtak07['bagian_4']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
}
if($dtak07['4a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan juru tulis.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['4b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan kamaramen perekam vidio/ audio.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['4c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Memperbolehkan periode waktu yang lebih panjang untuk menyelesaikan tugas pekrejaan dalam asesmen.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['4d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Melakukan tugas pekerjaan dalam asesmen dengan waktu lebih pendek.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['4e']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan instruksi-instruksi spesifik pada proyek yang dapat dilakukan pada berbagai tingkatan.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['4f']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['4f_ket'])){
	$write->easyCell($dtak07['4f_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('5.', 'align:L; valign:T; border:LTRB; rowspan:3;');
$write->easyCell('Penyediaan peralatan asesmen berupa braille, audio/ video-tape.', 'align:L; valign:T; border:TRB; rowspan:3;');
if($dtak07['bagian_5']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:3;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:3;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:3;');
}
if($dtak07['5a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['5b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['5c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['5c_ket'])){
	$write->easyCell($dtak07['5c_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('6.', 'align:L; valign:T; border:LTRB; rowspan:7;');
$write->easyCell('Penyesuaian tempat fisik/ lingkungan asesmen', 'align:L; valign:T; border:TRB; rowspan:7;');
if($dtak07['bagian_6']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:7;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:7;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:7;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:7;');
}
if($dtak07['6a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan lisan.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan tulis.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Pertanyaan wawancara.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Ceklis Verifikasi portofolio.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6e']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Ceklis reviu produk.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6f']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['6g']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['6g_ket'])){
	$write->easyCell($dtak07['6g_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('7.', 'align:L; valign:T; border:LTRB; rowspan:5;');
$write->easyCell('Pertimbangan umur/ usia lanjut/ gender asesi. (Adanya perbedaan usia dengan asesor yang lebih muda).', 'align:L; valign:T; border:TRB; rowspan:5;');
if($dtak07['bagian_7']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:5;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:5;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:5;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:5;');
}
if($dtak07['7a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan studi kasus/ daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['7b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan instrumen asesmen dengan huruf normal jangan terlalu kecil.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['7c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan asesor dengan jenis kelamin yang sama dengan asesi.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['7d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan instrumen asesmen yang sama walaupun berbeda jenis kelamain (tidak boleh memberi tanda tambahan pada instrumen asesmen yang digunakan dengan tujuan untuk membedakan jenis kelamin).', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['7e']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['7e_ket'])){
	$write->easyCell($dtak07['7e_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->easyCell('8.', 'align:L; valign:T; border:LTRB; rowspan:4;');
$write->easyCell('Pertimbangan budaya/ tradisi/ agama.', 'align:L; valign:T; border:TRB; rowspan:4;');
if($dtak07['bagian_8']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
}
if($dtak07['8a']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan studi kasus daftar instruksi terstruktur.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['8b']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan asesor tanpa pertimbangan budaya/ tradisi/ agama.', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['8c']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
$write->easyCell('Menggunakan instrumen asesmen yang sama walaupun berbeda budaya/ tradisi/ agama).', 'align:L; border:TRB;');
$write->printRow();
if($dtak07['8d']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}else{
	$write->easyCell('', 'img:../images/unchecked.jpg, w4, h4; align:C; valign:T; border:TRB;');
}
if(!empty($dtak07['8d_ket'])){
	$write->easyCell($dtak07['8d_ket'], 'align:L; border:TRB;');
}else{
	$write->easyCell('........................................', 'align:L; border:TRB;');
}
$write->printRow();
$write->endTable(5);
// Bagian B
$write=new easyTable($pdf, '{10,65,15,20,80}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('Bagian B. Penyesuaian rencana asesemen sesuai acuan pembanding ,potensi asesi dan konteks asesi.', 'align:L; font-style:B; colspan:5;');
$write->printRow();
$write->easyCell('Rekaman Rencana Asesmen', 'align:C; border:LTB; font-style:B; colspan:2;');
$write->easyCell('Ya)**', 'align:C; border:LTB; font-style:B;');
$write->easyCell('Tidak)**', 'align:C; border:LTB; font-style:B;');
$write->easyCell('Keputusan Penyesuaian)***', 'align:C; border:LTBR; font-style:B; colspan:2;');
$write->printRow();
$write->easyCell('1.', 'align:L; valign:T; border:LTB; rowspan:6;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi dibuat menggunakan acuan pembanding, minimal standar kompetensi kerja?', 'align:L; valign:T; border:TRB; rowspan:6;');
if($dtak07['bagian_b1']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:6;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:6;');
}
$write->easyCell('Standar Industri:', 'align:L; border:TR;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b1a'])){
	$write->easyCell($dtak07['b1a'], 'align:L; border:R;');
}else{
	$write->easyCell('', 'align:L; border:R;');
}
$write->printRow();
$write->easyCell('SOP (jika ada):', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b1b'])){
	$write->easyCell($dtak07['b1b'], 'align:L; border:R;');
}else{
	$write->easyCell('', 'align:L; border:R;');
}
$write->printRow();
$write->easyCell('Regulasi Teknik:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b1c'])){
	$write->easyCell($dtak07['b1c'], 'align:L; border:RB;');
}else{
	$write->easyCell('', 'align:L; border:RB;');
}
$write->printRow();
$write->easyCell('2.', 'align:L; valign:T; border:LTB; rowspan:4;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan potensi asesi yang akan diujikan?', 'align:L; valign:T; border:TRB; rowspan:4;');
if($dtak07['bagian_b2']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
}
$write->easyCell('Metode asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b2a'])){
	$write->easyCell($dtak07['b2a'], 'align:L; border:R;');
}else{
	$write->easyCell('', 'align:L; border:R;');
}
$write->printRow();
$write->easyCell('Instrumen Asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b2b'])){
	$write->easyCell($dtak07['b2b'], 'align:L; border:RB;');
}else{
	$write->easyCell('', 'align:L; border:RB;');
}
$write->printRow();
$write->easyCell('3.', 'align:L; valign:T; border:LTB; rowspan:4;');
$write->easyCell('Apakah rekaman rencana asesmen tervalidasi sudah sesuai dengan konteks asesi (berdasarkan rekaman APL.01 tervalidasi LSP dan rekaman APL.02 tervalidasi asesi?', 'align:L; valign:T; border:TRB; rowspan:4;');
if($dtak07['bagian_b3']==1){
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
}else{
	$write->easyCell('', 'align:L; border:TRB; rowspan:4;');
	$write->easyCell('', 'img:../images/checked.jpg, w4, h4; align:C; valign:T; border:TRB; rowspan:4;');
}
$write->easyCell('Metode asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b3a'])){
	$write->easyCell($dtak07['b3a'], 'align:L; border:R;');
}else{
	$write->easyCell('', 'align:L; border:R;');
}
$write->printRow();
$write->easyCell('Instrumen Asesmen:', 'align:L; border:R;');
$write->printRow();
$write->rowStyle('min-height:10');
if(!empty($dtak07['b3b'])){
	$write->easyCell($dtak07['b3b'], 'align:L; border:RB;');
}else{
	$write->easyCell('', 'align:L; border:RB;');
}
$write->printRow();
$write->endTable(5);

//end bagian 2 =============================================
$write=new easyTable($pdf, '{10,10,170}', 'width:190; align:L font-family:arial; font-size:12');
$write->easyCell('A.', 'align:L; border:LT; font-size:12;');
$write->easyCell('Hasil penyesuaian sesuai karekteristik asesi', 'align:L; font-size:12; border:TR; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('1)', 'align:L; font-size:12;');
$write->easyCell('Acuan Pembanding Asesmen: (tuliskan nama acuan pembanding)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_a1'])){
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell($dtak07['hasil_a1'], 'align:L; font-size:12; border:R;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
}
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('2)', 'align:L; font-size:12;');
$write->easyCell('Metode Asesmen: (tuliskan nama metode asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_a2'])){
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell($dtak07['hasil_a2'], 'align:L; font-size:12; border:R;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
}
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('3)', 'align:L; font-size:12;');
$write->easyCell('Instrumen Asesmen: (tuliskan nama formulir instrumen asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_a3'])){
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell($dtak07['hasil_a3'], 'align:L; font-size:12; border:R;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
}
$write->printRow();
$write->easyCell('B.', 'align:L; border:L; font-size:12;');
$write->easyCell('Hasil penyesuaian rencana asesemen sesuai acuan pembanding, potensi asesi dan konteks asesi.', 'align:L; font-size:12; border:R; colspan:2;');
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('1)', 'align:L; font-size:12;');
$write->easyCell('Acuan Pembanding Asesmen: (tuliskan nama acuan pembanding)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_b1'])){
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell($dtak07['hasil_b1'], 'align:L; font-size:12; border:R;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
}
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('2)', 'align:L; font-size:12;');
$write->easyCell('Metode Asesmen: (tuliskan nama metode asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_b2'])){
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell($dtak07['hasil_b2'], 'align:L; font-size:12; border:R;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:R;');
}
$write->printRow();
$write->easyCell('', 'align:L; border:L; font-size:12;');
$write->easyCell('3)', 'align:L; font-size:12;');
$write->easyCell('Instrumen Asesmen: (tuliskan nama formulir instrumen asesmen)', 'align:L; font-size:12; border:R;');
$write->printRow();
if(!empty($dtak07['hasil_b3'])){
	$write->easyCell('', 'align:L; border:LB; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:B;');
	$write->easyCell($dtak07['hasil_b3'], 'align:L; font-size:12; border:RB;');
}else{
	$write->rowStyle('min-height:10');
	$write->easyCell('', 'align:L; border:LB; font-size:12;');
	$write->easyCell('', 'align:L; font-size:12; border:B;');
	$write->easyCell('', 'align:L; font-size:12; border:RB;');
}
$write->printRow();
$write->endTable(5);
$write=new easyTable($pdf, '{95,95}', 'width:190; align:L font-family:arial; font-size:12');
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
	$write->easyCell('Nama Asesor:', 'align:L; font-size:12; border:LTR;');
	$write->easyCell('Tanggal dan Tanda Tangan Asesor:', 'align:L; font-size:12; border:TR;');
	$write->printRow();
	$write->rowStyle('min-height:10');
	$write->easyCell($namaasesor, 'align:L; font-size:12; border:LBR;');
	// tandatangan Asesor LSP
	$urltandatanganadmin=$iden['url_domain']."/asesor/media.php?module=form-fr-ak-07&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
	$sqlcekttdadminapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN' AND `penandatangan`='$asr[nama]' AND `url_ditandatangani`='$urltandatanganadmin' ORDER BY `id` DESC";
	$cekttdadminapl01=$conn->query($sqlcekttdadminapl01);
	$jumttdadmin=$cekttdadminapl01->num_rows;
	$ttdad=$cekttdadminapl01->fetch_assoc();
	$tglttdasesor=tgl_indo($jdq['tgl_asesmen']);
	if ($jumttdadmin>0){
		$write->easyCell($tglttdasesor, 'img:'.$ttdad['file'].', h20; align:C; valign:B; font-size:12; border:BR;');
	}else{
		$write->easyCell($tglttdasesor, 'align:C; font-size:12; valign:B; border:BR;');
	}
	$write->printRow();
	$noasr++;
}


$write->easyCell('Nama Asesi:', 'align:L; font-size:12; border:LTR;');
$write->easyCell('Tanggal dan Tanda Tangan Asesi:', 'align:L; font-size:12; border:TR;');
$write->printRow();
$write->rowStyle('min-height:10');
$write->easyCell($as['nama'], 'align:L; font-size:12; border:LBR;');
// tandatangan Asesi
$urltandatangan=$iden['url_domain']."/asesi/media.php?module=form-fr-ak-07&amp;ida=".$id_asesi."&amp;idj=".$id_jadwal;
$sqlcekttdasesiapl01="SELECT * FROM `logdigisign` WHERE `nama_dokumen`='FR.AK.07. CEKLIS PENYESUAIAN YANG WAJAR DAN BERALASAN' AND `penandatangan`='$as[nama]' AND `url_ditandatangani`='$urltandatangan' ORDER BY `id` DESC";
$cekttdasesiapl01=$conn->query($sqlcekttdasesiapl01);
$jumttdasesi=$cekttdasesiapl01->num_rows;
$ttdas=$cekttdasesiapl01->fetch_assoc();
$tglttdasesi=tgl_indo($jdq['tgl_asesmen']);
if ($jumttdasesi>0){
	$write->easyCell($tglttdasesi, 'img:'.$ttdas['file'].', h20; align:C; valign:B; font-size:12; border:BR;');
}else{
	$write->easyCell($tglttdasesi, 'align:C; valign:C; font-size:12; border:BR;');
}
$write->printRow();
$write->endTable(5);
$pdf->AliasNbPages();

//output file pdf
$fileoutputnya="FR-AK-07-".$skemakkni."-".$id_asesi.".pdf";
$pdf->Output($fileoutputnya,'D');
ob_end_flush();
}
?>