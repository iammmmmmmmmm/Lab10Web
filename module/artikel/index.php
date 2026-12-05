
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$data = $db->getAllArticles();

echo "<h2>Data Artikel</h2>";

echo "<p>Daftar artikel yang tersimpan di database.</p>";

echo "<a href='/lab10_php_oop/index.php/artikel/tambah'>
    + Tambah Artikel
</a>";

echo "<br><br>";

echo "<table border='1' cellpadding='10' cellspacing='0'>";

echo "<tr>
        <th>No</th>
        <th>Judul</th>
        <th>Isi Artikel</th>
        <th>Aksi</th>
      </tr>";

$no = 1;

foreach ($data as $artikel) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($artikel['judul']) . "</td>";
    echo "<td>" . htmlspecialchars($artikel['isi']) . "</td>";
    echo "<td>
        <a href='/lab10_php_oop/index.php/artikel/ubah?id=" . $artikel['id'] . "'>Edit</a>
        |
        <a href='/lab10_php_oop/index.php/artikel/hapus?id=" . $artikel['id'] . "'>Hapus</a>
    </td>";
    echo "</tr>";
}

echo "</table>";

?>
