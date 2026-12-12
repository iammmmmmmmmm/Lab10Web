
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

    if ($db->deleteArticle($id)) {
        echo "<h2>Artikel berhasil dihapus!</h2>";
        echo "<a href='/lab10_php_oop/index.php/artikel'>Kembali ke Data Artikel</a>";
        return;
    } else {
        echo "<p>Gagal menghapus artikel.</p>";
    }
}

?>

<h2>Hapus Artikel</h2>

<p>Apakah kamu yakin ingin menghapus artikel berikut?</p>

<p><strong><?php echo htmlspecialchars($artikel['judul']); ?></strong></p>

<form method="POST">
    <button type="submit">Ya, Hapus Artikel</button>
    <a href="/lab10_php_oop/index.php/artikel">Batal</a>
</form>
