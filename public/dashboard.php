<?php
require_once __DIR__ . '/../app/auth.php';
require_login();
$user = $_SESSION['user'] ?? ['username' => 'User', 'email' => '-'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/assets/style.css" rel="stylesheet">
</head>
<body>

  <!-- Notifikasi selamat -->
  <div class="toast toast-success" id="loginToast" role="status" aria-live="polite">
    <div class="toast-icon">✔</div>
    <div>
      <div class="toast-title">Selamat, kamu berhasil login</div>
      <div class="toast-sub">Hai <strong><?= htmlspecialchars($user['username']) ?></strong>, semoga harimu produktif.</div>
    </div>
    <button class="toast-close" aria-label="Tutup" onclick="document.getElementById('loginToast').classList.add('hide')">×</button>
  </div>

  <div class="container-auth" style="max-width:960px">
    <div class="header">
      <div class="brand-badge">A</div>
      <div>
        <h1 class="title">Dashboard</h1>
        <p class="subtitle">Ringkasan akun dan tindakan cepat</p>
      </div>
    </div>

    <div class="body">
      <!-- Sapaan -->
      <div class="welcome">
        <h2 class="welcome-title">Halo, <?= htmlspecialchars($user['username']) ?></h2>
        <p class="welcome-sub">Akun terhubung ke email : <strong><?= htmlspecialchars($user['email'] ?? '-') ?></strong></p>
      </div>

      <!-- Kartu ringkas -->
      <div class="card-grid">
        <div class="card">
          <div class="card-title">Profil</div>
          <div class="profile">
            <div class="avatar"><?= strtoupper(substr($user['username'],0,1)) ?></div>
            <div class="profile-info">
              <div class="profile-name"><?= htmlspecialchars($user['username']) ?></div>
              <div class="profile-email"><?= htmlspecialchars($user['email'] ?? '-') ?></div>
            </div>
          </div>
          <div class="card-actions">
            <a class="btn btn-outline" href="/logout.php">Logout</a>
          </div>
        </div>

        <div class="card">
          <div class="card-title">Statistik Ringkas</div>
          <div class="stats">
            <div class="stat">
              <div class="stat-value" id="statLogin">1</div>
              <div class="stat-label">Sesi aktif</div>
            </div>
            <div class="stat">
              <div class="stat-value">OK</div>
              <div class="stat-label">Status akun</div>
            </div>
            <div class="stat">
              <div class="stat-value">—</div>
              <div class="stat-label">Terakhir ubah profil</div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-title">Tindakan Cepat</div>
          <div class="quick-actions">
            <a class="btn" href="/dashboard.php">Refresh</a>
            <a class="btn btn-ghost" href="/login.php">Ke Halaman Login</a>
            <a class="btn btn-ghost" href="/register.php">Ke Halaman Registrasi</a>
          </div>
          <p class="note" style="margin-top:10px">Ini contoh tombol. Nanti bisa kamu ganti dengan fitur sebenarnya.</p>
        </div>
      </div>
    </div>
  </div>

<script>
  // Auto-hide toast setelah 4 detik
  setTimeout(() => {
    const t = document.getElementById('loginToast');
    if (t) t.classList.add('hide');
  }, 4000);
</script>
</body>
</html>
