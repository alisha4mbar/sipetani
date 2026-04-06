<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    // Membungkus semua input dengan escape string agar aman
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $lvl  = mysqli_real_escape_string($conn, $_POST['level']); 

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar! Gunakan nama lain.";
    } else {
        // Simpan ke database
        $insert = mysqli_query($conn, "INSERT INTO users (username, password, level) VALUES ('$user', '$pass', '$lvl')");
        if ($insert) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            // Menampilkan error database jika gagal simpan
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sipetani Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            overflow: hidden;
        }
        .reg-container {
            height: 100vh;
            display: flex;
        }
        /* Bagian Gambar (Kanan) */
        .reg-image {
            flex: 1.2;
            background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?q=80&w=1000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: none;
        }
        /* Bagian Form (Kiri) */
        .reg-form-section {
            width: 100%;
            max-width: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
        }
        @media (min-width: 768px) {
            .reg-image { display: block; }
        }
        .btn-register {
            background-color: #2e7d32;
            border: none;
            padding: 12px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }
        .btn-register:hover { background-color: #1b5e20; transform: translateY(-2px); }
        .brand-logo { color: #2e7d32; font-weight: 700; font-size: 24px; margin-bottom: 20px; text-decoration: none; display: block; }
        
        /* Perbaikan CSS di sini */
        .form-control:focus { 
            border-color: #2e7d32; 
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.25); 
        }
    </style>
</head>
<body>

<div class="reg-container">
    <div class="reg-form-section shadow-lg">
        <div class="w-100">
            <a href="home.php" class="brand-logo">🌱 SIPETANI</a>
            <h3 class="fw-bold mt-3 mb-1">Buat Akun Baru</h3>
            <p class="text-muted mb-4">Bergabunglah untuk mulai mengelola hasil bumi.</p>

            <?php if(isset($error)): ?>
                <div class="alert alert-warning py-2 small border-0 shadow-sm"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Pilih nama pengguna" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Buat kata sandi aman" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Daftar Sebagai</label>
                    <select name="level" class="form-select" required>
                        <option value="user">Petani (User - Hanya Lihat Stok)</option>
                        <option value="admin">Pengelola (Admin - Bisa Input Data)</option>
                    </select>
                </div>
                <button type="submit" name="register" class="btn btn-register w-100 mb-3 shadow">DAFTAR SEKARANG</button>
            </form>

            <p class="text-center small text-muted">
                Sudah punya akun? <a href="login.php" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
            </p>
        </div>
    </div>

    <div class="reg-image">
        <div class="h-100 d-flex flex-column justify-content-center p-5 text-white">
            <h1 class="display-5 fw-bold">Pertanian Digital <br> Masa Depan</h1>
            <p class="lead">Sistem informasi untuk mempermudah distribusi hasil panen Indonesia.</p>
        </div>
    </div>
</div>

</body>
</html>