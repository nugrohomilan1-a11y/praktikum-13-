
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama dan email yang valid wajib diisi.";

    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama.";

    } else {

        try {

            $db = new Database();

            if ($db->findUserByEmail($email)) {

                $pesan = "Email sudah terdaftar.";

            } else {

                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $pesan = $db->registerUser(
                    $nama,
                    $email,
                    $hash
                )
                ? "Registrasi berhasil. Silakan login."
                : "Registrasi gagal.";

            }

            $db->close();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $pesan = "Terjadi kesalahan pada proses registrasi.";

        }
    }
}

?>

<h2>Registrasi Pengguna</h2>

<p>
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<form method="post">

    <label>Nama</label>
    <input type="text" name="nama" required>

    <br><br>

    <label>Email</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Password</label>
    <input type="password" name="password" minlength="8" required>

    <br><br>

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>

    <br><br>

    <button type="submit">Daftar</button>

</form>

<p>
    <a href="/Lab10web_00P/intergrasi_oop/auth/login">
        Sudah punya akun? Login
    </a>
</p>
