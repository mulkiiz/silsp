<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
	/*******************************************
		Export Excel dengan PHPExcel
	
		Dibuat oleh : Danni Moring
		pemrograman : PHP
	******************************************/

	require_once "../config/koneksi.php";

	require_once "PHPExcel/PHPExcel.php";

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
	$excelku->getActiveSheet()->getColumnDimension('J')->setWidth(15);
	$excelku->getActiveSheet()->getColumnDimension('K')->setWidth(15);
	$excelku->getActiveSheet()->getColumnDimension('L')->setWidth(15);
	$excelku->getActiveSheet()->getColumnDimension('M')->setWidth(15);
	$excelku->getActiveSheet()->getColumnDimension('N')->setWidth(15);
	//---------------------------------------------------------------------

	// Mergecell, menyatukan beberapa kolom
	//$excelku->getActiveSheet()->mergeCells('A1 : D1');
	//$excelku->getActiveSheet()->mergeCells('A2 : D2');

	// Buat Kolom judul tabel
	$SI = $excelku->setActiveSheetIndex(0);
	$SI->setCellValue('A1', 'ID'); //Kolom No
	$SI->setCellValue('B1', 'ID KLASIFIKASI LSP'); //Kolom Nama Uji (Jabker)
	$SI->setCellValue('C1', 'KLASIFIKASI'); //Kolom No. Pendaftaran
	$SI->setCellValue('D1', 'KLASIFIKASI (INGGRIS)'); //Kolom Nama
	$SI->setCellValue('E1', 'ID SUB KLASIFIKASI'); //Kolom Tanggal Pelaksanaan
	$SI->setCellValue('F1', 'SUB KLASIFIKASI'); //Kolom Provinsi Uji
	$SI->setCellValue('G1', 'SUB KLASIFIKASI (INGGRIS)'); //Kolom TUK
	$SI->setCellValue('H1', 'ID KUALIFIKASI LSP'); //Kolom Kerjasama
	$SI->setCellValue('I1', 'KUALIFIKASI'); //Kolom Metode Uji
	$SI->setCellValue('J1', 'KUALIFIKASI (INGGRIS)'); //Kolom Jumlah K
	$SI->setCellValue('K1', 'ID JABKER'); //Kolom Jumlah BK
	$SI->setCellValue('L1', 'ID JABATAN KERJA'); //Kolom Dokumentasi
	$SI->setCellValue('M1', 'JABATAN KERJA'); //Kolom Input data
	$SI->setCellValue('N1', 'WORK POSITION'); //Kolom Keterangan
	$SI->setCellValue('O1', 'JENJANG'); //Kolom Keterangan
	$SI->setCellValue('P1', 'ACUAN'); //Kolom Keterangan
	//---------------------------------------------------------------

	//Mengeset Syle nya
	$headerStylenya = new PHPExcel_Style();
	$bodyStylenya   = new PHPExcel_Style();

	/*$headerStylenya->applyFromArray(
		array('fill' 	=> array(
			'type'    => PHPExcel_Style_Fill::FILL_SOLID,
			'color'   => array('argb' => 'FFEEEEEE')),
			'borders' => array('bottom'=> array('style' => PHPExcel_Style_Border::BORDER_THIN),
							'right'		=> array('style' => PHPExcel_Style_Border::BORDER_MEDIUM),
							'left'	    => array('style' => PHPExcel_Style_Border::BORDER_THIN),
							'top'	    => array('style' => PHPExcel_Style_Border::BORDER_THIN)
			)
		));
		
	$bodyStylenya->applyFromArray(
		array('fill' 	=> array(
			'type'	=> PHPExcel_Style_Fill::FILL_SOLID,
			'color'	=> array('argb' => 'FFFFFFFF')),
			'borders' => array(
							'bottom'	=> array('style' => PHPExcel_Style_Border::BORDER_THIN),
							'right'		=> array('style' => PHPExcel_Style_Border::BORDER_MEDIUM),
							'left'	    => array('style' => PHPExcel_Style_Border::BORDER_THIN),
							'top'	    => array('style' => PHPExcel_Style_Border::BORDER_THIN)
			)
		));

	//Menggunakan HeaderStylenya
	$excelku->getActiveSheet()->setSharedStyle($headerStylenya, "A1 : V1"); */
	$sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
	$gettoken=$conn->query($sqlgetatoken);
	$tokenx=$gettoken->fetch_assoc();
	$tokennya=$tokenx['token'];
	//===============================================================================
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://siki.pu.go.id/siki-api/v2/jabatan-kerja',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'token: '.$tokennya
	),
	));
	$response = curl_exec($curl);
	curl_close($curl);
	//echo $response;
	/*Fetching JSON file content using php file_get_contents method*/
	$data = json_decode($response, true);
	$baris  = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
	$no     = 1;
	for($i = 0; $i < sizeof($data["data"]); $i++)
	{
		$SI->setCellValue("A".$baris,$no++); //mengisi data untuk nomor urut
		$SI->setCellValue("B".$baris,$data["data"][$i]["lsp_id_klasifikasi"]); //mengisi data untuk nama skema
		$SI->setCellValue("C".$baris,$data["data"][$i]["klasifikasi"]); //mengisi data untuk jumlah pemohon
		$SI->setCellValue("D".$baris,$data["data"][$i]["klasifikasi_en"]); //mengisi data untuk pemohon yang diuji
		$SI->setCellValue("E".$baris,$data["data"][$i]["lsp_sub_klasifikasi_id"]); //mengisi data untuk tanggal uji
		$SI->setCellValue("F".$baris,$data["data"][$i]["subklasifikasi"]); //mengisi data untuk lokasi provinsi
		$SI->setCellValue("G".$baris,$data["data"][$i]["subklasifikasi_en"]); //mengisi data untuk TUK
		$SI->setCellValue("H".$baris,$data["data"][$i]["lsp_kualifikasi_id"]); //mengisi data untuk kerjasama
		$SI->setCellValue("I".$baris,$data["data"][$i]["kualifikasi"]); //mengisi data untuk pelaksanaan uji
		$SI->setCellValue("J".$baris,$data["data"][$i]["kualifikasi_en"]); //mengisi data untuk jumlah peserta kompeten
		$SI->setCellValue("K".$baris,$data["data"][$i]["id_jabker"]); //mengisi data untuk jumlag peserta belum kompeten
		$SI->setCellValue("L".$baris,$data["data"][$i]["id_jabatan_kerja"]); //mengisi data untuk dokumentasi
		$SI->setCellValue("M".$baris,$data["data"][$i]["jabatan_kerja"]); //mengisi data untuk penginputan data ke SI Sertifikasi
		$SI->setCellValue("N".$baris,$data["data"][$i]["work_position"]); //mengisi data untuk Keterangan
		$SI->setCellValue("O".$baris,$data["data"][$i]["jenjang_id"]); //mengisi data untuk Keterangan
		$SI->setCellValue("P".$baris,$data["data"][$i]["ACUAN"]); //mengisi data untuk Keterangan
		$baris++; //looping untuk barisnya
	}

	//Membuat garis di body tabel (isi data)
	//$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");

	//Memberi nama sheet
	$excelku->getActiveSheet()->setTitle('Data Jabatan Kerja');

	$excelku->setActiveSheetIndex(0);

	// untuk excel 2007 atau yang berekstensi .xlsx
	$filename='data-jabatan-kerja-SIKI-PUPR';
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename='.$filename.'.xlsx');
	header('Cache-Control: max-age=0');
	
	$objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
	ob_end_clean();
	$objWriter->save('php://output');
	unset($excelku);
}
?>