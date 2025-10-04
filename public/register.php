<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/validation.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';

verify_csrf();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $errors = validate_register($username, $email, $password, $confirm);

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors['username'] = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $ins->execute([$username, $email ?: null, $hash]);
            $success = true;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/assets/style.css" rel="stylesheet">
</head>
<body>
  <div class="container-auth">
    <div class="header">
      <div class="brand-badge">A</div>
      <div>
        <h1 class="title">Buat Akun Baru</h1>
        <p class="subtitle">Gratis, cepat, dan aman</p>
      </div>
    </div>
    <div class="body">
      <?php if ($success): ?>
        <div class="success">Registrasi berhasil. <a class="link" href="/login.php">Login sekarang</a>.</div>
      <?php endif; ?>

      <form method="post" action="" id="formRegister" novalidate>
        <?= csrf_field() ?>

        <div class="field">
          <label class="label">Username :</label>
          <input class="input" type="text" name="username" required minlength="3"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
          <?php if (isset($errors['username'])): ?>
            <div class="error"><?= htmlspecialchars($errors['username']) ?></div>
          <?php endif; ?>
        </div>

        <div class="field">
          <label class="label">Email (opsional) :</label>
          <input class="input" type="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          <?php if (isset($errors['email'])): ?>
            <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
          <?php endif; ?>
        </div>

        <div class="field input-addon">
          <label class="label">Password :</label>
          <input class="input" type="password" name="password" id="password" required minlength="6">
          <button type="button" class="toggle" id="togglePass1">Tampilkan</button>
          <div class="meter" aria-hidden="true"><div id="meterFill"></div></div>
          <?php if (isset($errors['password'])): ?>
            <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
          <?php endif; ?>
        </div>

        <div class="field input-addon">
          <label class="label">Konfirmasi Password :</label>
          <input class="input" type="password" name="confirm_password" id="confirm" required minlength="6">
          <button type="button" class="toggle" id="togglePass2">Tampilkan</button>
          <?php if (isset($errors['confirm'])): ?>
            <div class="error"><?= htmlspecialchars($errors['confirm']) ?></div>
          <?php endif; ?>
        </div>

        <div class="field">
          <button type="submit" class="btn" id="btnSubmit">Daftar</button>
        </div>

        <p class="note">Sudah punya akun? <a class="link" href="/login.php">Masuk</a></p>
      </form>
    </div>
  </div>

<script>
  // Toggle passwords
  const p1 = document.getElementById('password');
  const p2 = document.getElementById('confirm');
  document.getElementById('togglePass1').addEventListener('click', function(){
    const v = p1.type === 'text'; p1.type = v ? 'password' : 'text';
    this.textContent = v ? 'Tampilkan' : 'Sembunyikan';
  });
  document.getElementById('togglePass2').addEventListener('click', function(){
    const v = p2.type === 'text'; p2.type = v ? 'password' : 'text';
    this.textContent = v ? 'Tampilkan' : 'Sembunyikan';
  });

  // Password strength meter sederhana
  const meter = document.getElementById('meterFill');
  function score(s){
    let n = 0;
    if (s.length >= 6) n++;
    if (/[A-Z]/.test(s)) n++;
    if (/[a-z]/.test(s)) n++;
    if (/\d/.test(s)) n++;
    if (/[^A-Za-z0-9]/.test(s)) n++;
    return Math.min(n, 5);
  }
  function updateMeter(){
    const val = p1.value || '';
    const sc = score(val);            // 0 s.d. 5
    const pct = (sc / 5) * 100;       // persen
    meter.style.width = pct + '%';
  }
  p1.addEventListener('input', updateMeter);
  updateMeter();

  // Disable tombol bila form tidak valid
  const form = document.getElementById('formRegister');
  const btn = document.getElementById('btnSubmit');
  function setBtn(){ btn.disabled = !form.checkValidity(); }
  form.addEventListener('input', setBtn);
  setBtn();
</script>
</body>
</html>
