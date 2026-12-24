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

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
public function getAllArticles()
{
    $result = $this->conn->query(
        "SELECT id, judul, isi, created_at FROM artikel"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}
public function insertArticle($judul, $isi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $judul, $isi);

    return $stmt->execute();
}
public function getArticleById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT id, judul, isi FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc();
}
public function updateArticle($id, $judul, $isi)
{
    $stmt = $this->conn->prepare(
        "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $judul, $isi, $id);

    return $stmt->execute();
}
public function deleteArticle($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}
public function getPaginatedArticles($limit, $offset, $search = '')
{
    $keyword = '%' . $search . '%';

    $stmt = $this->conn->prepare(
        "SELECT id, judul, isi, created_at
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param("ssii", $keyword, $keyword, $limit, $offset);
    $stmt->execute();

    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

public function countArticles($search = '')
{
    $keyword = '%' . $search . '%';

    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?"
    );

    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    return (int) $row['total'];
}
    public function close()
    {
        $this->conn->close();
    }
}

?>