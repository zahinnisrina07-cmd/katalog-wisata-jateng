
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_prepare($koneksi, "SELECT * FROM wisata WHERE id_wisata = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$wisata = mysqli_fetch_assoc($result);

if (!$wisata) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_wisata']);
    $kota = trim($_POST['kota']);
    $kategori = trim($_POST['kategori']);
    $deskripsi = trim($_POST['deskripsi']);
    $alamat = trim($_POST['alamat']);
    $kontak = trim($_POST['kontak']);
    $harga = trim($_POST['harga_tiket']);
    $jam = trim($_POST['jam_operasional']);

    $kategori_diizinkan = ['Alam', 'Pantai', 'Keluarga', 'Budaya', 'Sejarah'];

    if (!in_array($kategori, $kategori_diizinkan, true)) {
        $pesan = "Kategori wisata tidak valid.";
    }

    $gambar = $wisata['gambar'];

    if ($pesan === "" && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $pesan = "Foto gagal diunggah.";

        } else {
            $ekstensi = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $format_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $format_diizinkan, true)) {
                $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP.";

            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $pesan = "Ukuran foto maksimal 2 MB.";

            } else {
                $nama_file = uniqid('wisata_', true) . '.' . $ekstensi;

                if (move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/" . $nama_file)) {
                    $gambar = $nama_file;
                } else {
                    $pesan = "Foto gagal disimpan.";
                }
            }
        }
    }

    if ($pesan === "") {

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE wisata SET
            nama_wisata = ?,
            kota = ?,
            kategori = ?,
            deskripsi = ?,
            alamat = ?,
            kontak = ?,
            harga_tiket = ?,
            jam_operasional = ?,
            gambar = ?
            WHERE id_wisata = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssssssssi",
            $nama,
            $kota,
            $kategori,
            $deskripsi,
            $alamat,
            $kontak,
            $harga,
            $jam,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($update)) {

            if ($gambar !== $wisata['gambar'] && !empty($wisata['gambar'])) {

                $cek = mysqli_prepare(
                    $koneksi,
                    "SELECT COUNT(*) AS jumlah FROM wisata WHERE gambar = ?"
                );

                mysqli_stmt_bind_param($cek, "s", $wisata['gambar']);
                mysqli_stmt_execute($cek);

                $hasil = mysqli_stmt_get_result($cek);
                $jumlah = mysqli_fetch_assoc($hasil);

                if ($jumlah['jumlah'] == 0 && file_exists("gambar/" . $wisata['gambar'])) {
                    unlink("gambar/" . $wisata['gambar']);
                }
            }

            header("Location: dashboard.php");
            exit;

        } else {
            $pesan = "Data wisata gagal diperbarui.";

            if ($gambar !== $wisata['gambar'] && file_exists("gambar/" . $gambar)) {
                unlink("gambar/" . $gambar);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Wisata | Jelajah Jateng</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="header">
    <div class="logo">
        <h2>Jelajah Jateng.</h2>
    </div>

    <div class="header-menu">
        <a href="dashboard.php" class="telusuri">Kembali ke Katalog</a>
        <span class="admin-name">Admin</span>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</header>

<section class="hero">
    <h1>JATENG GAYENG!</h1>
    <p>Pesona Jawa Tengah, selalu bikin kangen.</p>
</section>

<main class="detail-container">

    <section class="detail-informasi">

        <h2>Edit Data Wisata</h2>
        <p>Perbarui informasi destinasi wisata di Jelajah Jateng.</p>

        <?php if ($pesan !== "") { ?>
            <div class="pesan-error">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Nama Wisata</label>
            <input type="text" name="nama_wisata"
                value="<?php echo htmlspecialchars($_POST['nama_wisata'] ?? $wisata['nama_wisata']); ?>"
                required>

            <label>Kota / Kabupaten</label>
            <input type="text" name="kota"
                value="<?php echo htmlspecialchars($_POST['kota'] ?? $wisata['kota']); ?>"
                required>

            <label>Experience / Kategori</label>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>

                <?php
                $kategori_pilihan = ['Alam', 'Pantai', 'Keluarga', 'Budaya', 'Sejarah'];
                $kategori_aktif = $_POST['kategori'] ?? $wisata['kategori'];

                foreach ($kategori_pilihan as $pilihan) {
                ?>
                    <option value="<?php echo $pilihan; ?>"
                        <?php echo ($kategori_aktif === $pilihan) ? 'selected' : ''; ?>>
                        <?php echo $pilihan; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Deskripsi</label>
            <textarea name="deskripsi" required><?php echo htmlspecialchars($_POST['deskripsi'] ?? $wisata['deskripsi']); ?></textarea>

            <label>Alamat Lengkap</label>
            <textarea name="alamat" required><?php echo htmlspecialchars($_POST['alamat'] ?? $wisata['alamat']); ?></textarea>

            <label>Kontak</label>
            <input type="text" name="kontak"
                value="<?php echo htmlspecialchars($_POST['kontak'] ?? $wisata['kontak']); ?>">

            <label>Estimasi Harga Tiket</label>
            <input type="text" name="harga_tiket"
                value="<?php echo htmlspecialchars($_POST['harga_tiket'] ?? $wisata['harga_tiket']); ?>"
                required>

            <label>Jam Operasional</label>
            <input type="text" name="jam_operasional"
                value="<?php echo htmlspecialchars($_POST['jam_operasional'] ?? $wisata['jam_operasional']); ?>"
                required>

            <label>Foto Wisata Saat Ini</label>

            <?php if (!empty($wisata['gambar'])) { ?>
                <img
                    src="gambar/<?php echo htmlspecialchars($wisata['gambar']); ?>"
                    alt="Foto wisata"
                    style="width:200px; display:block; margin:10px 0; border-radius:10px;"
                >
            <?php } else { ?>
                <p>Belum ada foto.</p>
            <?php } ?>

            <label>Ganti Foto (Opsional)</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

            <button type="submit" name="simpan">Simpan Perubahan</button>

            <a href="dashboard.php" class="btn-kembali">Batal</a>

        </form>

    </section>

</main>

</body>
</html>
