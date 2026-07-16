<?php
require_once "../config/koneksi.php";
$sqlgetrecaptchakey="SELECT * FROM `recaptcha`";
$getrecaptchakey=$conn->query($sqlgetrecaptchakey);
$rcpt=$getrecaptchakey->fetch_assoc();

  echo "<!DOCTYPE html>
  <html>
  <head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Administrator TUK Lembaga Sertifikasi Profesi | Log in</title>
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
  <script src='https://www.google.com/recaptcha/api.js' async defer></script>
  <div class='login-box'>
    <div class='login-logo'>
      <a href='index.php'><b>Admin</b>TUK LSP</a>
    </div>
    <!-- /.login-logo -->
    <div class='login-box-body'>
      <p class='login-box-msg'>Silahkan masuk untuk akses laman</p>

      <form action='cek_login.php' method='post'>
        <div class='form-group has-feedback'>
          <input type='text' name='username' class='form-control' placeholder='Username'>
          <span class='glyphicon glyphicon-envelope form-control-feedback'></span>
        </div>
        <div class='input-group' id='show_hide_password'>
          <input class='form-control' name='password' type='password' placeholder='Password'>
          <div class='input-group-addon'>
            <a href=''><i class='fa fa-eye-slash' aria-hidden='true'></i></a>
          </div>
        </div>
        <div class='form-group has-feedback'>
          <div class='g-recaptcha' data-sitekey='".$rcpt['site_key']."'></div>
        </div>
        <div class='row'>
          <div class='col-xs-8'>
            <div class='checkbox icheck'>
              <label>
                <input type='checkbox'> Ingat Saya
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class='col-xs-4'>
            <button type='submit' class='btn btn-primary btn-block btn-flat'>Masuk</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <!-- /.social-auth-links -->
        <div class='row'>
          <div class='col-xs-12'>
            <a href='../BUKU-PANDUAN-SILSP-UNTUK-ADMINISTRATOR-TUK.pdf' class='btn btn-default btn-block btn-flat'>Unduh Panduan Administrator</a>
            <a href='../index.php' class='btn btn-default btn-block btn-flat'>KEMBALI KE BERANDA</a>
          </div>
        </div>

    </div>
    <!-- /.login-box-body -->
  </div>
  <!-- /.login-box -->

  <!-- jQuery 2.2.3 -->
  <script src='../plugins/jQuery/jquery-2.2.3.min.js'></script>
  <!-- Bootstrap 3.3.6 -->
  <script src='../bootstrap/js/bootstrap.min.js'></script>
  <!-- iCheck -->
  <script src='../plugins/iCheck/icheck.min.js'></script>
  <script>
    $(function () {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
      });
    });
  </script>";
  ?>
  <script type="text/javascript">
    $(document).ready(function() {
        $("#show_hide_password a").on('click', function(event) {
            event.preventDefault();
            if($('#show_hide_password input').attr("type") == "text"){
                $('#show_hide_password input').attr('type', 'password');
                $('#show_hide_password i').addClass( "fa-eye-slash" );
                $('#show_hide_password i').removeClass( "fa-eye" );
            }else if($('#show_hide_password input').attr("type") == "password"){
                $('#show_hide_password input').attr('type', 'text');
                $('#show_hide_password i').removeClass( "fa-eye-slash" );
                $('#show_hide_password i').addClass( "fa-eye" );
            }
        });
    });
  </script>
  <?php
  echo "</body>
  </html>";
?>