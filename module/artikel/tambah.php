
<?php
Auth::requireLogin();
$db = new Database();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        if ($db->insertArticle($judul, $isi)) {
            $pesan = "Artikel berhasil ditambahkan!";
        } else {
            $pesan = "Artikel gagal ditambahkan.";
        }
    }
}
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Judul Artikel</label><br>
        <input type="text" name="judul" required>
    </p>

    <p>
        <label>Isi Artikel</label><br>
        <textarea name="isi" rows="6" required></textarea>
    </p>

    <button type="submit">Simpan Artikel</button>
    <a href="/lab10_php_oop/index.php/artikel/index">Kembali</a>
</form>
