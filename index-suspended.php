<?php
// index.php - Halaman informasi "Suspended"
// Cara pakai: letakkan file ini di root website Anda (public_html or www)
// Sesuaikan variabel konfigurasi di bawah sesuai kebutuhan.
		require_once "config/koneksi.php";

		include "config/fungsi_indotgl.php";
			$sqlgetidentitas="SELECT * FROM `lsp` ORDER BY `id` DESC LIMIT 1";

			$getidentitas=$conn->query($sqlgetidentitas);

			$lsp=$getidentitas->fetch_assoc();

			$sqlgetindentitasnya="SELECT * FROM `identitas` ORDER BY `id` ASC LIMIT 1";
			$getidentitasx=$conn->query($sqlgetindentitasnya);
			$iden=$getidentitasx->fetch_assoc();

// Konfigurasi — sesuaikan
$siteName = $lsp['nama'];
$supportEmail = 'silspminaretgroup@gmail.com';
$suspensionReason = 'Akun atau layanan ini telah ditangguhkan sementara karena pelanggaran kebijakan atau pembayaran tertunda.';
$appealSubject = rawurlencode("Banding Suspensi - {$siteName}");

// Jika ingin menambahkan tautan login/daftar
$loginUrl = '/login.php';
$homeUrl = '/';

// Jangan ubah bagian di bawah kecuali Anda mengerti PHP/HTML
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Suspended - <?php echo htmlspecialchars($siteName); ?></title>
  <style>
    :root{--bg:#0f1724;--card:#071126;--accent:#f97316;--muted:#94a3b8}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:linear-gradient(180deg,#06111b 0%, #071628 100%);color:#e6eef6;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
    .card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.04);backdrop-filter:blur(6px);max-width:900px;width:100%;border-radius:12px;overflow:hidden;display:grid;grid-template-columns:1fr 360px}
    .left{padding:40px}
    .right{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);padding:28px;display:flex;flex-direction:column;align-items:center;justify-content:center}
    h1{margin:0 0 8px;font-size:28px;letter-spacing:-0.5px}
    p.lead{color:var(--muted);margin:0 0 20px}
    .badge{display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(249,115,22,0.12);color:var(--accent);font-weight:600;margin-bottom:14px}
    .reason{background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;border:1px solid rgba(255,255,255,0.02);color:#cfe4ff;margin-bottom:18px}
    .actions{display:flex;gap:12px}
    .btn{display:inline-block;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:600}
    .btn-primary{background:var(--accent);color:white}
    .btn-ghost{background:transparent;color:var(--muted);border:1px solid rgba(255,255,255,0.04)}
    .meta{font-size:13px;color:var(--muted);margin-top:18px}
    .logo{display:flex;align-items:center;gap:10px;margin-bottom:18px}
    .logo .mark{width:46px;height:46px;border-radius:10px;background:linear-gradient(135deg,#ff8a00,#ff5c7c);display:flex;align-items:center;justify-content:center;font-weight:700;color:white}

    /* responsive */
    @media (max-width:880px){
      .card{grid-template-columns:1fr;}
      .right{order:-1;padding:18px}
      .left{padding:24px}
    }
  </style>
</head>
<body>
  <div class="card" role="main" aria-labelledby="heading">
    <section class="left">
      <div class="logo">
        <div class="mark">S</div>
        <div>
          <div style="font-weight:700;font-size:16px"><?php echo htmlspecialchars($siteName); ?></div>
          <div style="font-size:13px;color:var(--muted)">Informasi Layanan</div>
        </div>
      </div>

      <span class="badge">Akun Ditangguhkan</span>
      <h1 id="heading">Akun Anda Ditangguhkan</h1>
      <p class="lead">Mohon maaf — akses ke akun atau layanan ini saat ini dibatasi.</p>

      <div class="reason">
        <?php echo nl2br(htmlspecialchars($suspensionReason)); ?>
      </div>

      <div class="actions">
        <a class="btn btn-primary" href="mailto:<?php echo htmlspecialchars($supportEmail); ?>?subject=<?php echo $appealSubject; ?>">Ajukan Banding / Hubungi Support</a>
        <a class="btn btn-ghost" href="<?php echo htmlspecialchars($homeUrl); ?>">Kembali ke Beranda</a>
      </div>

      <div class="meta">
        Jika Anda ingin informasi lebih lanjut, kirim email ke <strong><?php echo htmlspecialchars($supportEmail); ?></strong> atau gunakan formulir dukungan di halaman bantuan kami.
      </div>

    </section>

    <aside class="right" aria-hidden="true">
      <svg width="160" height="160" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.06)" stroke-width="2"/>
        <path d="M12 8v5" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M12 16h.01" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <p style="margin-top:18px;text-align:center;max-width:260px;color:var(--muted)">Tindakan ini biasanya sementara. Jika Anda percaya ini kesalahan, hubungi tim support kami — sertakan ID pengguna dan bukti pembayaran (jika relevan).</p>

      <div style="margin-top:18px;width:100%">
        <div style="font-size:13px;color:var(--muted);margin-bottom:8px;text-align:left">Informasi Kontak</div>
        <div style="background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;border:1px solid rgba(255,255,255,0.02);width:100%">
          <div style="font-weight:700">Support</div>
          <div style="font-size:13px;color:var(--muted);margin-top:6px"><?php echo htmlspecialchars($supportEmail); ?></div>
          <div style="font-size:12px;color:var(--muted);margin-top:8px">Waktu respons biasanya 1-3 hari kerja.</div>
        </div>
      </div>

    </aside>
  </div>

  <!-- Catatan: Jika Anda ingin menampilkan halaman ini hanya untuk akun tertentu, Anda bisa menambahkan logika PHP sebelum menampilkan markup di atas.
       Contoh sederhana: jika($userSuspended) { show page } else { header('Location: /dashboard.php'); exit; }
  -->
</body>
</html>
