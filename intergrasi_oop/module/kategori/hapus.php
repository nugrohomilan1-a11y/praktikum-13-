
<?php

require_once __DIR__ . '/../../class/Database.php';

// Mengambil ID kategori dari URL
$id = $_GET['id'] ?? null;

// Memastikan ID berupa angka
if (!$id || !ctype_digit((string) $id)) {
    header("Location: /Lab10web_00P/intergrasi_oop/kategori/index");
    exit;
}

// Membuat koneksi database
$db = new Database();

// Menghapus kategori
$berhasil = $db->deleteKategori((int) $id);

// Menutup koneksi
$db->close();

// Kembali ke halaman daftar kategori
header("Location: /Lab10web_00P/intergrasi_oop/kategori/index");
exit;

?>
