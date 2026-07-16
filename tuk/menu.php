<?php
require_once "../config/koneksi.php";
$sessionidlogin=md5($_SESSION['namauser']);
echo "<li class='treeview'>
		<a href='?module=home'>
			<i class='fa fa-home'></i> <span>Home</span>
		</a>
	</li>";
$sqlcekidentitas="SELECT * FROM `identitas`";
$cekidentitas=$conn->query($sqlcekidentitas);
$jumiden=$cekidentitas->num_rows;
$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='SJJ'";
$cekparameter=$conn->query($sqlcekparameter);
$cprm=$cekparameter->fetch_assoc();
$sjj=$cprm['aktif'];
// cek LSP Konstruksi
$sqlceklspkonstruksi="SELECT * FROM `user_pupr`";
$ceklspkonsturksi=$conn->query($sqlceklspkonstruksi);
$jumlspkonstruksi=$ceklspkonsturksi->num_rows;
if ($jumiden==0){
	echo "<li class='treeview'>
			<a href='?module=setup'>
				<i class='fa fa-cogs'></i> <span>Pengaturan Awal</span>
			</a>
		  </li>";
}else{
	// Cek Hak Akses Modul
	$urlmodul="?module=jadwalasesmen";
	$sqlcekmodulnya="SELECT * FROM `modul` WHERE `link`='$urlmodul'";
	$cekmodulnya=$conn->query($sqlcekmodulnya);
	$cmdl=$cekmodulnya->fetch_assoc();
	$sqlcekhakakses="SELECT * FROM `users_modul` WHERE `id_session`='$sessionidlogin' AND `id_modul`='$cmdl[id_modul]'";
	$cekhakakses=$conn->query($sqlcekhakakses);
	$berhakkah=$cekhakakses->num_rows;
	if ($_SESSION['leveluser']=='admin'|| $berhakkah>0){
		echo "<li class='treeview'>
				<a href='#'>
						<i class='fa fa-calendar'></i> <span>Jadwal</span>
						<span class='pull-right-container'>
						<i class='fa fa-angle-left pull-right'></i>
						</span>
				</a>
				<ul class='treeview-menu'>
						<li><a href='?module=jadwalasesmen'><i class='fa fa-circle-o'></i> Jadwal Uji Kompetensi</a></li>
						<li><a href='?module=arsipjadwalasesmen'><i class='fa fa-circle-o'></i> Arsip Jadwal Uji Kompetensi</a></li>
				</ul>
				</li>";
	}
	// Cek Hak Akses Modul
	$urlmodul="?module=inbox";
	$sqlcekmodulnya="SELECT * FROM `modul` WHERE `link`='$urlmodul'";
	$cekmodulnya=$conn->query($sqlcekmodulnya);
	$cmdl=$cekmodulnya->fetch_assoc();
	$sqlcekhakakses="SELECT * FROM `users_modul` WHERE `id_session`='$sessionidlogin' AND `id_modul`='$cmdl[id_modul]'";
	$cekhakakses=$conn->query($sqlcekhakakses);
	$berhakkah=$cekhakakses->num_rows;
	if ($_SESSION['leveluser']=='admin'|| $berhakkah>0){
		echo "<li class='treeview'>
				<a href='#'>
						<i class='fa fa-envelope'></i> <span>SMS Notifikasi</span>
						<span class='pull-right-container'>
						<i class='fa fa-angle-left pull-right'></i>
						</span>
				</a>
				<ul class='treeview-menu'>
						<li><a href='?module=inbox'><i class='fa fa-circle-o'></i> Pesan Masuk</a></li>
						<li><a href='?module=sent'><i class='fa fa-circle-o'></i> Pesan Keluar</a></li>
				</ul>
				</li>";
	}
    if ($jumlspkonstruksi>0){
		// Cek Hak Akses pada Parameter
		$sqlcekparameter="SELECT * FROM `parameter` WHERE `shortcode`='TUKGETPU'";
		$cekparameter=$conn->query($sqlcekparameter);
		$cprm=$cekparameter->fetch_assoc();
		if($cprm['aktif']=='Y'){
			echo "<li class='treeview'>
				<a href='#'>
					<i class='fa fa-object-group'></i> <span>Permohonan SKK PUPR</span>
					<span class='pull-right-container'>
					<i class='fa fa-angle-left pull-right'></i>
					</span>
				</a>
				<ul class='treeview-menu'>
					<li><a href='?module=caripemohonskk'><i class='fa fa-circle-o'></i> Cari Pemohon SKK</a></li>
					<li><a href='?module=caripemohonskkfg'><i class='fa fa-circle-o'></i> Cari Pemohon SKK FG</a></li>
					<li><a href='?module=caripemohonskkbalai'><i class='fa fa-circle-o'></i> Cari Pemohon SKK Balai</a></li>
					</ul>
			</li> ";
		}
    }
}
/* if($sjj=='Y'){
	echo "<li class='treeview'>
	<a href='?module=verifikasituk'>
		<i class='fa fa-calendar-check-o'></i> <span>Verifikasi TUK</span>
	</a>
	</li>";
} */
echo "<li class='treeview'>
		<a href='?module=password'>
			<i class='fa fa-unlock-alt'></i> <span>Ubah Sandi (Password)</span>
		</a>
	</li> ";
?>