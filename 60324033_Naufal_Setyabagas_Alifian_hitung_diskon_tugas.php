<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Diskon - Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Sistem Perhitungan Diskon Bertingkat</h1>
        
        <?php
        // Data pembeli
        $nama_pembeli = "Budi Santoso";
        $judul_buku = "Laravel Advanced";
        $harga_satuan = 150000;
        $jumlah_beli = 4;
        $is_member = true;

        // Subtotal
        $subtotal = $harga_satuan * $jumlah_beli;

        // Persentase diskon
        if ($jumlah_beli >= 1 && $jumlah_beli <= 2) {
            $persentase_diskon = 0;
        } elseif ($jumlah_beli >= 3 && $jumlah_beli <= 5) {
            $persentase_diskon = 0.10;
        } elseif ($jumlah_beli >= 6 && $jumlah_beli <= 10) {
            $persentase_diskon = 0.15;
        } else {
            $persentase_diskon = 0.20;
        }

        // Diskon utama
        $diskon = $subtotal * $persentase_diskon;

        // Setelah diskon pertama
        $total_setelah_diskon1 = $subtotal - $diskon;

        // Diskon member
        $diskon_member = 0;
        if ($is_member) {
            $diskon_member = $total_setelah_diskon1 * 0.05;
        }

        // Total setelah semua diskon
        $total_setelah_diskon = $total_setelah_diskon1 - $diskon_member;

        // PPN 11%
        $ppn = $total_setelah_diskon * 0.11;

        // Total akhir
        $total_akhir = $total_setelah_diskon + $ppn;

        // Total hemat
        $total_hemat = $diskon + $diskon_member;

        // Format rupiah
        function rupiah($angka) {
            return "Rp " . number_format($angka, 0, ',', '.');
        }
        ?>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                Detail Pembelian
            </div>
            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th>Nama Pembeli</th>
                        <td><?= $nama_pembeli ?></td>
                    </tr>
                    <tr>
                        <th>Judul Buku</th>
                        <td><?= $judul_buku ?></td>
                    </tr>
                    <tr>
                        <th>Harga Satuan</th>
                        <td><?= rupiah($harga_satuan) ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td><?= $jumlah_beli ?> buku</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php if ($is_member): ?>
                                <span class="badge bg-success">Member</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Non Member</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <h5 class="mt-4">Perhitungan</h5>
                <table class="table table-striped">
                    <tr>
                        <th>Subtotal</th>
                        <td><?= rupiah($subtotal) ?></td>
                    </tr>
                    <tr>
                        <th>Diskon (<?= $persentase_diskon * 100 ?>%)</th>
                        <td><?= rupiah($diskon) ?></td>
                    </tr>

                    <?php if ($is_member): ?>
                    <tr>
                        <th>Diskon Member (5%)</th>
                        <td><?= rupiah($diskon_member) ?></td>
                    </tr>
                    <?php endif; ?>

                    <tr>
                        <th>Total Setelah Diskon</th>
                        <td><?= rupiah($total_setelah_diskon) ?></td>
                    </tr>
                    <tr>
                        <th>PPN (11%)</th>
                        <td><?= rupiah($ppn) ?></td>
                    </tr>
                    <tr class="table-success">
                        <th>Total Akhir</th>
                        <td><strong><?= rupiah($total_akhir) ?></strong></td>
                    </tr>
                    <tr class="table-warning">
                        <th>Total Hemat</th>
                        <td><strong><?= rupiah($total_hemat) ?></strong></td>
                    </tr>
                </table>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>