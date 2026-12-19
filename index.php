
<?php

session_start();

// Memanggil class
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Menentukan halaman
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar halaman
$routes = [

    // Autentikasi
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    // Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    // Admin
    "admin/index" => __DIR__ . "/module/admin/index.php"

];

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/index"
];

// Pemeriksaan hak akses
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memproses logout sebelum HTML ditampilkan
if ($routeKey === "auth/logout") {
    require $routes[$routeKey];
    exit;
}

// Memanggil header
include __DIR__ . "/template/header.php";

// Menjalankan halaman
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil footer
include __DIR__ . "/template/footer.php";

?>
