
<?php
session_start();
include 'koneksi.php';

// Mengecek apakah admin sudah login
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] === true) {
    header("Location: dashboard.php");
    exit;
}

// Proses login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['status_login'] = true;
        $_SESSION['id_admin'] = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_admin'];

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Jelajah Jateng</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h1>Jelajah Jateng.</h1>

        <p class="login-subtitle">Sugeng Rawuh, Admin!</p>

        <p>
            Selamat datang kembali.
            Silakan masuk untuk mengelola katalog wisata Jawa Tengah.
        </p>

        <?php if (isset($pesan)) { ?>
            <div class="pesan-error">
                <?php echo $pesan; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit" name="login">
                Masuk
            </button>

        </form>

    </div>

</div>

</body>
</html>
