
<?php

$db = new Database();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    try {

        if (empty($nama) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Nama atau email tidak valid.");
        }

        if (strlen($pass) < 8 || $pass !== $confirm_pass) {
            throw new Exception("Password minimal 8 karakter dan harus cocok.");
        }

        if ($db->findUserByEmail($email)) {
            throw new Exception("Email sudah terdaftar.");
        }

        if ($db->registerUser($nama, $email, $pass)) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            throw new Exception("Registrasi gagal.");
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

?>

<h2>Registrasi Pengguna</h2>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;">
        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>

<form method="POST">
    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <label>Konfirmasi Password</label><br>
    <input type="password" name="confirm_password" minlength="8" required><br><br>

    <button type="submit">Daftar</button>
</form>

<p>
    Sudah punya akun?
    <a href="/lab10_php_oop/index.php/auth/login">Login di sini</a>
</p>
