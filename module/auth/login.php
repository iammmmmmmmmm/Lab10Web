
<?php

$db = new Database();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $user = $db->findUserByEmail($email);

    if ($user && password_verify($pass, $user['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role']
        ];

        header('Location: /lab10_php_oop/index.php/dashboard/index');
        exit;

    } else {
        $error = "Email atau password salah.";
    }
}
?>

<h2>Login Pengguna</h2>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Email</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<p>
    Belum punya akun?
    <a href="/lab10_php_oop/index.php/auth/register">
        Daftar di sini
    </a>
</p>
