<?php

#error_reporting(E_ALL);
#ini_set("display_errors", 1);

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
    /* *****************************************
    Export Excel dengan PHPExcel

    Dibuat oleh : Danni Moring
    pemrograman : PHP
    * **************************************** */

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
    $excelku->getActiveSheet()->getColumnDimension('O')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('P')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('R')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('S')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('T')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('U')->setWidth(15);
    $excelku->getActiveSheet()->getColumnDimension('V')->setWidth(15);

    // Mergecell, menyatukan beberapa kolom
    //$excelku->getActiveSheet()->mergeCells('A1 : D1');
    //$excelku->getActiveSheet()->mergeCells('A2 : D2');
    // Buat Kolom judul tabel
    $SI = $excelku->setActiveSheetIndex(0);
    $SI->setCellValue('A1', 'No. PENDAFTARAN'); //Kolom No
    $SI->setCellValue('B1', 'NAMA ASESI'); //Kolom Nama Asesi
    $SI->setCellValue('C1', 'NIK'); //Kolom No. KTP
    $SI->setCellValue('D1', 'TEMPAT LAHIR'); //Kolom Tempat Lahir
    $SI->setCellValue('E1', 'TANGGAL LAHIR (dd/mm/yyyy)'); //Kolom Tanggal Lahir
    $SI->setCellValue('F1', 'JENIS KELAMIN (L/P)'); //Kolom Jenis Kelamin
    $SI->setCellValue('G1', 'TEMPAT TINGGAL'); //Kolom Tempat Tinggal
    $SI->setCellValue('H1', 'KODE KOTA'); //Kolom Kode Kota
    $SI->setCellValue('I1', 'KODE PROVINSI'); //Kolom Kode Provinsi
    $SI->setCellValue('J1', 'TELP'); //Kolom Telp
    $SI->setCellValue('K1', 'EMAIL'); //Kolom Email
    $SI->setCellValue('L1', 'PENDIDIKAN TEERAKHIR'); //Kolom Kode Pendidikan
    $SI->setCellValue('M1', 'PEKERJAAN'); //Kolom Pekerjaan
    $SI->setCellValue('N1', 'KODE JADWAL BNSP'); //Kolom Kode Jadwal
    $SI->setCellValue('O1', 'SKEMA UJI'); //Kolom Skema Uji
    $SI->setCellValue('P1', 'TANGGAL UJI (hh/bb/yyyy)'); //Kolom Tanggal Uji
    $SI->setCellValue('Q1', 'NOMOR REGISTRASI ASESOR'); //Kolom Nomor Registrasi Asesor
    $SI->setCellValue('R1', 'TUK'); //Kolom TUK
    $SI->setCellValue('S1', 'KODE SUMBER ANGGARAN'); //Kolom Sumber Anggaran
    $SI->setCellValue('T1', 'KODE KEMENTERIAN'); //Kolom Kode Kementerian
    $SI->setCellValue('U1', 'K/BK'); //Kolom K/BK
    $SI->setCellValue('V1', 'INSTITUSI PENGUSUL'); //Kolom Institusi Pengusul
    $SI->setCellValue('W1', 'ASAL INSTITUSI'); //Kolom Institusi Pengusul
    $SI->setCellValue('X1', 'ALAMAT INSTITUSI'); //Kolom Institusi Pengusul
    $SI->setCellValue('Y1', 'TANGGAL PLENO KOMITE'); //Kolom Tanggal Pleno Komtek
    $SI->setCellValue('Z1', 'NO. SURAT TUGAS KOMTEK'); //Kolom No. Surat Tugas Komtek
    $SI->setCellValue('AA1', 'NO. BERITA ACARA KOMTEK'); //Kolom No. Berita Acara Pleno Komtek
    $SI->setCellValue('AB1', 'NO. SK ASESMEN'); //Kolom No. SK Asesmen
    $SI->setCellValue('AC1', 'TANGGAL SK'); //Kolom Tanggal SK Asesmen
    $SI->setCellValue('AD1', 'NO. SURAT PENGAJUAN BLANGKO'); //Kolom No. Surat Pengajuan Blangko
    $SI->setCellValue('AE1', 'NO. BLANGKO'); //Kolom No. Blangko
    $SI->setCellValue('AF1', 'NO. REG. SERTIFIKAT'); //Kolom No. Reg. Sertifikat
    $SI->setCellValue('AG1', 'TANGGAL TERBIT SERTIFIKAT'); //Kolom Tanggal Terbit Sertifikat
    $SI->setCellValue('AH1', 'MASA BERLAKU'); //Kolom Tanggal Masa Berlaku Sertifikat
    $SI->setCellValue('AI1', 'BIAYA UJI'); //Kolom Biaya Uji
    $SI->setCellValue('AJ1', 'TANGGAL DAFTAR'); //Kolom Tanggal Daftar
    $SI->setCellValue('AK1', 'GRUP'); //Kolom Tanggal Daftar
    $SI->setCellValue('AL1', 'NO. INDUK'); //Kolom Tanggal Daftar
     $SI->setCellValue('AM1', 'JENJANG'); //Kolom Tanggal Daftar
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
    $bulanterbit=addslashes($_GET['idbln']);
    $strsql0="SELECT DISTINCT `no_blangko`,`tgl_terbit` FROM `sertifikat` WHERE `tgl_terbit` LIKE '".$bulanterbit."%' ORDER BY `tgl_terbit` ASC";
    $res0 = $conn->query($strsql0);

    while ($row0 = $res0->fetch_assoc()) {
        $strsql1="SELECT * FROM `sertifikat` WHERE `no_blangko` = '$row0[no_blangko]'";
        $res1 = $conn->query($strsql1);
        $row1 = $res1->fetch_assoc();
        $strsql = "SELECT aa.*, a.*, sk.*, j.*, t.nama as nama_tuk
            FROM `asesi_asesmen` aa
            LEFT JOIN `asesi` a ON aa.id_asesi = a.no_pendaftaran
            LEFT JOIN `skema_kkni` sk ON aa.id_skemakkni = sk.id
            LEFT JOIN `jadwal_asesmen` j ON aa.id_jadwal = j.id
            LEFT JOIN `tuk` t ON j.tempat_asesmen = t.id
            WHERE aa.id_asesi='$row1[id_asesi]' AND aa.id_jadwal='$row1[id_jadwal]' ORDER BY aa.tgl_asesmen ASC";
        $res = $conn->query($strsql);
        $row = $res->fetch_assoc();
        $asesornya1 = '';

        $getasesor = $conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$row[id_jadwal]'");
        
        $jumasesor = $getasesor->num_rows;
        if ($jumasesor > 1) {
            while ($gas = $getasesor->fetch_assoc()) {
                $sqlasesor = "SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
                $asesor = $conn->query($sqlasesor);
                $asr = $asesor->fetch_assoc();
                $namaasesor = $asr['no_induk'];
                $asesornya = $namaasesor . ", ";
                $asesornya1 = $asesornya1 . $asesornya;
            }
        } else {
            $gas = $getasesor->fetch_assoc();
            $sqlasesor = "SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
            $asesor = $conn->query($sqlasesor);
            $asr = $asesor->fetch_assoc();
            $namaasesor = $asr['no_induk'];
            $asesornya1 = $namaasesor;
        }
        $noktpnya = $row['no_ktp'];
        $tanggallahirnya = substr($row['tgl_lahir'], 8, 2) . "/" . substr($row['tgl_lahir'], 5, 2) . "/" . substr($row['tgl_lahir'], 0, 4);
        $tanggalujinya = substr($row['tgl_asesmen'], 8, 2) . "/" . substr($row['tgl_asesmen'], 5, 2) . "/" . substr($row['tgl_asesmen'], 0, 4);

        $SI->setCellValue("A" . $baris, $row['id_asesi']); //mengisi data untuk nomor urut
        $SI->setCellValue("B" . $baris, $row['nama']); //mengisi data untuk nama
        $SI->setCellValueExplicit("C" . $baris, $noktpnya, PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk no ktp/nik
        $SI->setCellValue("D" . $baris, $row['tmp_lahir']); //mengisi data untuk tempat lahir
        $SI->setCellValue("E" . $baris, $row['tgl_lahir'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data untuk tanggal lahir
        $SI->setCellValue("F" . $baris, $row['jenis_kelamin']); //mengisi data untuk jenis kelamin
        $SI->setCellValue("G" . $baris, $row['alamat']); //mengisi data untuk alamat

        $kota = trim($wilayah[$row['kota']]);
        $SI->setCellValue("H" . $baris, $kota); //mengisi data untuk kota
        $propinsi = trim($wilayah[$row['propinsi']]);

        $SI->setCellValue("I" . $baris, $propinsi); //mengisi data untuk propinsi
        $SI->setCellValue("J" . $baris, $row['nohp']); //mengisi data untuk no HP
        $SI->setCellValue("K" . $baris, $row['email']); //mengisi data untuk email
        $sqlgetpdd = "SELECT * FROM `pendidikan` WHERE `id`='" . $row['pendidikan'] . "'";
        $getpdd = $conn->query($sqlgetpdd);
        $gpdd = $getpdd->fetch_assoc();
        $SI->setCellValue("L" . $baris, $gpdd['jenjang_pendidikan']); //mengisi data untuk pendidikan
        $sqlgetpkj = "SELECT * FROM `pekerjaan` WHERE `id`='" . $row['pekerjaan'] . "'";
        $getpkj = $conn->query($sqlgetpkj);
        $gpkj = $getpkj->fetch_assoc();
        $SI->setCellValue("M" . $baris, $gpkj['pekerjaan']); //mengisi data untuk pekerjaan
        $SI->setCellValue("N" . $baris, $row['kodejadwal_bnsp']); //mengisi data untuk kode jadwal BNSP
        $SI->setCellValue("O" . $baris, $row['judul']); //mengisi data untuk tanggal asesmen
        $SI->setCellValue("P" . $baris, $row['tgl_asesmen'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data untuk tanggal asesmen
        $SI->setCellValue("Q" . $baris, $asesornya1); //mengisi data untuk asesor
        $SI->setCellValue("R" . $baris, $row['nama_tuk']); //mengisi data untuk TUK
        $sqlgetsba = "SELECT * FROM `sumber_anggaran` WHERE `id`='" . $row['sumber_anggaran'] . "'";
        $getsba = $conn->query($sqlgetsba);
        $gsba = $getsba->fetch_assoc();
        $SI->setCellValue("S" . $baris, $gsba['jenis_anggaran']); //mengisi data untuk sumber anggaran
        $sqlgetpsba = "SELECT * FROM `pemberi_anggaran` WHERE `id`='" . $row['pemberi_anggaran'] . "'";
        $getpsba = $conn->query($sqlgetpsba);
        $gpsba = $getpsba->fetch_assoc();
        $SI->setCellValue("T" . $baris, $gpsba['nama_instansi']); //mengisi data untuk pemberi anggaran
        $SI->setCellValue("U" . $baris, $row['status_asesmen']); //mengisi data untuk status asesmen
        if(!empty($row['id_pengusul'])){
            $sqlgetsbap = "SELECT * FROM `pengusul` WHERE `no_pendaftaran`='" . $row['id_pengusul'] . "'";
            $getsbap = $conn->query($sqlgetsbap);
            $gsbap = $getsbap->fetch_assoc();
            $SI->setCellValue("V" . $baris, $gsbap['nama_kantor']); //mengisi data untuk status asesmen
        }else{
            $SI->setCellValue("V" . $baris, ''); //mengisi data untuk status asesmen
        }
        $SI->setCellValue("W" . $baris, $row['nama_kantor']); //mengisi data untuk institusi asal tempat kerja
        $SI->setCellValue("X" . $baris, $row['alamat_kantor']); //mengisi data untuk institusi asal tempat kerja
        // tanggal komtek
        $sqlgettglkomtek = "SELECT * FROM `komite_keputusan` WHERE `id_jadwal`='" . $row['id_jadwal'] . "' ORDER BY `waktu` ASC LIMIT 1";
        $gettglkomtek = $conn->query($sqlgettglkomtek);
        $tglkomtek = $gettglkomtek->fetch_assoc();
        $tglxkomtek = substr($tglkomtek['waktu'], 0, 10);
        $SI->setCellValue("Y" . $baris, $tglxkomtek); //mengisi data tanggal pleno komtek
        $SI->setCellValue("Z" . $baris, $row['no_surattugaskomtek']); //mengisi data no. surat tugas komtek
        $SI->setCellValue("AA" . $baris, $row['no_bakomite']); //mengisi data no. berita acara tugas komtek
        $SI->setCellValue("AB" . $baris, $row['no_skkeputusan']); //mengisi data no. SK Asesmen
        $SI->setCellValue("AC" . $baris, ''); //mengisi data tanggal SK Keputusan
        $SI->setCellValue("AD" . $baris, $row['no_permohonanblangko']); //mengisi data 
        $SI->setCellValue("AE" . $baris, $row['no_serisertifikat']); //mengisi data 
        $SI->setCellValue("AF" . $baris, $row['no_lisensi']); //mengisi data
        // cek tanggal sertifikat
        $sqlgetsertifiktadata = "SELECT * FROM `sertifikat` WHERE `id_asesi`='".$row['no_pendaftaran']."' AND `id_skemakkni`='".$row['id_skemakkni']."' AND `no_blangko`='".$row['no_serisertifikat']."'";
        $getsertifikatdata = $conn->query($sqlgetsertifiktadata);
        $certdt = $getsertifikatdata->fetch_assoc();
        $SI->setCellValue("AG" . $baris, $certdt['tgl_terbit'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data 
        $SI->setCellValue("AH" . $baris, $certdt['masa_berlaku'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data 
        $SI->setCellValue("AI" . $baris, $row['biaya']); //mengisi data 
        $SI->setCellValue("AJ" . $baris, $row['tgl_daftar'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data 
        if(!empty($row['id_grup'])){
            $sqlgrup="SELECT `grup` FROM `asesi_grup` WHERE `id`='$row[id_grup]'";
            $getgrup=$conn->query($sqlgrup);
            $gr=$getgrup->fetch_assoc();
            $SI->setCellValue("AK" . $baris, $gr['grup']); //mengisi data     
        }else{
            $SI->setCellValue("AK" . $baris, ''); //mengisi data     
        }
        $SI->setCellValue("AL" . $baris, $row['no_induk']); //mengisi data     
        $SI->setCellValue("AM" . $baris, $row['jenjang']); //mengisi data     
       $baris++; //looping untuk barisnya
    }
    //}
    //Membuat garis di body tabel (isi data)
    //$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");
    //Memberi nama sheet
    $excelku->getActiveSheet()->setTitle('Data Sertifikat Terbit');

    $excelku->setActiveSheetIndex(0);

    // untuk excel 2007 atau yang berekstensi .xlsx
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename=data-sertifikat-terbit-'.$bulanterbit.'.xlsx');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
    ob_end_clean();
    $objWriter->save('php://output');
    unset($excelku);
}
?>