
<?php
session_start();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username == 'admin' && $password == 'admin123') {

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
</head>
<body>

<h1>CINEBOOK NELSI</h1>
<h2>Login Administrator</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<a href="../index.php">Kembali ke Beranda</a>

</body>
</html>
