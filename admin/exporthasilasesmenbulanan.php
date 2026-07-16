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
	// cek apakah LSP Kontruksi
	$sqlakunpupr="SELECT * FROM `user_pupr`";
	$akunpupr=$conn->query($sqlakunpupr);
	$pupr=$akunpupr->num_rows;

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
	$excelku->getActiveSheet()->getColumnDimension('O')->setWidth(15);
	$excelku->getActiveSheet()->getColumnDimension('P')->setWidth(15);
	//---------------------------------------------------------------------

	// Mergecell, menyatukan beberapa kolom
	//$excelku->getActiveSheet()->mergeCells('A1 : D1');
	//$excelku->getActiveSheet()->mergeCells('A2 : D2');

	// Buat Kolom judul tabel
	$SI = $excelku->setActiveSheetIndex(0);
	$SI->setCellValue('A1', 'No.'); //Kolom No
	$SI->setCellValue('B1', 'Nama Uji Kompetensi (Sesuai Skema)'); //Kolom Nama Uji (Jabker)
	$SI->setCellValue('C1', 'Jumlah Peserta yang Mengajukan Permohonan'); //Kolom Jumlah Pemohon
	$SI->setCellValue('D1', 'Jumlah Peserta yang Diuji'); //Kolom Jumlah Diuji
	$SI->setCellValue('E1', 'Tanggal dan Waktu Pelaksanaan Uji'); //Kolom Tanggal Pelaksanaan
	$SI->setCellValue('F1', 'Lokasi Pelaksanaan Uji'); //Kolom Provinsi Uji
	$SI->setCellValue('G1', 'Tempat Uji Kompetensi (TUK)'); //Kolom TUK
	$SI->setCellValue('H1', 'Kerja sama sertifikasi (jika uji bekerjasama dengan pihak lain)'); //Kolom Kerjasama
	$SI->setCellValue('I1', 'Metode Pelaksanaan Uji Kompetensi (luring/ daring/ hybrid/ on site)'); //Kolom Metode Uji
	$SI->setCellValue('J1', 'Jumlah Peserta Kompeten'); //Kolom Jumlah K
	$SI->setCellValue('K1', 'Jumlah Peserta Belum Kompeten'); //Kolom Jumlah BK
	$SI->setCellValue('L1', 'Dokumentasi (ada/ tidak ada)'); //Kolom Dokumentasi
	$SI->setCellValue('M1', 'Penginputan Data ke Sistem Informasi Sertifikasi (sudah/ belum)'); //Kolom Input data
	$SI->setCellValue('N1', 'Keterangan'); //Kolom Keterangan
	$SI->setCellValue('O1', 'Kode Jadwal BNSP'); //Kolom Keterangan
	$SI->setCellValue('P1', 'ID Jadwal BNSP'); //Kolom Keterangan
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

	// Mengambil data dari event
	if(isset($_GET['idbln'])){
		$idbulan=addslashes($_GET['idbln']);
		$sqljadwaltuk2="SELECT * FROM `jadwal_asesmen` WHERE `tgl_asesmen` LIKE '$idbulan%' ORDER BY `tgl_asesmen` ASC";
	}else{
		$sqljadwaltuk2="SELECT * FROM `jadwal_asesmen` ORDER BY `tgl_asesmen` ASC";
	}
	$getevent=$conn->query($sqljadwaltuk2);
	$baris  = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
	$no     = 1;
	while ($gjdw=$getevent->fetch_assoc()){
		$SI->setCellValue("A".$baris,$no++); //mengisi data untuk nomor urut
		$sqlgetskemanya="SELECT * FROM `skema_kkni` WHERE `id`='$gjdw[id_skemakkni]'";
		$getskemanya=$conn->query($sqlgetskemanya);
		$gskm=$getskemanya->fetch_assoc();
		$SI->setCellValue("B".$baris,$gskm['judul']); //mengisi data untuk nama skema
		// jumlah peserta mengajukan
		$sqlgetjummhn="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_jadwal`='$gjdw[id]'";
		$getjummhn=$conn->query($sqlgetjummhn);
		$jummhn=$getjummhn->num_rows;
		$SI->setCellValue("C".$baris,$jummhn); //mengisi data untuk jumlah pemohon
		// jumlah peserta diuji
		$sqlgetjummhn2="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_jadwal`='$gjdw[id]' AND `keputusan_asesor` IS NOT NULL";
		$getjummhn2=$conn->query($sqlgetjummhn2);
		$jummhn2=$getjummhn2->num_rows;
		$SI->setCellValue("D".$baris,$jummhn2); //mengisi data untuk pemohon yang diuji
		$SI->setCellValue("E".$baris,$gjdw['tgl_asesmen']); //mengisi data untuk tanggal uji
		// get TUK
		$sqlgettuk="SELECT * FROM `tuk` WHERE `id`='$gjdw[tempat_asesmen]'";
		$gettuk=$conn->query($sqlgettuk);
		$tukx=$gettuk->fetch_assoc();
		$sqlgetdatawilayah="SELECT * FROM `data_wilayah` WHERE `id_wil`='$tukx[id_wilayah]'";
		$getdatawilayah=$conn->query($sqlgetdatawilayah);
		$dtwilayah=$getdatawilayah->fetch_assoc();
		// get kota
		$sqlgetdatawilayah2="SELECT * FROM `data_wilayah` WHERE `id_wil`='$dtwilayah[id_induk_wilayah]'";
		$getdatawilayah2=$conn->query($sqlgetdatawilayah2);
		$dtwilayah2=$getdatawilayah2->fetch_assoc();
		// get provinsi
		$sqlgetdatawilayah3="SELECT * FROM `data_wilayah` WHERE `id_wil`='$dtwilayah2[id_induk_wilayah]'";
		$getdatawilayah3=$conn->query($sqlgetdatawilayah3);
		$dtwilayah3=$getdatawilayah3->fetch_assoc();
		$propinsi=trim($dtwilayah3['nm_wil']);
		$SI->setCellValue("F".$baris,$propinsi); //mengisi data untuk lokasi provinsi
		$SI->setCellValue("G".$baris,$tukx['nama']); //mengisi data untuk TUK
		$SI->setCellValue("H".$baris,''); //mengisi data untuk kerjasama
		switch ($gjdw['pelaksanaan_uji']){
			case "1":
				$pelaksanaanuji="Luring";
			break;
			case "2":
				$pelaksanaanuji="Daring";
			break;
			case "3":
				$pelaksanaanuji="Hybrid";
			break;
			case "4":
				$pelaksanaanuji="On site";
			break;
			default:
				$pelaksanaanuji="Luring";
			break;
		}
		$SI->setCellValue("I".$baris,$pelaksanaanuji); //mengisi data untuk pelaksanaan uji
		// jumlah peserta kompeten
		$sqlgetjummhnk="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_jadwal`='$gjdw[id]' AND `keputusan_asesor`='R'";
		$getjummhnk=$conn->query($sqlgetjummhnk);
		$jummhnk=$getjummhnk->num_rows;
		$SI->setCellValue("J".$baris,$jummhnk); //mengisi data untuk jumlah peserta kompeten
		// jumlah peserta belum kompeten
		$sqlgetjummhnbk="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_jadwal`='$gjdw[id]' AND `keputusan_asesor`='NR'";
		$getjummhnbk=$conn->query($sqlgetjummhnbk);
		$jummhnbk=$getjummhnbk->num_rows;
		$SI->setCellValue("K".$baris,$jummhnbk); //mengisi data untuk jumlag peserta belum kompeten
		// ada tidaknya dokumentasi
		$sqlgetjummhndoc="SELECT `id_asesi` FROM `asesi_asesmen` WHERE `id_jadwal`='$gjdw[id]' AND `foto_buktiasesmen` IS NOT NULL";
		$getjummhndoc=$conn->query($sqlgetjummhndoc);
		$jummhndoc=$getjummhndoc->num_rows;
		if ($jummhndoc>0){
			$buktidocasesmen="Ada";
		}else{
			$buktidocasesmen="Tidak Ada";
		}
		$SI->setCellValue("L".$baris,$buktidocasesmen); //mengisi data untuk dokumentasi
		if ($gjdw['status']=="Selesai"){
			$penginputan="Sudah";
		}else{
			$penginputan="Belum";
		}
		$SI->setCellValue("M".$baris,$penginputan); //mengisi data untuk penginputan data ke SI Sertifikasi
		$SI->setCellValue("N".$baris,''); //mengisi data untuk Keterangan
		$SI->setCellValue("O".$baris,$gjdw['kodejadwal_bnsp']); //mengisi data untuk Keterangan
		$SI->setCellValue("P".$baris,$gjdw['id_jadwalbnsp']); //mengisi data untuk Keterangan
		$baris++; //looping untuk barisnya
	}
	//Membuat garis di body tabel (isi data)
	//$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");

	//Memberi nama sheet
	$excelku->getActiveSheet()->setTitle('Data Asesmen');

	$excelku->setActiveSheetIndex(0);

	// untuk excel 2007 atau yang berekstensi .xlsx
	if($pupr>0){
		if(isset($_GET['idbln'])){
			$idbulan=addslashes($_GET['idbln']);
			$filename='data-laporan-askom-LSP-untuk-LPJK-PUPR-'.$idbulan;
		}else{
			$filename='data-laporan-askom-LSP-untuk-LPJK-PUPR';
		}
	}else{
		if(isset($_GET['idbln'])){
			$idbulan=addslashes($_GET['idbln']);
			$filename='data-laporan-askom-LSP-untuk-'.$idbulan;
		}else{
			$filename='data-laporan-askom-LSP';
		}
	}


	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename='.$filename.'.xlsx');
	header('Cache-Control: max-age=0');
	
	$objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
	ob_end_clean();
	$objWriter->save('php://output');
	unset($excelku);
}
?>