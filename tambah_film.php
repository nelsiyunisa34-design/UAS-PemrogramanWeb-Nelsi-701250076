
<?php

require_once 'classes/Bioskop.php';

$bioskop = new Bioskop();
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = trim($_POST['judul']);
    $genre = trim($_POST['genre']);
    $durasi = $_POST['durasi'];
    $sinopsis = trim($_POST['sinopsis']);

    if (empty($judul) || empty($genre) || empty($durasi)) {
        $pesan = "Semua data wajib diisi!";
    } elseif (!is_numeric($durasi) || $durasi <= 0) {
        $pesan = "Durasi harus berupa angka lebih dari 0!";
    } else {

        $hasil = $bioskop->tambahFilm(
            $judul,
            $genre,
            $durasi,
            $sinopsis
        );

        if ($hasil) {
            $pesan = "Film berhasil ditambahkan!";
        } else {
            $pesan = "Film gagal ditambahkan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Film</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Tambah Film Bioskop</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">

    <label>Judul Film</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Genre</label><br>
    <input type="text" name="genre" required><br><br>

    <label>Durasi (Menit)</label><br>
    <input type="number" name="durasi" required><br><br>

    <label>Sinopsis</label><br>
    <textarea name="sinopsis"></textarea><br><br>

    <button type="submit">Simpan Film</button>

</form>

<br>

<a href="index.php">Kembali ke Halaman Utama</a>

</body>
</html>
