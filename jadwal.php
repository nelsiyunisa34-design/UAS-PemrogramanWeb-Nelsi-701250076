
<?php
require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

$sql = "SELECT jadwal.*, film.judul
        FROM jadwal
        JOIN film ON jadwal.film_id = film.id
        ORDER BY tanggal, jam";

$stmt = $conn->prepare($sql);
$stmt->execute();

$jadwals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Bioskop</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Jadwal Tayang CINEBOOK NELSI</h1>

<?php foreach ($jadwals as $jadwal): ?>

    <div>
        <h3><?= htmlspecialchars($jadwal['judul']) ?></h3>

        <p>Tanggal: <?= htmlspecialchars($jadwal['tanggal']) ?></p>

        <p>Jam: <?= htmlspecialchars($jadwal['jam']) ?></p>

        <p>Studio: <?= htmlspecialchars($jadwal['studio']) ?></p>

        <p>Harga: Rp <?= number_format($jadwal['harga']) ?></p>
        <a href="pemesanan.php">Pesan Tiket</a>
    </div>

    <hr>

<?php endforeach; ?>

<a href="index.php">Kembali</a>

</body>
</html>
