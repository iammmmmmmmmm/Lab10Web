
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi database berhasil!</h2>";
    echo "PHP berhasil terhubung dengan MySQL.";

    $db->close();

} catch (RuntimeException $e) {
    echo "<h2>Koneksi database gagal!</h2>";
    echo $e->getMessage();
}

?>
