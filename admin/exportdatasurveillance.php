<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
	require_once "../config/koneksi.php";

	require_once "PHPExcel/PHPExcel.php";
	
	$objPHPExcel    =   new PHPExcel();

	$result         =   $conn->query("SELECT * FROM `surveillance` ORDER BY `waktu` DESC") or die(mysql_error());
	
	$objPHPExcel->setActiveSheetIndex(0);
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'No.');
	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Nama Pemegang Sertifikat');
	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Jenis Skema');
	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Level/ Jenjang KKNI');
	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Nama Skema Sertifikasi');
	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'No. Sertifikat');
	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'No. Register');
	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Sumber Dana Sertifikasi');
	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Jabatan Pekerjaan Saat ini');
	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Nama Perusahaan/ Instansi');
	$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Alamat Perusahaan/ Instansi');
	$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Bekerja Sesuai dengan Sertifikat (S)');
	$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Bekerja Tidak Sesuai dengan Sertifikat (T)');

	$objPHPExcel->getActiveSheet()->getStyle("A1:M1")->getFont()->setBold(true);
	
	$rowCount   =   2;
	$nomor = 1;
	while($pm  =   $result->fetch_assoc()){
		// ambil data
		//if ($jumasesmen==0 OR $jumasesmen2>0){
			$sqlgetasesi="SELECT `nama`,`no_pendaftaran`,`no_ktp` FROM `asesi` WHERE `no_ktp`='$pm[nik]'";
			$getasesi=$conn->query($sqlgetasesi);
			$asx=$getasesi->fetch_assoc();
			$sqlgetskema="SELECT * FROM `skema_kkni` WHERE `id`='$pm[id_skemakkni]'";
			$getskema=$conn->query($sqlgetskema);
			$skmx=$getskema->fetch_assoc();
			$sqlgetsumberdana="SELECT * FROM `sumber_anggaran` WHERE `id`='$pm[sumber_dana]'";
			$getsumberdana=$conn->query($sqlgetsumberdana);
			$sds=$getsumberdana->fetch_assoc();
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, mb_strtoupper($nomor,'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, mb_strtoupper($asx['nama'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, mb_strtoupper($skmx['jenis_skema'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, mb_strtoupper($skmx['jenjang'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, mb_strtoupper($skmx['judul'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowCount, mb_strtoupper($pm['no_sertifikat'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowCount, mb_strtoupper($pm['no_registrasisertifikat'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowCount, mb_strtoupper($pm['sumber_dana'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('I'.$rowCount, mb_strtoupper($pm['jabatan'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('J'.$rowCount, mb_strtoupper($pm['tempat_kerja']."-".$skm['judul'],'UTF-8'));
			$objPHPExcel->getActiveSheet()->SetCellValue('K'.$rowCount, mb_strtoupper($pm['alamat_kantor'],'UTF-8'));
			if ($pm['kesesuaian_skk']=='Y'){
				$objPHPExcel->getActiveSheet()->SetCellValue('L'.$rowCount, mb_strtoupper('S','UTF-8'));
				$objPHPExcel->getActiveSheet()->SetCellValue('M'.$rowCount, mb_strtoupper('-','UTF-8'));
			}else{
				$objPHPExcel->getActiveSheet()->SetCellValue('L'.$rowCount, mb_strtoupper('-','UTF-8'));
				$objPHPExcel->getActiveSheet()->SetCellValue('M'.$rowCount, mb_strtoupper('T','UTF-8'));
			}
			$rowCount++;
			$nomor++;
		//}
	}
	
	
	$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
	
	
	header('Content-Type: application/vnd.ms-excel'); //mime type
	header('Content-Disposition: attachment;filename="Data-Surveillance-Pemegang-Sertifikat.xlsx"'); //tell browser what's the file name
	header('Cache-Control: max-age=0'); //no cache
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
	ob_end_clean();
	$objWriter->save('php://output');
}
?>