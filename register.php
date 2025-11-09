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

// Hata ve başarı mesajları için değişkenler
$error = '';
$success = '';

// Form gönderildi mi kontrol et (POST metodu ile)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Formdan gelen verileri al ve güvenlik için temizle
    $username = trim($_POST['username']);  // trim() = boşlukları temizle
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // DOĞRULAMA (Validation)

    // 1. Tüm alanlar dolu mu?
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Lütfen tüm alanları doldurun!";
    }
    // 2. Kullanıcı adı en az 3 karakter mi?
    elseif (strlen($username) < 3) {
        $error = "Kullanıcı adı en az 3 karakter olmalıdır!";
    }
    // 3. Email geçerli mi?
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Geçerli bir email adresi girin!";
    }
    // 4. Şifre en az 6 karakter mi?
    elseif (strlen($password) < 6) {
        $error = "Şifre en az 6 karakter olmalıdır!";
    }
    // 5. Şifreler eşleşiyor mu?
    elseif ($password !== $confirm_password) {
        $error = "Şifreler eşleşmiyor!";
    }
    else {
        // KULLANICI ADI VEYA EMAIL DAHA ÖNCE KULLANILMIŞ MI KONTROL ET

        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $error = "Bu kullanıcı adı veya email zaten kullanılıyor!";
        } else {

            // password_hash() = PHP'nin güvenli şifreleme fonksiyonu
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepared Statement kullanarak SQL Injection'dan korun
            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                $success = "Kayıt başarılı! Giriş yapabilirsiniz.";
                header("refresh:2;url=login.php");
            } else {
                $error = "Kayıt sırasında bir hata oluştu!";
            }

            $insert_stmt->close();
        }

        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Görev Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="index.php">📝 To-Do System</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="login.php">Giriş Yap</a>
        </div>
    </div>
</nav>

<!-- Kayıt Formu -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">✨ Kayıt Ol</h2>

                    <!-- Hata Mesajı (varsa göster) -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Hata!</strong> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Başarı Mesajı (varsa göster) -->
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Başarılı!</strong> <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Kayıt Formu -->
                    <form method="POST" action="register.php">

                        <!-- Kullanıcı Adı -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Kullanıcı Adı</label>
                            <input type="text"
                                   class="form-control"
                                   id="username"
                                   name="username"
                                   placeholder="En az 3 karakter"
                                   required>
                        </div>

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
                                   placeholder="En az 6 karakter"
                                   required>
                        </div>

                        <!-- Şifre Tekrar -->
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Şifre Tekrar</label>
                            <input type="password"
                                   class="form-control"
                                   id="confirm_password"
                                   name="confirm_password"
                                   placeholder="Şifreyi tekrar girin"
                                   required>
                        </div>

                        <!-- Kayıt Ol Butonu -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                Kayıt Ol
                            </button>
                        </div>
                    </form>

                    <!-- Giriş Yap Linki -->
                    <div class="text-center mt-3">
                        <p class="text-muted">
                            Zaten hesabın var mı?
                            <a href="login.php" class="text-decoration-none">Giriş Yap</a>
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
