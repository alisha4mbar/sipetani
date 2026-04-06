<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipetani - Manajemen Panen Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0; padding: 0; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            /* Gambar Sawah dari Unsplash */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=1950&q=80');
            background-size: cover; background-position: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            max-width: 600px;
            text-align: center;
        }
        .btn-start {
            padding: 15px 40px;
            font-weight: 700;
            border-radius: 50px;
            text-transform: uppercase;
            transition: 0.3s;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h1 class="display-4 fw-bold mb-3">🌱 SIPETANI</h1>
    <p class="lead mb-5 text-light">Solusi digital cerdas untuk memantau hasil panen dan stok gudang Anda secara real-time.</p>
    
    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
        <a href="register.php" class="btn btn-success btn-start shadow">Mulai Daftar</a>
        <a href="login.php" class="btn btn-outline-light btn-start">Masuk Akun</a>
    </div>
    
    <p class="mt-4 small opacity-50">© 2026 Sipetani Digital Indonesia</p>
</div>

</body>
</html>