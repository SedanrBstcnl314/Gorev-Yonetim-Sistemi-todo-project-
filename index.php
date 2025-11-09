<?php
// Session başlat (kullanıcı giriş yapmış mı kontrol için)
session_start();

// Eğer kullanıcı zaten giriş yapmışsa, dashboard'a yönlendir
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Görev Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar (Üst Menü) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="index.php">📝 To-Do System</a>
    </div>
</nav>

<!-- Ana İçerik -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">

            <!-- Hoş Geldiniz Kartı -->
            <div class="card shadow">
                <div class="card-body p-5">
                    <h1 class="display-4 mb-4">🎯 Görev Yönetim Sistemi</h1>
                    <p class="lead text-muted mb-5">
                        Görevlerinizi kolayca organize edin, takip edin ve tamamlayın!
                    </p>

                    <!-- Butonlar -->
                    <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                        <a href="login.php" class="btn btn-primary btn-lg px-5">
                            🔐 Giriş Yap
                        </a>
                        <a href="register.php" class="btn btn-success btn-lg px-5">
                            ✨ Kayıt Ol
                        </a>
                    </div>
                </div>
            </div>

            <!-- Özellikler -->
            <div class="row mt-5 text-start">
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">✅ Kolay Yönetim</h5>
                            <p class="card-text">Görevlerinizi hızlıca ekleyin, düzenleyin ve silin.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">🔒 Güvenli</h5>
                            <p class="card-text">Verileriniz şifreli şekilde güvenle saklanır.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">📱 Mobil Uyumlu Tasarım</h5>
                            <p class="card-text">Telefon, tablet ve bilgisayardan erişilebilir.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
