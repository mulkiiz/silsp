<?php
 
$wiltuk = addslashes($_GET['jenis_portfoliom']);

switch ($wiltuk){
	case "Pelatihan":
		echo"<option value='narasumber'>Narasumber</option>
		<option value='pengajar'>Pengajar</option>
		<option value='moderator'>Moderator</option>
		<option value='panitia'>Panitia</option>
		<option value='peserta'>Peserta</option>";
	break;
	case "Pengalaman Kerja":
		echo "<option value='ahli'>Tenaga Ahli</option>
		<option value='manajer'>Manajer</option>
		<option value='pengawas'>Pengawas</option>
		<option value='pelaksana'>Pelaksana/Operator</option>";
	break;
	case "Pengalaman Magang":
		echo"<option value='magang'>Magang</option>";
	break;
	case "Pengalaman Proyek":
		echo "<option value='ahli'>Tenaga Ahli</option>
		<option value='manajer'>Manajer</option>
		<option value='pengawas'>Pengawas</option>
		<option value='pelaksana'>Pelaksana/Operator</option>";
	break;
	case "Karya Ilmiah":
		echo"<option value='peneliti'>Peneliti</option>
		<option value='penulis'>Penulis</option>";
	break;
	case "Laporan Pekerjaan":
		echo"<option value='penyusun'>Penyusun Laporan</option>
		<option value='pelaksana'>Pelaksana Pekerjaan</option>";
	break;
}
?>