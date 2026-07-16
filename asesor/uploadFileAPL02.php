<?php
session_start();
require_once "../config/koneksi.php";
function uploadFileAPL02($file){
	// Ekstensi yang diperbolehkan
    $allowed_ext = ['jpg','jpeg','png','gif','pdf','JPG','JPEG','PNG','GIF','PDF'];

    // Folder tujuan
    $destination = "../file_apl02/";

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
    $alamatfile = time() . "_" . md5(uniqid()) . "." . $file_ext;

    // 5. Upload file
    if (!move_uploaded_file($file_tmp, $destination . $alamatfile)) {
        echo "Gagal meng-upload file.";
        return null;
    }

    return $alamatfile;
}
// cek akses asesi ke soal
$sqlgetaksessoal="SELECT * FROM `asesi_asesmen` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
$getaksessoal=$conn->query($sqlgetaksessoal);
$gaso=$getaksessoal->fetch_assoc();
$jgaso=$getaksessoal->num_rows;
$fotobuktiasesmen='uploadFileAPL02'.$_POST['id_asesi'];
$file = $_FILES['file'];
if(empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name']))
{
	$alamatfile=$gaso['file_apl02'];
}else{
	if(!empty($gaso['file_apl02'])){
		unlink('../file_apl02/'.$gaso['file_apl02']);
	}
	$alamatfile = uploadFileAPL02($file);
}

if (isset($_REQUEST[$fotobuktiasesmen])){
	if ($jgaso>0){
		$sqlupdateakses="UPDATE `asesi_asesmen` SET `tgl_validasiapl02`='$_POST[tgl_validasiapl02]', `file_apl02`='$alamatfile' WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda telah mengunggah dokumen rekaman APL 02 asesi $_POST[id_asesi]'); window.location = 'media.php?module=pesertaasesmen&idj=$_POST[id_jadwal]'</script>";
}

?>