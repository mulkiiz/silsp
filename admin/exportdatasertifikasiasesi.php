<?php

#error_reporting(E_ALL);
#ini_set("display_errors", 1);
/* * *****************************************
  Export Excel dengan PHPExcel

  Dibuat oleh : Danni Moring
  pemrograman : PHP
 * **************************************** */

session_start();

require_once "../config/koneksi.php";
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
    echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
    <center><br><br><br><br><br><br>Maaf, untuk masuk <b>Halaman Administrator</b><br>
    <center>anda harus <b>Login</b> dahulu!<br><br>";
    echo "<div> <a href='index.php'><img src='../images/lock.png'  height=176 width=143></a>
    </div>";
    echo "<input type=button class=simplebtn value='LOGIN DI SINI' onclick=location.href='index.php'></a></center>";
}else{

    require_once "PHPExcel/PHPExcel.php";

    date_default_timezone_set("Asia/Jakarta");

    $excelku = new PHPExcel();

    // Set properties
    $excelku->getProperties()->setCreator("Silsp.online")
            ->setLastModifiedBy("Dhega Febiharsa");

    // Set lebar kolom
    $excelku->getActiveSheet()->getColumnDimension('A')->setWidth(5);
    $excelku->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $excelku->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    $excelku->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('E')->setWidth(15);

    // Mergecell, menyatukan beberapa kolom
    //$excelku->getActiveSheet()->mergeCells('A1 : D1');
    //$excelku->getActiveSheet()->mergeCells('A2 : D2');
    // Buat Kolom judul tabel
    $SI = $excelku->setActiveSheetIndex(0);
    $SI->setCellValue('A1', 'NO.'); //Kolom No
    $SI->setCellValue('B1', 'NAMA ASESI'); //Kolom Nama Asesi
    $SI->setCellValue('C1', 'NIK'); //Kolom No. KTP
    $SI->setCellValue('D1', 'SERTIFIKASI BARU'); //Kolom Tempat Lahir
    $SI->setCellValue('E1', 'SERTIFIKASI ULANG (RCC)'); //Kolom Tanggal Lahir
    //Mengeset Syle nya
    $headerStylenya = new PHPExcel_Style();
    $bodyStylenya = new PHPExcel_Style();

    /* $headerStylenya->applyFromArray(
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
    #$conn->query("SET SQL_BIG_SELECTS=1");
    // Mengambil data dari event
    #$sqljadwaltuk2="SELECT * FROM `jadwal_asesmen` WHERE `id_event` IS NOT NULL ORDER BY `tgl_asesmen` DESC LIMIT 100";
    #$getevent=$conn->query($sqljadwaltuk2);
    $baris = 2; //Ini untuk dimulai baris datanya, karena di baris 3 itu digunakan untuk header tabel
    $no = 1;

    $sqlgetdatawilayah = $conn->query("SELECT * FROM `data_wilayah` WHERE LENGTH(id_wil)<=5");
    $wilayah = [];
    while ($row = $sqlgetdatawilayah->fetch_assoc()) {
        $wilayah[$row['id_wil']] = $row['nm_wil'];
    }

    //while ($gjdw=$getevent->fetch_assoc()){
    $strsql0="SELECT DISTINCT `id_asesi` FROM `asesi_asesmen` WHERE `id_skemakkni` IS NOT NULL ORDER BY `id_asesi` DESC";
    $res0 = $conn->query($strsql0);

    while ($row0 = $res0->fetch_assoc()) {
        $sqljumsertifikasi="SELECT `asesi_asesmen`.`id`,`asesi_asesmen`.`tujuan_sertifikasi`,`asesi`.`nama`,`asesi`.`no_ktp` FROM `asesi_asesmen` RIGHT JOIN `asesi` ON `asesi_asesmen`.`id_asesi`=`asesi`.`no_pendaftaran` WHERE `asesi_asesmen`.`id_asesi`='$row0[id_asesi]' AND `asesi_asesmen`.`tujuan_sertifikasi`='Sertifikasi'";
        $jumsertifikasi = $conn->query($sqljumsertifikasi);
        $row=$jumsertifikasi->fetch_assoc();
        $jumsert = $jumsertifikasi->num_rows;
        $sqljumsertifikasircc="SELECT `asesi_asesmen`.`id`,`asesi_asesmen`.`tujuan_sertifikasi`,`asesi`.`nama`,`asesi`.`no_ktp` FROM `asesi_asesmen` RIGHT JOIN `asesi` ON `asesi_asesmen`.`id_asesi`=`asesi`.`no_pendaftaran` WHERE `asesi_asesmen`.`id_asesi`='$row0[id_asesi]' AND `asesi_asesmen`.`tujuan_sertifikasi`='Sertifikasi Ulang'";
        $jumsertifikasircc = $conn->query($sqljumsertifikasircc);
        $jumsertrcc = $jumsertifikasircc->num_rows;

        $noktpnya = $row['no_ktp'];
        //$tanggallahirnya = substr($row['tgl_lahir'], 8, 2) . "/" . substr($row['tgl_lahir'], 5, 2) . "/" . substr($row['tgl_lahir'], 0, 4);
        //$tanggalujinya = substr($row['tgl_asesmen'], 8, 2) . "/" . substr($row['tgl_asesmen'], 5, 2) . "/" . substr($row['tgl_asesmen'], 0, 4);

        $SI->setCellValue("A" . $baris, $no); //mengisi data untuk nomor urut
        if(!empty($row['nama'])){
            $SI->setCellValue("B" . $baris, $row['nama']); //mengisi data untuk nama
            $SI->setCellValueExplicit("C" . $baris, $noktpnya, PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
        }else{
            $SI->setCellValue("B" . $baris, $row0['id_asesi']); //mengisi data untuk nama
            $SI->setCellValueExplicit("C" . $baris, 'DATA INVALID', PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
        }
        $SI->setCellValue("D" . $baris, $jumsert); //mengisi data untuk tempat lahir
        $SI->setCellValue("E" . $baris, $jumsertrcc, PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data untuk tanggal lahir
        $baris++; //looping untuk barisnya
        $no++;
    }
    //}
    //Membuat garis di body tabel (isi data)
    //$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");
    //Memberi nama sheet
    $excelku->getActiveSheet()->setTitle('Sertifikasi Per Asesi');

    $excelku->setActiveSheetIndex(0);

    // untuk excel 2007 atau yang berekstensi .xlsx
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename=data-sertifikasi-per-asesi.xlsx');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
    ob_end_clean();
    $objWriter->save('php://output');
    unset($excelku);
}
?>