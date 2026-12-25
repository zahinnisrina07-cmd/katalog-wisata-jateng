
<?php
session_start();
include 'koneksi.php';

// Mengecek status login
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

$pesan = "";

// Proses menyimpan data wisata
if (isset($_POST['simpan'])) {

    $nama_wisata = mysqli_real_escape_string($koneksi, $_POST['nama_wisata']);
    $kota = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $kontak = mysqli_real_escape_string($koneksi, $_POST['kontak']);
    $harga_tiket = mysqli_real_escape_string($koneksi, $_POST['harga_tiket']);
    $jam_operasional = mysqli_real_escape_string($koneksi, $_POST['jam_operasional']);

    $nama_gambar = "";

    // Proses upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $pesan = "Upload gambar gagal. Silakan coba lagi.";
        } else {
            $ekstensi = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {
                $pesan = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $pesan = "Ukuran gambar maksimal 2 MB.";
            } else {
                $nama_gambar = uniqid('wisata_', true) . '.' . $ekstensi;

                if (!move_uploaded_file($_FILES['gambar']['tmp_name'], 'gambar/' . $nama_gambar)) {
                    $pesan = "Gagal menyimpan gambar.";
                }
            }
        }
    }

    if ($pesan === "") {

        $query = mysqli_query($koneksi, "INSERT INTO wisata
            (nama_wisata, kota, kategori, deskripsi, alamat, kontak, harga_tiket, jam_operasional, gambar)
            VALUES
            ('$nama_wisata', '$kota', '$kategori', '$deskripsi', '$alamat', '$kontak', '$harga_tiket', '$jam_operasional', '$nama_gambar')");

        if ($query) {
            echo "<script>
                alert('Data wisata berhasil ditambahkan!');
                window.location='dashboard.php';
            </script>";
            exit;
        } else {
            if ($nama_gambar !== "" && file_exists('gambar/' . $nama_gambar)) {
                unlink('gambar/' . $nama_gambar);
            }

            $pesan = "Gagal menambahkan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Wisata | Jelajah Jateng</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">
    <div class="login-box">

        <h1>Jelajah Jateng.</h1>
        <p class="login-subtitle">Tambah Destinasi Wisata</p>

        <?php if ($pesan !== "") { ?>
            <p class="pesan-error">
                <?php echo htmlspecialchars($pesan); ?>
            </p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Nama Wisata</label>
            <input type="text" name="nama_wisata" required>

            <label>Kota / Kabupaten</label>
            <input type="text" name="kota" required>

            <label>Kategori Experience</label>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Alam">Alam</option>
                <option value="Pantai">Pantai</option>
                <option value="Keluarga">Keluarga</option>
                <option value="Budaya">Budaya</option>
                <option value="Sejarah">Sejarah</option>
            </select>

            <label>Deskripsi Wisata</label>
            <textarea name="deskripsi"></textarea>

            <label>Alamat Lengkap</label>
            <textarea name="alamat"></textarea>

            <label>Kontak Wisata (Opsional)</label>
            <input type="text" name="kontak" placeholder="Jika tersedia">

            <label>Estimasi Harga Tiket</label>
            <input type="text" name="harga_tiket" placeholder="Contoh: 50000" required>

            <label>Jam Operasional</label>
            <input type="text" name="jam_operasional" placeholder="Contoh: 08.00 - 17.00" required>

            <label>Foto Wisata</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

            <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

            <button type="submit" name="simpan">
                Simpan Wisata
            </button>

        </form>

        <p>
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </p>

    </div>
</div>

</body>
</html>
