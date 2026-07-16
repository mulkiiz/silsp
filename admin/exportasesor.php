<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{

  #error_reporting(E_ALL);
  #ini_set("display_errors", 1);
  /* * *****************************************
    Export Excel dengan PHPExcel

    Dibuat oleh : Danni Moring
    pemrograman : PHP
  * **************************************** */

  require_once "../config/koneksi.php";
  include "../config/fungsi_indotgl.php";
  require_once "PHPExcel/PHPExcel.php";
  
  date_default_timezone_set("Asia/Jakarta");
  
  $excelku = new PHPExcel();
  
  // Set properties
  $excelku->getProperties()->setCreator("Silsp.online")
          ->setLastModifiedBy("Dhega Febiharsa");
  
  // Set lebar kolom
  $excelku->getActiveSheet()->getColumnDimension('A')->setWidth(15);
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
  
  // Mergecell, menyatukan beberapa kolom
  //$excelku->getActiveSheet()->mergeCells('A1 : D1');
  //$excelku->getActiveSheet()->mergeCells('A2 : D2');
  // Buat Kolom judul tabel
  $SI = $excelku->setActiveSheetIndex(0);
  $SI->setCellValue('A1', 'No.'); //Kolom No
  $SI->setCellValue('B1', 'No. register'); //Kolom Nama Asesi
  $SI->setCellValue('C1', 'Nama Asesor'); //Kolom No. KTP
  $SI->setCellValue('D1', 'No. HP'); //Kolom Tempat Lahir
  $SI->setCellValue('E1', 'Email'); //Kolom Tanggal Lahir
  $SI->setCellValue('F1', 'Tempat Lahir'); //Kolom Jenis Kelamin
  $SI->setCellValue('G1', 'Tanggal Lahir'); //Kolom Tempat Tinggal
  $SI->setCellValue('H1', 'Alamat'); //Kolom Kode Kota
  $SI->setCellValue('I1', 'Kelurahan/Desa'); //Kolom Kode Provinsi
  $SI->setCellValue('J1', 'Kecamatan'); //Kolom Telp
  $SI->setCellValue('K1', 'Kota/Kabupaten'); //Kolom Email
  $SI->setCellValue('L1', 'Provinsi'); //Kolom Kode Pendidikan
  $SI->setCellValue('M1', 'No. Sertifikat'); //Kolom Pekerjaan
  $SI->setCellValue('N1', 'Masa Berlaku'); //Kolom Kode Jadwal
  //Mengeset Syle nya
  $headerStylenya = new PHPExcel_Style();
  $bodyStylenya = new PHPExcel_Style();
  $baris = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
  $no = 1;
  
  $sql = "SELECT * FROM `asesor` ORDER BY `nama` ASC";
  $q   = $conn->query($sql);
  $no=1;
  while($r=$q->fetch_assoc()){
      $SI->setCellValue("A" . $baris, $no); //mengisi data untuk nomor urut
      $SI->setCellValue("B" . $baris, $r['no_induk']); //mengisi data untuk nama
      $SI->setCellValue("C" . $baris, $r['nama'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
      $SI->setCellValue("D" . $baris, $r['no_hp']); //mengisi data untuk tempat lahir
      $SI->setCellValue("E" . $baris, $r['email']); //mengisi data untuk tanggal lahir
      $SI->setCellValue("F" . $baris, $r['tmp_lahir']); //mengisi data untuk jenis kelamin
      $SI->setCellValue("G" . $baris, tgl_indo($r['tgl_lahir'])); //mengisi data untuk alamat
      $SI->setCellValue("H" . $baris, $r['alamat']); //mengisi data untuk jenis kelamin
      $SI->setCellValue("I" . $baris, $r['kelurahan']); //mengisi data untuk jenis kelamin
      $sql2 = "SELECT * FROM `data_wilayah` WHERE `id_wil`='$r[kecamatan]'";
      $q2   = $conn->query($sql2);
      $kec=$q2->fetch_assoc();
      $sql3 = "SELECT * FROM `data_wilayah` WHERE `id_wil`='$r[kota]'";
      $q3   = $conn->query($sql3);
      $kota=$q3->fetch_assoc();
      $kecamatannya=trim($kec['nm_wil']);
      $SI->setCellValue("J" . $baris, $kecamatannya); //mengisi data untuk jenis kelamin
      $kotanya = trim($kota['nm_wil']);
      $SI->setCellValue("K" . $baris, $kotanya); //mengisi data untuk kota
      $sql4 = "SELECT * FROM `data_wilayah` WHERE `id_wil`='$r[propinsi]'";
      $q4   = $conn->query($sql4);
      $prov=$q4->fetch_assoc();
      $propinsi = trim($prov['nm_wil']);
      $SI->setCellValue("L" . $baris, $propinsi); //mengisi data untuk propinsi
      $SI->setCellValue("M" . $baris, $r['no_lisensi']); //mengisi data untuk pekerjaan
      $SI->setCellValue("N" . $baris, $r['masaberlaku_lisensi']); //mengisi data untuk kode jadwal BNSP
      $baris++; //looping untuk barisnya
  }
  
  $excelku->getActiveSheet()->setTitle('Data Asesor Teknis');

  $excelku->setActiveSheetIndex(0);

  // untuk excel 2007 atau yang berekstensi .xlsx
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename=data-Asesor.xlsx');
  header('Cache-Control: max-age=0');

  $objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
  ob_end_clean();
  $objWriter->save('php://output');
  unset($excelku);
}
?>