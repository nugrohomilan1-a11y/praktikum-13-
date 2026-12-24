
<?php

// Mengambil data pengguna dari session
$user = Auth::user();

?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
</p>

<p>
    Email:
    <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<hr>

<h3>Selamat datang di Aplikasi Modular PHP</h3>

<p>
    Anda berhasil login ke dalam aplikasi.
</p>

<a href="/Lab10web_00P/intergrasi_oop/auth/logout">
    Logout
</a>
