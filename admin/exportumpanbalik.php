<?php

#error_reporting(E_ALL);
#ini_set("display_errors", 1);
/* * *****************************************
  Export Excel dengan PHPExcel

  Dibuat oleh : Danni Moring
  pemrograman : PHP
 * **************************************** */

 session_start();

include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";
include "PHPExcel/PHPExcel.php";
 
 date_default_timezone_set("Asia/Jakarta");
 
 $excelku = new PHPExcel();
 
 // Set properties
 $excelku->getProperties()->setCreator("Silsp.online")
         ->setLastModifiedBy("Dhega Febiharsa");
 
 // Set lebar kolom
 $excelku->getActiveSheet()->getColumnDimension('A')->setWidth(5);
 $excelku->getActiveSheet()->getColumnDimension('B')->setWidth(25);
 $excelku->getActiveSheet()->getColumnDimension('C')->setWidth(30);
 $excelku->getActiveSheet()->getColumnDimension('D')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('E')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('F')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('G')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('H')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('I')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('J')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('K')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('L')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('M')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('N')->setWidth(40);
 $excelku->getActiveSheet()->getColumnDimension('O')->setWidth(15);

 // Mergecell, menyatukan beberapa kolom
 //$excelku->getActiveSheet()->mergeCells('A1 : D1');
 //$excelku->getActiveSheet()->mergeCells('A2 : D2');
 // Buat Kolom judul tabel
 $SI = $excelku->setActiveSheetIndex(0);
 $SI->setCellValue('A1', 'No.'); //Kolom No
 $SI->setCellValue('B1', 'Identitas Asesi'); //Kolom Nama Asesi
 $SI->setCellValue('C1', 'Skema/ Jabatan Kerja'); //Kolom No. KTP
 $SI->setCellValue('D1', 'Asesi mendapatkan penjelasan yang cukup memadai mengenai proses asesmen/uji kompetensi'); //Kolom No. KTP
 $SI->setCellValue('E1', 'Asesi diberikan kesempatan untuk mempelajari standar kompetensi yang akan diujikan dan menilai diri sendiri terhadap pencapaiannya'); //Kolom Tempat Lahir
 $SI->setCellValue('F1', 'Asesor memberikan kesempatan untuk mendiskusikan/menegosiasikan metoda, instrumen dan sumber asesmen serta jadwal asesmen'); //Kolom Tanggal Lahir
 $SI->setCellValue('G1', 'Asesor berusaha menggali seluruh bukti pendukung yang sesuai dengan latar belakang pelatihan dan pengalaman yang saya miliki'); //Kolom Jenis Kelamin
 $SI->setCellValue('H1', 'Asesi sepenuhnya diberikan kesempatan untuk mendemonstrasikan kompetensi yang saya miliki selama asesmen'); //Kolom Tempat Tinggal
 $SI->setCellValue('I1', 'Asesi mendapatkan penjelasan yang memadai mengenai keputusan asesmen'); //Kolom Kode Kota
 $SI->setCellValue('J1', 'Asesor memberikan umpan balik yang mendukung setelah asesmen serta tindak lanjutnya'); //Kolom Kode Provinsi
 $SI->setCellValue('K1', 'Asesor bersama saya mempelajari semua dokumen asesmen serta menandatanganinya'); //Kolom Telp
 $SI->setCellValue('L1', 'Asesi mendapatkan jaminan kerahasiaan hasil asesmen serta penjelasan penanganan dokumen asesmen'); //Kolom Email
 $SI->setCellValue('M1', 'Asesor menggunakan keterampilan komunikasi yang efektif selama asesmen'); //Kolom Kode Pendidikan
 $SI->setCellValue('N1', 'Catatan/ Komentar Lainnua'); //Kolom Pekerjaan
 $SI->setCellValue('O1', 'Tanggal'); //Kolom Kode Jadwal
 //Mengeset Syle nya
 $headerStylenya = new PHPExcel_Style();
 $bodyStylenya = new PHPExcel_Style();
 $baris = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
 $no = 1;
 
 $no=1;
 $sqljadwaltuk="SELECT * FROM `asesmen_ak03` RIGHT JOIN `asesi` ON `asesi`.`no_pendaftaran`=`asesmen_ak03`.`id_asesi` RIGHT JOIN `skema_kkni` ON `skema_kkni`.`id`=`asesmen_ak03`.`id_skemakkni` ORDER BY `tanggal` DESC";
 $jadwaltuk=$conn->query($sqljadwaltuk);
 while ($pm=$jadwaltuk->fetch_assoc()){
    $SI->setCellValue("A" . $baris, $no); //mengisi data untuk nomor urut
    $SI->setCellValue("B" . $baris, $pm['nama']); //mengisi data untuk nama
    $SI->setCellValue("C" . $baris, $pm['judul'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
    $SI->setCellValue("D" . $baris, $pm['K1'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
    $SI->setCellValue("E" . $baris, $pm['K2']); //mengisi data untuk tempat lahir
    $SI->setCellValue("F" . $baris, $pm['K3']); //mengisi data untuk tanggal lahir
    $SI->setCellValue("G" . $baris, $pm['K4']); //mengisi data untuk jenis kelamin
    $SI->setCellValue("H" . $baris, $pm['K5']); //mengisi data untuk alamat
    $SI->setCellValue("I" . $baris, $pm['K6']); //mengisi data untuk jenis kelamin
    $SI->setCellValue("J" . $baris, $pm['K7']); //mengisi data untuk jenis kelamin
    $SI->setCellValue("K" . $baris, $pm['K8']); //mengisi data untuk jenis kelamin
    $SI->setCellValue("L" . $baris, $pm['K9']); //mengisi data untuk kota
    $SI->setCellValue("M" . $baris, $pm['K10']); //mengisi data untuk propinsi
    $SI->setCellValue("N" . $baris, $pm['catatanL']); //mengisi data untuk pekerjaan
    $SI->setCellValue("O" . $baris, $pm['tanggal']); //mengisi data untuk kode jadwal BNSP

    $baris++; //looping untuk barisnya
    $no++;
}
 
$excelku->getActiveSheet()->setTitle('Data Umpan Balik Asesmen');

$excelku->setActiveSheetIndex(0);

// untuk excel 2007 atau yang berekstensi .xlsx
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=data-umpan-balik-asesmen.xlsx');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
ob_end_clean();
$objWriter->save('php://output');
unset($excelku);
?>