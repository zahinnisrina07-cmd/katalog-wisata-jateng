
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengambil hanya wisata yang sudah masuk koleksi
$query_koleksi = mysqli_query($koneksi, "
    SELECT wisata.*
    FROM wisata
    INNER JOIN koleksi
    ON wisata.id_wisata = koleksi.id_wisata
    ORDER BY koleksi.id_koleksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Saya | Jelajah Jateng</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<header class="header">
    <div class="logo">
        <h2>Jelajah Jateng.</h2>
    </div>

    <div class="header-menu">
        <a href="#" class="telusuri">⌕ Telusuri</a>
        <span class="admin-name">Admin</span>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</header>

<section class="hero">
    <h1>JATENG GAYENG!</h1>
    <p>Pesona Jawa Tengah, selalu bikin kangen.</p>
</section>

<div class="main-container">

    <aside class="sidebar">
        <h3>Jelajahi</h3>

        <!-- MENU DASHBOARD -->
        <a href="dashboard.php" class="menu-koleksi">
            <i data-lucide="layout-dashboard"></i>
            Dashboard
        </a>

        <!-- FILTER KOTA -->
        <div class="menu-filter">
            <label>Pilih Kota / Kabupaten</label>
            <select>
                <option value="">Semua Wilayah</option>
            </select>
        </div>

        <!-- FILTER EXPERIENCE -->
        <div class="menu-filter">
            <label>Pilih Experience</label>
            <select>
                <option value="">Semua Experience</option>
                <option>Alam</option>
                <option>Pantai</option>
                <option>Keluarga</option>
                <option>Budaya</option>
                <option>Sejarah</option>
            </select>
        </div>

        <!-- MENU KOLEKSI -->
        <a href="koleksi.php" class="menu-koleksi menu-aktif">
            <i data-lucide="heart"></i>
            Koleksi Saya
        </a>

    </aside>

    <main class="content">

        <section class="welcome">
            <h2>Koleksi Favoritku ❤️</h2>
            <p>
                Semua wisata pilihanmu tersimpan di sini.
                Temukan kembali destinasi yang paling menarik hatimu!
            </p>
            <span>Jateng Gayeng, Wisatane Apik! 🌿</span>
        </section>

        <section class="katalog">

            <div class="katalog-heading">
                <div>
                    <h2>Koleksi Saya</h2>
                    <p>Daftar destinasi wisata yang kamu sukai.</p>
                </div>
            </div>

            <div class="katalog-grid">

                <?php if (mysqli_num_rows($query_koleksi) > 0) { ?>

                    <?php while ($wisata = mysqli_fetch_assoc($query_koleksi)) {

                        $harga_bersih = preg_replace('/[^0-9]/', '', $wisata['harga_tiket']);

                    ?>

                        <div class="wisata-card">

                            <div class="wisata-image">

                                <?php if (!empty($wisata['gambar'])) { ?>

                                    <img
                                        src="gambar/<?php echo htmlspecialchars($wisata['gambar']); ?>"
                                        alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>"
                                    >

                                <?php } else { ?>

                                    <div class="gambar-kosong">
                                        Foto Wisata
                                    </div>

                                <?php } ?>

                                <!-- TOMBOL FAVORIT -->
                                <a
                                    href="toggle_koleksi.php?id=<?php echo $wisata['id_wisata']; ?>"
                                    class="btn-favorit aktif"
                                    title="Hapus dari koleksi"
                                >
                                    <i data-lucide="heart" fill="currentColor"></i>
                                </a>

                            </div>

                            <a
                                href="detail_wisata.php?id=<?php echo $wisata['id_wisata']; ?>"
                                class="wisata-link"
                            >

                                <div class="wisata-info">

                                    <span class="wisata-kategori">
                                        <?php echo htmlspecialchars($wisata['kategori']); ?>
                                    </span>

                                    <h3>
                                        <?php echo htmlspecialchars($wisata['nama_wisata']); ?>
                                    </h3>

                                    <p class="wisata-kota">
                                        📍 <?php echo htmlspecialchars($wisata['kota']); ?>
                                    </p>

                                    <p class="wisata-harga">
                                        Estimasi:
                                        <?php
                                        if (preg_match('/[a-zA-Z]/', $wisata['harga_tiket'])) {
                                            echo htmlspecialchars($wisata['harga_tiket']);
                                        } else {
                                            echo 'Rp ' . number_format((int)$harga_bersih, 0, ',', '.');
                                        }
                                        ?>
                                    </p>

                                </div>

                            </a>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="katalog-kosong">
                        <p>Belum Ada Koleksi ❤️</p>
                        <span>
                            Yuk, pilih wisata favoritmu dari halaman Dashboard!
                        </span>
                    </div>

                <?php } ?>

            </div>

        </section>

    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
