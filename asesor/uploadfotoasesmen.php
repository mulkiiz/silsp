<?php
session_start();
include "../config/koneksi.php";
function uploadFoto($file){
	$ok_ext = array('jpg','png','gif','jpeg','JPG','PNG','GIF','JPEG'); 
	$destination = "../foto_buktiasesmen/"; 

	$filename = explode(".", $file['name']); 
	$file_name = $file['name'];
	$file_name_no_ext = isset($filename[0]) ? $filename[0] : null;
	$file_extension = strtolower($filename[count($filename)-1]);
	$file_weight = $file['size'];
	$file_type = $file['type'];

	if ($file['error'] == 0) {					
		$dateNow = date_create();
		$time_stamp = date_format($dateNow, 'U');

		// ======================================================
		// 1. CEK APAKAH FILE BENAR-BENAR GAMBAR (ANTI FILE PALSU)
		// ======================================================
		$imageCheck = @getimagesize($file['tmp_name']);

		if ($imageCheck === false) {
			echo "File terdeteksi palsu atau bukan gambar asli!";
			return false;
		}

		// Cek MIME valid
		$valid_mime = array("image/jpeg", "image/png", "image/gif");
		if (!in_array($imageCheck['mime'], $valid_mime)) {
			echo "File palsu! MIME tidak cocok.";
			return false;
		}

		// ==========================
		// 2. CEK EKSTENSI FILE
		// ==========================
		if (in_array($file_extension, $ok_ext, true)) {

			// Nama file baru
			$fileNewName = $time_stamp . md5($file_name_no_ext[0] . microtime()) . "." . $file_extension;
			$alamatfile  = $fileNewName;

			// ====================================
			// 3. UPLOAD FILE KE FOLDER TUJUAN
			// ====================================
			if (move_uploaded_file($file['tmp_name'], $destination . $fileNewName)) {
				// sukses
			} else {
				echo "Gagal mengupload file.";
				return false;
			}

		} else {
			echo "Jenis file ini tidak diperbolehkan.";
			return false;
		}

		return $alamatfile;
	}

	return false;
}
// cek akses asesi ke soal
$sqlgetaksessoal="SELECT * FROM `asesi_asesmen` WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
$getaksessoal=$conn->query($sqlgetaksessoal);
$gaso=$getaksessoal->fetch_assoc();
$jgaso=$getaksessoal->num_rows;
$fotobuktiasesmen='uploadfotoasesmen'.$_POST['id_asesi'];
$file = $_FILES['file'];
if(empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name']))
{
	$alamatfile=$gaso['foto_buktiasesmen'];
}else {
	if(!empty($gaso['foto_buktiasesmen'])){
		unlink('../foto_buktiasesmen/'.$gaso['foto_buktiasesmen']);
	}
	$alamatfile = uploadFoto($file);
}

if (isset($_REQUEST[$fotobuktiasesmen])){
	if ($jgaso>0){
		// This function is used to determine the camera details for a specific image. It returns an array with the parameters.
		function cameraUsed($imagePath) {

			// Check if the variable is set and if the file itself exists before continuing
			if ((isset($imagePath)) and (file_exists($imagePath))) {
				// There are 2 arrays which contains the information we are after, so it's easier to state them both
				$exif_ifd0 = exif_read_data($imagePath ,'IFD0' ,0);       
				$exif_exif = exif_read_data($imagePath ,'EXIF' ,0);
				
				//error control
				$notFound = "Unavailable";
				if(is_array($exif_ifd0)){
					// Make 
					if (@array_key_exists('Make', $exif_ifd0)) {
						$camMake = $exif_ifd0['Make'];
					} else { $camMake = $notFound; }
					
					// Model
					if (@array_key_exists('Model', $exif_ifd0)) {
						$camModel = $exif_ifd0['Model'];
					} else { $camModel = $notFound; }
					
					// Exposure
					if (@array_key_exists('ExposureTime', $exif_ifd0)) {
						$camExposure = $exif_ifd0['ExposureTime'];
					} else { $camExposure = $notFound; }

					// Aperture
					if (@array_key_exists('ApertureFNumber', $exif_ifd0['COMPUTED'])) {
						$camAperture = $exif_ifd0['COMPUTED']['ApertureFNumber'];
					} else { $camAperture = $notFound; }
					
					// Date
					if (@array_key_exists('DateTime', $exif_ifd0)) {
						$camDate = $exif_ifd0['DateTime'];
					} else { $camDate = $notFound; }
					
					// ISO
					if (@array_key_exists('ISOSpeedRatings',$exif_exif)) {
						$camIso = $exif_exif['ISOSpeedRatings'];
					} else { $camIso = $notFound; }
					
					$return = array();
					$return['make'] = $camMake;
					$return['model'] = $camModel;
					$return['exposure'] = $camExposure;
					$return['aperture'] = $camAperture;
					$return['date'] = $camDate;
					$return['iso'] = $camIso;
					return $return;
				}else{
					$return = array();
					$return['make'] = $notFound;
					$return['model'] = $notFound;
					$return['exposure'] = $notFound;
					$return['aperture'] = $notFound;
					$return['date'] = $notFound;
					$return['iso'] = $notFound;
					return $return;
				}
			} else {
				return false; 
			} 
		}
		$camera = cameraUsed('../foto_buktiasesmen/'.$alamatfile);
		$metadatafoto = "Camera Used: " . $camera['make'] . " " . $camera['model'] . " ";
		$metadatafoto .= "Exposure Time: " . $camera['exposure'] . " ";
		$metadatafoto .= "Aperture: " . $camera['aperture'] . " ";
		$metadatafoto .= "ISO: " . $camera['iso'] . " ";
		$metadatafoto .= "Date Taken: " . $camera['date'];
		
		$sqlupdateakses="UPDATE `asesi_asesmen` SET `foto_buktiasesmen`='$alamatfile', `foto_buktichecksum`='$metadatafoto' WHERE `id_skemakkni`='$_POST[id_skemakkni]' AND `id_asesi`='$_POST[id_asesi]' AND `id_jadwal`='$_POST[id_jadwal]'";
		$conn->query($sqlupdateakses);
	}
	echo "<script>alert('Anda telah mengunggah foto bukti asesmen asesi $_POST[nama_asesi] $metadatafoto'); window.location = 'media.php?module=pesertaasesmen&idj=$_POST[id_jadwal]'</script>";
}

?>