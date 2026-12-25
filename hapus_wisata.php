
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

// Mengambil nama gambar wisata
$query_gambar = mysqli_prepare($koneksi, "SELECT gambar FROM wisata WHERE id_wisata = ?");
mysqli_stmt_bind_param($query_gambar, "i", $id);
mysqli_stmt_execute($query_gambar);
$result = mysqli_stmt_get_result($query_gambar);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

// Menghapus data wisata
$query_hapus = mysqli_prepare($koneksi, "DELETE FROM wisata WHERE id_wisata = ?");
mysqli_stmt_bind_param($query_hapus, "i", $id);

if (mysqli_stmt_execute($query_hapus)) {

    // Mengecek apakah gambar masih digunakan data wisata lain
    $gambar = $data['gambar'];

    if (!empty($gambar)) {
        $cek_gambar = mysqli_prepare(
            $koneksi,
            "SELECT COUNT(*) AS jumlah FROM wisata WHERE gambar = ?"
        );

        mysqli_stmt_bind_param($cek_gambar, "s", $gambar);
        mysqli_stmt_execute($cek_gambar);

        $hasil = mysqli_stmt_get_result($cek_gambar);
        $jumlah = mysqli_fetch_assoc($hasil);

        // Menghapus file gambar jika tidak digunakan lagi
        if ($jumlah['jumlah'] == 0 && file_exists("gambar/" . $gambar)) {
            unlink("gambar/" . $gambar);
        }
    }

    header("Location: dashboard.php?pesan=hapus_berhasil");
    exit;

} else {
    echo "Gagal menghapus data wisata: " . mysqli_error($koneksi);
}
?>
