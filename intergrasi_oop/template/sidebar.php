
<nav>

    <h3>Menu</h3>

    <?php if (Auth::check()): ?>

        <?php $user = Auth::user(); ?>

        <p>
            Selamat datang,
            <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>
        </p>

        <a href="/Lab10web_00P/intergrasi_oop/dashboard/index">
            Dashboard
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/artikel/index">
            Daftar Artikel
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/artikel/tambah">
            Tambah Artikel
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/kategori/index">
            Daftar Kategori
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/kategori/tambah">
            Tambah Kategori
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/auth/logout">
            Logout
        </a>

    <?php else: ?>

        <a href="/Lab10web_00P/intergrasi_oop/artikel/index">
            Daftar Artikel
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/kategori/index">
            Daftar Kategori
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/auth/login">
            Login
        </a>

        <a href="/Lab10web_00P/intergrasi_oop/auth/register">
            Registrasi
        </a>

    <?php endif; ?>

</nav>
