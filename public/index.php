<?php require_once __DIR__ . '/../app/auth.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Beranda</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/assets/style.css" rel="stylesheet">
</head>
<body>
  <div class="container-auth">
    <div class="header">
      <div class="brand-badge">A</div>
      <div>
        <h1 class="title">PHP Native Auth</h1>
        <p class="subtitle">Contoh login, registrasi, logout, dan session</p>
      </div>
    </div>
    <div class="body index-wrap">
      <?php if (is_logged_in()): ?>
        <p>Halo, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></p>
        <div class="index-actions">
          <a class="btn" href="/dashboard.php">Ke Dashboard</a>
          <a class="btn" href="/logout.php" style="background:#ffd166;color:#2b2d42;">Logout</a>
        </div>
      <?php else: ?>
        <p class="note">Silakan masuk untuk melanjutkan, atau buat akun baru</p>
        <div class="index-actions">
          <a class="btn" href="/login.php">Login</a>
          <a class="btn" href="/register.php">Register</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
