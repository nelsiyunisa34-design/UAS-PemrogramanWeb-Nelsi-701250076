
<?php
require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

$sql = "SELECT
            pemesanan.*,
            film.judul,
            jadwal.tanggal,
            jadwal.jam,
            jadwal.studio
        FROM pemesanan
        JOIN jadwal ON pemesanan.jadwal_id = jadwal.id
        JOIN film ON jadwal.film_id = film.id
        ORDER BY pemesanan.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>CINEBOOK NELSI</h1>
<h2>Riwayat Pemesanan Tiket</h2>

<?php if (count($data) > 0): ?>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Pemesan</th>
        <th>Film</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Studio</th>
        <th>Jumlah Tiket</th>
        <th>Kursi</th>
        <th>Total Harga</th>
    </tr>

    <?php $no = 1; ?>

    <?php foreach ($data as $p): ?>

    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['nama_pemesan']) ?></td>
        <td><?= htmlspecialchars($p['judul']) ?></td>
        <td><?= htmlspecialchars($p['tanggal']) ?></td>
        <td><?= htmlspecialchars($p['jam']) ?></td>
        <td><?= htmlspecialchars($p['studio']) ?></td>
        <td><?= $p['jumlah_tiket'] ?></td>
        <td><?= htmlspecialchars($p['kursi']) ?></td>
        <td>Rp <?= number_format($p['total_harga']) ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<?php else: ?>

<p>Belum ada riwayat pemesanan.</p>

<?php endif; ?>

<br>
<a href="index.php">Kembali ke Beranda</a>

</body>
</html>
