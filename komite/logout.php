<?php
  session_start();
  session_destroy();
  echo "<script>alert('Anda telah keluar dari halaman Komite Teknis (Komite Pemutus)'); window.location = 'index.php'</script>";
?>