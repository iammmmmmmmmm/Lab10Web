
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$tanggal = $_POST["tanggal_lahir"] ?? "";
$password = $_POST["pass"] ?? "";
$jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = trim($_POST["alamat"] ?? "");

$errors = [];

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email tidak valid.";
}

if (!is_array($hobi)) {
    $hobi = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Form Mahasiswa</title>
</head>
<body>

<h2>Hasil Data Mahasiswa</h2>

<?php if (!empty($errors)): ?>

    <h3>Terjadi Kesalahan:</h3>

    <?php foreach ($errors as $error): ?>
        <p><?= e($error) ?></p>
    <?php endforeach; ?>

    <a href="form_input.php">Kembali ke Form</a>

<?php else: ?>

    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <p>Tanggal Lahir: <?= e($tanggal) ?></p>
    <p>Jenis Kelamin: <?= e($jenis_kelamin) ?></p>
    <p>Agama: <?= e($agama) ?></p>
    <p>Hobi: <?= e(implode(", ", $hobi)) ?></p>
    <p>Alamat: <?= nl2br(e($alamat)) ?></p>

    <p>Data berhasil diterima!</p>

    <a href="form_input.php">Kembali ke Form</a>

<?php endif; ?>

</body>
</html>
