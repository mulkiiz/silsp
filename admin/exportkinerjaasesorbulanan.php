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
	//---------------------------------------------------------------------

	// Mergecell, menyatukan beberapa kolom
	//$excelku->getActiveSheet()->mergeCells('A1 : D1');
	//$excelku->getActiveSheet()->mergeCells('A2 : D2');

	// Buat Kolom judul tabel
	$SI = $excelku->setActiveSheetIndex(0);
	$SI->setCellValue('A1', 'No.'); //Kolom No
	$SI->setCellValue('B1', 'Nama'); //Kolom Nama Uji (Jabker)
	$SI->setCellValue('C1', 'No. Reg.'); //Kolom No. Pendaftaran
	$SI->setCellValue('D1', 'NIK'); //Kolom Nama
	$SI->setCellValue('E1', 'Asal Provinsi'); //Kolom Tanggal Pelaksanaan
	$SI->setCellValue('F1', 'Tugas Penguji'); //Kolom Provinsi Uji
	$SI->setCellValue('G1', 'Tugas Verifikasi TUK'); //Kolom TUK
	$SI->setCellValue('H1', 'Tugas MKVA'); //Kolom Kerjasama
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
	//if(isset($_GET['idbln'])){
	//	$idbulan=$_GET['idbln'];
	//	$sqljadwaltuk2="SELECT * FROM `asesor` WHERE `tgl_asesmen` LIKE '$idbulan%' ORDER BY `tgl_asesmen` ASC";
	//}else{
	//	$sqljadwaltuk2="SELECT * FROM `asesor` ORDER BY `nama` ASC";
	//}
	//$getevent=$conn->query($sqljadwaltuk2);
	$tahunini=date("Y");
	if(isset($_GET['idbln'])){
		$tahuninibulan=$_GET['idbln'];
	}else{
		$tahuninibulan=$tahunini;
	}
	$sqlgetasesor="SELECT * FROM `asesor` ORDER BY `nama` ASC";
	$getasesor=$conn->query($sqlgetasesor);
	$baris  = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
	$no     = 1;
	while ($gasr=$getasesor->fetch_assoc()){
		if (!empty($gasr['gelar_depan'])){
			if (!empty($gasr['gelar_blk'])){
				$namaasesor=$gasr['gelar_depan']." ".$gasr['nama'].", ".$gasr['gelar_blk'];
			}else{
				$namaasesor=$gasr['gelar_depan']." ".$gasr['nama'];
			}
		}else{
			if (!empty($gasr['gelar_blk'])){
				$namaasesor=$gasr['nama'].", ".$gasr['gelar_blk'];
			}else{
				$namaasesor=$gasr['nama'];
			}
		}
		$sqlgettgsasesmen="SELECT `jadwal_asesor`.`id_asesor` FROM `jadwal_asesor` RIGHT JOIN `jadwal_asesmen` ON `jadwal_asesor`.`id_jadwal`=`jadwal_asesmen`.`id` WHERE `jadwal_asesor`.`id_asesor`='$gasr[id]' AND `jadwal_asesmen`.`tgl_asesmen` LIKE '$tahuninibulan%'";
		$gettgsasesmen=$conn->query($sqlgettgsasesmen);
		$jumtgsasesmen=$gettgsasesmen->num_rows;
		$sqlgettgsvertuk="SELECT `asesor_verifikatortuk`.`id_asesor` FROM `asesor_verifikatortuk` RIGHT JOIN `jadwal_asesmen` ON `asesor_verifikatortuk`.`id_jadwal`=`jadwal_asesmen`.`id` WHERE `asesor_verifikatortuk`.`id_asesor`='$gasr[id]' AND `jadwal_asesmen`.`tgl_asesmen` LIKE '$tahuninibulan%'";
		$gettgsvertuk=$conn->query($sqlgettgsvertuk);
		$jumtgsvertuk=$gettgsvertuk->num_rows;
		$sqltgsia11="SELECT DISTINCT `id_jadwal`, `peninjau_ia11` FROM `asesi_asesmen` WHERE `peninjau_ia11`='$gasr[id]' AND `id_jadwal` IS NOT NULL AND `tgl_asesmen` LIKE '$tahuninibulan%'";
		$tgsia11=$conn->query($sqltgsia11);
		$jumtgsia11=$tgsia11->num_rows;
		$sqlgettgsmkva="SELECT `id` FROM `jadwal_asesmen` WHERE `asesor_mkva1`='$gasr[id]' AND `tgl_asesmen` LIKE '$tahuninibulan%' OR `asesor_mkva2`='$gasr[id]' AND `tgl_asesmen` LIKE '$tahuninibulan%'";
		$gettgsmkva=$conn->query($sqlgettgsmkva);
		$jumtgsmkva=$gettgsmkva->num_rows;
		$sqlgetwilasesor="SELECT * FROM `data_wilayah` WHERE `id_wil`='$gasr[propinsi]'";
		$getwilasesor=$conn->query($sqlgetwilasesor);
		$wiass=$getwilasesor->fetch_assoc();
		$asalprov=trim($wiass['nm_wil']);

		$SI->setCellValue("A".$baris,$no++); //mengisi data untuk nomor urut
		$SI->setCellValue("B".$baris,$namaasesor); //mengisi data untuk 
		$SI->setCellValue("C".$baris,$gasr['no_induk']); //mengisi data untuk 
		$SI->setCellValue("D".$baris,$gasr['no_ktp']); //mengisi data untuk 
		$SI->setCellValue("E".$baris,$asalprov); //mengisi data untuk 
		$SI->setCellValue("F".$baris,$jumtgsasesmen); //mengisi data untuk 
		$SI->setCellValue("G".$baris,$jumtgsvertuk); //mengisi data untuk 
		$SI->setCellValue("H".$baris,$jumtgsmkva); //mengisi data untuk 
		$baris++; //looping untuk barisnya
	}
	//Membuat garis di body tabel (isi data)
	//$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");

	//Memberi nama sheet
	$excelku->getActiveSheet()->setTitle('Data Kinerja Asesor LSP');

	$excelku->setActiveSheetIndex(0);

	// untuk excel 2007 atau yang berekstensi .xlsx
	if(isset($_GET['idbln'])){
		$idbulan=$_GET['idbln'];
		$filename='data-laporan-kinerja-asesor-LSP-'.$idbulan;
	}else{
		$filename='data-laporan-kinerja-asesor-LSP-';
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