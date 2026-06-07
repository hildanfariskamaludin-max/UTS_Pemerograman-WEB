<?php
session_start();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi dasar
    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        
        
        $demo_email    = 'admin@rentplay.id';
        $demo_password = 'rentplay123';

        if ($email === $demo_email && $password === $demo_password) {
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name']  = 'RizkyPlay';

            // Redirect ke dashboard setelah login
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah. Coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RentPlay — Masuk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/login.css">
</head>
<body>

  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>

  <div class="page">

    
    <div class="left">
      <div class="logo">
        <div class="logo-mark">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 11h4M8 9v4M15 12h.01M17 10h.01M7 7H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h1l1 2h6l1-2h1a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"/>
          </svg>
        </div>
        <span class="logo-name">Rent<span>Play</span></span>
      </div>

      <div class="hero">
        <div class="hero-tag">Booking konsol online</div>
        <h1 class="hero-heading">
          Main kapan aja,<br>
          <span class="accent">booking</span> semudah itu.
        </h1>
        <p class="hero-sub">
          PS5, Xbox Series X, hingga VR — semua tersedia.
          Pilih slot, bayar, langsung main.
        </p>
        <div class="features">
          <div class="feat">
            <div class="feat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
              </svg>
            </div>
            Booking online 24 jam, 7 hari seminggu
          </div>
          <div class="feat">
            <div class="feat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>
              </svg>
            </div>
            Pilih slot waktu fleksibel sesuai jadwalmu
          </div>
          <div class="feat">
            <div class="feat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3L4 7v6c0 4.418 3.582 8 8 9 4.418-1 8-4.582 8-9V7z"/><path d="M9 12l2 2 4-4"/>
              </svg>
            </div>
            Transaksi aman &amp; terjamin
          </div>
        </div>
      </div>

      <div class="bottom-badges">
        <span class="badge">1.200+ pengguna aktif</span>
        <span class="badge">PS5 · Xbox · VR</span>
        <span class="badge">Pelabuhanratu &amp; sekitarnya</span>
      </div>
    </div>

    <!-- ── KANAN: form login ── -->
    <div class="right">
      <p class="form-eyebrow">Portal pengguna</p>
      <h2 class="form-title">Masuk</h2>
      <p class="form-sub">
        Belum punya akun? <a href="register.php">Daftar gratis</a>
      </p>

      <?php if ($error): ?>
        <div class="alert alert-error">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
          </svg>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6L9 17l-5-5"/>
          </svg>
          <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" novalidate>

        <div class="field">
          <label for="email">Email</label>
          <div class="input-wrap">
            <input
              id="email"
              name="email"
              type="email"
              placeholder="nama@email.com"
              autocomplete="email"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
              required
            >
            <span class="ico">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input
              id="password"
              name="password"
              type="password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
            >
            <span class="ico toggle-pwd" id="togglePwd" title="Tampilkan password">
              <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="row-middle">
          <label class="remember">
            <input type="checkbox" name="remember" id="remember">
            <span class="check-box">
              <svg viewBox="0 0 12 12" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="2,6 5,9 10,3"/>
              </svg>
            </span>
            Ingat saya
          </label>
          <a href="forgot.php" class="forgot">Lupa password?</a>
        </div>

        <button type="submit" class="btn-primary">Masuk sekarang</button>

      </form>

      <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">atau lanjut dengan</span>
        <div class="divider-line"></div>
      </div>

      <button type="button" class="btn-google">
        <svg width="16" height="16" viewBox="0 0 18 18">
          <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 0 1-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z" fill="#4285F4"/>
          <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z" fill="#34A853"/>
          <path d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
          <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
        </svg>
        Lanjut dengan Google
      </button>

      <p class="terms">
        Dengan masuk, kamu menyetujui
        <a href="terms.php">Syarat &amp; Ketentuan</a> serta
        <a href="privacy.php">Kebijakan Privasi</a> RentPlay.
      </p>
    </div>

  </div>

  <script>
    const pwdInput  = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePwd');
    const eyeIcon   = document.getElementById('eyeIcon');

    const iconShow = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    const iconHide = `<path d="M17.94 17.94A11 11 0 0 1 12 20c-7 0-11-8-11-8a18.08 18.08 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9 9 0 0 1 12 4c7 0 11 8 11 8a18.17 18.17 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

    let visible = false;
    toggleBtn.addEventListener('click', () => {
      visible = !visible;
      pwdInput.type      = visible ? 'text' : 'password';
      eyeIcon.innerHTML  = visible ? iconHide : iconShow;
    });

    // Pertahankan state checkbox setelah submit (jika ada error)
    const rememberChk = document.getElementById('remember');
    <?php if (!empty($_POST['remember'])): ?>
      rememberChk.checked = true;
    <?php endif; ?>
  </script>

</body>
</html>