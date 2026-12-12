
<?php
Auth::requireLogin();
$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$artikel = $db->getArticleById($id);

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan</h2>";
    echo "<a href='/lab10_php_oop/index.php/artikel'>Kembali</a>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);

    if ($judul !== '' && $isi !== '') {

        if ($db->updateArticle($id, $judul, $isi)) {
            echo "<h2>Artikel berhasil diubah!</h2>";
            echo "<a href='/lab10_php_oop/index.php/artikel'>Kembali ke Data Artikel</a>";
            return;
        } else {
            echo "<p>Gagal mengubah artikel.</p>";
        }

    } else {
        echo "<p>Judul dan isi artikel wajib diisi.</p>";
    }
}

?>

<h2>Edit Artikel</h2>

<form method="POST">

    <label>Judul Artikel</label><br>
    <input type="text" name="judul"
        value="<?php echo htmlspecialchars($artikel['judul']); ?>"
        required>

    <br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" required><?php
        echo htmlspecialchars($artikel['isi']);
    ?></textarea>

    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>
