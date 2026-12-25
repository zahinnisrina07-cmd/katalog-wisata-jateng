
<?php
session_start();
include 'koneksi.php';

// Mengecek login admin
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengecek ID wisata
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

// Memastikan wisata tersedia
$cek_wisata = mysqli_prepare(
    $koneksi,
    "SELECT id_wisata FROM wisata WHERE id_wisata = ?"
);

mysqli_stmt_bind_param($cek_wisata, "i", $id);
mysqli_stmt_execute($cek_wisata);

$hasil_wisata = mysqli_stmt_get_result($cek_wisata);

if (mysqli_num_rows($hasil_wisata) === 0) {
    header("Location: dashboard.php");
    exit;
}

// Mengecek apakah wisata sudah ada di koleksi
$cek_koleksi = mysqli_prepare(
    $koneksi,
    "SELECT id_koleksi FROM koleksi WHERE id_wisata = ?"
);

mysqli_stmt_bind_param($cek_koleksi, "i", $id);
mysqli_stmt_execute($cek_koleksi);

$hasil_koleksi = mysqli_stmt_get_result($cek_koleksi);

if (mysqli_num_rows($hasil_koleksi) > 0) {

    // Jika sudah ada, hapus dari koleksi
    $hapus = mysqli_prepare(
        $koneksi,
        "DELETE FROM koleksi WHERE id_wisata = ?"
    );

    mysqli_stmt_bind_param($hapus, "i", $id);
    mysqli_stmt_execute($hapus);

} else {

    // Jika belum ada, tambahkan ke koleksi
    $tambah = mysqli_prepare(
        $koneksi,
        "INSERT INTO koleksi (id_wisata) VALUES (?)"
    );

    mysqli_stmt_bind_param($tambah, "i", $id);
    mysqli_stmt_execute($tambah);
}

// Kembali ke katalog
header("Location: dashboard.php");
exit;
?>
