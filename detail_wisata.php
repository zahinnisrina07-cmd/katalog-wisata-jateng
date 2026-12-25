
<?php
session_start();
include 'koneksi.php';

// Mengecek login admin
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengambil ID wisata
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

// Mengambil data wisata
$query = mysqli_prepare($koneksi, "SELECT * FROM wisata WHERE id_wisata = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$wisata = mysqli_fetch_assoc($result);

if (!$wisata) {
    header("Location: dashboard.php");
    exit;
}

// Membersihkan harga tiket
$harga_bersih = preg_replace('/[^0-9]/', '', $wisata['harga_tiket']);

// Pesan pemberitahuan
$pesan = '';
$jenis_pesan = '';

// Memproses form testimoni
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_testimoni'])) {

    $nama = trim($_POST['nama'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    if ($nama === '' || $komentar === '' || $rating < 1 || $rating > 5) {

        $pesan = "Lengkapi nama, rating, dan komentar terlebih dahulu.";
        $jenis_pesan = "error";

    } else {

        $insert = mysqli_prepare($koneksi, "
            INSERT INTO testimoni (id_wisata, nama, rating, komentar)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param($insert, "isis", $id, $nama, $rating, $komentar);

        if (mysqli_stmt_execute($insert)) {
            header("Location: detail_wisata.php?id=" . $id . "&status=berhasil");
            exit;
        } else {
            $pesan = "Testimoni gagal disimpan. Silakan coba lagi.";
            $jenis_pesan = "error";
        }
    }
}

// Pesan setelah berhasil menyimpan
if (isset($_GET['status']) && $_GET['status'] === 'berhasil') {
    $pesan = "Testimoni berhasil ditambahkan!";
    $jenis_pesan = "sukses";
}

// Mengambil seluruh testimoni untuk wisata ini
$query_testimoni = mysqli_prepare($koneksi, "
    SELECT * FROM testimoni
    WHERE id_wisata = ?
    ORDER BY tanggal DESC
");

mysqli_stmt_bind_param($query_testimoni, "i", $id);
mysqli_stmt_execute($query_testimoni);

$result_testimoni = mysqli_stmt_get_result($query_testimoni);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($wisata['nama_wisata']); ?> | Jelajah Jateng
    </title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .form-testimoni {
            background: #fff;
            padding: 24px;
            border-radius: 14px;
            margin: 22px 0;
            border: 1px solid #e8e8e0;
        }

        .form-testimoni h3 {
            margin-bottom: 18px;
            color: #344536;
        }

        .form-testimoni label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #45515e;
        }

        .form-testimoni input[type="text"],
        .form-testimoni textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2e8;
            border-radius: 8px;
            margin-bottom: 18px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-testimoni textarea {
            min-height: 100px;
            resize: vertical;
        }

        .pilihan-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
            margin-bottom: 20px;
        }

        .pilihan-rating input {
            display: none;
        }

        .pilihan-rating label {
            font-size: 30px;
            color: #d5d5d5;
            cursor: pointer;
            margin: 0;
        }

        .pilihan-rating label:hover,
        .pilihan-rating label:hover ~ label,
        .pilihan-rating input:checked ~ label {
            color: #f5b301;
        }

        .btn-kirim-testimoni {
            background: #344536;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-kirim-testimoni:hover {
            background: #50664f;
        }

        .pesan-testimoni {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .pesan-testimoni.sukses {
            background: #e6f4e8;
            color: #276738;
        }

        .pesan-testimoni.error {
            background: #fdeaea;
            color: #a52d2d;
        }

        .daftar-testimoni {
            display: grid;
            gap: 15px;
            margin-top: 22px;
        }

        .testimoni-item {
            background: white;
            border: 1px solid #e8e8e0;
            border-radius: 12px;
            padding: 20px;
        }

        .testimoni-item h4 {
            color: #344536;
            margin-bottom: 5px;
        }

        .testimoni-bintang {
            color: #f5b301;
            font-size: 19px;
            margin-bottom: 10px;
        }

        .testimoni-tanggal {
            font-size: 12px;
            color: #888;
            margin-bottom: 10px;
        }

        .testimoni-komentar {
            color: #555;
            line-height: 1.6;
        }

        .testimoni-kosong {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            color: #777;
            margin-top: 20px;
        }
    </style>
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

<section class="detail-banner">

    <?php if (!empty($wisata['gambar'])) { ?>
        <img
            src="gambar/<?php echo htmlspecialchars($wisata['gambar']); ?>"
            alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>"
        >
    <?php } else { ?>
        <div class="detail-banner-kosong">
            Foto wisata belum tersedia
        </div>
    <?php } ?>

    <div class="detail-banner-overlay">
        <span>JELAJAHI JAWA TENGAH</span>

        <h1><?php echo htmlspecialchars($wisata['nama_wisata']); ?></h1>

        <p>📍 <?php echo htmlspecialchars($wisata['kota']); ?></p>
    </div>

</section>

<main class="detail-container">

    <section class="detail-informasi">

        <div class="detail-heading">
            <div>
                <span class="wisata-kategori">
                    <?php echo htmlspecialchars($wisata['kategori']); ?>
                </span>

                <h2><?php echo htmlspecialchars($wisata['nama_wisata']); ?></h2>
            </div>
        </div>

        <div class="detail-deskripsi">
            <h3>Tentang Destinasi</h3>

            <p>
                <?php echo nl2br(htmlspecialchars($wisata['deskripsi'])); ?>
            </p>
        </div>

        <div class="detail-data">
            <h3>Informasi Wisata</h3>

            <div class="detail-data-item">
                <span>📍 Kota / Kabupaten</span>
                <p><?php echo htmlspecialchars($wisata['kota']); ?></p>
            </div>

            <div class="detail-data-item">
                <span>🌿 Experience</span>
                <p><?php echo htmlspecialchars($wisata['kategori']); ?></p>
            </div>

            <div class="detail-data-item">
                <span>🏠 Alamat Lengkap</span>
                <p><?php echo htmlspecialchars($wisata['alamat']); ?></p>
            </div>

            <div class="detail-data-item">
                <span>🎟️ Estimasi Harga Tiket</span>
                <p>
                    Rp <?php echo number_format((int)$harga_bersih, 0, ',', '.'); ?>
                </p>
            </div>

            <div class="detail-data-item">
                <span>🕒 Jam Operasional</span>
                <p><?php echo htmlspecialchars($wisata['jam_operasional']); ?></p>
            </div>
        </div>

    </section>

    <!-- TESTIMONI -->
    <section class="detail-testimoni">

        <h2>Testimoni Pengunjung ⭐</h2>

        <p>
            Bagaimana pengalaman pengunjung saat menjelajahi destinasi ini?
        </p>

        <!-- FORM TESTIMONI -->
        <div class="form-testimoni">

            <h3>Tambahkan Testimoni</h3>

            <?php if ($pesan !== '') { ?>
                <div class="pesan-testimoni <?php echo $jenis_pesan; ?>">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <label>Nama Pengunjung</label>
                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama pengunjung"
                    maxlength="100"
                    required
                >

                <label>Berikan Rating</label>

                <div class="pilihan-rating">
                    <?php for ($i = 5; $i >= 1; $i--) { ?>
                        <input
                            type="radio"
                            id="bintang<?php echo $i; ?>"
                            name="rating"
                            value="<?php echo $i; ?>"
                            required
                        >
                        <label for="bintang<?php echo $i; ?>">★</label>
                    <?php } ?>
                </div>

                <label>Komentar</label>
                <textarea
                    name="komentar"
                    placeholder="Tuliskan pengalaman pengunjung..."
                    required
                ></textarea>

                <button
                    type="submit"
                    name="kirim_testimoni"
                    class="btn-kirim-testimoni"
                >
                    Kirim Testimoni
                </button>

            </form>
        </div>

        <!-- DAFTAR TESTIMONI -->
        <h3>Testimoni Pengunjung</h3>

        <?php if (mysqli_num_rows($result_testimoni) > 0) { ?>

            <div class="daftar-testimoni">

                <?php while ($testimoni = mysqli_fetch_assoc($result_testimoni)) { ?>

                    <div class="testimoni-item">

                        <h4>
                            <?php echo htmlspecialchars($testimoni['nama']); ?>
                        </h4>

                        <div class="testimoni-bintang">
                            <?php
                            echo str_repeat('★', (int)$testimoni['rating']);
                            echo str_repeat('☆', 5 - (int)$testimoni['rating']);
                            ?>
                        </div>

                        <div class="testimoni-tanggal">
                            <?php echo date('d-m-Y', strtotime($testimoni['tanggal'])); ?>
                        </div>

                        <p class="testimoni-komentar">
                            <?php echo nl2br(htmlspecialchars($testimoni['komentar'])); ?>
                        </p>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="testimoni-kosong">
                Belum ada testimoni untuk destinasi ini.
            </div>

        <?php } ?>

    </section>

    <a href="dashboard.php" class="btn-kembali">
        ← Kembali ke Katalog
    </a>

</main>

</body>
</html>
