<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Informasi Buku</h1>

    <?php
    // Buku 1
    $judul1 = "Pemrograman PHP Modern";
    $pengarang1 = "Naufal Setyabagas";
    $penerbit1 = "Informatika";
    $tahun1 = 2026;
    $harga1 = 110000;
    $stok1 = 10;
    $isbn1 = "978-111-222-333";
    $kategori1 = "Programming";
    $bahasa1 = "Indonesia";
    $halaman1 = 450;
    $berat1 = 700;

    // Buku 2
    $judul2 = "MySQL Database Administration";
    $pengarang2 = "Ifan Rehan";
    $penerbit2 = "Informatics";
    $tahun2 = 2025;
    $harga2 = 150000;
    $stok2 = 5;
    $isbn2 = "978-444-555-666";
    $kategori2 = "Database";
    $bahasa2 = "Inggris";
    $halaman2 = 520;
    $berat2 = 800;

    // Buku 3
    $judul3 = "Web Design Fundamentals";
    $pengarang3 = "Tetuko Danu";
    $penerbit3 = "Informatics";
    $tahun3 = 2024;
    $harga3 = 130000;
    $stok3 = 7;
    $isbn3 = "978-777-888-999";
    $kategori3 = "Web Design";
    $bahasa3 = "Inggris";
    $halaman3 = 390;
    $berat3 = 650;

    // Function badge kategori
    function badgeKategori($kategori){
        if($kategori == "Programming"){
            return "bg-primary";
        } elseif($kategori == "Database"){
            return "bg-success";
        } else {
            return "bg-warning text-dark";
        }
    }
    ?>

    <div class="row">

        <!-- Buku 1 -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <strong><?= $judul1; ?></strong>
                    <span class="badge <?= badgeKategori($kategori1); ?>">
                        <?= $kategori1; ?>
                    </span>
                </div>
                <div class="card-body">
                    <p><b>Pengarang:</b> <?= $pengarang1; ?></p>
                    <p><b>Penerbit:</b> <?= $penerbit1; ?></p>
                    <p><b>Tahun:</b> <?= $tahun1; ?></p>
                    <p><b>ISBN:</b> <?= $isbn1; ?></p>
                    <p><b>Bahasa:</b> <?= $bahasa1; ?></p>
                    <p><b>Halaman:</b> <?= $halaman1; ?></p>
                    <p><b>Berat:</b> <?= $berat1; ?> gram</p>
                    <p><b>Harga:</b> Rp <?= number_format($harga1,0,',','.'); ?></p>
                    <p><b>Stok:</b> <?= $stok1; ?> buku</p>
                </div>
            </div>
        </div>

        <!-- Buku 2 -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <strong><?= $judul2; ?></strong>
                    <span class="badge <?= badgeKategori($kategori2); ?>">
                        <?= $kategori2; ?>
                    </span>
                </div>
                <div class="card-body">
                    <p><b>Pengarang:</b> <?= $pengarang2; ?></p>
                    <p><b>Penerbit:</b> <?= $penerbit2; ?></p>
                    <p><b>Tahun:</b> <?= $tahun2; ?></p>
                    <p><b>ISBN:</b> <?= $isbn2; ?></p>
                    <p><b>Bahasa:</b> <?= $bahasa2; ?></p>
                    <p><b>Halaman:</b> <?= $halaman2; ?></p>
                    <p><b>Berat:</b> <?= $berat2; ?> gram</p>
                    <p><b>Harga:</b> Rp <?= number_format($harga2,0,',','.'); ?></p>
                    <p><b>Stok:</b> <?= $stok2; ?> buku</p>
                </div>
            </div>
        </div>

        <!-- Buku 3 -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <strong><?= $judul3; ?></strong>
                    <span class="badge <?= badgeKategori($kategori3); ?>">
                        <?= $kategori3; ?>
                    </span>
                </div>
                <div class="card-body">
                    <p><b>Pengarang:</b> <?= $pengarang3; ?></p>
                    <p><b>Penerbit:</b> <?= $penerbit3; ?></p>
                    <p><b>Tahun:</b> <?= $tahun3; ?></p>
                    <p><b>ISBN:</b> <?= $isbn3; ?></p>
                    <p><b>Bahasa:</b> <?= $bahasa3; ?></p>
                    <p><b>Halaman:</b> <?= $halaman3; ?></p>
                    <p><b>Berat:</b> <?= $berat3; ?> gram</p>
                    <p><b>Harga:</b> Rp <?= number_format($harga3,0,',','.'); ?></p>
                    <p><b>Stok:</b> <?= $stok3; ?> buku</p>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>