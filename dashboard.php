
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

// Filter dan pencarian
$filter_kota = isset($_GET['kota']) ? trim($_GET['kota']) : '';
$filter_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$kata_kunci = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// Daftar kota
$query_wilayah = mysqli_query($koneksi, "
    SELECT DISTINCT kota FROM wisata
    WHERE kota != ''
    ORDER BY kota ASC
");

// Daftar Experience
$query_kategori = mysqli_query($koneksi, "
    SELECT DISTINCT kategori FROM wisata
    WHERE kategori != ''
    ORDER BY kategori ASC
");

// Query katalog
$sql = "
    SELECT wisata.*, koleksi.id_koleksi
    FROM wisata
    LEFT JOIN koleksi ON wisata.id_wisata = koleksi.id_wisata
    WHERE 1=1
";

if ($filter_kota !== '') {
    $sql .= " AND wisata.kota = ?";
}

if ($filter_kategori !== '') {
    $sql .= " AND wisata.kategori = ?";
}

if ($kata_kunci !== '') {
    $sql .= " AND wisata.nama_wisata LIKE ?";
}

$sql .= " ORDER BY wisata.id_wisata DESC";

$query = mysqli_prepare($koneksi, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

// Menyiapkan parameter filter
$types = '';
$parameter = [];

if ($filter_kota !== '') {
    $types .= 's';
    $parameter[] = $filter_kota;
}

if ($filter_kategori !== '') {
    $types .= 's';
    $parameter[] = $filter_kategori;
}

if ($kata_kunci !== '') {
    $types .= 's';
    $parameter[] = '%' . $kata_kunci . '%';
}

if ($types !== '') {
    mysqli_stmt_bind_param($query, $types, ...$parameter);
}

mysqli_stmt_execute($query);
$query_wisata = mysqli_stmt_get_result($query);

// Membuat link filter
function linkFilter($kota, $kategori, $cari = '') {
    $parameter = [];

    if ($kota !== '') {
        $parameter['kota'] = $kota;
    }

    if ($kategori !== '') {
        $parameter['kategori'] = $kategori;
    }

    if ($cari !== '') {
        $parameter['cari'] = $cari;
    }

    return 'dashboard.php' . (!empty($parameter) ? '?' . http_build_query($parameter) : '');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Jelajah Jateng</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        .katalog-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            width: 100%;
        }

        .katalog-heading > div {
            flex: 1;
        }

        .btn-tambah {
            flex-shrink: 0;
            margin-left: auto;
            white-space: nowrap;
        }

        .wilayah-bubble,
        .experience-bubble {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .wilayah-bubble a,
        .experience-bubble a {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            background: white;
            border: 1px solid #dce2e8;
            color: #45515e;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .wilayah-bubble a:hover,
        .experience-bubble a:hover {
            border-color: #4285e8;
            color: #4285e8;
        }

        .wilayah-bubble a.aktif,
        .experience-bubble a.aktif {
            background: #4285e8;
            border-color: #4285e8;
            color: white;
        }

        /* Pencarian di bagian header */
        .header-menu {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .btn-telusuri {
            border: none;
            background: transparent;
            cursor: pointer;
            font: inherit;
        }

        .form-pencarian-header {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #f5f5f0;
            border: 1px solid #dce2e8;
            border-radius: 25px;
            padding: 5px 8px 5px 14px;
        }

        .form-pencarian-header[hidden] {
            display: none !important;
        }

        .form-pencarian-header input {
            width: 190px;
            border: none;
            outline: none;
            background: transparent;
            font-size: 13px;
            color: #45515e;
        }

        .form-pencarian-header button {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: #4285e8;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-pencarian-header button svg {
            width: 17px;
            height: 17px;
        }

        @media (max-width: 700px) {
            .header-menu {
                gap: 8px;
                flex-wrap: wrap;
            }

            .form-pencarian-header input {
                width: 120px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="logo">
        <h2>Jelajah Jateng.</h2>
    </div>

    <div class="header-menu">

        <button type="button" class="telusuri btn-telusuri" id="btnTelusuri">
            ⌕ Telusuri
        </button>

        <form
            action="dashboard.php"
            method="GET"
            class="form-pencarian-header"
            id="formPencarian"
            <?php echo $kata_kunci === '' ? 'hidden' : ''; ?>
        >

            <?php if ($filter_kota !== '') { ?>
                <input type="hidden" name="kota"
                       value="<?php echo htmlspecialchars($filter_kota); ?>">
            <?php } ?>

            <?php if ($filter_kategori !== '') { ?>
                <input type="hidden" name="kategori"
                       value="<?php echo htmlspecialchars($filter_kategori); ?>">
            <?php } ?>

            <input
                type="text"
                name="cari"
                placeholder="Cari nama wisata..."
                value="<?php echo htmlspecialchars($kata_kunci); ?>"
                id="inputPencarian"
            >

            <button type="submit" title="Cari wisata">
                <i data-lucide="search"></i>
            </button>
        </form>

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

        <a href="dashboard.php" class="menu-koleksi menu-aktif">
            <i data-lucide="layout-dashboard"></i>
            Dashboard
        </a>

        <div class="menu-filter">
            <label>Pilih Kota / Kabupaten</label>

            <div class="wilayah-bubble">

                <a href="<?php echo htmlspecialchars(linkFilter('', $filter_kategori, $kata_kunci)); ?>"
                   class="<?php echo $filter_kota === '' ? 'aktif' : ''; ?>">
                    Semua
                </a>

                <?php while ($wilayah = mysqli_fetch_assoc($query_wilayah)) { ?>
                    <a
                        href="<?php echo htmlspecialchars(linkFilter($wilayah['kota'], $filter_kategori, $kata_kunci)); ?>"
                        class="<?php echo $filter_kota === $wilayah['kota'] ? 'aktif' : ''; ?>"
                    >
                        <?php echo htmlspecialchars($wilayah['kota']); ?>
                    </a>
                <?php } ?>

            </div>
        </div>

        <div class="menu-filter">
            <label>Pilih Experience</label>

            <div class="experience-bubble">

                <a href="<?php echo htmlspecialchars(linkFilter($filter_kota, '', $kata_kunci)); ?>"
                   class="<?php echo $filter_kategori === '' ? 'aktif' : ''; ?>">
                    Semua
                </a>

                <?php while ($kategori = mysqli_fetch_assoc($query_kategori)) { ?>
                    <a
                        href="<?php echo htmlspecialchars(linkFilter($filter_kota, $kategori['kategori'], $kata_kunci)); ?>"
                        class="<?php echo $filter_kategori === $kategori['kategori'] ? 'aktif' : ''; ?>"
                    >
                        <?php echo htmlspecialchars($kategori['kategori']); ?>
                    </a>
                <?php } ?>

            </div>
        </div>

        <a href="koleksi.php" class="menu-koleksi">
            <i data-lucide="heart"></i>
            Koleksi Saya
        </a>
    </aside>

    <main class="content">

        <section class="welcome">
            <h2>Sugeng Rawuh, Admin! 👋</h2>
            <p>
                Selamat datang di Jelajah Jateng.
                Yuk, temukan pesona dan keindahan wisata Jawa Tengah!
            </p>
            <span>Jateng Gayeng, Wisatane Apik! 🌿</span>
        </section>

        <section class="katalog">

            <div class="katalog-heading">
                <div>
                    <h2>Katalog Wisata</h2>
                    <p>Temukan berbagai destinasi menarik di Jawa Tengah.</p>
                </div>

                <a href="tambah_wisata.php" class="btn-tambah">
                    + Tambah Wisata
                </a>
            </div>

            <div class="katalog-grid">

                <?php if (mysqli_num_rows($query_wisata) > 0) { ?>

                    <?php while ($wisata = mysqli_fetch_assoc($query_wisata)) {

                        $harga_bersih = preg_replace('/[^0-9]/', '', $wisata['harga_tiket']);
                        $sudah_favorit = !empty($wisata['id_koleksi']);
                    ?>

                        <div class="wisata-card">

                            <div class="wisata-image">

                                <?php if (!empty($wisata['gambar'])) { ?>
                                    <img
                                        src="gambar/<?php echo htmlspecialchars($wisata['gambar']); ?>"
                                        alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>"
                                    >
                                <?php } else { ?>
                                    <div class="gambar-kosong">Foto Wisata</div>
                                <?php } ?>

                                <a
                                    href="edit_wisata.php?id=<?php echo $wisata['id_wisata']; ?>"
                                    class="btn-edit"
                                    title="Edit wisata"
                                >
                                    <i data-lucide="pencil"></i>
                                </a>

                                <a
                                    href="toggle_koleksi.php?id=<?php echo $wisata['id_wisata']; ?>"
                                    class="btn-favorit <?php echo $sudah_favorit ? 'aktif' : ''; ?>"
                                    title="<?php echo $sudah_favorit ? 'Hapus dari koleksi' : 'Tambahkan ke koleksi'; ?>"
                                >
                                    <i
                                        data-lucide="heart"
                                        fill="<?php echo $sudah_favorit ? 'currentColor' : 'none'; ?>"
                                    ></i>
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
                                        Estimasi: Rp <?php echo number_format((int)$harga_bersih, 0, ',', '.'); ?>
                                    </p>

                                </div>
                            </a>

                            <div class="wisata-actions">
                                <a
                                    href="hapus_wisata.php?id=<?php echo $wisata['id_wisata']; ?>"
                                    class="btn-hapus"
                                    onclick="return confirm('Yakin ingin menghapus wisata ini?')"
                                    title="Hapus wisata"
                                >
                                    <i data-lucide="trash-2"></i>
                                </a>
                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="katalog-kosong">
                        <p>Wisata yang kamu cari belum ditemukan.</p>
                        <span>Coba kata kunci atau filter lainnya.</span>
                    </div>

                <?php } ?>

            </div>
        </section>
    </main>
</div>

<script>
    lucide.createIcons();

    const tombolTelusuri = document.getElementById('btnTelusuri');
    const formPencarian = document.getElementById('formPencarian');
    const inputPencarian = document.getElementById('inputPencarian');

    tombolTelusuri.addEventListener('click', function () {
        formPencarian.hidden = !formPencarian.hidden;

        if (!formPencarian.hidden) {
            inputPencarian.focus();
        }
    });
</script>

</body>
</html>
