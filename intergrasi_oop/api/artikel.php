
<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

// Fungsi untuk menghasilkan respons JSON
function responseJSON($success, $message, $data = null, $status = 200)
{
    http_response_code($status);

    $response = [
        'success' => $success,
        'message' => $message
    ];

    if ($data !== null) {
        $response['data'] = $data;
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {

    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    // =========================
    // GET: Mengambil artikel
    // =========================

    if ($method === 'GET') {

        // Jika parameter ID tersedia
        if (isset($_GET['id'])) {

            $id = filter_var(
                $_GET['id'],
                FILTER_VALIDATE_INT
            );

            // Validasi ID
            if ($id === false || $id < 1) {
                responseJSON(false, 'ID tidak valid', null, 400);
            }

            // Mengambil artikel berdasarkan ID
            $artikel = $db->getArtikel($id);

            if (!$artikel) {
                responseJSON(false, 'Artikel tidak ditemukan', null, 404);
            }

            responseJSON(true, 'Data artikel ditemukan', $artikel);
        }

        // Mengambil semua artikel
        $data = $db->getAllArtikel();

        responseJSON(true, 'Data artikel berhasil diambil', $data);
    }

    // =========================
    // POST, PUT, PATCH, DELETE
    // Wajib login
    // =========================

    if (!isset($_SESSION['user'])) {
        responseJSON(false, 'Silakan login terlebih dahulu', null, 401);
    }

    // Membaca data JSON
    $input = json_decode(file_get_contents('php://input'), true);

    if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {

        if (!is_array($input)) {
            responseJSON(false, 'Format JSON tidak valid', null, 400);
        }
    }

    // =========================
    // POST: Tambah artikel
    // =========================

    if ($method === 'POST') {

        $judul = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $status = trim($input['status'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (
            $judul === '' ||
            $kategori === '' ||
            $status === '' ||
            $isi === ''
        ) {
            responseJSON(false, 'Semua data wajib diisi', null, 400);
        }

        if (!$db->insertArtikel($judul, $kategori, $status, $isi)) {
            responseJSON(false, 'Gagal menambahkan artikel', null, 500);
        }

        responseJSON(true, 'Artikel berhasil ditambahkan', null, 201);
    }

    // =========================
    // PUT dan PATCH
    // Mengubah artikel
    // =========================

    if ($method === 'PUT' || $method === 'PATCH') {

        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id < 1) {
            responseJSON(false, 'ID tidak valid', null, 400);
        }

        $artikel = $db->getArtikel($id);

        if (!$artikel) {
            responseJSON(false, 'Artikel tidak ditemukan', null, 404);
        }

        // PUT mengganti seluruh data
        if ($method === 'PUT') {

            $judul = trim($input['judul'] ?? '');
            $kategori = trim($input['kategori'] ?? '');
            $status = trim($input['status'] ?? '');
            $isi = trim($input['isi'] ?? '');

        } else {

            // PATCH hanya mengganti data yang dikirim
            $judul = trim($input['judul'] ?? $artikel['judul']);
            $kategori = trim($input['kategori'] ?? $artikel['kategori']);
            $status = trim($input['status'] ?? $artikel['status']);
            $isi = trim($input['isi'] ?? $artikel['isi']);

        }

        if (
            $judul === '' ||
            $kategori === '' ||
            $status === '' ||
            $isi === ''
        ) {
            responseJSON(false, 'Semua data wajib diisi', null, 400);
        }

        if (!$db->updateArtikel(
            $id,
            $judul,
            $kategori,
            $status,
            $isi
        )) {
            responseJSON(false, 'Gagal mengubah artikel', null, 500);
        }

        responseJSON(true, 'Artikel berhasil diperbarui');
    }

    // =========================
    // DELETE: Hapus artikel
    // =========================

    if ($method === 'DELETE') {

        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id < 1) {
            responseJSON(false, 'ID tidak valid', null, 400);
        }

        $artikel = $db->getArtikel($id);

        if (!$artikel) {
            responseJSON(false, 'Artikel tidak ditemukan', null, 404);
        }

        if (!$db->deleteArtikel($id)) {
            responseJSON(false, 'Gagal menghapus artikel', null, 500);
        }

        responseJSON(true, 'Artikel berhasil dihapus');
    }

    // =========================
    // METHOD TIDAK DIDUKUNG
    // =========================

    responseJSON(false, 'Method tidak diizinkan', null, 405);

} catch (Throwable $e) {

    error_log($e->getMessage());

    responseJSON(false, 'Terjadi kesalahan pada server', null, 500);
}

?>
