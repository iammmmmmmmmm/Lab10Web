
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    if (isset($_GET["id"])) {
        $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            echo "ID tidak valid.";
        } else {
            if ($db->deleteUser($id)) {
                echo "<h3>Data berhasil dihapus!</h3>";
            } else {
                echo "Gagal menghapus data.";
            }
        }
    } else {
        echo "ID pengguna belum diberikan.";
    }

    echo "<br><a href='data_users.php'>Kembali ke Data User</a>";

    $db->close();

} catch (RuntimeException $e) {
    echo $e->getMessage();
}

?>
