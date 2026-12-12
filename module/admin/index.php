
<?php

Auth::requireRole('admin');

$user = Auth::user();

?>

<h2>Halaman Administrator</h2>

<p>
    Selamat datang, 
    <strong>
        <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8'); ?>
    </strong>
</p>

<p>Anda berhasil masuk sebagai Administrator.</p>

<p>
    Email:
    <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>
</p>

<a href="/lab10_php_oop/index.php/dashboard/index">
    Kembali ke Dashboard
</a>
<br><br>

<a href="/lab10_php_oop/index.php/auth/logout">
    Logout
</a>
