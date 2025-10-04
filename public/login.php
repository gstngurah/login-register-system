<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/validation.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';

verify_csrf();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = validate_login($username, $password);

    if (!$errors) {
        $stmt = db()->prepare('SELECT id, username, email, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors['general'] = 'Username atau password salah.';
        } else {
            login_user($user);
            header('Location: /dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/assets/style.css" rel="stylesheet">
</head>
<body>
  <div class="container-auth">
    <div class="header">
      <div class="brand-badge">A</div>
      <div>
        <h1 class="title">Masuk Akun</h1>
        <p class="subtitle">Akses dashboard dan fitur privat</p>
      </div>
    </div>
    <div class="body">
      <?php if (isset($errors['general'])): ?>
        <div class="error"><?= htmlspecialchars($errors['general']) ?></div>
      <?php endif; ?>

      <form method="post" action="" id="formLogin" novalidate>
        <?= csrf_field() ?>

        <div class="field">
          <label class="label">Username :</label>
          <input class="input" type="text" name="username" required minlength="3"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>

        <div class="field input-addon">
          <label class="label">Password :</label>
          <input class="input" type="password" name="password" id="password" required minlength="6">
          <button type="button" class="toggle" id="togglePass">Tampilkan</button>
        </div>

        <div class="field">
          <button type="submit" class="btn" id="btnSubmit">Masuk</button>
        </div>

        <p class="note">Belum punya akun? <a class="link" href="/register.php">Daftar</a></p>
      </form>
    </div>
  </div>

<script>
  // Toggle show/hide password
  const pass = document.getElementById('password');
  const toggle = document.getElementById('togglePass');
  toggle.addEventListener('click', () => {
    const visible = pass.type === 'text';
    pass.type = visible ? 'password' : 'text';
    toggle.textContent = visible ? 'Tampilkan' : 'Sembunyikan';
  });

  // Validasi cepat
  const form = document.getElementById('formLogin');
  const btn = document.getElementById('btnSubmit');
  form.addEventListener('input', () => {
    btn.disabled = !form.checkValidity();
  });
  btn.disabled = !form.checkValidity();
</script>
</body>
</html>
