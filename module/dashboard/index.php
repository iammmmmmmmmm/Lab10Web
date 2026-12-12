
<?php

Auth::requireLogin();

// Contoh pemeriksaan role admin

$user = Auth::user();

?>

<h2>Dashboard Pengguna</h2>

<p>
    Selamat datang,
    <strong>
        <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8'); ?>
    </strong>
</p>

<p>Login berhasil!</p>

<p>
    Email:
    <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>
</p>

<a href="/lab10_php_oop/index.php/auth/logout">
    Logout
</a>
