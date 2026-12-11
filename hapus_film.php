
<?php

require_once 'classes/Bioskop.php';

$bioskop = new Bioskop();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'] ?? '';

    if (ctype_digit((string)$id) && $id > 0) {

        $hasil = $bioskop->hapusFilm($id);

        if ($hasil) {
            header("Location: index.php");
            exit;
        }

    }
}

header("Location: index.php");
exit;

?>
