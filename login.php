<?php
// Session başlat
session_start();

// Eğer kullanıcı zaten giriş yapmışsa dashboard'a yönlendir
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Veritabanı bağlantısını dahil et
require_once 'config/database.php';

// Hata mesajı için değişken
$error = '';

// Form gönderildi mi kontrol et
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Formdan gelen verileri al
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // DOĞRULAMA

    // 1. Alanlar dolu mu?
    if (empty($email) || empty($password)) {
        $error = "Lütfen tüm alanları doldurun!";
    }
    // 2. Email geçerli mi?
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Geçerli bir email adresi girin!";
    }
    else {
        // VERİTABANINDA KULLANICI VAR MI KONTROL ET

        // Email'e göre kullanıcıyı bul
        $sql = "SELECT id, username, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Kullanıcı bulundu mu?
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // ŞİFRE KONTROLÜ
            // password_verify() = Girilen şifreyi, veritabanındaki hash ile karşılaştır
            if (password_verify($password, $user['password'])) {

                // ✅ GİRİŞ BAŞARILI!

                // Session'a kullanıcı bilgilerini kaydet
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];

                // Dashboard'a yönlendir
                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Email veya şifre hatalı!";
            }

        } else {
            $error = "Email veya şifre hatalı!";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Görev Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="index.php">📝 To-Do System</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="register.php">Kayıt Ol</a>
        </div>
    </div>
</nav>

<!-- Giriş Formu -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">🔐 Giriş Yap</h2>

                    <!-- Hata Mesajı (varsa göster) -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Hata!</strong> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Giriş Formu -->
                    <form method="POST" action="login.php">

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   placeholder="ornek@email.com"
                                   required>
                        </div>

                        <!-- Şifre -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Şifre</label>
                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   placeholder="Şifrenizi girin"
                                   required>
                        </div>

                        <!-- Giriş Yap Butonu -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Giriş Yap
                            </button>
                        </div>
                    </form>

                    <!-- Kayıt Ol Linki -->
                    <div class="text-center mt-3">
                        <p class="text-muted">
                            Hesabın yok mu?
                            <a href="register.php" class="text-decoration-none">Kayıt Ol</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
