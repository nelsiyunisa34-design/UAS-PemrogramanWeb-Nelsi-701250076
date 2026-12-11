

<?php
require_once 'config/database.php';
require_once 'classes/Bioskop.php';

$bioskop = new Bioskop();
$conn = (new Database())->connect();

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    die("ID film tidak valid.");
}

$stmt = $conn->prepare("SELECT * FROM film WHERE id = ?");
$stmt->execute([$id]);
$film = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$film) {
    die("Film tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $hasil = $bioskop->editFilm(
        $id,
        trim($_POST['judul']),
        trim($_POST['genre']),
        $_POST['durasi'],
        trim($_POST['sinopsis'])
    );

    if ($hasil) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Film</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<h1>CINEBOOK NELSI</h1>
<h2>Edit Film</h2>

<form method="POST">
    Judul:
    <input type="text" name="judul"
    value="<?= htmlspecialchars($film['judul']) ?>" required>
    <br><br>

    Genre:
    <input type="text" name="genre"
    value="<?= htmlspecialchars($film['genre']) ?>" required>
    <br><br>

    Durasi:
    <input type="number" name="durasi"
    value="<?= htmlspecialchars($film['durasi']) ?>" required>
    <br><br>

    Sinopsis:
    <textarea name="sinopsis"><?= htmlspecialchars($film['sinopsis'] ?? '') ?></textarea>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>
