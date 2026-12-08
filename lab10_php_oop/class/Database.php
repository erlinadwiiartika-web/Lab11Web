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
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // --- USERS (Latihan 3) ---
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- ARTIKEL (Integrasi CRUD & Pengayaan) ---
    public function getAllArtikel()
    {
        $sql = "SELECT a.*, k.nama_kategori FROM artikel a LEFT JOIN kategori k ON a.kategori_id = k.id ORDER BY a.id DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $judul, $kategori_id, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("sisssi", $judul, $kategori_id, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- KATEGORI (Pengayaan D) ---
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id ASC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertKategori($nama_kategori)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama_kategori);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama_kategori)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ? WHERE id = ?");
        $stmt->bind_param("si", $nama_kategori, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


    // --- AUTENTIKASI & MANAJEMEN SESI (Praktikum 11) ---
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function close()

    {
        $this->conn->close();
    }
}
?>
