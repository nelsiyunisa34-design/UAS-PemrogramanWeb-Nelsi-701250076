
<?php

require_once __DIR__ . '/../config/database.php';

class Bioskop {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Mengambil semua data film
    public function tampilFilm() {
        $sql = "SELECT * FROM film ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menambahkan film baru
    public function tambahFilm($judul, $genre, $durasi, $sinopsis) {
        $sql = "INSERT INTO film
                (judul, genre, durasi, sinopsis)
                VALUES (:judul, :genre, :durasi, :sinopsis)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':judul' => $judul,
            ':genre' => $genre,
            ':durasi' => $durasi,
            ':sinopsis' => $sinopsis
        ]);
    }


    // Mengubah data film
    public function editFilm($id, $judul, $genre, $durasi, $sinopsis) {

        $sql = "UPDATE film SET
                judul = :judul,
                genre = :genre,
                durasi = :durasi,
                sinopsis = :sinopsis
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':judul' => $judul,
            ':genre' => $genre,
            ':durasi' => $durasi,
            ':sinopsis' => $sinopsis
        ]);
    }

    // Menghapus data film
    public function hapusFilm($id) {

        $sql = "DELETE FROM film WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
