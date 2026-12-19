
<?php

session_start();

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

// Membuat koneksi database
try {
    $db = new Database();
} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
    exit;
}

// GET: Mengambil daftar artikel
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    try {
        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengambil data artikel'
        ]);
    }

    $db->close();
    exit;
}

// POST: Menambahkan artikel
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pemeriksaan login
    if (!isset($_SESSION['user'])) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);

        $db->close();
        exit;
    }

    // Membaca data JSON
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);

        $db->close();
        exit;
    }

    $judul = trim($input['judul'] ?? '');
    $isi = trim($input['isi'] ?? '');

    // Validasi data
    if ($judul === '' || $isi === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Judul dan isi wajib diisi'
        ]);

        $db->close();
        exit;
    }

    // Menyimpan artikel
    try {
        $berhasil = $db->insertArticle($judul, $isi);

        if ($berhasil) {
            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server'
        ]);
    }

    $db->close();
    exit;
}

// Method selain GET dan POST
http_response_code(405);

echo json_encode([
    'success' => false,
    'message' => 'Method tidak diizinkan'
]);

$db->close();

?>
