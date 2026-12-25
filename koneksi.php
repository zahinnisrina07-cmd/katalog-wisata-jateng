
<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "jelajah_jateng");

// Mengecek koneksi database
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
