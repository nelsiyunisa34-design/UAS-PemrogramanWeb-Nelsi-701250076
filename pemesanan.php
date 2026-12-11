
<?php
require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

$pesan = "";
$berhasil = false;
$total = 0;
$nomorPesanan = null;

// Mengambil jadwal film
$sql = "SELECT jadwal.*, film.judul
        FROM jadwal
        JOIN film ON jadwal.film_id = film.id
        ORDER BY jadwal.tanggal, jadwal.jam";

$stmt = $conn->prepare($sql);
$stmt->execute();
$jadwals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Proses pemesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama_pemesan'] ?? '');
    $jadwal_id = $_POST['jadwal_id'] ?? '';
    $jumlah = $_POST['jumlah_tiket'] ?? '';
    $kursi = trim($_POST['kursi'] ?? '');

    $daftarKursi = array_filter(
        array_map('trim', explode(',', $kursi))
    );

    if ($nama == '' || $kursi == '') {
        $pesan = "Semua data wajib diisi!";
    } elseif (!ctype_digit((string)$jadwal_id) ||
              !ctype_digit((string)$jumlah) ||
              $jumlah < 1 || $jumlah > 10) {
        $pesan = "Pilihan jadwal atau jumlah tiket tidak valid!";
    } elseif (count($daftarKursi) != $jumlah ||
              count(array_unique($daftarKursi)) != $jumlah) {
        $pesan = "Jumlah kursi harus sesuai jumlah tiket dan tidak boleh duplikat!";
    } else {

        $cek = $conn->prepare(
            "SELECT harga FROM jadwal WHERE id = ?"
        );

        $cek->execute([$jadwal_id]);
        $jadwal = $cek->fetch(PDO::FETCH_ASSOC);

        if (!$jadwal) {
            $pesan = "Jadwal tidak ditemukan!";
        } else {

            $total = $jadwal['harga'] * $jumlah;

            $sql = "INSERT INTO pemesanan
                    (jadwal_id, nama_pemesan, jumlah_tiket,
                     kursi, total_harga)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $jadwal_id,
                $nama,
                $jumlah,
                implode(', ', $daftarKursi),
                $total
            ]);

            $nomorPesanan = $conn->lastInsertId();
            $berhasil = true;
            $pesan = "Pemesanan berhasil!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Tiket</title>
</head>
<body>

<h1>CINEBOOK NELSI</h1>
<h2>Form Pemesanan Tiket</h2>

<?php if ($pesan != ''): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<?php if ($berhasil): ?>

    <h2>Tiket Berhasil Dipesan!</h2>
    <p>Nomor Pesanan: <?= $nomorPesanan ?></p>
    <p>Nama: <?= htmlspecialchars($nama) ?></p>
    <p>Jumlah Tiket: <?= $jumlah ?></p>
    <p>Kursi: <?= htmlspecialchars(implode(', ', $daftarKursi)) ?></p>
    <p>Total Harga: Rp <?= number_format($total) ?></p>

    <a href="index.php">Kembali ke Beranda</a>

<?php else: ?>

<form method="POST">

    <label>Nama Pemesan</label><br>
    <input type="text" name="nama_pemesan" required>
    <br><br>

    <label>Pilih Jadwal Film</label><br>

    <select name="jadwal_id" required>
        <option value="">-- Pilih Jadwal --</option>

        <?php foreach ($jadwals as $j): ?>
            <option value="<?= $j['id'] ?>">
                <?= htmlspecialchars($j['judul']) ?>
                - <?= $j['tanggal'] ?>
                - <?= $j['jam'] ?>
                - Rp <?= number_format($j['harga']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <br><br>

    <label>Jumlah Tiket (Maksimal 10)</label><br>
    <input type="number" name="jumlah_tiket"
           min="1" max="10" required>

    <br><br>

    <label>Pilih Kursi</label><br>
    <input type="text" name="kursi"
           placeholder="Contoh: A1, A2" required>

    <p>Gunakan koma untuk memisahkan kursi.</p>

    <button type="submit">Pesan Tiket</button>

</form>

<?php endif; ?>

</body>
</html>
