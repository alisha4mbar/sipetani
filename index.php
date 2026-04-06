<?php
session_start();
if (!isset($_SESSION['status_login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// Hitung Statistik untuk Kartu Ringkasan
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_masuk) as total FROM stok_panen"))['total'];
$total_jenis = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT komoditas FROM stok_panen"));
$total_data = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM stok_panen"));

// Proses Simpan (Hanya Admin)
if (isset($_POST['simpan']) && $_SESSION['level_user'] == 'admin') {
    $komo = mysqli_real_escape_string($conn, $_POST['komoditas']);
    $jml  = $_POST['jumlah'];
    $sat  = $_POST['satuan'];
    $gud  = mysqli_real_escape_string($conn, $_POST['gudang']);
    mysqli_query($conn, "INSERT INTO stok_panen (komoditas, jumlah_masuk, satuan, gudang) VALUES ('$komo', '$jml', '$sat', '$gud')");
    header("Location: index.php?pesan=sukses");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sipetani Pro - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .card-stat { border: none; border-radius: 15px; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .bg-gradient-green { background: linear-gradient(45deg, #2d6a4f, #52b788); color: white; }
        .navbar { background: #1b4332 !important; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow mb-4 no-print">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-leaf"></i> SIPETANI PRO</span>
        <div class="text-white">
            <span class="me-3">Login: <strong><?= strtoupper($_SESSION['level_user']); ?></strong></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Keluar</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4 no-print">
        <div class="col-md-4">
            <div class="card card-stat shadow-sm p-3 bg-gradient-green">
                <small>Total Seluruh Stok</small>
                <h2 class="fw-bold"><?= number_format($total_stok); ?> <span class="fs-6">Unit</span></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat shadow-sm p-3 bg-white">
                <small class="text-muted">Jenis Komoditas</small>
                <h2 class="fw-bold text-success"><?= $total_jenis; ?> <span class="fs-6">Macam</span></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat shadow-sm p-3 bg-white">
                <small class="text-muted">Total Transaksi</small>
                <h2 class="fw-bold text-primary"><?= $total_data; ?> <span class="fs-6">Record</span></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <?php if($_SESSION['level_user'] == 'admin'): ?>
        <div class="col-md-4 no-print">
            <div class="card shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle"></i> Tambah Data</h5>
                <form method="POST">
                    <input type="text" name="komoditas" class="form-control mb-2" placeholder="Nama Komoditas" required>
                    <input type="number" name="jumlah" class="form-control mb-2" placeholder="Jumlah" required>
                    <select name="satuan" class="form-select mb-2">
                        <option>Kg</option><option>Ton</option><option>Karung</option>
                    </select>
                    <input type="text" name="gudang" class="form-control mb-3" placeholder="Lokasi Gudang">
                    <button type="submit" name="simpan" class="btn btn-success w-100 fw-bold">SIMPAN DATA</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="<?= ($_SESSION['level_user'] == 'admin') ? 'col-md-8' : 'col-md-12'; ?>">
            <div class="card shadow-sm p-4">
                <div class="d-flex justify-content-between mb-3 align-items-center">
                    <h5 class="fw-bold"><i class="bi bi-table"></i> Stok Gudang Terkini</h5>
                    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>
                
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Komoditas</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Gudang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM stok_panen ORDER BY id DESC");
                        while($r = mysqli_fetch_array($query)) {
                            // FITUR 2: LOGIKA INDIKATOR STATUS
                            $warna_status = ($r['jumlah_masuk'] < 50) ? 'text-danger fw-bold' : 'text-success';
                            $label_status = ($r['jumlah_masuk'] < 50) ? ' Stok Menipis!' : ' Tersedia';
                            
                            echo "<tr>
                                    <td><i class='bi bi-box-seam me-2'></i>{$r['komoditas']}</td>
                                    <td>" . number_format($r['jumlah_masuk']) . " {$r['satuan']}</td>
                                    <td class='{$warna_status}' style='font-size:0.85em;'><i class='bi bi-circle-fill' style='font-size:8px;'></i> {$label_status}</td>
                                    <td class='text-muted small'>{$r['gudang']}</td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>