
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        $db = new Database();

        $user = $db->findUserByEmail($email);

        if ($user && password_verify(
            $password,
            $user["password_hash"]
        )) {

            // Memperbarui session ID
            session_regenerate_id(true);

            // Menyimpan data pengguna ke session
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            // Menuju dashboard
            header(
                "Location: /Lab10web_00P/intergrasi_oop/dashboard/index"
            );
            exit;

        } else {

            $pesan = "Email atau password tidak sesuai.";

        }

        $db->close();

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $pesan = "Terjadi kesalahan saat login.";

    }
}

?>

<h2>Login Pengguna</h2>

<p>
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<form method="post">

    <label>Email</label>
    <input
        type="email"
        name="email"
        required
    >

    <br><br>

    <label>Password</label>
    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <button type="submit">Login</button>

</form>

<p>
    <a href="/Lab10web_00P/intergrasi_oop/auth/register">
        Belum punya akun? Registrasi
    </a>
</p>
