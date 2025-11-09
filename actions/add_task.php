<?php
// Session başlat
session_start();

// Kullanıcı giriş yapmamışsa login'e yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Veritabanı bağlantısını dahil et
require_once '../config/database.php';

// Form POST metodu ile gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Formdan gelen verileri al
    $user_id = $_SESSION['user_id'];  // Giriş yapmış kullanıcının ID'si
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // DOĞRULAMA
    if (empty($title)) {
        // Başlık boşsa hata ver
        $_SESSION['error'] = "Görev başlığı boş olamaz!";
        header("Location: ../dashboard.php");
        exit();
    }

    // VERİTABANINA GÖREV EKLE
    // Description opsiyonel, boş olabilir

    $sql = "INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $title, $description);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Görev başarıyla eklendi! ✅";
    } else {
        $_SESSION['error'] = "Görev eklenirken bir hata oluştu!";
    }

    $stmt->close();
    $conn->close();

    // Dashboard'a geri dön
    header("Location: ../dashboard.php");
    exit();

} else {
    // POST değilse (direkt URL'den girilirse) dashboard'a yönlendir
    header("Location: ../dashboard.php");
    exit();
}
?>
