
<?php
require_once 'classes/Bioskop.php';

$bioskop = new Bioskop();
$films = $bioskop->tampilFilm();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CINEBOOK NELSI</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
    <!-- Halaman utama website CINEBOOK NELSI -->

    <h1>CINEBOOK NELSI</h1>
    <h2>Daftar Film Bioskop</h2>
    <form method="GET" action="">
    <input type="text" name="cari" placeholder="Cari judul film...">
    <button type="submit">Cari</button>
</form>

<br>

    <a href="tambah_film.php">+ Tambah Film</a>
    <br><br>
<a href="jadwal.php">Lihat Jadwal Film</a>
<br><br>
<a href="riwayat.php">Riwayat Pemesanan</a>

    <hr>

    <?php if (count($films) > 0): ?>

        <?php foreach ($films as $film): ?>

            <div class="film-card">
                <img src="assets/images/<?= htmlspecialchars($film['poster'] ?? 'interstellar.jpg') ?>"
     alt="Poster <?= htmlspecialchars($film['judul']) ?>"
     class="poster-film">
                <h3>
                    <?= htmlspecialchars($film['judul']) ?>
                </h3>

                <p>Genre: <?= htmlspecialchars($film['genre']) ?></p>
                <p>Durasi: <?= htmlspecialchars($film['durasi']) ?> menit</p>

                <p>
                    <?= htmlspecialchars($film['sinopsis'] ?? '') ?>
                </p>

                <a href="edit_film.php?id=<?= $film['id'] ?>">
                    Edit Film
                </a>

                <form action="hapus_film.php" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus film ini?');">

                    <input type="hidden" name="id"
                           value="<?= $film['id'] ?>">

                    <button type="submit">Hapus Film</button>
                </form>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada film tersedia.</p>

    <?php endif; ?>

</body>
</html>

