
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // =========================
    // FUNGSI ARTIKEL
    // =========================

    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT * FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, isi)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $judul, $kategori, $status, $isi);

        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel
             SET judul = ?, kategori = ?, status = ?, isi = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssi",
            $judul,
            $kategori,
            $status,
            $isi,
            $id
        );

        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // =========================
    // FUNGSI KATEGORI
    // =========================

    public function getAllKategori()
    {
        $result = $this->conn->query(
            "SELECT * FROM kategori ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategori($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM kategori WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO kategori (nama) VALUES (?)"
        );

        $stmt->bind_param("s", $nama);

        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare(
            "UPDATE kategori SET nama = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $nama, $id);

        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM kategori WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // =========================
    // FUNGSI USER
    // =========================

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }

    // =========================
    // MENUTUP KONEKSI
    // =========================

    public function close()
    {
        $this->conn->close();
    }
}

?>
