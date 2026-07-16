<?php
require_once "../config/koneksi.php";

 

	echo "<li class='treeview'>
			<a href='?module=home'>
				<i class='fa fa-home'></i> <span>Home</span>
			</a>
	</li>";
	echo "<li class='treeview'>
			<a href='?module=jadwalasesmen'>
				<i class='fa fa-calendar'></i> <span>Jadwal Pleno Komite</span>
			</a>
	</li>";
	echo "<li class='treeview'>
			<a href='?module=arsipjadwalasesmen'>
				<i class='fa fa-calendar'></i> <span>Arsip Jadwal Pleno Komite</span>
			</a>
	</li>";
	echo "<li class='treeview'>
		<a href='?module=bandingasesmen'>
			<i class='fa fa-calendar'></i> <span>Pleno Banding Asesmen</span>
		</a>
	</li>";

	echo "<li class='treeview'>
			<a href='?module=pesanmasuk'>
				<i class='fa fa-envelope'></i> <span>SMS Notifikasi</span>
			</a>
	</li>";
	echo "<li class='treeview'>
			<a href='?module=password'>
				<i class='fa fa-unlock-alt'></i> <span>Ubah Sandi (Password)</span>
			</a>
	</li> ";
?>
