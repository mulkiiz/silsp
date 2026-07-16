<?php
include "../config/koneksi.php";
$sqlgetrecaptchakey="SELECT * FROM `recaptcha`";
$getrecaptchakey=$conn->query($sqlgetrecaptchakey);
$rcpt=$getrecaptchakey->fetch_assoc();

// Set garbage collection max lifetime to 3600 seconds (1 hour)
//ini_set('session.gc_maxlifetime', 18000);

// Set cookie lifetime to 3600 seconds (1 hour)
//session_set_cookie_params(18000);
// Start the session
session_start();
//$kodeaman=addslashes($_POST['kode']);
//$kodeaman2=$_SESSION['digit'];

if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
    $secret = $rcpt['secret_key']; // Replace with your actual Secret Key
    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret . '&response=' . $_POST['g-recaptcha-response']);
    $responseData = json_decode($verifyResponse);

    if ($responseData->success) {
        // reCAPTCHA verification successful, proceed with login logic
        $username = mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['username'],ENT_QUOTES))));
        $pass     = md5(mysqli_escape_string($conn,addslashes(strip_tags(htmlspecialchars($_POST['password'],ENT_QUOTES)))));

        // pastikan username dan password adalah berupa huruf atau angka.
        if (!ctype_alnum($username) && !empty($username) OR !ctype_alnum($pass) && !empty($pass)){
          echo "Sekarang loginnya tidak bisa di injeksi lho.";
        }else{
          $sqlidentitas="SELECT * FROM `identitas`";
          $identitas=$conn->query($sqlidentitas);
          $iden=$identitas->fetch_assoc();
          $urldomain=$iden['url_domain'];
          $sqllogin="SELECT * FROM `users` WHERE `username`='$username' AND `password`='$pass' AND `blokir`='N'";
          $login=$conn->query($sqllogin);
          $ketemu=$login->num_rows;
          $r=$login->fetch_assoc();

        // Apabila username dan password ditemukan
        if ($ketemu > 0){

          $_SESSION['namauser']     = $r['username'];
          $_SESSION['namalengkap']  = $r['nama_lengkap'];
          $_SESSION['passuser']     = $r['password'];
          $_SESSION['sessid']       = $r['id_session'];
          $_SESSION['leveluser']    = $r['level'];
          $_SESSION['foto']    	    = $r['foto'];


        // Simpan log login mahasiswa

        $tgljam=date("Y-m-d h:i:s");
        $ip = $_SERVER['REMOTE_ADDR']?:($_SERVER['HTTP_X_FORWARDED_FOR']?:$_SERVER['HTTP_CLIENT_IP']);
        //mysql_query("INSERT INTO `loguser`(`username`, `waktu`, `IP`, `from`,`inorout`) VALUES ('$r[username]','$tgljam','$ip','http://admin.ivet.ac.id','1')");





          header('location:https://'.$urldomain.'/admin/media.php?module=home');
        }
        else{
          $usernamenya=addslashes($_POST['username']);
          $sqllogin2="SELECT * FROM `users` WHERE `username`='$usernamenya'";
          $login2=$conn->query($sqllogin2);
          //$ketemu=$login->num_rows;
          $rf=$login2->fetch_assoc();
          echo "<!DOCTYPE html>
          <html>
            <head>
              <meta charset='utf-8'>
              <meta http-equiv='X-UA-Compatible' content='IE=edge'>
              <title>Dashboard | Lockscreen</title>
              <!-- Tell the browser to be responsive to screen width -->
              <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
              <!-- Bootstrap 3.3.6 -->
              <link rel='stylesheet' href='../bootstrap/css/bootstrap.min.css'>
              <!-- Font Awesome -->
              <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>
              <!-- Ionicons -->
              <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>
              <!-- Theme style -->
              <link rel='stylesheet' href='../dist/css/AdminLTE.min.css'>

              <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
              <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
              <!--[if lt IE 9]>
              <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>
              <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
              <![endif]-->
            </head>
            <body class='hold-transition lockscreen'>
            <!-- Automatic element centering -->
            <div class='lockscreen-wrapper'>
              <div class='lockscreen-logo'>
                <a href='index.php'><b>Dashboard</b>Administrator</a>
              </div>
              <!-- User name -->
              <div class='lockscreen-name'>$_POST[username]</div>

              <!-- START LOCK SCREEN ITEM -->
              <div class='lockscreen-item'>
                <!-- lockscreen image -->
                <div class='lockscreen-image'>
                  <img src='../foto_pengguna/$rf[foto]' alt='User Image'>
                </div>
                <!-- /.lockscreen-image -->

                <!-- lockscreen credentials (contains the form) -->
                <form class='lockscreen-credentials' action='cek_login.php' method='post'>
                  <div class='input-group'>
                    <input type='password' name='password' class='form-control' placeholder='password'>
                    <input type='hidden' name='username' class='form-control' value='$_POST[username]'>
                    <div class='form-group has-feedback'>
                      <div class='g-recaptcha' data-sitekey='".$rcpt['site_key']."'></div>
                    </div>

                    <div class='input-group-btn'>
                      <button type='submit' class='btn'><i class='fa fa-arrow-right text-muted'></i></button>
                    </div>
                  </div>
                </form>
                <!-- /.lockscreen credentials -->

              </div>
              <!-- /.lockscreen-item -->
              <div class='help-block text-center'>
                Masukkan password Anda yang sesuai untuk masuk ke Dashboard
              </div>
              <div class='text-center'>
                <a href='index.php'>atau Log in sebagai pengguna yang berbeda</a>
              </div>
              <div class='lockscreen-footer text-center'>
                Copyright &copy; 2017<br>
                All rights reserved
              </div>
            </div>
            <!-- /.center -->

            <!-- jQuery 2.2.3 -->
            <script src='../plugins/jQuery/jquery-2.2.3.min.js'></script>
            <!-- Bootstrap 3.3.6 -->
            <script src='../bootstrap/js/bootstrap.min.js'></script>
            </body>
            </html>";
          }
        }
    } else {
        // reCAPTCHA verification failed
        $errMsg = 'Robot verification failed, please try again.';
        // Handle the error (e.g., display an error message to the user)
    }
} else {
    // reCAPTCHA response not received (e.g., user didn't check the box)
    $errMsg = 'Please complete the reCAPTCHA verification.';
    // Handle the error
}


/* if ($kodeaman<>$kodeaman2){
	echo "<!DOCTYPE html>
  <html>
  <head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Administrator Lembaga Sertifikasi Profesi | Log in</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.6 -->
    <link rel='stylesheet' href='../bootstrap/css/bootstrap.min.css'>
    <!-- Font Awesome -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css'>
    <!-- Ionicons -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css'>
    <!-- Theme style -->
    <link rel='stylesheet' href='../dist/css/AdminLTE.min.css'>
    <!-- iCheck -->
    <link rel='stylesheet' href='../plugins/iCheck/square/blue.css'>
  
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src='https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js'></script>
    <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
    <![endif]-->
  </head>
  <body class='hold-transition login-page'>
  <div class='login-box'>
    <div class='login-box-body'>
      <p class='login-box-msg'>Maaf Kode Keamanan yang Anda masukkan Salah, Silahkan coba kembali</p>
      <div class='col-xs-12 col-md-12'>
        <a href='index.php' class='btn btn-primary btn-block btn-flat'>Kembali</a>
      </div>
    </div>
  </div>
  </body>";
}else{
} */
?>
