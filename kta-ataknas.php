<?php
include "config/koneksi.php";
include "admin/PHPExcel/PHPExcel.php";

date_default_timezone_set("Asia/Jakarta");

$excelku = new PHPExcel();

// Set properties
$excelku->getProperties()->setCreator("Silsp.online")
                         ->setLastModifiedBy("Dhega Febiharsa");

// Set lebar kolom
$excelku->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$excelku->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$excelku->getActiveSheet()->getColumnDimension('I')->setWidth(15);
//---------------------------------------------------------------------

// Mergecell, menyatukan beberapa kolom
//$excelku->getActiveSheet()->mergeCells('A1 : D1');
//$excelku->getActiveSheet()->mergeCells('A2 : D2');

// Buat Kolom judul tabel
$SI = $excelku->setActiveSheetIndex(0);
$SI->setCellValue('A1', 'NO'); //Kolom No
$SI->setCellValue('B1', 'ID IZIN'); //Kolom Nama Uji (Jabker)
$SI->setCellValue('C1', 'NAMA'); //Kolom No. Pendaftaran
$SI->setCellValue('D1', 'NIK'); //Kolom Nama
$SI->setCellValue('E1', 'NO. HP/WA'); //Kolom Tanggal Pelaksanaan
$SI->setCellValue('F1', 'EMAIL'); //Kolom Provinsi Uji
$SI->setCellValue('G1', 'NO. KTA'); //Kolom TUK
$SI->setCellValue('H1', 'TANGGAL TERBIT'); //Kolom Kerjasama
$SI->setCellValue('I1', 'MASA BERLAKU'); //Kolom Metode Uji
//---------------------------------------------------------------
//Mengeset Syle nya
$headerStylenya = new PHPExcel_Style();
$bodyStylenya   = new PHPExcel_Style();
$tahunnya=addslashes($_GET['th']);
$idizinlike="I-".$tahunnya;
$limitnya=addslashes($_GET['limit']);
$sqlgetasesi="SELECT `id`,`no_pendaftaran`,`nama`,`no_ktp`,`nohp`, `email` FROM `asesi` WHERE `no_pendaftaran` LIKE '$idizinlike%' ORDER BY `id` ASC LIMIT $limitnya";
$getasesi=$conn->query($sqlgetasesi);
$baris  = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
$no     = 1;
while($ga=$getasesi->fetch_assoc()){
	$niknya=$ga['no_ktp'];
	// Get KTA Ataknas =========================
	$urlnyakta='https://anggota.ataknas.net/check-kta/'.$niknya.'/'.$ga['no_pendaftaran'];
	$curlkta = curl_init();
	curl_setopt_array($curlkta, array(
		CURLOPT_URL => $urlnyakta,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET'
	));
	$responsekta = curl_exec($curlkta);
	curl_close($curlkta);
	//echo $responsekta;
	/*Fetching JSON file content using php file_get_contents method*/
	$kta = json_decode($responsekta, true);
	//echo $dec["status"];
	$statuskta=$kta["s"];
	//$gket= json_decode($dec["log"], true);
	//echo "<br>Status : ".$statuskta;
	//echo "<br>Data : ".$kta["data"]["no_anggota"];
	// =========================================
	$SI->setCellValue("A".$baris,$no); //mengisi data untuk nomor urut
	$SI->setCellValue("B".$baris,$ga['no_pendaftaran']); //mengisi data untuk nama skema
	$SI->setCellValue("C".$baris,$ga['nama']); //mengisi data untuk jumlah pemohon
	$SI->setCellValue("D".$baris,"NIK :".$ga['no_ktp'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk pemohon yang diuji
	$SI->setCellValue("E".$baris,$ga['nohp'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk tanggal uji
	$SI->setCellValue("F".$baris,$ga['email']); //mengisi data untuk lokasi provinsi
	$SI->setCellValue("G".$baris,"No. ".$kta["data"]["no_anggota"], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk TUK
	$SI->setCellValue("H".$baris,$kta["data"]["created"]); //mengisi data untuk kerjasama
	$SI->setCellValue("I".$baris,''); //mengisi data untuk pelaksanaan uji
	$baris++; //looping untuk barisnya
	$no++;
}
$excelku->getActiveSheet()->setTitle('Data Kartu Anggota Ataknas');

$excelku->setActiveSheetIndex(0);

// untuk excel 2007 atau yang berekstensi .xlsx
$filename='data-KTA-Ataknas';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename='.$filename.'.xlsx');
header('Cache-Control: max-age=0');
 
$objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
ob_end_clean();
$objWriter->save('php://output');
unset($excelku);

?>