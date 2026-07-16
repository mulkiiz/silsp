<?php
$tahunskr=date("Y");
require_once "config/koneksi.php";
include "classes/class.phpmailer.php";

$sqlidentitas="SELECT * FROM `identitas`";
$identitas=$conn->query($sqlidentitas);
$iden=$identitas->fetch_assoc();
$urldomain=$iden['url_domain'];
$sqlgetlsp="SELECT * FROM `lsp`";
$getlsp=$conn->query($sqlgetlsp);
$lsp=$getlsp->fetch_assoc();
$id_permohonan=addslashes($_GET['id']);
$sqlgetpermohonanpersetujuan="SELECT * FROM `persetujuan_dokumen` WHERE `id_persetujuan`='$id_permohonan'";
$getpermohonanpersetujuan=$conn->query($sqlgetpermohonanpersetujuan);
$pnm=$getpermohonanpersetujuan->fetch_assoc();
echo "<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <meta http-equiv='X-UA-Compatible' content='IE=edge'>
  <title>$iden[nama_lsp] | Persetujuan $pnm[nama_doc]</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
  <!-- Bootstrap 3.3.6 -->
  <link rel='stylesheet' href='bootstrap/css/bootstrap.min.css'>
  <!-- Font Awesome -->
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>
  <!-- Ionicons -->
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>
  <!-- Theme style -->
  <link rel='stylesheet' href='dist/css/AdminLTE.min.css'>
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel='stylesheet' href='dist/css/skins/_all-skins.min.css'>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>
  <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
  <![endif]-->
  <!-- Script untuk Digital Signature (Tandatangan Digital) -->
   
    <script type='text/javascript' src='https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js'></script> 
    <link type='text/css' href='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/south-street/jquery-ui.css' rel='stylesheet'> 
    <script type='text/javascript' src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js'></script>
   
    <script type='text/javascript' src='assets/js/jquery.signature.min.js'></script>
    <script type='text/javascript' src='assets/js/jquery.ui.touch-punch.min.js'></script>
    <link rel='stylesheet' type='text/css' href='assets/css/jquery.signature.css'>
   
    <style>
        .kbw-signature { width: 100%; height: 400px;}
        #sig canvas{
            width: 100% !important;
            height: auto;
        }
    </style>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class='hold-transition skin-blue layout-top-nav'>
<div class='wrapper'>
  <!-- Full Width Column -->
  <div class='content-wrapper'>
    <div class='container'>
      <!-- Content Header (Page header) -->
      <section class='content-header'>
        <h1>
          $iden[nama_lsp]
          <small>Persetujuan $pnm[entitas]</small>
        </h1>
        <ol class='breadcrumb'>
          <li><a href='https://$iden[url_domain]'><i class='fa fa-dashboard'></i> Home</a></li>
          <li class='active'>Persetujuan</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class='content'>
        <div class='callout callout-success'>
          <h4>Sistem Verifikasi Dokumen Elektronik $iden[nama_lsp]</h4>
		<div align='center'><img src='images/logolsp.jpg' width='200'/></div>
        </div>
        <div class='box box-default'>
          <div class='box-header with-border'>";
	if (!empty($_GET['id'] && is_numeric($_GET['id']))){
    $idpermohonan=addslashes($_GET['id']);
    if( isset( $_REQUEST['setujui'] ))
		{
      $kodeverifikasi=addslashes($_POST['kode_verifikasi']);
      if($pnm['kode_verifikasi']==$kodeverifikasi){
        $id_persetujuan=addslashes($_POST['id_persetujuan']);
        $cekdu="SELECT * FROM `persetujuan_dokumen` WHERE `id_persetujuan`='$id_persetujuan'";
        $result = $conn->query($cekdu);
        if ($result->num_rows > 0){
          $folderPath = "foto_tandatangan/";
          $image_parts = explode(";base64,", $_POST['signed']); 
          $image_type_aux = explode("image/", $image_parts[0]);
          $image_type = $image_type_aux[1];
          $image_base64 = base64_decode($image_parts[1]);
          $file = $folderPath . uniqid() . '.'.$image_type;
          file_put_contents($file, $image_base64);
          $url =  "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
          $iddokumen=md5($url);
          $escaped_url = htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
          $alamatip=$_SERVER['REMOTE_ADDR'];
          $namaform=$pnm['nama_doc'];
          $tgl_pengajuan=$pnm['tanggal'];
          $id_permohonan=$pnm['id_persetujuan'];
          $sqlinputdigisign="INSERT INTO `logdigisign`(`id_dokumen`, `url_ditandatangani`, `nama_dokumen`, `penandatangan`, `file`, `ip`) VALUES ('$iddokumen','$escaped_url','$namaform','$pnm[penandatangan]','$file','$alamatip')";
				  $conn->query($sqlinputdigisign);
          $tgl_persetujuan=date('Y-m-d');
          $conn->query("UPDATE `persetujuan_dokumen` SET `persetujuan`='A', `tgl_persetujuan`='$tgl_persetujuan', `signature`='$file' WHERE `id_persetujuan`='$id_persetujuan'");
          // kirim notifikasi ke penandatangan
          $pesan ="Yth. Bapak/Ibu ".$pnm['penandatangan']." (".$pnm['entitas']."), kami sampaikan bahwa Anda TELAH MENYETUJUI dokumen $pnm[nama_doc] nomor $pnm[nomor_doc] di Sistem $iden[nama_lsp]<br /><br />  
                Nomor Permohonan : $id_permohonan <br />
                Tanggal Permohonan : $pnm[tanggal] <br />
								Nomor Dokumen : $pnm[nomor_doc] <br />
								Nama Dokumen : $pnm[nama_doc] <br />

              <br /><br />Terimakasih atas persetujuan Anda secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_permohonan." pada laman persetujuan.";
          $subjek="Terimakasih, Anda telah melakukan Persetujuan Dokumen $pnm[nama_doc] No. $pnm[nomor_doc] di Sistem $iden[nama_lsp]";
          $dari = "From: noreply@".$urldomain."\r\n";
          $dari .= "Content-type: text/html\r\n";
          // Kirim email ke penandatangan
          $sqlgetsmtp="SELECT * FROM `smtp` WHERE `aktif`='Y'";
          $getsmtp=$conn->query($sqlgetsmtp);
          $gsmtp=$getsmtp->fetch_assoc();

          date_default_timezone_set("Asia/Jakarta");
          $mail = new PHPMailer; 
          $mail->IsSMTP();
          $mail->SMTPSecure = $gsmtp['protokol']; 
          $mail->Host = $gsmtp['host']; //host masing2 provider email
          $mail->SMTPDebug = 0;
          $mail->Port = $gsmtp['port'];
          $mail->SMTPAuth = true;
          $mail->Username = $gsmtp['username']; //user email
          $mail->Password = $gsmtp['password']; //password email 
          //Set who the message is to be sent from
          $mail->setFrom("$gsmtp[username]",$iden['nama_lsp']);
          //Set an alternative reply-to address
          $mail->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
          $mail->Subject = $subjek; //subyek email
          $mail->AddAddress($pnm['email_penandatangan'],$pnm['penandatangan']);  //tujuan email
          $mail->MsgHTML($pesan);
          if ($mail->Send()){
            echo "";
          }else{
            echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
          }
          //Notifikasi Whatsapp ke penandatangan
          $isisms="Yth. ".$pnm['penandatangan'].", Terimakasih atas persetujuan Anda secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_permohonan;
          if (strlen($pnm['hp_penandatangan'])>8){
            $sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$pnm[hp_penandatangan]','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
            $outbox=$conn->query($sqloutbox);
          }
          // notifikasi Admin 
          $sqlgetadminuser="SELECT * FROM `users` WHERE `level`='admin' AND `email` IS NOT NULL ORDER BY `username` ASC";
          $getadminuser=$conn->query($sqlgetadminuser);
          while ($gadm=$getadminuser->fetch_assoc()){
            // kirim notifikasi ke admin
            $pesan3 ="Yth. Admin $iden[nama_lsp], kami sampaikan bahwa pengajuan permohonan persetujuan dokumen di $iden[nama_lsp] telah ditandatangani $pnm[penandatangan].<br /><br />  
                Tanggal Permohonan : $pnm[tanggal] <br />
                Nomor Dokumen : $pnm[nomor_doc] <br />
                Nama Dokumen : $pnm[nama_doc] <br />
            <br /><br />Dokumen telah mendapat PERSETUJUAN $pnm[entitas], yang dilakukan secara digital melalui ".$urldomain."/persetujuandokumen.php?id=".$id_permohonan;
            $subjek3="Persetujuan dokumen telah dilakukan oleh $pnm[entitas] di Sistem $iden[nama_lsp]";
            $dari = "From: noreply@".$urldomain."\r\n";
            $dari .= "Content-type: text/html\r\n";
            $email3=$gadm['email'];
            $nama3=$gadm['nama_lengkap'];
            // Kirim email ke anggota
            date_default_timezone_set("Asia/Jakarta");
            $mail3 = new PHPMailer; 
            $mail3->IsSMTP();
            $mail3->SMTPSecure = $gsmtp['protokol']; 
            $mail3->Host = $gsmtp['host']; //host masing2 provider email
            $mail3->SMTPDebug = 0;
            $mail3->Port = $gsmtp['port'];
            $mail3->SMTPAuth = true;
            $mail3->Username = $gsmtp['username']; //user email
            $mail3->Password = $gsmtp['password']; //password email 
            //Set who the message is to be sent from
            $mail3->setFrom("$gsmtp[username]",$iden['nama_lsp']);
            //Set an alternative reply-to address
            $mail3->addReplyTo("$gsmtp[username]",$iden['nama_lsp']);
            $mail3->Subject = $subjek3; //subyek email
            $mail3->AddAddress($email3,$nama3);  //tujuan email
            $mail3->MsgHTML($pesan3);
            if ($mail3->Send()){
            echo "";
            }else{
            echo "Notifikasi Email Gagal Terkirim, periksa pengaturan di menu Manajemen, sub menu Pengaturan SMTP";
            }
            //Notifikasi Whatsapp ke admin
            $isisms="Yth. ".$nama3.", ".$pnm['penandatangan']." (".$pnm['entitas']."), telah menandatangani dokumen ".$pnm['nama_doc']." secara digital melalui link https://".$urldomain."/persetujuandokumen.php?id=".$id_permohonan;
            if (strlen($lsp['wa'])>8){
              $sqloutbox="INSERT INTO `outbox` (`DestinationNumber`, `TextDecoded`, `Coding`,`SenderID`,`CreatorID`) VALUES ('$lsp[wa]','$isisms','Default_No_Compression','MyPhone1','MyPhone1')";
              $outbox=$conn->query($sqloutbox);
            }
          }

          echo "<div class='alert alert-success alert-dismissible'>
            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
            <h4><i class='icon fa fa-check'></i> Dokumen berhasil disetujui</h4>
            Anda Telah Menyetujui Permohonan Persetujuan Dokumen</div>";
            die("<script>location.href = 'persetujuandokumen.php?id=$idpermohonan'</script>");
        }else{
          echo "<script>alert('Maaf permohonan dengan ID Tersebut Tidak Ditemukan');</script>";
        }
      }else{
        echo "<script>alert('Maaf kode verifikasi salah');</script>";
      }
    }
    if( isset( $_REQUEST['tolak'] ))
		{
      $kodeverifikasi=addslashes($_POST['kode_verifikasi']);
      if($pnm['kode_verifikasi']==$kodeverifikasi){
        $cekdu="SELECT * FROM `persetujuan_dokumen` WHERE `id_persetujuan`='$id_persetujuan'";
        $result = $conn->query($cekdu);
        if ($result->num_rows > 0){
          $conn->query("UPDATE `persetujuan_dokumen` SET `persetujuan`='R' WHERE `id_persetujuan`='$id_persetujuan'");
          echo "<div class='alert alert-danger alert-dismissible'>
            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
            <h4><i class='icon fa fa-check'></i> Permohonan berhasil ditolak</h4>
            Anda Telah Menolak Permohonan Persetujuan</div>";
            die("<script>location.href = 'persetujuanketua.php?id=$idpermohonan'</script>");
        }else{
          echo "<script>alert('Maaf permohonan dengan ID Tersebut Tidak Ditemukan');</script>";
        }
      }else{
        echo "<script>alert('Maaf kode verifikasi salah');</script>";
      }
    }
		/* $ip = $pnm['ip'];
		$details = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
		echo $details->city;  */// -> "Mountain View"
		echo "<h3 class='box-title'>Persetujuan Dokumen Digital <em>(Digital Approval Document)</em> oleh $pnm[entitas], $iden[nama_lsp]</h3>
          </div>
          <div class='box-body'>
		<label>Nomor Permohonan :</label>
		<p>$pnm[id_persetujuan]</p>
    <label>Nama Dokumen :</label>
		<p>$pnm[nama_doc]</p>
    <label>Nomor Dokumen :</label>
		<p>$pnm[nomor_doc]</p>
    <label>Berkas Dokumen :</label>
		<p><a href='$pnm[url_dokumen]' class='btn btn-xs btn-primary' target='_blank'>Unduh Dokumen</a></p>";
    switch($pnm['persetujuan']){
      case "A":
        echo "<div class='alert alert-success alert-dismissible'>
          <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
          <h4><i class='icon fa fa-check'></i> Permohonan Disetujui</h4>
          Permohonan ini Telah Disetujui <b>$pnm[entitas]</b></div>";
      break;
      case "R":
        echo "<div class='alert alert-danger alert-dismissible'>
          <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
          <h4><i class='icon fa fa-check'></i> Permohonan Ditolak</h4>
          Permohonan ini Telah Ditolak <b>$pnm[entitas]</b></div>";
      break;
      case "P":
        echo "<p>Anda <b>$pnm[entitas]</b>, dengan ini menyatakan :<br/>";
        echo "<form name='frm' method='POST' role='form' enctype='multipart/form-data'>
        <input type='hidden' name='id_persetujuan' value='$pnm[id_persetujuan]'>
        <label>Kode Verifikasi $pnm[entitas]</label>
        <input type='text' name='kode_verifikasi' class='form-control' required>
        <span class='help-block'>Masukkan 6 digit kode verifikasi yang terkirim ke email Anda</span>";
        ?>
						<div class="col-md-12">
							<label class="" for="">Tanda Tangan:</label>
							<br/>
							<div id="sig" ></div>
							<br/>
							<button id="clear">Hapus Tanda Tangan</button>
							<textarea id="signature64" name="signed" style="display: none"></textarea>
						</div>
						<script type="text/javascript">
						var sig = $('#sig').signature({syncField: '#signature64', syncFormat: 'PNG', color: '#58009F', thickness: 7});
						$('#clear').click(function(e) {
						e.preventDefault();
						sig.signature('clear');
						$("#signature64").val('');
						});
						</script>
						<?php
          echo "<input type='submit' name='setujui' class='btn btn-success' title='Setujui Permohonan Pinjaman' value='Menyetujui'>&nbsp;&nbsp;";
          echo "<input type='submit' name='tolak' class='btn btn-danger' title='Tolak Permohonan Pinjaman' value='Menolak'>";
        echo "</form>";
        echo "permohonan persetujuan dokumen <b></b> di $iden[nama_lsp]. Keputusan ini benar-benar Anda buat dengan tanpa paksaan dan tercatat dalam database $iden[nama_lsp]</p>";
      break;
    }
	}else{
		echo "<h3 class='box-title'>Dokumen Tidak Ditemukan</h3>
          </div>
          <div class='box-body'>";

	}
	
          echo "<div class='callout callout-warning'>
          <h4>Perhatian!</h4>

          <p>Dokumen yang terdistribusi dalam sistem persuratan elektronik ini merupakan dokumen yang dikeluarkan maupun dokumen yang masuk secara resmi dan tercatat. Sistem ini dipergunakan secara terbatas. Penyalahgunaan data maupun informasi di dalam sistem persuratan ini akan diproses sesuai ketentuan dan peraturan perundangan yang berlaku. Penggunaan tandatangan digital (digital signature) dalam sistem persuratan ini sesuai dengan Undang- undang Nomor 11 Tahun 2008 tentang Informasi dan Teknologi Elektronik.
	  Berdasarkan Pasal 5 Ayat (1) Undang-Undang No. 11 Tahun 2008, informasi Elektronik dan/atau Dokumen Elektronik dan/atau hasil cetaknya merupakan <b>alat bukti hukum yang sah</b>, hal ini merupakan perluasan dari alat bukti yang sah sesuai dengan Hukum Acara yang berlaku di Indonesia.</p>
        </div>

		</div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class='main-footer'>
    <div class='container'>
    </div>
    <!-- /.container -->
  </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery 2.2.3 -->
<script src='plugins/jQuery/jquery-2.2.3.min.js'></script>
<!-- Bootstrap 3.3.6 -->
<script src='bootstrap/js/bootstrap.min.js'></script>
<!-- SlimScroll -->
<script src='plugins/slimScroll/jquery.slimscroll.min.js'></script>
<!-- FastClick -->
<script src='plugins/fastclick/fastclick.js'></script>
<!-- AdminLTE App -->
<script src='dist/js/app.min.js'></script>
<!-- AdminLTE for demo purposes -->
<script src='dist/js/demo.js'></script>
</body>
</html>";
?>
