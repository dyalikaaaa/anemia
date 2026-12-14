<?php
// login.php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['id_user'])) {
    header('Location: ' . base_url('dashboard.php'));
    exit;
}

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameInput === '' || $password === '') {
        $error = 'Username dan kata sandi wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id_user, nama_lengkap, password, role
             FROM users
             WHERE username = ? AND status_aktif = 1'
        );
        $stmt->execute([$usernameInput]);
        $u = $stmt->fetch();

        if ($u && password_verify($password, $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_user'] = (int)$u['id_user'];
            $_SESSION['nama']    = $u['nama_lengkap'];
            $_SESSION['role']    = $u['role'];
            header('Location: ' . base_url('dashboard.php'));
            exit;
        }
        $error = 'Username atau kata sandi salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - SIM ANEMIA</title>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="login-body">
  <main class="login-outer-card">
    <div class="login-header">
      <div class="login-emblem" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
          <path d="M8.5 14h2l1.2-2.4 1.6 4.2 1.2-1.8h1.5"/>
        </svg>
      </div>
      <h1 class="login-title">SIM ANEMIA</h1>
      <p class="login-subtitle">Sistem Informasi Data Parameter Darah &amp; Diagnosis</p>
    </div>

    <div class="login-inner-card">
      <h2 class="login-form-heading">Masuk ke Akun Anda</h2>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <div><?= e($error) ?></div>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(base_url('login.php')) ?>" novalidate>
        <div class="pill-field">
          <span class="pill-field-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
              <circle cx="12" cy="7" r="4"/>
            </svg>
          </span>
          <input
            type="text"
            name="username"
            id="username"
            value="<?= e($usernameInput) ?>"
            placeholder="Username"
            autocomplete="username"
            required
            autofocus
          >
        </div>

        <div class="pill-field">
          <span class="pill-field-badge is-secondary" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </span>
          <input
            type="password"
            name="password"
            id="passwordInput"
            placeholder="Kata sandi"
            autocomplete="current-password"
            required
          >
          <button
            type="button"
            class="password-toggle"
            data-toggle-password="passwordInput"
            aria-label="Tampilkan atau sembunyikan kata sandi"
            aria-pressed="false"
          >
            <svg class="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="icon-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden>
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
              <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>

        <button type="submit" class="btn-login-pill">Masuk</button>
      </form>
    </div>

    <div class="login-demo-note">
      <strong>Data Simulasi Akademik (Basis Data MySQL)</strong>
      <div class="login-demo-accounts">
        <span class="login-demo-chip">Admin: <b>admin</b> / admin123</span>
        <span class="login-demo-chip">Nakes: <b>nakes1</b> / nakes123</span>
      </div>
    </div>
  </main>

  <script src="<?= e(base_url('assets/js/app.js')) ?>"></script>
</body>
</html>
