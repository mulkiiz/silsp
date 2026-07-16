<?php
require_once "../config/koneksi.php";
require_once "../config/library.php";
require_once "../config/fungsi_indotgl.php";
require_once "../config/fungsi_combobox.php";
require_once "../config/class_paging.php";
require_once "../config/fungsi_rupiah.php";

function uploadDocSKKNI($filecert){
    // Ekstensi yang diperbolehkan
    $allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

    // Folder tujuan
    $destination = "../foto_dokskkni/";

    if ($file['error'] !== 0) {
        return null;
    }

    // Informasi file
    $filename   = $file['name'];
    $file_tmp   = $file['tmp_name'];
    $file_size  = $file['size'];
    $file_ext   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // 1. Validasi ekstensi
    if (!in_array($file_ext, $allowed_ext)) {
        echo "Jenis file ini tidak diperbolehkan.";
        return null;
    }

    // 2. Batas ukuran maksimal (8MB)
    $max_size = 8 * 1024 * 1024;
    if ($file_size > $max_size) {
        echo "Ukuran file terlalu besar (maksimal 8MB).";
        return null;
    }

    // 3. Validasi sesuai tipenya
    $is_image = in_array($file_ext, ['jpg','jpeg','png','gif']);
    $is_pdf   = ($file_ext === 'pdf');

    // === Validasi GAMBAR ===
    if ($is_image) {
        $img = @getimagesize($file_tmp);
        if ($img === false) {
            echo "File gambar tidak valid atau rusak.";
            return null;
        }

        // Validasi MIME gambar
        $allowed_mime_img = ['image/jpeg','image/png','image/gif'];
        if (!in_array($img['mime'], $allowed_mime_img)) {
            echo "Tipe gambar tidak valid.";
            return null;
        }
    }

    // === Validasi PDF ===
    if ($is_pdf) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);

        if ($mime !== 'application/pdf') {
            echo "File PDF palsu atau rusak.";
            return null;
        }

        // Tambahan keamanan: cek signature PDF %PDF-
        $fp = fopen($file_tmp, 'r');
        $header = fread($fp, 5);
        fclose($fp);

        if ($header !== "%PDF-") {
            echo "File PDF tidak valid.";
            return null;
        }
    }

    // 4. Buat nama file baru aman & unik
    $namafilesertifikat = time() . "_" . md5(uniqid()) . "." . $file_ext;

    // 5. Upload file
    if (!move_uploaded_file($file_tmp, $destination . $namafilesertifikat)) {
        echo "Gagal meng-upload file.";
        return null;
    }

    return $namafilesertifikat;
}

$post0=$_POST['idpost'];
$post4="file".$post0;
$filecert = $_FILES[$post4];

$namafilesertifikat= uploadDocSKKNI($filecert);

$sqlupdatecert="UPDATE `jadwal_asesmen` SET `dok_standarkompetensi`='$namafilesertifikat' WHERE `id`='$post0'";
$conn->query($sqlupdatecert);
header('location:media.php?module=jadwalasesmen');

							
?>