
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Nama wajib diisi dan email harus valid.";
        } else {
            if ($db->insertUser($nama, $email)) {
                echo "<h3>Data berhasil ditambahkan!</h3>";
                echo "<a href='data_users.php'>Lihat Data User</a>";
            } else {
                echo "Gagal menambahkan data.";
            }
        }
    }

    $db->close();

} catch (RuntimeException $e) {
    echo $e->getMessage();
}

?>

<h2>Tambah Data User</h2>

<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <button type="submit">Simpan</button>
</form>
