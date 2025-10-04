<?php
function sanitize(string $str): string {
    return trim($str);
}

function validate_register(string $username, string $email = null, string $password, string $confirm): array {
    $errors = [];
    if ($username === '' || strlen($username) < 3) $errors['username'] = 'Username minimal 3 karakter.';
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
    if (strlen($password) < 6) $errors['password'] = 'Password minimal 6 karakter.';
    if ($password !== $confirm) $errors['confirm'] = 'Konfirmasi password tidak sama.';
    return $errors;
}

function validate_login(string $username, string $password): array {
    $errors = [];
    if ($username === '') $errors['username'] = 'Username wajib diisi.';
    if ($password === '') $errors['password'] = 'Password wajib diisi.';
    return $errors;
}
