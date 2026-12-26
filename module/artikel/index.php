
<?php

echo "<h2>Data Artikel</h2>";

echo "<p>Daftar artikel yang tersimpan di database.</p>";

echo "<a href='/lab10_php_oop/index.php/artikel/tambah'>
    + Tambah Artikel
</a>";

echo "<br><br>";

?>

<div>
    <label for="keyword">Cari Artikel:</label>
    <input
        type="text"
        id="keyword"
        placeholder="Masukkan judul artikel..."
    >
</div>

<p id="status">Memuat artikel...</p>

<div id="article-list"></div>

<div id="pagination"></div>

<script src="/lab10_php_oop/assets/js/artikel-list.js"></script>
