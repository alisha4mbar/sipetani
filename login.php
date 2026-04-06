<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Query untuk mencocokkan username & password
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Menyimpan data ke Session
        $_SESSION['status_login'] = true;
        $_SESSION['nama_user']    = $data['username'];
        $_SESSION['level_user']   = $data['level']; // Mendeteksi apakah Admin atau User
        
        // Arahkan ke dashboard
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sipetani Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            overflow: hidden;
        }
        .login-container {
            height: 100vh;
            display: flex;
        }
        /* Sisi Kiri: Gambar Pemandangan */
        .login-image {
            flex: 1;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            display: none;
        }
        /* Sisi Kanan: Form Login */
        .login-form-section {
            width: 100%;
            max-width: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
        }
        @media (min-width: 768px) {
            .login-image { display: block; }
        }
        .btn-success {
            background-color: #2e7d32;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-success:hover { background-color: #1b5e20; }
        .brand-logo { color: #2e7d32; font-weight: 700; font-size: 24px; margin-bottom: 30px; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-image">
        <div class="h-100 d-flex flex-column justify-content-end p-5 text-white">
            <h2 class="fw-bold">Selamat Datang Kembali!</h2>
            <p>Kelola data stok panen Anda dengan lebih mudah dan terstruktur.</p>
        </div>
    </div>

    <div class="login-form-section shadow-lg">
        <div class="w-100">
            <div class="brand-logo">🌱 SIPETANI</div>
            <h4 class="fw-bold mb-2">Masuk ke Sistem</h4>
            <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2 small"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn btn-success w-100 mb-3 shadow-sm">MASUK SEKARANG</button>
            </form>

            <p class="text-center small text-muted">
                Belum memiliki akun? <a href="register.php" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>