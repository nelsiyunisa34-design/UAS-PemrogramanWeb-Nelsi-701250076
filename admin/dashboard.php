
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';

$db = new Database();
$conn = $db->connect();

$jumlahFilm = $conn->query(
    "SELECT COUNT(*) FROM film"
)->fetchColumn();

$jumlahPesanan = $conn->query(
    "SELECT COUNT(*) FROM pemesanan"
)->fetchColumn();

$data = $conn->query(
    "SELECT pemesanan.*, film.judul
     FROM pemesanan
     JOIN jadwal ON pemesanan.jadwal_id = jadwal.id
     JOIN film ON jadwal.film_id = film.id
     ORDER BY pemesanan.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>

<h1>Dashboard Admin CINEBOOK</h1>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['admin']) ?>!</p>

<h3>Total Film: <?= $jumlahFilm ?></h3>
<h3>Total Pemesanan: <?= $jumlahPesanan ?></h3>

<hr>

<h2>Data Pemesanan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Film</th>
    <th>Jumlah Tiket</th>
    <th>Total Harga</th>
    <th>Status</th>
</tr>

<?php foreach ($data as $i => $p): ?>

<tr>
    <td><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($p['nama_pemesan']) ?></td>
    <td><?= htmlspecialchars($p['judul']) ?></td>
    <td><?= $p['jumlah_tiket'] ?></td>
    <td>Rp <?= number_format($p['total_harga']) ?></td>
    <td>
        <?php
        switch ($p['status']) {
            case 'Berhasil':
                echo "Pembayaran Berhasil";
                break;

            case 'Pending':
                echo "Menunggu Pembayaran";
                break;

            default:
                echo "Status Tidak Diketahui";
        }
        ?>
    </td>
</tr>

<?php endforeach; ?>

</table>

<br>

<a href="../index.php">Halaman Utama</a>
<br><br>

<a href="logout.php">Logout Admin</a>

</body>
</html>
