
<?php

// Memulai session
session_start();

ob_start();

// Memanggil class
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan module dan page
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [

    // Route Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    
    // Route Kategori
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",

    // Route Autentikasi
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Route Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"



];

$routeKey = $module . "/" . $page;

// Route yang hanya bisa diakses setelah login
$protectedRoutes = [

    "dashboard/index",

    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",

    "kategori/tambah",
    "kategori/ubah"

];

// Memeriksa status login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Menampilkan header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";

}

// Menampilkan footer
include __DIR__ . "/template/footer.php";

ob_end_flush();

?>
