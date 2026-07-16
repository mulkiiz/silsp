<?php
session_start();
if (empty($_SESSION['username']) AND empty($_SESSION['passuser'])){
	echo "<link href='../css/screen.css' rel='stylesheet' type='text/css'><link href='../css/reset.css' rel='stylesheet' type='text/css'>
	<center><br><br><br><br><br><br>Maaf, sesi telah habis, dilahkan <b>LOGIN</b><br>
	<center>anda harus <b>Login</b> dahulu!<br><br>";
	echo "<div><a href='index.php'><img src='../images/lock.png'  height=176 width=143></a></div><br/><br/>";
	echo "<input type='button' class='btn btn-default' value='KEMBALI' onclick=location.href='../index.php'></a></center>";
}else{
    if (!empty($_GET['y']) && is_numeric($_GET['y'])){
        #error_reporting(E_ALL);
        #ini_set("display_errors", 1);
        /* * *****************************************
        Export Excel dengan PHPExcel

        Dibuat oleh : Danni Moring
        pemrograman : PHP
        * **************************************** */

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
        $excelku->getActiveSheet()->getColumnDimension('O')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('P')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('R')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('S')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('T')->setWidth(15);
        $excelku->getActiveSheet()->getColumnDimension('U')->setWidth(15);

        // Mergecell, menyatukan beberapa kolom
        //$excelku->getActiveSheet()->mergeCells('A1 : D1');
        //$excelku->getActiveSheet()->mergeCells('A2 : D2');
        // Buat Kolom judul tabel
        $SI = $excelku->setActiveSheetIndex(0);
        $SI->setCellValue('A1', 'NO.'); //Kolom No
        $SI->setCellValue('B1', 'NAMA PESERTA'); //Kolom Nama Asesi
        $SI->setCellValue('C1', 'TEMPAT UJI KOMPETENSI (TUK)'); //Kolom 
        $SI->setCellValue('D1', 'TANGGAL UJI KOMPETENSI'); //Kolom  
        $SI->setCellValue('E1', 'NAMA LEMBAGA PENDIDIKAN'); //Kolom  
        $SI->setCellValue('F1', 'NOMOR IJAZAH'); //Kolom  
        $SI->setCellValue('G1', 'PROGRAM STUDI'); //Kolom  
        $SI->setCellValue('H1', 'TAHUN LULUS'); //Kolom  
        $SI->setCellValue('I1', 'PENGALAMAN PEMOHON'); //Kolom  
        $SI->setCellValue('J1', 'KLASIFIKASI'); //Kolom 
        $SI->setCellValue('K1', 'SUB KLASIFIKASI'); //Kolom 
        $SI->setCellValue('L1', 'KUALIFIKASI'); //Kolom  
        $SI->setCellValue('M1', 'JABATAN KERJA YANG DIMOHON'); //Kolom 
        $SI->setCellValue('N1', 'NAMA ASESOR'); //Kolom  
        $SI->setCellValue('O1', 'SKK ASESOR (Nomor SKK, Jabker, Masa Berlaku'); //Kolom  
        $SI->setCellValue('P1', 'SERTIFIKAT ASESOR KOMPETENSI (BNSP) (Nomor Sertifikat dan Masa Berlaku'); //Kolom  
        $SI->setCellValue('Q1', 'NOMOR BERITA ACARA UJI KOMPETENSI'); //Kolom Nomor  
        $SI->setCellValue('R1', 'KOMPETEN'); //Kolom 
        $SI->setCellValue('S1', 'BELUM KOMPETEN'); //Kolom  
        $SI->setCellValue('T1', 'NOMOR SKK'); //Kolom  
        $SI->setCellValue('U1', 'NOMOR REGISTRASI SKK'); //Kolom 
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
        // get token pupr
        $sqlgetatoken="SELECT * FROM `user_pupr` WHERE `token` IS NOT NULL ORDER BY `id` ASC LIMIT 1";
        $gettoken=$conn->query($sqlgetatoken);
        $tokenx=$gettoken->fetch_assoc();
        $tokennya=$tokenx['token'];
        $sqlskemakkni="SELECT * FROM `skema_kkni` WHERE `klasifikasi` IS NULL AND `aktif`='N'";
        $skemakkni=$conn->query($sqlskemakkni);
        $jumklas=$skemakkni->num_rows;
        if($jumklas>0){
            while ($pm=$skemakkni->fetch_assoc()){
                // ambil data klasifikasi, sub klasifikasi dan kualifikasi dari jabatan kerja
                $klasifikasi="";
                $subklasifikasi="";
                $kualifikasi="";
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
                for($i = 0; $i < sizeof($data["data"]); $i++)
                {
                    if (trim($data["data"][$i]["id_jabatan_kerja"])==trim($pm['kode_skema'])){
                        $klasifikasi=$data["data"][$i]["klasifikasi"];
                        $subklasifikasi=$data["data"][$i]["subklasifikasi"];
                        $kualifikasi=$data["data"][$i]["kualifikasi"];
                    }
                }
                $sqlupdateklas="UPDATE `skema_kkni` SET `klasifikasi`='$klasifikasi', `subklasifikasi`='$subklasifikasi', `kualifikasi`='$kualifikasi' WHERE `id`='$pm[id]'";
                $conn->query($sqlupdateklas);
                //==============================================
            }
        }
        if (!empty($_GET['y'])){
            $tahunnya=$_GET['y'];
            $strsql = "SELECT aa.*, a.*, sk.*, j.*, sr.*, t.nama as nama_tuk 
            FROM `asesi_asesmen` aa
            LEFT JOIN `asesi` a ON aa.id_asesi = a.no_pendaftaran
            LEFT JOIN `skema_kkni` sk ON aa.id_skemakkni = sk.id
            LEFT JOIN `jadwal_asesmen` j ON aa.id_jadwal = j.id
            LEFT JOIN `sertifikat` sr ON aa.id_asesi = sr.id_asesi
            LEFT JOIN `tuk` t ON j.tempat_asesmen = t.id
            WHERE aa.tgl_asesmen LIKE '$tahunnya%'
            ORDER BY aa.tgl_asesmen DESC";
        }else{
            $strsql = "SELECT aa.*, a.*, sk.*, j.*, sr.*, t.nama as nama_tuk 
            FROM `asesi_asesmen` aa
            LEFT JOIN `asesi` a ON aa.id_asesi = a.no_pendaftaran
            LEFT JOIN `skema_kkni` sk ON aa.id_skemakkni = sk.id
            LEFT JOIN `jadwal_asesmen` j ON aa.id_jadwal = j.id
            LEFT JOIN `sertifikat` sr ON aa.id_asesi = sr.id_asesi
            LEFT JOIN `tuk` t ON j.tempat_asesmen = t.id
            ORDER BY aa.tgl_asesmen DESC";
        }
        $res = $conn->query($strsql);
        while ($row = $res->fetch_assoc()) {
            $asesornya1 = '';

            $getasesor = $conn->query("SELECT * FROM `jadwal_asesor` WHERE `id_jadwal`='$row[id_jadwal]'");
            
            $jumasesor = $getasesor->num_rows;
            if($jumasesor>0){
                if ($jumasesor > 1) {
                    while ($gas = $getasesor->fetch_assoc()) {
                        $sqlasesor = "SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
                        $asesor = $conn->query($sqlasesor);
                        $asr = $asesor->fetch_assoc();
                        $namaasesor = $asr['no_induk'];
                        $asesornya = $namaasesor .", ";
                        $asesornya1 = $asesornya1 . $asesornya;
                        $noasesornya = " No Sertifikat :".$asr['no_lisensi']. " Berlaku : ".$asr['masaberlaku_lisensi'].", ";
                        $asesornya2 = $asesornya2 . $noasesornya;

                    }
                } else {
                    $gas = $getasesor->fetch_assoc();
                    $sqlasesor = "SELECT * FROM `asesor` WHERE `id`='$gas[id_asesor]'";
                    $asesor = $conn->query($sqlasesor);
                    $asr = $asesor->fetch_assoc();
                    $namaasesor = $asr['no_induk'];
                    $asesornya1 = $namaasesor;
                    $asesornya2 = $namaasesor. " No Sertifikat :".$asr['no_lisensi']. " Berlaku : ".$asr['masaberlaku_lisensi'];
                }
            }else{
                $asesornya2='';
            }
            $noktpnya = $row['no_ktp'];
            $tanggallahirnya = substr($row['tgl_lahir'], 8, 2) . "/" . substr($row['tgl_lahir'], 5, 2) . "/" . substr($row['tgl_lahir'], 0, 4);
            $tanggalujinya = substr($row['tgl_asesmen'], 8, 2) . "/" . substr($row['tgl_asesmen'], 5, 2) . "/" . substr($row['tgl_asesmen'], 0, 4);

            $SI->setCellValue("A" . $baris, $no); //mengisi data untuk nomor urut
            $SI->setCellValue("B" . $baris, $row['nama']); //mengisi data untuk nama peserta
            $SI->setCellValueExplicit("C" . $baris, $row['nama_tuk'], PHPExcel_Cell_DataType::TYPE_STRING); //mengisi data untuk TUK
            $SI->setCellValue("D" . $baris, $row['tgl_asesmen'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2); //mengisi data untuk Tanggal Uji
            $SI->setCellValue("E" . $baris, $row['lembaga_pendidikan']); //mengisi data untuk Lembaga Pendidikan
            $sqlgetnoijazah="SELECT `nomor_doc` FROM `asesi_doc` WHERE `id_asesi`='$row[no_pendaftaran]' AND `nama_doc` LIKE '%ijazah%'";
            $getnoijazah=$conn->query($sqlgetnoijazah);
            $nijz=$getnoijazah->fetch_assoc();
            $SI->setCellValue("F" . $baris, $nijz['nomor_doc']); //mengisi data untuk nomor ijazah
            $SI->setCellValue("G" . $baris, $row['prodi']); //mengisi data untuk Program Studi
            $SI->setCellValue("H" . $baris, $row['tahun_lulus']); //mengisi data untuk Tahun Lulus
            $SI->setCellValue("I" . $baris, ''); //mengisi data untuk Pengalaman Pemohon
            $SI->setCellValue("J" . $baris, $row['klasifikasi']); //mengisi data untuk Klasifikasi
            $SI->setCellValue("K" . $baris, $row['subklasifikasi']); //mengisi data untuk Sub klasifikasi
            $SI->setCellValue("L" . $baris, $row['kualifikasi']); //mengisi data untuk Kualifikasi
            $SI->setCellValue("M" . $baris, $row['judul']); //mengisi data untuk Jabatan Kerja
            $SI->setCellValue("N" . $baris, $asesornya1); //mengisi data untuk Nama Asesor
            $SI->setCellValue("O" . $baris, ''); //mengisi data untuk SKK Asesor (No SKK, Jabker, Masa Berlaku) 
            $SI->setCellValue("P" . $baris, $asesornya2); //mengisi data untuk Sertifikat Asesor BNSP (nomor dan masa berlaku)
            $SI->setCellValue("Q" . $baris, $row['no_bakomite']); //mengisi data untuk No Berita acara Asesmen
            switch($row['status_asesmen']){
                case "K":
                    $SI->setCellValue("R" . $baris, 'Kompeten'); //mengisi data untuk Kompeten
                    $SI->setCellValue("S" . $baris, ''); //mengisi data untuk Belum Kompeten        
                break;
                case "BK":
                    $SI->setCellValue("R" . $baris, ''); //mengisi data untuk Kompeten
                    $SI->setCellValue("S" . $baris, 'Belum Kompeten'); //mengisi data untuk Belum Kompeten        
                break;
                default:
                    $SI->setCellValue("R" . $baris, ''); //mengisi data untuk Kompeten
                    $SI->setCellValue("S" . $baris, ''); //mengisi data untuk Belum Kompeten
                break;
            }
            $SI->setCellValue("T" . $baris, $row['no_sertifikat']); //mengisi data untuk No. SKK
            $SI->setCellValue("U" . $baris, $row['no_registrasisertifikat']); //mengisi data untuk No. Reg SKK
            $baris++; //looping untuk barisnya
            $no++;
        }
        //}
        //Membuat garis di body tabel (isi data)
        //$excelku->getActiveSheet()->setSharedStyle($bodyStylenya, "A4 : D$baris");
        //Memberi nama sheet
        $excelku->getActiveSheet()->setTitle('KESESUAIAN UJI');

        $excelku->setActiveSheetIndex(0);

        // untuk excel 2007 atau yang berekstensi .xlsx
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=kesesuaian-pelaksanaan-uji-kompetensi-LSP-'.$_GET['y'].'.xlsx');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($excelku, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        unset($excelku);
    }else{
        echo "data tahun tidak sesuai";
    }
}
?>